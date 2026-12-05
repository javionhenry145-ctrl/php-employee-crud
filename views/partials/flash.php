<?php foreach (flashes() as $flash): ?>
    <?php
    $allowedTypes = ['success', 'danger', 'warning', 'info'];
    $flashType = in_array($flash['type'], $allowedTypes, true) ? $flash['type'] : 'info';
    $flashIcon = match ($flashType) {
        'success' => 'check-circle-fill',
        'danger' => 'exclamation-triangle-fill',
        'warning' => 'exclamation-circle-fill',
        default => 'info-circle-fill',
    };
    ?>
    <div class="alert alert-<?= e($flashType) ?> alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-<?= e($flashIcon) ?> me-2"></i><?= e($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endforeach; ?>
