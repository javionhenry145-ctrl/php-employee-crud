<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

http_response_code(404);

$pageTitle = 'Page not found';
require BASE_PATH . '/views/partials/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body p-5">
                <div class="display-1 fw-bold text-primary-emphasis mb-2">404</div>
                <h1 class="h3 fw-bold mb-2">Page not found</h1>
                <p class="text-body-secondary mb-4">
                    The page or record you requested could not be found. It may have been removed or the link may be incorrect.
                </p>
                <a href="index.php" class="btn btn-primary">
                    <i class="bi bi-arrow-left me-1"></i>Back to employees
                </a>
            </div>
        </div>
    </div>
</div>

<?php require BASE_PATH . '/views/partials/footer.php'; ?>
