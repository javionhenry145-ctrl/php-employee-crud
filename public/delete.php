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

if (is_post()) {
    verify_csrf();

    $repository->delete($id);
    flash('success', 'Employee record #' . $id . ' was deleted successfully.');
    redirect('index.php');
}

$pageTitle = 'Delete employee';
require BASE_PATH . '/views/partials/header.php';
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Employees</a></li>
        <li class="breadcrumb-item"><a href="show.php?id=<?= $id ?>"><?= e($employee['name']) ?></a></li>
        <li class="breadcrumb-item active" aria-current="page">Delete</li>
    </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm border-top border-danger border-4">
            <div class="card-body p-4 p-lg-5">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <span class="page-icon bg-danger-subtle text-danger"><i class="bi bi-trash3"></i></span>
                    <div>
                        <h1 class="h3 fw-bold mb-1">Delete employee</h1>
                        <p class="text-body-secondary mb-0">This action cannot be undone.</p>
                    </div>
                </div>

                <div class="alert alert-danger">
                    <p class="mb-2 fw-semibold">Are you sure you want to delete this record?</p>
                    <ul class="mb-0">
                        <li><strong>Name:</strong> <?= e($employee['name']) ?></li>
                        <li><strong>Address:</strong> <?= e($employee['address']) ?></li>
                        <li><strong>Salary:</strong> <?= number_format((int) $employee['salary']) ?> XCD</li>
                    </ul>
                </div>

                <form action="delete.php?id=<?= $id ?>" method="post" class="d-flex flex-wrap gap-2">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <button type="submit" class="btn btn-danger px-4">
                        <i class="bi bi-trash3 me-1"></i>Yes, delete record
                    </button>
                    <a href="show.php?id=<?= $id ?>" class="btn btn-outline-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require BASE_PATH . '/views/partials/footer.php'; ?>
