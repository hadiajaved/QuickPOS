<?php
/**
 * Automated tests for the QuickPOS contact-form validation.
 *
 * Plain PHP: no PHPUnit or Composer needed.
 * Run locally:   php tests/ContactValidationTest.php
 * Exit code 0 = all passed, 1 = at least one failure (this fails the CI job).
 */

declare(strict_types=1);

require __DIR__ . '/../includes/validation.php';

$passed   = 0;
$failures = [];

function check(string $name, bool $condition, string $detail = ''): void
{
    global $passed, $failures;
    if ($condition) {
        $passed++;
        echo "  PASS  {$name}\n";
    } else {
        $failures[] = $name;
        echo "  FAIL  {$name}" . ($detail !== '' ? " ({$detail})" : '') . "\n";
    }
}

$valid = [
    'name'    => 'Ayesha Khan',
    'email'   => 'ayesha@example.com',
    'message' => 'I would like a demo of the Pro plan for my bakery.',
];

echo "QuickPOS contact validation tests\n\n";

// 1. Empty name is rejected
$errors = validate_contact(array_merge($valid, ['name' => '']));
check('empty name is rejected', isset($errors['name']), json_encode($errors));
check('empty name only flags the name field', array_keys($errors) === ['name'], json_encode($errors));

// 2. Whitespace-only name is treated as empty
$errors = validate_contact(array_merge($valid, ['name' => "   \t "]));
check('whitespace-only name is rejected', isset($errors['name']), json_encode($errors));

// 3. Invalid email is rejected
foreach (['not-an-email', 'ayesha@', '@example.com', 'ayesha example.com'] as $bad) {
    $errors = validate_contact(array_merge($valid, ['email' => $bad]));
    check("invalid email \"{$bad}\" is rejected", isset($errors['email']), json_encode($errors));
}

// 4. Empty email is rejected with a "required" message
$errors = validate_contact(array_merge($valid, ['email' => '']));
check('empty email is rejected', isset($errors['email']) && str_contains($errors['email'], 'enter your email'), json_encode($errors));

// 5. Empty message is rejected
$errors = validate_contact(array_merge($valid, ['message' => '']));
check('empty message is rejected', isset($errors['message']), json_encode($errors));

// 6. Too-short message is rejected
$errors = validate_contact(array_merge($valid, ['message' => 'Hi']));
check('message shorter than minimum is rejected', isset($errors['message']), json_encode($errors));

// 7. Over-long name is rejected
$errors = validate_contact(array_merge($valid, ['name' => str_repeat('a', CONTACT_NAME_MAX + 1)]));
check('name over maximum length is rejected', isset($errors['name']), json_encode($errors));

// 8. Valid input is accepted
$errors = validate_contact($valid);
check('valid input is accepted (no errors)', $errors === [], json_encode($errors));

// 9. All fields empty reports all three errors
$errors = validate_contact([]);
check('missing fields report name, email and message errors', array_keys($errors) === ['name', 'email', 'message'], json_encode($errors));

// 10. Non-string input (e.g. name[]=x) does not crash and is rejected
$errors = validate_contact(['name' => ['x'], 'email' => $valid['email'], 'message' => $valid['message']]);
check('array injected as name is rejected safely', isset($errors['name']), json_encode($errors));

// 11. Output escaping prevents HTML injection
check('e() escapes HTML', e('<script>"x"</script>') === '&lt;script&gt;&quot;x&quot;&lt;/script&gt;');

$total = $passed + count($failures);
echo "\n{$passed}/{$total} tests passed.\n";

if ($failures !== []) {
    fwrite(STDERR, count($failures) . " test(s) failed.\n");
    exit(1);
}
exit(0);
