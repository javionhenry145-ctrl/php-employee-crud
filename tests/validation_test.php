<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/helpers.php';

$failures = 0;
$assertions = 0;

function check(string $label, bool $condition): void
{
    global $failures, $assertions;

    $assertions++;

    if ($condition) {
        echo "  PASS  {$label}\n";
        return;
    }

    $failures++;
    echo "  FAIL  {$label}\n";
}

echo "Validation tests\n";
echo "----------------\n";

[$data, $errors] = validate_employee([
    'name' => 'Alicia Joseph',
    'address' => "St. George's, Grenada",
    'salary' => '54000',
]);

check('valid input has no errors', $errors === []);
check('name is trimmed and preserved', $data['name'] === 'Alicia Joseph');
check('salary is cast to an integer', $data['salary'] === 54000);

[, $errors] = validate_employee(['name' => '', 'address' => '', 'salary' => '']);
check('empty name is rejected', isset($errors['name']));
check('empty address is rejected', isset($errors['address']));
check('empty salary is rejected', isset($errors['salary']));

[, $errors] = validate_employee([
    'name' => 'A1',
    'address' => 'Somewhere',
    'salary' => '-5',
]);
check('digits in a name are rejected', isset($errors['name']));
check('a negative salary is rejected', isset($errors['salary']));

[, $errors] = validate_employee([
    'name' => 'O\'Brien-Smith',
    'address' => 'Grand Anse, Grenada',
    'salary' => '48000',
]);
check('apostrophes and hyphens are accepted in names', $errors === []);

check('initials are generated from two names', initials('Alicia Joseph') === 'AJ');
check('single names produce one initial', initials('Renee') === 'R');

echo "----------------\n";
echo "{$assertions} assertions, {$failures} failures\n";

exit($failures === 0 ? 0 : 1);
