<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

$repository = new EmployeeRepository(Database::connection());

$search = trim((string) ($_GET['q'] ?? ''));
if (mb_strlen($search) > 100) {
    $search = mb_substr($search, 0, 100);
}

$employees = $repository->all($search);
$statistics = $repository->statistics();

$pageTitle = 'Employees';
require BASE_PATH . '/views/partials/header.php';
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Employee records</h1>
        <p class="text-body-secondary mb-0">Create, review, update and remove employee information.</p>
    </div>
    <a href="create.php" class="btn btn-primary btn-lg px-4">
        <i class="bi bi-person-plus-fill me-1"></i>Add employee
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stat-card h-100 border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <span class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-people"></i></span>
                <div>
                    <div class="text-body-secondary small text-uppercase fw-semibold">Employees</div>
                    <div class="h3 mb-0 fw-bold"><?= number_format($statistics['total']) ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card h-100 border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <span class="stat-icon bg-success-subtle text-success"><i class="bi bi-graph-up-arrow"></i></span>
                <div>
                    <div class="text-body-secondary small text-uppercase fw-semibold">Average salary</div>
                    <div class="h3 mb-0 fw-bold"><?= number_format($statistics['average'], 0) ?> <small class="fs-6 fw-normal">XCD</small></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card h-100 border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <span class="stat-icon bg-warning-subtle text-warning-emphasis"><i class="bi bi-wallet2"></i></span>
                <div>
                    <div class="text-body-secondary small text-uppercase fw-semibold">Total payroll</div>
                    <div class="h3 mb-0 fw-bold"><?= number_format($statistics['payroll']) ?> <small class="fs-6 fw-normal">XCD</small></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <h2 class="h5 mb-0 fw-semibold">
                <?= $search !== '' ? 'Search results' : 'All employees' ?>
                <span class="badge text-bg-secondary ms-1"><?= count($employees) ?></span>
            </h2>
            <form action="index.php" method="get" class="d-flex gap-2" role="search">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="search" name="q" class="form-control" value="<?= e($search) ?>"
                           placeholder="Search name or address" aria-label="Search employees">
                </div>
                <button type="submit" class="btn btn-outline-primary">Search</button>
                <?php if ($search !== ''): ?>
                    <a href="index.php" class="btn btn-outline-secondary" title="Clear search">
                        <i class="bi bi-x-lg"></i>
                    </a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <?php if ($employees === []): ?>
        <div class="card-body text-center py-5">
            <div class="empty-state-icon mx-auto mb-3"><i class="bi bi-person-x"></i></div>
            <h2 class="h5"><?= $search !== '' ? 'No matching employees' : 'No employee records yet' ?></h2>
            <p class="text-body-secondary mb-3">
                <?= $search !== '' ? 'Try a different name or address.' : 'Add your first employee to get started.' ?>
            </p>
            <?php if ($search !== ''): ?>
                <a href="index.php" class="btn btn-outline-secondary">Clear search</a>
            <?php else: ?>
                <a href="create.php" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add employee</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th scope="col" class="ps-4">Employee</th>
                    <th scope="col">Address</th>
                    <th scope="col" class="text-end">Salary (XCD)</th>
                    <th scope="col" class="text-end pe-4">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($employees as $employee): ?>
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                <span class="avatar"><?= e(initials($employee['name'])) ?></span>
                                <div>
                                    <div class="fw-semibold"><?= e($employee['name']) ?></div>
                                    <div class="text-body-secondary small">Record #<?= (int) $employee['id'] ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="text-body-secondary"><?= e($employee['address']) ?></td>
                        <td class="text-end fw-semibold"><?= number_format((int) $employee['salary']) ?></td>
                        <td class="text-end pe-4">
                            <div class="btn-group btn-group-sm" role="group" aria-label="Actions for <?= e($employee['name']) ?>">
                                <a href="show.php?id=<?= (int) $employee['id'] ?>" class="btn btn-outline-secondary"
                                   title="View record" aria-label="View <?= e($employee['name']) ?>">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="edit.php?id=<?= (int) $employee['id'] ?>" class="btn btn-outline-primary"
                                   title="Edit record" aria-label="Edit <?= e($employee['name']) ?>">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="delete.php?id=<?= (int) $employee['id'] ?>" class="btn btn-outline-danger"
                                   title="Delete record" aria-label="Delete <?= e($employee['name']) ?>">
                                    <i class="bi bi-trash3"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require BASE_PATH . '/views/partials/footer.php'; ?>
