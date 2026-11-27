<?php

namespace App\Libraries;

use TCPDF;

class Exam_cards
{
    public function pdf(array $res, $schedules, string $file_name)
    {
        $school = __session('school_profile') ?? [];
        $admission_year = __session('admission_year') ?? date('Y');

        $template_path = APPPATH . 'Views/pdf_templates/exam_card_template.html';
        if (!file_exists($template_path)) {
            throw new \RuntimeException('Template PDF exam_card_template.html tidak ditemukan.');
        }

        $html = file_get_contents($template_path);

        $logo_file = FCPATH . 'media_library/images/' . ($school['logo'] ?? '');
        $logo_src = (file_exists($logo_file) && !is_dir($logo_file)) ? $logo_file : '';

        $majors_html = '';
        if ((int)(__session('major_count') ?? 0) > 0) {
            $first_choice = $res['first_choice'] ?? '-';
            $second_choice = $res['second_choice'] ?? '-';
            $majors_html = '<table width="100%" border="1" cellpadding="6" cellspacing="0" style="border: 0.001em solid black;">
                <tr>
                    <td colspan="2" style="font-weight: bold; font-size: 14px;" align="left">PEMINATAN / JURUSAN</td>
                </tr>
                <tr>
                    <td width="50%" align="left" style="background-color: #dddddd; font-weight: bold;">Pilihan I (Pertama)</td>
                    <td width="50%" align="left" style="background-color: #dddddd; font-weight: bold;">Pilihan II (Kedua)</td>
                </tr>
                <tr>
                    <td align="left">' . htmlspecialchars($first_choice) . '</td>
                    <td align="left">' . htmlspecialchars($second_choice) . '</td>
                </tr>
            </table>
            <table width="100%" border="0" cellpadding="0" cellspacing="0"><tr><td></td></tr></table>';
        }

        $schedules_rows = '';
        if (is_object($schedules)) {
            $rows = is_a($schedules, 'CodeIgniter\Database\ResultInterface') ? $schedules->getResult() : $schedules;
            foreach ($rows as $s) {
                $exam_date = isset($s->exam_date) ? indo_date($s->exam_date) : '-';
                $exam_time = ($s->exam_start_time ?? '-') . ' - ' . ($s->exam_end_time ?? '-');
                $subject = $s->subject_name ?? ($s->subject ?? '-');
                $location = $s->location_name ?? ($s->location ?? '-');
                $schedules_rows .= '<tr>
                    <td align="left">' . htmlspecialchars($exam_date) . '</td>
                    <td align="left">' . htmlspecialchars($exam_time) . '</td>
                    <td align="left">' . htmlspecialchars($subject) . '</td>
                    <td align="left">' . htmlspecialchars($location) . '</td>
                </tr>';
            }
        }
        if (empty($schedules_rows)) {
            $schedules_rows = '<tr><td colspan="4" align="center">Jadwal ujian belum ditetapkan.</td></tr>';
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
            '[ACADEMIC_YEAR]' => htmlspecialchars($admission_year),
            '[REGISTRATION_NUMBER]' => htmlspecialchars($res['registration_number'] ?? ''),
            '[FULL_NAME]' => htmlspecialchars($res['full_name'] ?? ''),
            '[ADMISSION_PHASE]' => htmlspecialchars($res['phase_name'] ?? 'Gelombang 1'),
            '[IS_TRANSFER]' => filter_var($res['is_transfer'] ?? false, FILTER_VALIDATE_BOOLEAN) ? 'Pindahan' : 'Baru',
            '[ADMISSION_TYPE]' => htmlspecialchars($res['admission_type'] ?? '-'),
            '[MAJORS]' => $majors_html,
            '[EXAM_SCHEDULES]' => $schedules_rows,
        ];

        $html = str_replace(array_keys($replacements), array_values($replacements), $html);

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
