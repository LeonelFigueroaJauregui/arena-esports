<?php
/** Pie común: modal de confirmación, notificaciones (toasts) y scripts. */
declare(strict_types=1);
$icons = ['success' => 'bi-check-circle-fill', 'danger' => 'bi-x-octagon-fill', 'warning' => 'bi-exclamation-triangle-fill', 'info' => 'bi-info-circle-fill'];
$titles = ['success' => 'toast.exito', 'danger' => 'toast.error', 'warning' => 'toast.advertencia', 'info' => 'toast.info'];
?>
</main>

<footer class="arena-footer py-3 mt-auto">
    <div class="container d-flex flex-column flex-md-row justify-content-between gap-2 small">
        <span><i class="bi bi-trophy me-1"></i>ArenaGG · <?= e(t('footer.texto')) ?></span>
        <span><i class="bi bi-shield-lock me-1"></i><?= e(t('footer.seguridad')) ?></span>
    </div>
</footer>

<!-- Modal de confirmación de borrado (compartido por todas las páginas) -->
<div class="modal fade" id="confirmDelete" tabindex="-1" aria-labelledby="confirmDeleteTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="post" id="confirmDeleteForm" action="">
            <?= csrf_field() ?>
            <div id="confirmDeleteFields"></div>
            <div class="modal-header">
                <h5 class="modal-title" id="confirmDeleteTitle"><i class="bi bi-exclamation-triangle-fill text-danger me-2"></i><?= e(t('modal.titulo')) ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= e(t('btn.cerrar')) ?>"></button>
            </div>
            <div class="modal-body">
                <p class="mb-1"><?= e(t('modal.pregunta')) ?></p>
                <p class="fw-semibold mb-2" id="confirmDeleteName"></p>
                <p class="text-body-secondary small mb-0" id="confirmDeleteWarn"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-x-lg me-1"></i><?= e(t('btn.cancelar')) ?></button>
                <button type="submit" class="btn btn-danger"><i class="bi bi-trash3 me-1"></i><?= e(t('btn.eliminar')) ?></button>
            </div>
        </form>
    </div>
</div>

<!-- Notificaciones -->
<div class="toast-container position-fixed end-0 p-3 arena-toasts">
    <?php foreach (flash_pull() as $f): $type = isset($icons[$f['type']]) ? $f['type'] : 'info'; ?>
        <div class="toast align-items-center border-0 text-bg-<?= e($type) ?>" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="5000">
            <div class="d-flex">
                <div class="toast-body">
                    <strong class="d-block"><i class="bi <?= e($icons[$type]) ?> me-1"></i><?= e(t($titles[$type])) ?></strong>
                    <?= e(t($f['key'], ...$f['params'])) ?>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="<?= e(t('btn.cerrar')) ?>"></button>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
