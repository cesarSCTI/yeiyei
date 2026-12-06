<?php
require_once "app/core/Controller.php";
require_once "app/models/Pago.php";
require_once "app/models/Egreso.php";
require_once "app/models/IngresoExtra.php";
require_once "app/core/DB.php";

class FinanzasController extends Controller {

    /**
     * Resumen financiero de hoy, de un día, de un mes o de un rango
     * Ruta: index.php?route=finanzas/resumen
     */
    public function resumen() {
        if (!isset($_SESSION["user"])) {
            echo json_encode(["ok" => false, "msg" => "No autorizado"]);
            exit;
        }

        $role = yams_rol();
        $filtro = array_intersect_key($_GET, array_flip(['mes', 'fecha', 'desde', 'hasta']));
        $desde = $hasta = null;

        if ($filtro) {
            $this->soloAdministrador();
            $fechas = $this->fechasResumen($filtro);
            if ($fechas === null) {
                http_response_code(400);
                $this->json(["ok" => false, "msg" => "El periodo de consulta no es válido."]);
            }
            [$desde, $hasta] = $fechas;
        } elseif (!in_array($role, ['Operador', 'Administrador'], true) && ($_GET["scope"] ?? "month") !== "day") {
            $inicioMes = new DateTimeImmutable('first day of this month');
            $desde = $inicioMes->format('Y-m-01');
            $hasta = $inicioMes->format('Y-m-t');
        }

        $parametrosPagos = [];
        $parametrosFecha = [];
        if ($desde !== null) {
            $wherePagos = "fecha_pago >= :desde AND fecha_pago <= :hasta";
            $whereFecha = "fecha >= :desde AND fecha <= :hasta";
            $parametrosFecha = ["desde" => $desde, "hasta" => $hasta];
            $parametrosPagos = ["desde" => $desde, "hasta" => $hasta . ' 23:59:59.999999'];
        } else {
            $wherePagos = "fecha_pago >= CURDATE() AND fecha_pago < CURDATE() + INTERVAL 1 DAY";
            $whereFecha = "fecha = CURDATE()";
        }

        $db = DB::pdo();
        $stmtPagos = $db->prepare("
            SELECT COALESCE(SUM(CASE WHEN forma_pago = 'Efectivo' THEN monto END), 0) AS efectivo,
                   COALESCE(SUM(CASE WHEN forma_pago = 'Tarjeta' THEN monto END), 0) AS tarjeta,
                   COALESCE(SUM(CASE WHEN forma_pago = 'Transferencia' THEN monto END), 0) AS transferencia
            FROM pagos
            WHERE {$wherePagos}
        ");
        $stmtPagos->execute($parametrosPagos);
        $pagos = $stmtPagos->fetch();

        $stmtExtras = $db->prepare("
            SELECT COALESCE(SUM(CASE WHEN forma_pago = 'Efectivo' THEN costo END), 0) AS efectivo,
                   COALESCE(SUM(CASE WHEN forma_pago = 'Tarjeta' THEN costo END), 0) AS tarjeta,
                   COALESCE(SUM(CASE WHEN forma_pago = 'Transferencia' THEN costo END), 0) AS transferencia
            FROM ingresos_extras
            WHERE {$whereFecha}
        ");
        $stmtExtras->execute($parametrosFecha);
        $extras = $stmtExtras->fetch();

        $stmtEgresos = $db->prepare("SELECT COALESCE(SUM(monto), 0) FROM egresos WHERE {$whereFecha}");
        $stmtEgresos->execute($parametrosFecha);
        $egresos = (float)$stmtEgresos->fetchColumn();

        $extrasTotal = array_sum($extras);
        $ingresosTotales = array_sum($pagos) + $extrasTotal;
        $balance = $ingresosTotales - $egresos;

        echo json_encode([
            "ok"                  => true,

            // Ingresos "normales" (pagos)
            "efectivo"            => (float)$pagos['efectivo'],
            "tarjeta"             => (float)$pagos['tarjeta'],
            "transferencia"       => (float)$pagos['transferencia'],

            // Ingresos EXTRA por forma de pago
            "extra_efectivo"      => (float)$extras['efectivo'],
            "extra_tarjeta"       => (float)$extras['tarjeta'],
            "extra_transferencia" => (float)$extras['transferencia'],
            "extra_total"         => (float)$extrasTotal,

            // Totales globales
            "ingresos"            => (float)$ingresosTotales,
            "egresos"             => (float)$egresos,
            "balance"             => (float)$balance
        ]);
    }

    private function fechasResumen(array $filtro): ?array {
        if (count($filtro) === 1 && isset($filtro['mes'])) {
            $mes = $filtro['mes'];
            if (!is_string($mes) || !preg_match('/\A[1-9][0-9]{3}-(0[1-9]|1[0-2])\z/', $mes)) {
                return null;
            }
            $inicio = DateTimeImmutable::createFromFormat('!Y-m', $mes);
            return [$inicio->format('Y-m-01'), $inicio->format('Y-m-t')];
        }

        if (count($filtro) === 1 && isset($filtro['fecha'])) {
            $desde = $hasta = $filtro['fecha'];
        } elseif (count($filtro) === 2 && isset($filtro['desde'], $filtro['hasta'])) {
            $desde = $filtro['desde'];
            $hasta = $filtro['hasta'];
        } else {
            return null;
        }

        foreach ([$desde, $hasta] as $fecha) {
            if (!is_string($fecha) || !preg_match('/\A[1-9][0-9]{3}-[0-9]{2}-[0-9]{2}\z/', $fecha)) {
                return null;
            }
            $calendario = DateTimeImmutable::createFromFormat('!Y-m-d', $fecha);
            if (!$calendario || $calendario->format('Y-m-d') !== $fecha) {
                return null;
            }
        }

        return $desde <= $hasta ? [$desde, $hasta] : null;
    }

    /**
     * Lista de ingresos extras
     * Ruta: index.php?route=finanzas/extrasList
     */
    public function extrasList() {
        if (!isset($_SESSION["user"])) {
            echo json_encode(["ok" => false, "msg" => "No autorizado"]);
            exit;
        }

        $lista = IngresoExtra::all();
        echo json_encode([
            "ok"   => true,
            "data" => $lista
        ]);
    }

    /**
     * Guardar un ingreso extra
     * Ruta: index.php?route=finanzas/extrasStore
     */
    public function extrasStore() {
        if (!isset($_SESSION["user"])) {
            echo json_encode(["ok" => false, "msg" => "No autorizado"]);
            exit;
        }

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            echo json_encode(["ok" => false, "msg" => "Método no permitido"]);
            exit;
        }

        $evento     = trim($_POST["evento"]     ?? "");
        $fecha      = trim($_POST["fecha"]      ?? "");
        $costo      = trim($_POST["costo"]      ?? "");
        $formaPago  = trim($_POST["forma_pago"] ?? "");

        if ($evento === "" || $fecha === "" || $costo === "" || $formaPago === "") {
            echo json_encode(["ok" => false, "msg" => "Datos incompletos"]);
            exit;
        }

        $ok = IngresoExtra::create([
            "evento"     => $evento,
            "fecha"      => $fecha,
            "costo"      => $costo,
            "forma_pago" => $formaPago
        ]);

        echo json_encode(["ok" => (bool)$ok]);
    }

    /**
     * Editar un ingreso extra, solo Administrador (ajuste 19)
     * Ruta: index.php?route=finanzas/extrasUpdate
     */
    public function extrasUpdate() {
        $this->soloAdministrador(); // ajustes 14 y 15

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            $this->json(["ok" => false, "msg" => "Método no permitido"]);
        }

        $id        = (int)($_POST["id"] ?? 0);
        $evento    = trim($_POST["evento"]     ?? "");
        $fecha     = trim($_POST["fecha"]      ?? "");
        $costo     = trim($_POST["costo"]      ?? "");
        $formaPago = trim($_POST["forma_pago"] ?? "");

        $fechaValida = DateTime::createFromFormat("Y-m-d", $fecha);
        if ($id <= 0 || $evento === "" || !$fechaValida || $fechaValida->format("Y-m-d") !== $fecha
            || !is_numeric($costo) || (float)$costo < 0
            || !in_array($formaPago, ["Efectivo", "Tarjeta", "Transferencia"], true)) {
            $this->json(["ok" => false, "msg" => "Revisa los datos del ingreso extra"]);
        }

        if (!IngresoExtra::find($id)) {
            $this->json(["ok" => false, "msg" => "El ingreso extra ya no existe"]);
        }

        $ok = IngresoExtra::update([
            "id"         => $id,
            "evento"     => $evento,
            "fecha"      => $fecha,
            "costo"      => $costo,
            "forma_pago" => $formaPago
        ]);

        $this->json(["ok" => (bool)$ok, "ingreso" => $ok ? IngresoExtra::find($id) : null]);
    }

