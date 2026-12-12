<?php
declare(strict_types=1);

/** Small server-side validation helper. */
class Validator
{
    private array $errors = [];

    public function __construct(private array $data) {}

    private function val(string $f): string
    {
        return trim((string) ($this->data[$f] ?? ''));
    }

    public function fail(string $field, string $message): static
    {
        $this->errors[$field] ??= $message;
        return $this;
    }

    public function required(string $f, string $label): static
    {
        if ($this->val($f) === '') {
            $this->fail($f, "$label is required.");
        }
        return $this;
    }

    public function length(string $f, string $label, int $min, int $max): static
    {
        $len = mb_strlen($this->val($f));
        if ($this->val($f) !== '' && ($len < $min || $len > $max)) {
            $this->fail($f, "$label must be between $min and $max characters.");
        }
        return $this;
    }

    public function email(string $f): static
    {
        if ($this->val($f) !== '' && !filter_var($this->val($f), FILTER_VALIDATE_EMAIL)) {
            $this->fail($f, 'Enter a valid email address.');
        }
        return $this;
    }

    public function username(string $f): static
    {
        if ($this->val($f) !== '' && !preg_match('/^[A-Za-z0-9_]{3,50}$/', $this->val($f))) {
            $this->fail($f, 'Username: 3-50 letters, numbers or underscore.');
        }
        return $this;
    }

    public function password(string $f): static
    {
        $v = (string) ($this->data[$f] ?? '');
        if ($v !== '' && (strlen($v) < 8 || !preg_match('/[A-Za-z]/', $v) || !preg_match('/\d/', $v))) {
            $this->fail($f, 'Password needs 8+ characters with letters and numbers.');
        }
        return $this;
    }

    public function matches(string $f, string $other, string $message): static
    {
        if (($this->data[$f] ?? '') !== ($this->data[$other] ?? '')) {
            $this->fail($f, $message);
        }
        return $this;
    }

    public function inList(string $f, string $label, array $allowed): static
    {
        if (!in_array($this->val($f), $allowed, true)) {
            $this->fail($f, "Choose a valid $label.");
        }
        return $this;
    }

    public function number(string $f, string $label, float $min, ?float $max = null): static
    {
        $v = $this->val($f);
        if ($v !== '' && (!preg_match('/^\d+(?:\.\d{1,2})?$/', $v)
            || (float) $v < $min || ($max !== null && (float) $v > $max))) {
            $range = $max === null ? "at least $min" : "between $min and $max";
            $this->fail($f, "$label must be a number $range with no more than 2 decimal places.");
        }
        return $this;
    }

    public function date(string $f, string $label): static
    {
        $v = $this->val($f);
        $d = DateTime::createFromFormat('Y-m-d', $v);
        $problems = DateTime::getLastErrors();
        if ($v !== '' && (!$d || $d->format('Y-m-d') !== $v
            || ($problems !== false && ($problems['warning_count'] > 0 || $problems['error_count'] > 0)))) {
            $this->fail($f, "$label must be a valid date.");
        }
        return $this;
    }

    public function dateTime(string $f, string $label): static
    {
        $v = str_replace('T', ' ', $this->val($f));
        $format = strlen($v) === 16 ? 'Y-m-d H:i' : 'Y-m-d H:i:s';
        $d = DateTime::createFromFormat($format, $v);
        $problems = DateTime::getLastErrors();
        if ($v !== '' && (!$d || $d->format($format) !== $v
            || ($problems !== false && ($problems['warning_count'] > 0 || $problems['error_count'] > 0)))) {
            $this->fail($f, "$label must be a valid date and time.");
        }
        return $this;
    }

    public function passes(): bool
    {
        return $this->errors === [];
    }

    public function errors(): array
    {
        return $this->errors;
    }
}
