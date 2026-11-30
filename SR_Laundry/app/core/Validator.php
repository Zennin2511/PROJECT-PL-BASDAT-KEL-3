<?php
/**
 * Helper Validasi Input Form
 */
class Validator
{
    public static function clean(string $value): string
    {
        return trim(strip_tags($value));
    }

    public static function required(array $fields, array $source): array
    {
        $errors = [];
        foreach ($fields as $key => $label) {
            if (!isset($source[$key]) || trim((string)$source[$key]) === '') {
                $errors[] = "{$label} wajib diisi.";
            }
        }
        return $errors;
    }
}
