<?php
declare(strict_types=1);

namespace Talentia;

final class Validator
{
    public array $errors = [];
    public array $data   = [];

    public function __construct(private array $input) {}

    public function required(string $key, string $label): self
    {
        $v = trim((string)($this->input[$key] ?? ''));
        if ($v === '') $this->errors[$key] = "$label is required.";
        $this->data[$key] = $v;
        return $this;
    }

    public function email(string $key, string $label): self
    {
        $v = trim((string)($this->input[$key] ?? ''));
        if ($v !== '' && !filter_var($v, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$key] = "$label must be a valid email.";
        }
        $this->data[$key] = strtolower($v);
        return $this;
    }

    public function min(string $key, int $n, string $label): self
    {
        $v = (string)($this->data[$key] ?? $this->input[$key] ?? '');
        if (mb_strlen($v) < $n) $this->errors[$key] = "$label must be at least $n characters.";
        return $this;
    }

    public function max(string $key, int $n, string $label): self
    {
        $v = (string)($this->data[$key] ?? $this->input[$key] ?? '');
        if (mb_strlen($v) > $n) $this->errors[$key] = "$label must be at most $n characters.";
        return $this;
    }

    public function in(string $key, array $allowed, string $label): self
    {
        $v = (string)($this->input[$key] ?? '');
        if (!in_array($v, $allowed, true)) $this->errors[$key] = "$label is invalid.";
        $this->data[$key] = $v;
        return $this;
    }

    public function ok(): bool { return empty($this->errors); }

    public function stash(): void
    {
        $_SESSION['__old']    = $this->input;
        $_SESSION['__errors'] = $this->errors;
    }

    public static function errors(): array
    {
        $e = $_SESSION['__errors'] ?? [];
        unset($_SESSION['__errors'], $_SESSION['__old']);
        return $e;
    }
}
