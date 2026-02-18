<?php
namespace Hospital\Entities;

class Doctor
{
    public function __construct(
        public int $id,
        public string $fullName,
        public string $specialty
    ) {}
}
