<?php
function validateFields(array $fields, array $values): array
{
    $errors = [];
    foreach ($fields as $key => $field) {
        $value = $values[$key];
        if ($value === '' && $key !== 'comment') {
            $errors[$key] = 'Please fill in this field.';
        } elseif (strlen($value) > ($field['type'] === 'textarea' ? 8000 : 1000)) {
            $errors[$key] = 'Please shorten the text in this field.';
        } elseif ($key === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $errors[$key] = 'Please enter a valid email address.';
        } elseif ($key === 'phone') {
            $digits = preg_replace('/[\s()\-]/', '', $value);
            if (!preg_match('/^\+?[0-9]{10,15}$/D', $digits)) {
                $errors[$key] = 'Enter a phone number with 10–15 digits, such as +380 67 123 45 67.';
            }
        }
    }
    return $errors;
}
