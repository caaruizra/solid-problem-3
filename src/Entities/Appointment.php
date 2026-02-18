<?php
namespace Hospital\Entities;

class Appointment
{
    public function __construct(
        public int $id,
        public int $patientId,
        public int $doctorId,
        public string $date,     // YYYY-MM-DD
        public string $time,     // HH:MM
        public string $status = 'scheduled' // scheduled|cancelled
    ) {}

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'patientId' => $this->patientId,
            'doctorId' => $this->doctorId,
            'date' => $this->date,
            'time' => $this->time,
            'status' => $this->status,
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            (int)$data['id'],
            (int)$data['patientId'],
            (int)$data['doctorId'],
            (string)$data['date'],
            (string)$data['time'],
            (string)($data['status'] ?? 'scheduled')
        );
    }
}
