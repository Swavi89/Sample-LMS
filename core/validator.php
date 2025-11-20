<?php
class Validator
{
    private array $errors = [];

    public function required(string $field, $value): void
    {
        $label = $label ?? ucfirst($field);
        if (trim((string)$value) === '') {
            $this->errors[$field][] = "$label is required.";
        }
    }

    public function integer(string $field, $value): void
    {
        $label = $label ?? ucfirst($field);
        if (!filter_var($value, FILTER_VALIDATE_INT)) {
            $this->errors[$field][] = "$label must be an integer.";
        }
    }

    public function min(string $field, $value, int $min): void
    {
        $label = $label ?? ucfirst($field);
        if ((int)$value < $min) {
            $this->errors[$field][] = "$label must be at least $min.";
        }
    }

    public function max(string $field, $value, int $max): void
    {
        $label = $label ?? ucfirst($field);
        if ((int)$value > $max) {
            $this->errors[$field][] = "$label must not be greater than $max.";
        }
    }

    public function hasErrors(): bool
    {
        return !empty($this->errors);
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}
