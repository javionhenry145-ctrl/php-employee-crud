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

$form = $employee;
$errors = [];

if (is_post()) {
    verify_csrf();

    [$data, $errors] = validate_employee($_POST);
    $form = [
        'id' => $id,
        'name' => trim((string) ($_POST['name'] ?? '')),
        'address' => trim((string) ($_POST['address'] ?? '')),
        'salary' => trim((string) ($_POST['salary'] ?? '')),
    ];

    if ($errors === []) {
        $repository->update($id, $data);
        flash('success', 'Employee record #' . $id . ' was updated successfully.');
        redirect('index.php');
    }
}

$pageTitle = 'Edit employee';
require BASE_PATH . '/views/partials/header.php';
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Employees</a></li>
        <li class="breadcrumb-item"><a href="show.php?id=<?= $id ?>"><?= e($employee['name']) ?></a></li>
        <li class="breadcrumb-item active" aria-current="page">Edit</li>
    </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-lg-8 col-xl-7">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 p-lg-5">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <span class="page-icon bg-primary-subtle text-primary"><i class="bi bi-pencil-square"></i></span>
                    <div>
                        <h1 class="h3 fw-bold mb-1">Edit employee</h1>
                        <p class="text-body-secondary mb-0">Update the details for record #<?= $id ?>.</p>
                    </div>
                </div>

                <?php if ($errors !== []): ?>
                    <div class="alert alert-danger d-flex gap-2" role="alert">
                        <i class="bi bi-exclamation-triangle-fill mt-1"></i>
                        <div>Please correct the highlighted fields and submit the form again.</div>
                    </div>
                <?php endif; ?>

                <?php
                $action = 'edit.php?id=' . $id;
                $submitLabel = 'Save changes';
                $cancelUrl = 'show.php?id=' . $id;
                $employeeId = $id;
                require BASE_PATH . '/views/employees/form.php';
                ?>
            </div>
        </div>
    </div>
</div>

<?php require BASE_PATH . '/views/partials/footer.php'; ?>
