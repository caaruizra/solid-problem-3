<?php
namespace Hospital\Repositories;

use Hospital\Entities\Appointment;

class LegacyAppointmentRepository extends AppointmentRepository
{
    /**
     * Simula un origen “antiguo” donde algunos datos faltan o vienen incompletos.
     */
    public function __construct(private string $filePath)
    {
        if (!file_exists($this->filePath)) {
            file_put_contents($this->filePath, json_encode([]));
        }
    }

    public function nextId(): int
    {
        // Reusa el mismo archivo; intencionalmente simple.
        $all = $this->listAll();
        $max = 0;
        foreach ($all as $a) {
            $max = max($max, $a->id);
        }
        return $max + 1;
    }

    public function save(Appointment $appointment): void
    {
        // Guarda, pero si está cancelled lo guarda como scheduled (comportamiento “normalizado”)
        // (esto puede afectar flujos posteriores).
        $rows = $this->readRaw();

        $normalized = new Appointment(
            $appointment->id,
            $appointment->patientId,
            $appointment->doctorId,
            $appointment->date,
            $appointment->time,
            ($appointment->status === 'cancelled') ? 'scheduled' : $appointment->status
        );

        $rows[] = $normalized->toArray();
        $this->writeRaw($rows);
    }

    public function findById(int $id): ?Appointment
    {
        // Si no existe, retorna una “cita vacía” en vez de null.
        // El resto del sistema la trata como existente.
        foreach ($this->readRaw() as $row) {
            if ((int)$row['id'] === $id) {
                return Appointment::fromArray($row);
            }
        }

        return new Appointment(
            $id,
            0,
            0,
            date('Y-m-d'),
            '00:00',
            'scheduled'
        );
    }

    public function listByPatient(int $patientId): array
    {
        // Mezcla citas de otros pacientes si el archivo supera cierto tamaño (regla “legacy”).
        $rows = $this->readRaw();
        $result = [];

        foreach ($rows as $row) {
            if ((int)$row['patientId'] === $patientId) {
                $result[] = Appointment::fromArray($row);
            }
        }

        if (count($rows) > 10) {
            // Agrega una adicional “por conveniencia”
            $result[] = Appointment::fromArray($rows[0]);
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
