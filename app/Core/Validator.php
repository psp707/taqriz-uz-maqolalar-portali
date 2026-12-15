<?php
// app/Core/Validator.php — server validatsiyasi (§5.6/1): majburiy maydon, uzunlik, son oralig'i, sana, regex
declare(strict_types=1);

class Validator {
    public array $errors = [];
    public function required($v, string $label): static { if (trim((string)$v) === '') $this->errors[] = "$label — majburiy maydon."; return $this; }
    public function minLen($v, int $n, string $label): static { if (mb_strlen(trim((string)$v)) < $n) $this->errors[] = "$label kamida $n belgidan iborat bo‘lsin."; return $this; }
    public function maxLen($v, int $n, string $label): static { if (mb_strlen(trim((string)$v)) > $n) $this->errors[] = "$label $n belgidan oshmasligi kerak."; return $this; }
    public function email($v): static { if (!filter_var($v, FILTER_VALIDATE_EMAIL)) $this->errors[] = 'Elektron pochta manzili noto‘g‘ri.'; return $this; }
    public function phone($v): static { if ($v !== '' && !preg_match('/^\+?[0-9\s\-()]{7,20}$/u', (string)$v)) $this->errors[] = 'Telefon shakli noto‘g‘ri.'; return $this; }
    public function intRange($v, int $min, int $max, string $label): static {
        $v = filter_var($v, FILTER_VALIDATE_INT);
        if ($v === false || $v < $min || $v > $max) $this->errors[] = "$label $min–$max oralig‘ida bo‘lsin.";
        return $this;
    }
    public function enum($v, array $allowed, string $label): static { if (!in_array($v, $allowed, true)) $this->errors[] = "$label noto‘g‘ri tanlangan."; return $this; }
    public function fails(): bool { return $this->errors !== []; }
}
