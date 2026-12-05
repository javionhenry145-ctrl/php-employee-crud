<?php

declare(strict_types=1);

/**
 * Load key/value pairs from a .env file into the process environment.
 * Existing environment variables (for example, from a hosting platform)
 * always take precedence over values from the file.
 */
function load_env(string $path): void
{
    if (!is_file($path) || !is_readable($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        $line = trim($line);

        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        if (str_starts_with($line, 'export ')) {
            $line = substr($line, 7);
        }

        if (!str_contains($line, '=')) {
            continue;
        }

        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);

        if ($key === '') {
            continue;
        }

        if (
            strlen($value) >= 2
            && (($value[0] === '"' && str_ends_with($value, '"'))
                || ($value[0] === "'" && str_ends_with($value, "'")))
        ) {
            $value = substr($value, 1, -1);
        }

        if (getenv($key) === false) {
            putenv($key . '=' . $value);
            $_ENV[$key] = $value;
        }
    }
}

/**
 * Read an environment variable and normalise common boolean/null values.
 */
function env(string $key, mixed $default = null): mixed
{
    $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);

    if ($value === false || $value === null || $value === '') {
        return $default;
    }

    return match (strtolower((string) $value)) {
        'true', '(true)', '1', 'yes', 'on' => true,
        'false', '(false)', '0', 'no', 'off' => false,
        'null', '(null)' => null,
        default => $value,
    };
}

/**
 * Escape a value for safe output in HTML.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Redirect to a path within the application and stop execution.
 */
function redirect(string $path): never
{
    header('Location: ' . $path, true, 302);
    exit;
}

/**
 * Get (or create) the CSRF token for the current session.
 */
function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf'];
}

/**
 * Render a hidden CSRF input for a form.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

/**
 * Validate the CSRF token submitted with a POST request.
 */
function verify_csrf(): void
{
    $submitted = $_POST['_csrf'] ?? '';
    $expected = $_SESSION['_csrf'] ?? '';

    if (!is_string($submitted) || $expected === '' || !hash_equals($expected, $submitted)) {
        http_response_code(419);
        exit('Your session has expired. Please go back, refresh the page and try again.');
    }
}

/**
 * Queue a flash message for the next request.
 */
function flash(string $type, string $message): void
{
    $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
}

/**
 * Retrieve and clear queued flash messages.
 *
 * @return array<int, array{type: string, message: string}>
 */
function flashes(): array
{
    $messages = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);

    return $messages;
}

/**
 * Determine whether the current request is a POST request.
 */
function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

/**
 * Turn a full name into initials for the avatar placeholder.
 */
function initials(string $name): string
{
    $parts = preg_split('/\s+/', trim($name)) ?: [];
    $initials = '';

    foreach (array_slice($parts, 0, 2) as $part) {
        if ($part !== '') {
            $initials .= mb_strtoupper(mb_substr($part, 0, 1));
        }
    }

    return $initials !== '' ? $initials : '?';
}

/**
 * Validate and normalise employee input.
 *
 * @return array{0: array{name: string, address: string, salary: int}, 1: array<string, string>}
 */
function validate_employee(array $input): array
{
    $name = trim((string) ($input['name'] ?? ''));
    $address = trim((string) ($input['address'] ?? ''));
    $salaryRaw = trim((string) ($input['salary'] ?? ''));

    $errors = [];

    if ($name === '') {
        $errors['name'] = 'Please enter the employee name.';
    } elseif (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
        $errors['name'] = 'The name must be between 2 and 100 characters.';
    } elseif (!preg_match("/^[\p{L}\s.'-]+$/u", $name)) {
        $errors['name'] = 'The name may only contain letters, spaces, apostrophes, periods and hyphens.';
    }

    if ($address === '') {
        $errors['address'] = 'Please enter the employee address.';
    } elseif (mb_strlen($address) < 5 || mb_strlen($address) > 255) {
        $errors['address'] = 'The address must be between 5 and 255 characters.';
    }

    if ($salaryRaw === '') {
        $errors['salary'] = 'Please enter the salary amount.';
    } elseif (!preg_match('/^\d+$/', $salaryRaw)) {
        $errors['salary'] = 'The salary must be a positive whole number.';
    } elseif ((int) $salaryRaw < 1 || (int) $salaryRaw > 100000000) {
        $errors['salary'] = 'The salary must be between 1 and 100,000,000.';
    }

    return [
        [
            'name' => $name,
            'address' => $address,
            'salary' => (int) $salaryRaw,
        ],
        $errors,
    ];
}

/**
 * Retrieve a positive integer id from the query string or form body.
 */
function request_id(): ?int
{
    $raw = $_POST['id'] ?? $_GET['id'] ?? null;

    if ($raw === null || $raw === '') {
        return null;
    }

    $id = filter_var($raw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    return $id === false ? null : (int) $id;
}