    /**
     * Eliminar un ingreso extra
     * Ruta: index.php?route=finanzas/extrasDelete
     */
    public function extrasDelete() {
        $this->soloAdministrador(); // ajustes 14 y 15
        if (!isset($_SESSION["user"])) {
            echo json_encode(["ok" => false, "msg" => "No autorizado"]);
            exit;
        }

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            echo json_encode(["ok" => false, "msg" => "Método no permitido"]);
            exit;
        }

        $id = $_POST["id"] ?? null;
        if (!$id) {
            echo json_encode(["ok" => false, "msg" => "ID requerido"]);
            exit;
        }

        $ok = IngresoExtra::delete($id);

        echo json_encode(["ok" => (bool)$ok]);
    }

    /**
     * Ingresos (pagos + ingresos extras) por día del mes en curso.
     * Ruta: index.php?route=finanzas/ingresosDiarios
     */
    public function ingresosDiarios() {
        if (!isset($_SESSION["user"])) {
            echo json_encode(["ok" => false, "msg" => "No autorizado"]);
            exit;
        }

        $db = DB::pdo();

        // Pagos por día del mes actual
        $stmtPagos = $db->query("
            SELECT DATE(fecha_pago) AS fecha, IFNULL(SUM(monto), 0) AS total
            FROM pagos
            WHERE YEAR(fecha_pago) = YEAR(CURDATE())
              AND MONTH(fecha_pago) = MONTH(CURDATE())
            GROUP BY DATE(fecha_pago)
        ");
        $map = [];
        while ($row = $stmtPagos->fetch(PDO::FETCH_ASSOC)) {
            $map[$row['fecha']] = (float)$row['total'];
        }

        // Ingresos extras por día del mes actual
        $stmtExtras = $db->query("
            SELECT fecha, IFNULL(SUM(costo), 0) AS total
            FROM ingresos_extras
            WHERE YEAR(fecha) = YEAR(CURDATE())
              AND MONTH(fecha) = MONTH(CURDATE())
            GROUP BY fecha
        ");
        while ($row = $stmtExtras->fetch(PDO::FETCH_ASSOC)) {
            $f     = $row['fecha'];
            $total = (float)$row['total'];
            if (isset($map[$f])) {
                $map[$f] += $total;
            } else {
                $map[$f] = $total;
            }
        }

        // Construir arreglo de todos los días del mes actual
        $year        = (int)date("Y");
        $month       = (int)date("m");
        $daysInMonth = (int)date("t");

        $dias = [];
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $fecha = sprintf("%04d-%02d-%02d", $year, $month, $d);
            $dias[] = [
                "fecha" => $fecha,
                "total" => isset($map[$fecha]) ? (float)$map[$fecha] : 0.0
            ];
        }

        echo json_encode([
            "ok"    => true,
            "year"  => $year,
            "month" => $month,
            "dias"  => $dias
        ]);
    }

}
