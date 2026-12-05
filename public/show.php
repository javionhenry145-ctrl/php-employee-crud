<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

$repository = new EmployeeRepository(Database::connection());

$id = request_id();

if ($id === null) {
    redirect('error.php');
}

$employee = $repository->find($id);

if ($employee === null) {
    http_response_code(404);
    $pageTitle = 'Record not found';
    require BASE_PATH . '/views/partials/header.php';
    ?>
    <div class="card border-0 shadow-sm">
        <div class="card-body text-center py-5">
            <div class="empty-state-icon mx-auto mb-3"><i class="bi bi-search"></i></div>
            <h1 class="h4">Employee record not found</h1>
            <p class="text-body-secondary">The record you requested does not exist or has already been deleted.</p>
            <a href="index.php" class="btn btn-primary">Back to employees</a>
        </div>
    </div>
    <?php
    require BASE_PATH . '/views/partials/footer.php';
    exit;
}

$pageTitle = $employee['name'];
require BASE_PATH . '/views/partials/header.php';
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Employees</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= e($employee['name']) ?></li>
    </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="profile-banner"></div>
            <div class="card-body p-4 p-lg-5">
                <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3 mb-4">
                    <span class="avatar avatar-lg"><?= e(initials($employee['name'])) ?></span>
                    <div class="flex-grow-1">
                        <h1 class="h3 fw-bold mb-1"><?= e($employee['name']) ?></h1>
                        <p class="text-body-secondary mb-0">Employee record #<?= (int) $employee['id'] ?></p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="edit.php?id=<?= (int) $employee['id'] ?>" class="btn btn-primary">
                            <i class="bi bi-pencil me-1"></i>Edit
                        </a>
                        <a href="delete.php?id=<?= (int) $employee['id'] ?>" class="btn btn-outline-danger">
                            <i class="bi bi-trash3 me-1"></i>Delete
                        </a>
                    </div>
                </div>

                <hr class="my-4">

                <dl class="row mb-0">
                    <dt class="col-sm-4 text-body-secondary fw-semibold">Full name</dt>
                    <dd class="col-sm-8"><?= e($employee['name']) ?></dd>

                    <dt class="col-sm-4 text-body-secondary fw-semibold">Address</dt>
                    <dd class="col-sm-8"><?= nl2br(e($employee['address'])) ?></dd>

                    <dt class="col-sm-4 text-body-secondary fw-semibold">Annual salary</dt>
                    <dd class="col-sm-8 fw-semibold"><?= number_format((int) $employee['salary']) ?> XCD</dd>
                </dl>

                <div class="mt-4 pt-3 border-top">
                    <a href="index.php" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Back to employees
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require BASE_PATH . '/views/partials/footer.php'; ?>
