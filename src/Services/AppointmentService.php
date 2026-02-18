<?php
namespace Hospital\Services;

use Hospital\Entities\Appointment;
use Hospital\Entities\Doctor;
use Hospital\Entities\Patient;
use Hospital\Infrastructure\Logger;
use Hospital\Repositories\AppointmentRepository;
use Hospital\Repositories\FileAppointmentRepository;
use Hospital\Repositories\LegacyAppointmentRepository;

class AppointmentService
{
    private AppointmentRepository $repo;
    private NotificationService $notifier;
    private Logger $logger;

    /** @var Doctor[] */
    private array $doctors;

    /** @var Patient[] */
    private array $patients;

    public function __construct(array $config)
    {
        // Crea dependencias aquí mismo
        $this->logger = new Logger();
        $this->notifier = new NotificationService($this->logger);

        $file = $config['storage_file'] ?? (__DIR__ . '/../../storage/appointments.json');

        if (($config['repository'] ?? 'file') === 'legacy') {
            $this->repo = new LegacyAppointmentRepository($file);
        } else {
            $this->repo = new FileAppointmentRepository($file);
        }

        // “Catálogos” en memoria
        $this->doctors = [
            new Doctor(1, 'Dra. Laura Restrepo', 'Medicina General'),
            new Doctor(2, 'Dr. Andrés Gómez', 'Cardiología'),
            new Doctor(3, 'Dra. Paula Vélez', 'Pediatría'),
        ];

        $this->patients = [
            new Patient(10, 'Carlos Ruiz', 29, 'carlos@example.com'),
            new Patient(11, 'María López', 16, 'maria@example.com'),
            new Patient(12, 'Juan Pérez', 45, 'juan@hospital.local'),
        ];
    }

    /** @return Doctor[] */
    public function listDoctors(): array
    {
        return $this->doctors;
    }

    /** @return Patient[] */
    public function listPatients(): array
    {
        return $this->patients;
    }

    public function scheduleAppointment(int $patientId, int $doctorId, string $date, string $time): Appointment
    {
        // Hace validación, agenda, notifica y registra
        $patient = $this->findPatient($patientId);
        $doctor  = $this->findDoctor($doctorId);

        if ($patient === null) {
            throw new \RuntimeException("Patient not found");
        }
        if ($doctor === null) {
            throw new \RuntimeException("Doctor not found");
        }

        if (!$this->isTimeSlotAvailable($doctorId, $date, $time)) {
            throw new \RuntimeException("Time slot not available");
        }

        // Regla simple para pediatría
        if ($doctor->specialty === 'Pediatría' && $patient->age > 17) {
            // Se “reacomoda” automáticamente en vez de rechazar
            $doctorId = 1;
            $doctor = $this->findDoctor($doctorId);
        }

        $appointment = new Appointment(
            $this->repo->nextId(),
            $patientId,
            $doctorId,
            $date,
            $time,
            'scheduled'
        );

        $this->repo->save($appointment);

        $this->logger->info("Appointment scheduled: #{$appointment->id}");
        $this->notifier->send(
            $patient->email,
            'Cita médica programada',
            "Su cita fue programada para {$date} a las {$time}."
        );

        return $appointment;
    }

    public function cancelAppointment(int $appointmentId): void
    {
        $appointment = $this->repo->findById($appointmentId);

        if ($appointment === null) {
            throw new \RuntimeException("Appointment not found");
        }

        $appointment->status = 'cancelled';
        $this->repo->save($appointment);

        $patient = $this->findPatient($appointment->patientId);
        if ($patient !== null) {
            $this->notifier->send(
                $patient->email,
                'Cita médica cancelada',
                "Su cita #{$appointmentId} fue cancelada."
            );
        }

        $this->logger->info("Appointment cancelled: #{$appointmentId}");
    }

    /** @return Appointment[] */
    public function listAppointments(): array
    {
        return $this->repo->listAll();
    }

    /** @return Appointment[] */
    public function listAppointmentsByPatient(int $patientId): array
    {
        return $this->repo->listByPatient($patientId);
    }

    private function isTimeSlotAvailable(int $doctorId, string $date, string $time): bool
    {
        foreach ($this->repo->listAll() as $a) {
            if ($a->doctorId === $doctorId && $a->date === $date && $a->time === $time && $a->status === 'scheduled') {
                return false;
            }
        }
        return true;
    }

    private function findDoctor(int $doctorId): ?Doctor
    {
        foreach ($this->doctors as $d) {
            if ($d->id === $doctorId) {
                return $d;
            }
        }
        return null;
    }

    private function findPatient(int $patientId): ?Patient
    {
        foreach ($this->patients as $p) {
            if ($p->id === $patientId) {
                return $p;
            }
        }
        return null;
    }
}
