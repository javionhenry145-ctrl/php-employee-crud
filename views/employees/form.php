<?php
/**
 * Shared employee form.
 *
 * Expected variables:
 * - $form        array   Current form values.
 * - $errors      array   Validation errors keyed by field.
 * - $action      string  Form action URL.
 * - $submitLabel string  Submit button label.
 * - $cancelUrl   string  Cancel link.
 * - $employeeId  int|null
 */
$employeeId = $employeeId ?? null;
?>
<form action="<?= e($action) ?>" method="post" class="needs-validation" novalidate>
    <?= csrf_field() ?>
    <?php if ($employeeId !== null): ?>
        <input type="hidden" name="id" value="<?= (int) $employeeId ?>">
    <?php endif; ?>

    <div class="mb-4">
        <label for="name" class="form-label fw-semibold">Full name <span class="text-danger">*</span></label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <input type="text"
                   class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                   id="name"
                   name="name"
                   value="<?= e($form['name'] ?? '') ?>"
                   maxlength="100"
                   placeholder="e.g. Alicia Joseph"
                   required
                   autofocus>
            <?php if (isset($errors['name'])): ?>
                <div class="invalid-feedback"><?= e($errors['name']) ?></div>
            <?php endif; ?>
        </div>
    </div>

    <div class="mb-4">
        <label for="address" class="form-label fw-semibold">Address <span class="text-danger">*</span></label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
            <textarea class="form-control <?= isset($errors['address']) ? 'is-invalid' : '' ?>"
                      id="address"
                      name="address"
                      rows="3"
                      maxlength="255"
                      placeholder="Street, parish, country"
                      required><?= e($form['address'] ?? '') ?></textarea>
            <?php if (isset($errors['address'])): ?>
                <div class="invalid-feedback"><?= e($errors['address']) ?></div>
            <?php endif; ?>
        </div>
    </div>

    <div class="mb-4">
        <label for="salary" class="form-label fw-semibold">Annual salary (XCD) <span class="text-danger">*</span></label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-cash-stack"></i></span>
            <input type="number"
                   class="form-control <?= isset($errors['salary']) ? 'is-invalid' : '' ?>"
                   id="salary"
                   name="salary"
                   value="<?= e($form['salary'] ?? '') ?>"
                   min="1"
                   max="100000000"
                   step="1"
                   placeholder="e.g. 48000"
                   required>
            <?php if (isset($errors['salary'])): ?>
                <div class="invalid-feedback"><?= e($errors['salary']) ?></div>
            <?php endif; ?>
        </div>
        <div class="form-text">Enter a whole number without commas or decimal places.</div>
    </div>

    <div class="d-flex flex-wrap gap-2 pt-2">
        <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-check2-circle me-1"></i><?= e($submitLabel) ?>
        </button>
        <a href="<?= e($cancelUrl) ?>" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>
