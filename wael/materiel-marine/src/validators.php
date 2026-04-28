<?php
declare(strict_types=1);

function trim_str(?string $v): string {
  return trim((string)$v);
}

function is_valid_email(string $email): bool {
  return (bool)filter_var($email, FILTER_VALIDATE_EMAIL);
}

function require_min_len(string $value, int $min): bool {
  return mb_strlen($value) >= $min;
}

function to_int($v, int $default = 0): int {
  if (is_int($v)) return $v;
  if (!is_scalar($v)) return $default;
  $s = trim((string)$v);
  if ($s === '' || !preg_match('/^-?\d+$/', $s)) return $default;
  return (int)$s;
}

function to_price($v, float $default = 0.0): float {
  if (!is_scalar($v)) return $default;
  $s = str_replace(',', '.', trim((string)$v));
  if ($s === '' || !preg_match('/^\d+(\.\d{1,2})?$/', $s)) return $default;
  return (float)$s;
}

