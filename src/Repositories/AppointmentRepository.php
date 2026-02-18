<?php
namespace Hospital\Repositories;

use Hospital\Entities\Appointment;

abstract class AppointmentRepository
{
    abstract public function nextId(): int;

    abstract public function save(Appointment $appointment): void;

    /**
     * Retorna null si no existe.
     */
    abstract public function findById(int $id): ?Appointment;

    /**
     * @return Appointment[]
     */
    abstract public function listByPatient(int $patientId): array;

    /**
     * @return Appointment[]
     */
    abstract public function listAll(): array;
}
