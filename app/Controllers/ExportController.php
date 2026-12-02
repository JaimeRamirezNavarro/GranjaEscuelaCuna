<?php
// app/Controllers/ExportController.php - Exportación de inscripciones.
class ExportController
{
    public function run(): void
    {
        admin_require_login();

        global $pdo;

        $search = isset($_GET['q']) ? trim($_GET['q']) : '';
        $camp_filter = isset($_GET['camp']) ? trim($_GET['camp']) : '';
        $ed = isset($_GET['ed']) ? trim((string) $_GET['ed']) : '';
        $from = isset($_GET['from']) ? trim($_GET['from']) : '';
        $to = isset($_GET['to']) ? trim($_GET['to']) : '';
        $estado = isset($_GET['estado']) ? trim($_GET['estado']) : '';

        $where = "WHERE 1=1";
        $params = [];

        if ($search !== '') {
            $where .= " AND (
                tutor_nombre LIKE :q OR tutor_apellidos LIKE :q OR tutor_dni LIKE :q
                OR tutor_telefono LIKE :q OR tutor_email LIKE :q
                OR nino_nombre LIKE :q OR nino_apellidos LIKE :q OR nino_nacimiento LIKE :q
            )";
            $params[':q'] = '%' . $search . '%';
        }
        if ($camp_filter !== '') {
            $where .= " AND campamento = :camp";
            $params[':camp'] = $camp_filter;
        }
        if ($ed !== '' && ctype_digit($ed)) {
            $where .= " AND edicion = :ed";
            $params[':ed'] = (int) $ed;
        }
        if ($from !== '') {
            $where .= " AND fecha_registro >= :from";
            $params[':from'] = $from . ' 00:00:00';
        }
        if ($to !== '') {
            $where .= " AND fecha_registro <= :to";
            $params[':to'] = $to . ' 23:59:59';
        }
        if ($estado !== '') {
            $where .= " AND estado = :estado";
            $params[':estado'] = $estado;
        }

        $stmt = $pdo->prepare("SELECT * FROM inscripciones $where ORDER BY fecha_registro DESC");
        $stmt->execute($params);
        $inscripciones = $stmt->fetchAll();

        $headers = [
            'Campamento', 'Edición', 'Nombre Niño/a', 'Apellidos Niño/a', 'Fecha Nacimiento',
            'Nombre Tutor/a', 'Apellidos Tutor/a', 'DNI Tutor/a', 'Teléfono Tutor/a',
            'Email Tutor/a', 'Semanas Seleccionadas', 'Aula Matinal', 'Comedor',
            'Estado', 'Alergias / Indicaciones', 'Observaciones', 'Autoriza Imágenes', 'Fecha de Registro',
        ];

        $rows = [];
        foreach ($inscripciones as $row) {
            $opciones = json_decode($row['opciones'], true);
            $semanas_str = ($opciones && isset($opciones['semanas'])) ? cuna_resumen_dias($opciones['semanas']) : '';
            $matinal = ($opciones && isset($opciones['matinal'])) ? $opciones['matinal'] : 'No';
            $comedor = ($opciones && isset($opciones['comedor'])) ? $opciones['comedor'] : 'No';

            $rows[] = [
                $row['campamento'],
                $row['edicion'] ?? '',
                $row['nino_nombre'],
                $row['nino_apellidos'],
                date('d/m/Y', strtotime($row['nino_nacimiento'])),
                $row['tutor_nombre'],
                $row['tutor_apellidos'],
                $row['tutor_dni'],
                $row['tutor_telefono'],
                $row['tutor_email'],
                $semanas_str,
                $matinal,
                $comedor,
                $row['estado'] ?? 'pendiente',
                $row['alergias'],
                $row['observaciones'] ?? '',
                $row['autoriza_imagen'] === null ? 'No registrado' : ((int) $row['autoriza_imagen'] === 1 ? 'Sí' : 'No'),
                date('d/m/Y H:i', strtotime($row['fecha_registro'])),
            ];
        }

        $filename = "campamento_cuna_" . date('Ymd_His');

        if (class_exists('ZipArchive')) {
            export_xlsx($filename, $headers, $rows);
        } else {
            export_csv($filename, $headers, $rows);
        }
    }
}

function export_xlsx(string $filename, array $headers, array $rows): void
{
    $tmp = tempnam(sys_get_temp_dir(), 'xlsx');
    $zip = new ZipArchive();
    $zip->open($tmp, ZipArchive::OVERWRITE);
    $zip->addFromString('[Content_Types].xml', xml_content_types());
    $zip->addFromString('_rels/.rels', xml_root_rels());
    $zip->addFromString('xl/workbook.xml', xml_workbook());
    $zip->addFromString('xl/_rels/workbook.xml.rels', xml_workbook_rels());
    $zip->addFromString('xl/styles.xml', xml_styles());
    $zip->addFromString('xl/worksheets/sheet1.xml', xml_sheet($headers, $rows));
    $zip->close();

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $filename . '.xlsx"');
    header('Pragma: no-cache');
    header('Expires: 0');
    readfile($tmp);
    unlink($tmp);
    exit;
}

function export_csv(string $filename, array $headers, array $rows): void
{
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $filename . '.csv"');
    header('Pragma: no-cache');
    header('Expires: 0');

    $output = fopen('php://output', 'w');
    fwrite($output, "\xEF\xBB\xBF");
    fputcsv($output, $headers, ';');
    foreach ($rows as $row) {
        fputcsv($output, $row, ';');
    }
    fclose($output);
    exit;
}

function xl_escape(string $value): string
{
    return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
}

function xl_col(int $index): string
{
    $letters = '';
    $index++;
    while ($index > 0) {
        $index--;
        $letters = chr(65 + ($index % 26)) . $letters;
        $index = intdiv($index, 26);
    }
    return $letters;
}

function xml_content_types(): string
{
    return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
        . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
        . '<Default Extension="xml" ContentType="application/xml"/>'
        . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
        . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
        . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
        . '</Types>';
}

function xml_root_rels(): string
{
    return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
        . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
        . '</Relationships>';
}

function xml_workbook(): string
{
    return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
        . '<sheets><sheet name="Inscripciones" sheetId="1" r:id="rId1"/></sheets>'
        . '</workbook>';
}

function xml_workbook_rels(): string
{
    return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
        . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
        . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
        . '</Relationships>';
}

function xml_styles(): string
{
    return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
        . '<fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><name val="Calibri"/></font></fonts>'
        . '<fills count="2"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill></fills>'
        . '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
        . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
        . '<cellXfs count="2"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/><xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1"/></cellXfs>'
        . '</styleSheet>';
}

function xml_sheet(array $headers, array $rows): string
{
    $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>';

    $xml .= '<row r="1">';
    foreach ($headers as $c => $h) {
        $ref = xl_col($c) . '1';
        $xml .= '<c r="' . $ref . '" s="1" t="inlineStr"><is><t>' . xl_escape($h) . '</t></is></c>';
    }
    $xml .= '</row>';

    foreach ($rows as $r => $row) {
        $rowNum = $r + 2;
        $xml .= '<row r="' . $rowNum . '">';
        foreach ($row as $c => $value) {
            $ref = xl_col($c) . $rowNum;
            $xml .= '<c r="' . $ref . '" t="inlineStr"><is><t>' . xl_escape((string) $value) . '</t></is></c>';
        }
        $xml .= '</row>';
    }

    $xml .= '</sheetData></worksheet>';
    return $xml;
}
