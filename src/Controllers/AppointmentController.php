<?php
namespace Hospital\Controllers;

use Hospital\Services\AppointmentService;

class AppointmentController
{
    public function __construct(private AppointmentService $service) {}

    public function home(): void
    {
        $doctors = $this->service->listDoctors();
        $patients = $this->service->listPatients();
        $appointments = $this->service->listAppointments();

        $this->render('
            <h1>Hospital - Citas Médicas</h1>

            <h2>Programar cita</h2>
            <form method="POST" action="/schedule">
                <label>Paciente</label>
                <select name="patientId">
                    ' . $this->optionsPatients($patients) . '
                </select>

                <label>Médico</label>
                <select name="doctorId">
                    ' . $this->optionsDoctors($doctors) . '
                </select>

                <label>Fecha</label>
                <input name="date" placeholder="YYYY-MM-DD" required />

                <label>Hora</label>
                <input name="time" placeholder="HH:MM" required />

                <button type="submit">Agendar</button>
            </form>

            <h2>Listado de citas</h2>
            ' . $this->appointmentsTable($appointments) . '

            <h2>Cancelar cita</h2>
            <form method="POST" action="/cancel">
                <input name="appointmentId" placeholder="ID de la cita" required />
                <button type="submit">Cancelar</button>
            </form>

            <hr/>
            <p>
              <a href="/?repo=file">Usar repositorio file</a> |
              <a href="/?repo=legacy">Usar repositorio legacy</a>
            </p>
        ');
    }

    public function schedule(): void
    {
        $patientId = (int)($_POST['patientId'] ?? 0);
        $doctorId  = (int)($_POST['doctorId'] ?? 0);
        $date      = (string)($_POST['date'] ?? '');
        $time      = (string)($_POST['time'] ?? '');

        try {
            $appt = $this->service->scheduleAppointment($patientId, $doctorId, $date, $time);
            $this->redirect('/?ok=scheduled&id=' . $appt->id);
        } catch (\Throwable $e) {
            $this->redirect('/?error=' . urlencode($e->getMessage()));
        }
    }

    public function cancel(): void
    {
        $id = (int)($_POST['appointmentId'] ?? 0);

        try {
            $this->service->cancelAppointment($id);
            $this->redirect('/?ok=cancelled&id=' . $id);
        } catch (\Throwable $e) {
            $this->redirect('/?error=' . urlencode($e->getMessage()));
        }
    }

    private function optionsDoctors(array $doctors): string
    {
        $html = '';
        foreach ($doctors as $d) {
            $html .= '<option value="' . $d->id . '">' . htmlspecialchars($d->fullName . ' - ' . $d->specialty) . '</option>';
        }
        return $html;
    }

    private function optionsPatients(array $patients): string
    {
        $html = '';
        foreach ($patients as $p) {
            $html .= '<option value="' . $p->id . '">' . htmlspecialchars($p->fullName . ' (' . $p->age . ')') . '</option>';
        }
        return $html;
    }

    private function appointmentsTable(array $appointments): string
    {
        $rows = '';
        foreach ($appointments as $a) {
            $rows .= '<tr>'
                . '<td>' . $a->id . '</td>'
                . '<td>' . $a->patientId . '</td>'
                . '<td>' . $a->doctorId . '</td>'
                . '<td>' . htmlspecialchars($a->date) . '</td>'
                . '<td>' . htmlspecialchars($a->time) . '</td>'
                . '<td>' . htmlspecialchars($a->status) . '</td>'
                . '</tr>';
        }

        return '
            <table border="1" cellpadding="6" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Paciente</th>
                        <th>Médico</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>' . $rows . '</tbody>
            </table>
        ';
    }

    private function render(string $html): void
    {
        $msg = '';
        if (!empty($_GET['ok'])) {
            $msg = '<p style="color:green;">OK: ' . htmlspecialchars($_GET['ok']) . '</p>';
        } elseif (!empty($_GET['error'])) {
            $msg = '<p style="color:red;">Error: ' . htmlspecialchars($_GET['error']) . '</p>';
        }

        echo '<!doctype html><html><head><meta charset="utf-8"><title>Hospital</title></head><body>'
            . $msg
            . $html
            . '</body></html>';
    }

    private function redirect(string $path): void
    {
        header('Location: ' . $path);
        exit;
    }
}
