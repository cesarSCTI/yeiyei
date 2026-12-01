    <?php if (isset($_SESSION['user'])): ?>
    <div class="modal fade yams-modal-registro" id="modalWhatsApp" tabindex="-1" aria-labelledby="modalWhatsAppTitulo" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" id="formMensajeWhatsApp">
                <div class="modal-header">
                    <h2 class="modal-title" id="modalWhatsAppTitulo">Mensaje de WhatsApp</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <label for="mensajeWhatsApp" class="form-label">Mensaje</label>
                    <textarea id="mensajeWhatsApp" class="form-control" rows="4" required></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary">Enviar</button>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <!-- Bootstrap Bundle -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

    <!-- JS base (helpers) -->
    <script src="<?= $yamsAsset('public/js/app.core.js') ?>"></script>

    <!-- JS del sistema (separado en 2 partes para poder modificar módulos sin afectar otros) -->
    <script src="<?= $yamsAsset('public/js/modules/app.part1.js') ?>"></script>
    <script src="<?= $yamsAsset('public/js/modules/app.part2.js') ?>"></script>

    <!-- Loader (se deja por compatibilidad de ruta) -->
    <script src="<?= $yamsAsset('public/js/app.js') ?>"></script>
</body>
</html>
