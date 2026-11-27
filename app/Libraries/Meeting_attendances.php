<?php

namespace App\Libraries;

use TCPDF;

class Meeting_attendances
{
    public function pdf(array $params)
    {
        $school = __session('school_profile') ?? [];
        $template_path = APPPATH . 'Views/pdf_templates/meeting_attendance_template.html';
        if (!file_exists($template_path)) {
            throw new \RuntimeException('Template PDF meeting_attendance_template.html tidak ditemukan.');
        }

        $html = file_get_contents($template_path);

        $logo_file = FCPATH . 'media_library/images/' . ($school['logo'] ?? '');
        $logo_src = (file_exists($logo_file) && !is_dir($logo_file)) ? $logo_file : '';

        $students_rows = '';
        $no = 1;
        if (isset($params['students']) && is_object($params['students'])) {
            $rows = is_a($params['students'], 'CodeIgniter\Database\ResultInterface') ? $params['students']->getResult() : $params['students'];
            foreach ($rows as $st) {
                $status_code = $st->presence_status ?? ($st->status ?? 'H');
                $status_label = [
                    'H' => 'Hadir',
                    'S' => 'Sakit',
                    'I' => 'Izin',
                    'A' => 'Alpa',
                ][$status_code] ?? $status_code;

                $students_rows .= '<tr>
                    <td align="center">' . $no++ . '.</td>
                    <td>' . htmlspecialchars($st->nis ?? '-') . '</td>
                    <td>' . htmlspecialchars($st->full_name ?? '-') . '</td>
                    <td align="center">' . htmlspecialchars($st->gender ?? '-') . '</td>
                    <td align="center">' . htmlspecialchars($status_label) . '</td>
                </tr>';
            }
        }
        if (empty($students_rows)) {
            $students_rows = '<tr><td colspan="5" align="center">Tidak ada data kehadiran peserta didik.</td></tr>';
        }

        $replacements = [
            '[LOGO]' => $logo_src,
            '[SCHOOL_NAME]' => htmlspecialchars($school['school_name'] ?? 'SEKOLAH'),
            '[SCHOOL_STREET_ADDRESS]' => htmlspecialchars($school['street_address'] ?? ''),
            '[SCHOOL_PHONE]' => htmlspecialchars($school['phone'] ?? '-'),
            '[SCHOOL_FAX]' => htmlspecialchars($school['fax'] ?? '-'),
            '[SCHOOL_POSTAL_CODE]' => htmlspecialchars($school['postal_code'] ?? '-'),
            '[SCHOOL_EMAIL]' => htmlspecialchars($school['email'] ?? '-'),
            '[SCHOOL_WEBSITE]' => htmlspecialchars($school['website'] ?? '-'),
            '[ACADEMIC_YEAR]' => 'Tahun Pelajaran',
            '[ACADEMIC_SEMESTER]' => htmlspecialchars($params['academic_year'] ?? '-'),
            '[SUBJECT_NAME]' => htmlspecialchars($params['subject_name'] ?? '-'),
            '[SEMESTER]' => htmlspecialchars($params['semester'] ?? '-'),
            '[CLASS_GROUP]' => htmlspecialchars($params['class_group'] ?? '-'),
            '[DATE]' => htmlspecialchars($params['date'] ?? '-'),
            '[TEACHER]' => htmlspecialchars($params['full_name'] ?? '-'),
            '[TIME]' => htmlspecialchars($params['time'] ?? '-'),
            '[DISCUSSION]' => htmlspecialchars($params['discussion'] ?? '-'),
            '[PESERTA_DIDIK]' => $students_rows,
        ];

        $html = str_replace(array_keys($replacements), array_values($replacements), $html);

        $file_name = $params['file_name'] ?? ('laporan-kehadiran-' . date('Ymd-His') . '.pdf');

        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        $pdf->SetCreator('Webskul');
        $pdf->SetAuthor($school['school_name'] ?? 'Webskul');
        $pdf->SetTitle($file_name);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(12, 12, 12);
        $pdf->SetAutoPageBreak(true, 12);
        $pdf->SetFont('helvetica', '', 9.5);
        $pdf->AddPage();
        $pdf->writeHTML($html, true, false, true, false, '');
        $pdf->Output($file_name, 'I');
        exit;
    }
}
