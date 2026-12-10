<?php
/**
 * QuickPOS contact-form validation.
 *
 * Pure functions with no output and no superglobals, so they can be
 * unit-tested without a browser (see tests/ContactValidationTest.php).
 */

declare(strict_types=1);

const CONTACT_NAME_MAX    = 100;
const CONTACT_MESSAGE_MIN = 10;
const CONTACT_MESSAGE_MAX = 2000;

/**
 * Trim and normalise raw form input.
 *
 * @param array<string, mixed> $input Raw input (e.g. $_POST)
 * @return array{name: string, email: string, message: string}
 */
function normalize_contact_input(array $input): array
{
    $get = static function (string $key) use ($input): string {
        $value = $input[$key] ?? '';
        return is_string($value) ? trim($value) : '';
    };

    return [
        'name'    => $get('name'),
        'email'   => $get('email'),
        'message' => $get('message'),
    ];
}

/**
 * Validate contact-form data.
 *
 * @param array<string, mixed> $input Raw input (e.g. $_POST)
 * @return array<string, string> Field => error message. Empty array means valid.
 */
function validate_contact(array $input): array
{
    $data   = normalize_contact_input($input);
    $errors = [];

    // Name
    if ($data['name'] === '') {
        $errors['name'] = 'Please enter your name.';
    } elseif (mb_strlen($data['name']) > CONTACT_NAME_MAX) {
        $errors['name'] = 'Name must be ' . CONTACT_NAME_MAX . ' characters or fewer.';
    }

    // Email
    if ($data['email'] === '') {
        $errors['email'] = 'Please enter your email address.';
    } elseif (filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Please enter a valid email address (e.g. name@example.com).';
    }

    // Message
    if ($data['message'] === '') {
        $errors['message'] = 'Please enter a message.';
    } elseif (mb_strlen($data['message']) < CONTACT_MESSAGE_MIN) {
        $errors['message'] = 'Message must be at least ' . CONTACT_MESSAGE_MIN . ' characters.';
    } elseif (mb_strlen($data['message']) > CONTACT_MESSAGE_MAX) {
        $errors['message'] = 'Message must be ' . CONTACT_MESSAGE_MAX . ' characters or fewer.';
    }

    return $errors;
}

/**
 * Escape a value for safe HTML output.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
