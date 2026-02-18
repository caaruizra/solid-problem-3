<?php
namespace Hospital\Repositories;

use Hospital\Entities\Appointment;

class FileAppointmentRepository extends AppointmentRepository
{
    public function __construct(private string $filePath)
    {
        if (!file_exists($this->filePath)) {
            file_put_contents($this->filePath, json_encode([]));
        }
    }

    public function nextId(): int
    {
        $all = $this->listAll();
        $max = 0;
        foreach ($all as $a) {
            $max = max($max, $a->id);
        }
        return $max + 1;
    }

    public function save(Appointment $appointment): void
    {
        $rows = $this->readRaw();
        $found = false;

        foreach ($rows as $i => $row) {
            if ((int)$row['id'] === $appointment->id) {
                $rows[$i] = $appointment->toArray();
                $found = true;
                break;
            }
        }

        if (!$found) {
            $rows[] = $appointment->toArray();
        }

        $this->writeRaw($rows);
    }

    public function findById(int $id): ?Appointment
    {
        foreach ($this->readRaw() as $row) {
            if ((int)$row['id'] === $id) {
                return Appointment::fromArray($row);
            }
        }
        return null;
    }

    public function listByPatient(int $patientId): array
    {
        $result = [];
        foreach ($this->readRaw() as $row) {
            if ((int)$row['patientId'] === $patientId) {
                $result[] = Appointment::fromArray($row);
            }
        }
        return $result;
    }

    public function listAll(): array
    {
        $result = [];
        foreach ($this->readRaw() as $row) {
            $result[] = Appointment::fromArray($row);
        }
        return $result;
    }

    private function readRaw(): array
    {
        $content = file_get_contents($this->filePath);
        $data = json_decode($content ?: '[]', true);
        return is_array($data) ? $data : [];
    }

    private function writeRaw(array $rows): void
    {
        file_put_contents($this->filePath, json_encode($rows, JSON_PRETTY_PRINT));
    }
}
