<?php

namespace App\Libraries;

use TCPDF;

class Exam_attendances
{
    public function pdf(object $header, $students)
    {
        $school = __session('school_profile') ?? [];
        $template_path = APPPATH . 'Views/pdf_templates/exam_attendance_template.html';
        if (!file_exists($template_path)) {
            throw new \RuntimeException('Template PDF exam_attendance_template.html tidak ditemukan.');
        }

        $html = file_get_contents($template_path);

        $logo_file = FCPATH . 'media_library/images/' . ($school['logo'] ?? '');
        $logo_src = (file_exists($logo_file) && !is_dir($logo_file)) ? $logo_file : '';

        $major_label = '';
        $major_sep = '';
        $major_name = '';
        if ((int)(__session('major_count') ?? 0) > 0 && isset($header->major_name)) {
            $major_label = 'Peminatan/Jurusan';
            $major_sep = ':';
            $major_name = $header->major_name;
        }

        $students_rows = '<table width="100%" border="1" cellpadding="5" cellspacing="0">';
        $no = 1;
        $count = 0;
        if (is_object($students)) {
            $rows = is_a($students, 'CodeIgniter\Database\ResultInterface') ? $students->getResult() : $students;
            foreach ($rows as $st) {
                $count++;
                $students_rows .= '<tr>
                    <td width="8%" align="center">' . $no++ . '.</td>
                    <td width="20%">' . htmlspecialchars($st->registration_number ?? '-') . '</td>
                    <td width="42%">' . htmlspecialchars($st->full_name ?? '-') . '</td>
                    <td width="15%" align="center"></td>
                    <td width="15%" align="center"></td>
                </tr>';
            }
        }
        $students_rows .= '</table>';

        $replacements = [
            '[LOGO]' => $logo_src,
            '[SCHOOL_NAME]' => htmlspecialchars($school['school_name'] ?? 'SEKOLAH'),
            '[SCHOOL_STREET_ADDRESS]' => htmlspecialchars($school['street_address'] ?? ''),
            '[SCHOOL_PHONE]' => htmlspecialchars($school['phone'] ?? '-'),
            '[SCHOOL_FAX]' => htmlspecialchars($school['fax'] ?? '-'),
            '[SCHOOL_POSTAL_CODE]' => htmlspecialchars($school['postal_code'] ?? '-'),
            '[SCHOOL_EMAIL]' => htmlspecialchars($school['email'] ?? '-'),
            '[SCHOOL_WEBSITE]' => htmlspecialchars($school['website'] ?? '-'),
            '[TITLE]' => 'DAFTAR HADIR PESERTA UJIAN TES TULIS',
            '[ADMISSION_SEMESTER]' => htmlspecialchars($header->academic_year ?? ''),
            '[EXAM_DATE]' => isset($header->exam_date) ? indo_date($header->exam_date) : '-',
            '[ADMISSION_TYPE]' => htmlspecialchars($header->admission_type ?? '-'),
            '[EXAM_TIME]' => ($header->exam_start_time ?? '-') . ' - ' . ($header->exam_end_time ?? '-'),
            '[SUBJECT_NAME]' => htmlspecialchars($header->subject_name ?? '-'),
            '[EXAM_LOCATION]' => htmlspecialchars($header->location_name ?? '-'),
            '[MAJOR_LABEL]' => $major_label,
            '[MAJOR_SEPARATOR]' => $major_sep,
            '[MAJOR_NAME]' => htmlspecialchars($major_name),
            '[COUNT]' => $count,
            '[STUDENTS]' => $students_rows,
        ];

        $html = str_replace(array_keys($replacements), array_values($replacements), $html);

        $file_name = 'daftar-hadir-ujian-' . ($header->subject_name ?? 'tes') . '.pdf';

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
