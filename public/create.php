<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

$repository = new EmployeeRepository(Database::connection());

$form = ['name' => '', 'address' => '', 'salary' => ''];
$errors = [];

if (is_post()) {
    verify_csrf();

    [$data, $errors] = validate_employee($_POST);
    $form = [
        'name' => trim((string) ($_POST['name'] ?? '')),
        'address' => trim((string) ($_POST['address'] ?? '')),
        'salary' => trim((string) ($_POST['salary'] ?? '')),
    ];

    if ($errors === []) {
        $id = $repository->create($data);
        flash('success', 'Employee record #' . $id . ' was created successfully.');
        redirect('index.php');
    }
}

$pageTitle = 'Add employee';
require BASE_PATH . '/views/partials/header.php';
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Employees</a></li>
        <li class="breadcrumb-item active" aria-current="page">Add employee</li>
    </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-lg-8 col-xl-7">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 p-lg-5">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <span class="page-icon bg-primary-subtle text-primary"><i class="bi bi-person-plus"></i></span>
                    <div>
                        <h1 class="h3 fw-bold mb-1">Add a new employee</h1>
                        <p class="text-body-secondary mb-0">Complete the form below to create a record.</p>
                    </div>
                </div>

                <?php if ($errors !== []): ?>
                    <div class="alert alert-danger d-flex gap-2" role="alert">
                        <i class="bi bi-exclamation-triangle-fill mt-1"></i>
                        <div>Please correct the highlighted fields and submit the form again.</div>
                    </div>
                <?php endif; ?>

                <?php
                $action = 'create.php';
                $submitLabel = 'Create employee';
                $cancelUrl = 'index.php';
                require BASE_PATH . '/views/employees/form.php';
                ?>
            </div>
        </div>
    </div>
</div>

<?php require BASE_PATH . '/views/partials/footer.php'; ?>
