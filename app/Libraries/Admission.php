<?php

namespace App\Libraries;

use TCPDF;

class Admission
{
    public function pdf(array $res, string $file_name)
    {
        $school = __session('school_profile') ?? [];
        $general = __session('general') ?? [];
        $admission_year = __session('admission_year') ?? date('Y');

        $template_path = APPPATH . 'Views/pdf_templates/admission_template.html';
        if (!file_exists($template_path)) {
            throw new \RuntimeException('Template PDF admission_template.html tidak ditemukan.');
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
            '[ADMISSION_YEAR]' => htmlspecialchars($admission_year),
            '[REGISTRATION_NUMBER]' => htmlspecialchars($res['registration_number'] ?? ''),
            '[ADMISSION_PHASE]' => htmlspecialchars($res['phase_name'] ?? 'Gelombang 1'),
            '[IS_TRANSFER]' => filter_var($res['is_transfer'] ?? false, FILTER_VALIDATE_BOOLEAN) ? 'Pindahan' : 'Baru',
            '[ADMISSION_TYPE]' => htmlspecialchars($res['admission_type'] ?? '-'),
            '[CREATED_AT]' => isset($res['created_at']) ? indo_date(substr($res['created_at'], 0, 10)) : indo_date(date('Y-m-d')),
            '[MAJORS]' => $majors_html,
            '[FULL_NAME]' => htmlspecialchars($res['full_name'] ?? ''),
            '[NIK]' => htmlspecialchars($res['nik'] ?? '-'),
            '[GENDER]' => ($res['gender'] ?? '') === 'M' ? 'Laki-laki' : 'Perempuan',
            '[BIRTH_PLACE]' => htmlspecialchars($res['birth_place'] ?? ''),
            '[BIRTH_DATE]' => isset($res['birth_date']) ? indo_date($res['birth_date']) : '',
            '[STREET_ADDRESS]' => htmlspecialchars($res['street_address'] ?? ''),
            '[RT]' => htmlspecialchars($res['rt'] ?? '-'),
            '[RW]' => htmlspecialchars($res['rw'] ?? '-'),
            '[SUB_VILLAGE]' => htmlspecialchars($res['sub_village'] ?? '-'),
            '[VILLAGE]' => htmlspecialchars($res['village'] ?? '-'),
            '[SUB_DISTRICT]' => htmlspecialchars($res['sub_district'] ?? '-'),
            '[DISTRICT]' => htmlspecialchars($res['district'] ?? '-'),
            '[PREV_SCHOOL_NAME]' => htmlspecialchars($res['prev_school_name'] ?? '-'),
            '[MOTHER_NAME]' => htmlspecialchars($res['mother_name'] ?? '-'),
            '[PHONE]' => htmlspecialchars($res['phone'] ?? '-'),
            '[MOBILE_PHONE]' => htmlspecialchars($res['mobile_phone'] ?? '-'),
            '[EMAIL]' => htmlspecialchars($res['email'] ?? '-'),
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
