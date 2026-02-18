<?php
namespace Hospital\Entities;

class Patient
{
    public function __construct(
        public int $id,
        public string $fullName,
        public int $age,
        public string $email
    ) {}
}
