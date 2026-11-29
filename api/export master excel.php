<?php
/**
 * MVS ICT & Telecom - Live Master Excel Export Engine
 * Exports live system records into the exact original v4 Excel layout
 * Supports:
 *   ?type=pipelines -> MVS PipeLines Tracking.xlsx (Sales Dashboard, Pipeline, Lists)
 *   ?type=projects  -> MVS Projects Tracking.xlsx (Projects Dashboard, Projects, Lists)
 *   (default/all)   -> MVS Master Project Tracking.xlsx (All 5 sheets combined)
 */

require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';

$targetType = isset($_GET['type']) ? strtolower(trim($_GET['type'])) : 'all';

// Role-based access governance
if ($targetType === 'pipelines') {
    $currentUser = Auth::requireLogin(['admin', 'executive', 'sales']);
} elseif ($targetType === 'projects') {
    $currentUser = Auth::requireLogin(['admin', 'executive', 'pm']);
} else {
    $currentUser = Auth::requireLogin(['admin', 'executive']);
}

$templatePath = __DIR__ . '/../Project_Tracking_Report Asayil v4.xlsx';

if (!file_exists($templatePath)) {
    http_response_code(500);
    die("Master Excel template not found at: " . htmlspecialchars($templatePath));
}

try {
    $pdo = Database::getConnection();

    // Fetch live pipeline records (scoped for sales reps)
    if ($currentUser['role'] === 'sales') {
        $stmt = $pdo->prepare("SELECT * FROM v4_pipeline WHERE (LOWER(TRIM(sales_person)) = LOWER(TRIM(?)) OR LOWER(TRIM(sales_person)) = LOWER(TRIM(?))) ORDER BY COALESCE(row_no, id) ASC, id ASC");
        $stmt->execute([$currentUser['name'], $currentUser['username']]);
        $pipelineRows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $stmt = $pdo->query("SELECT * FROM v4_pipeline ORDER BY COALESCE(row_no, id) ASC, id ASC");
        $pipelineRows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Fetch live project records (scoped for PMs)
    if ($currentUser['role'] === 'pm') {
        $stmt = $pdo->prepare("SELECT * FROM v4_projects WHERE (LOWER(TRIM(project_manager)) = LOWER(TRIM(?)) OR LOWER(TRIM(project_manager)) = LOWER(TRIM(?)) OR project_manager IS NULL OR project_manager = '') ORDER BY COALESCE(row_no, id) ASC, id ASC");
        $stmt->execute([$currentUser['name'], $currentUser['username']]);
        $projectsRows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $stmt = $pdo->query("SELECT * FROM v4_projects ORDER BY COALESCE(row_no, id) ASC, id ASC");
        $projectsRows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (Exception $e) {
    http_response_code(500);
    die("Database query error: " . htmlspecialchars($e->getMessage()));
}

// Convert date string (YYYY-MM-DD or standard formats) to Excel serial number (days since 1899-12-30)
function toExcelSerialDate($str) {
    if (!$str || !trim($str)) return null;
    $ts = strtotime(trim($str));
    if (!$ts) return null;
    $d0 = new DateTime('1899-12-30');
    $d1 = new DateTime(date('Y-m-d', $ts));
    return $d0->diff($d1)->days;
}

// Helper to write OpenXML cell contents safely preserving formatting & existing formulas
function setCellContent(DOMDocument $doc, string $ns, DOMElement $c, $val, string $type = 'text') {
    $hasFormula = false;
    foreach ($c->childNodes as $child) {
        if ($child->localName === 'f') {
            $hasFormula = true;
            break;
        }
    }

    if ($hasFormula) {
        $toRemove = [];
        foreach ($c->childNodes as $child) {
            if ($child->localName === 'v' || $child->localName === 'is') {
                $toRemove[] = $child;
            }
        }
        foreach ($toRemove as $node) {
            $c->removeChild($node);
        }
        return;
    }

    while ($c->hasChildNodes()) {
        $c->removeChild($c->firstChild);
    }

    if ($val === null || $val === '') {
        $c->removeAttribute('t');
        return;
    }

    if ($type === 'text') {
        $c->setAttribute('t', 'inlineStr');
        $is = $doc->createElementNS($ns, 'is');
        $t = $doc->createElementNS($ns, 't');
        $t->textContent = (string)$val;
        $is->appendChild($t);
        $c->appendChild($is);
    } elseif ($type === 'number') {
        $c->removeAttribute('t');
        $v = $doc->createElementNS($ns, 'v');
        $v->textContent = (string)$val;
        $c->appendChild($v);
    } elseif ($type === 'date') {
        $serial = toExcelSerialDate($val);
        if ($serial !== null) {
            $c->removeAttribute('t');
            $v = $doc->createElementNS($ns, 'v');
            $v->textContent = (string)$serial;
            $c->appendChild($v);
        } else {
            $c->setAttribute('t', 'inlineStr');
            $is = $doc->createElementNS($ns, 'is');
            $t = $doc->createElementNS($ns, 't');
            $t->textContent = (string)$val;
            $is->appendChild($t);
            $c->appendChild($is);
        }
    }
}

// Helper to update cached value (<v>) on a formula cell while keeping <f> intact
function setFormulaCachedValue(DOMDocument $doc, string $ns, DOMElement $c, $val, string $type = 'number') {
    $toRemove = [];
    foreach ($c->childNodes as $child) {
        if ($child->localName === 'v' || $child->localName === 'is') {
            $toRemove[] = $child;
        }
    }
    foreach ($toRemove as $node) {
        $c->removeChild($node);
    }

    if ($val === null || $val === '') {
        $c->removeAttribute('t');
        return;
    }

    if ($type === 'text') {
        $c->setAttribute('t', 'str');
        $v = $doc->createElementNS($ns, 'v');
        $v->textContent = (string)$val;
        $c->appendChild($v);
    } else {
        $c->removeAttribute('t');
        $v = $doc->createElementNS($ns, 'v');
        $v->textContent = (string)$val;
        $c->appendChild($v);
    }
}

// Helper to update any cell by coordinate reference (auto-detecting formula cells)
function updateCellByRef(DOMDocument $doc, DOMXPath $xpath, string $ns, string $ref, $val, string $type = 'number', bool $preserveFormula = true) {
    $nodes = $xpath->query("//x:c[@r='$ref']");
    if ($nodes->length === 0) {
        return;
    }
    $c = $nodes->item(0);
    $hasFormula = false;
    foreach ($c->childNodes as $child) {
        if ($child->localName === 'f') {
            $hasFormula = true;
            break;
        }
    }
    if ($preserveFormula && $hasFormula) {
        setFormulaCachedValue($doc, $ns, $c, $val, $type);
    } else {
        setCellContent($doc, $ns, $c, $val, $type);
    }
}

// Helper matching template Projects!$P$5:$P$104 formula logic
function computeProjectInvoiceStatus(?array $record): string {
    if (!$record || trim((string)($record['project_name'] ?? '')) === '') {
        return '';
    }
    if (trim((string)($record['invoice_no'] ?? '')) === '') {
        return 'Not Invoiced';
    }
    $invAmt = floatval($record['invoice_amount'] ?? 0);
    $msVal = floatval($record['milestone_value'] ?? 0);
    return ($invAmt >= $msVal) ? 'Fully Invoiced' : 'Partially Invoiced';
}

// Create isolated temporary file
$tempExportFile = tempnam(sys_get_temp_dir(), 'mvs_excel_') . '.xlsx';
if (!copy($templatePath, $tempExportFile)) {
    http_response_code(500);
    die("Failed to create temporary export file.");
}

$zip = new ZipArchive();
if ($zip->open($tempExportFile) !== TRUE) {
    @unlink($tempExportFile);
    http_response_code(500);
    die("Failed to initialize Excel archive engine.");
}

$NS = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';

// -------------------------------------------------------------
// 1. Process Pipeline (sheet3.xml) if needed
// -------------------------------------------------------------
if ($targetType === 'pipelines' || $targetType === 'all') {
    $sheet3Xml = $zip->getFromName('xl/worksheets/sheet3.xml');
    if ($sheet3Xml !== false) {
        $doc3 = new DOMDocument();
        $doc3->loadXML($sheet3Xml);
        $xpath3 = new DOMXPath($doc3);
        $xpath3->registerNamespace('x', $NS);

        $pipelineColMap = [
            'B' => ['field' => 'sales_person', 'type' => 'text'],
            'C' => ['field' => 'project_name', 'type' => 'text'],
            'D' => ['field' => 'client', 'type' => 'text'],
            'E' => ['field' => 'main_contractor', 'type' => 'text'],
            'F' => ['field' => 'consultant', 'type' => 'text'],
            'G' => ['field' => 'scope_of_work', 'type' => 'text'],
            'H' => ['field' => 'date_received', 'type' => 'date'],
            'I' => ['field' => 'submission_date', 'type' => 'date'],
            'J' => ['field' => 'quotation_no', 'type' => 'text'],
            'K' => ['field' => 'quotation_status', 'type' => 'text'],
            'L' => ['field' => 'total_sar', 'type' => 'number'],
            'M' => ['field' => 'expected_closing', 'type' => 'date'],
            'N' => ['field' => 'quotation_valid_until', 'type' => 'date'],
            'O' => ['field' => 'contact_person', 'type' => 'text'],
            'P' => ['field' => 'contact_details', 'type' => 'text'],
            'Q' => ['field' => 'decision_status', 'type' => 'text'],
            'R' => ['field' => 'missing_info', 'type' => 'text'],
            'S' => ['field' => 'next_step', 'type' => 'text'],
            'T' => ['field' => 'follow_up_date', 'type' => 'date'],
            'U' => ['field' => 'notes', 'type' => 'text'],
            'V' => ['field' => 'additional_notes', 'type' => 'text']
        ];

        for ($r = 5; $r <= 104; $r++) {
            $idx = $r - 5;
            $record = isset($pipelineRows[$idx]) ? $pipelineRows[$idx] : null;

            $nodesA = $xpath3->query("//x:row[@r='$r']/x:c[@r='A$r']");
            if ($nodesA->length > 0) {
                $cA = $nodesA->item(0);
                setCellContent($doc3, $NS, $cA, $record ? ($idx + 1) : '', $record ? 'number' : 'text');
            }

            foreach ($pipelineColMap as $col => $info) {
                $cellRef = $col . $r;
                $nodes = $xpath3->query("//x:row[@r='$r']/x:c[@r='$cellRef']");
                if ($nodes->length > 0) {
                    $c = $nodes->item(0);
                    $val = $record ? ($record[$info['field']] ?? '') : '';
                    setCellContent($doc3, $NS, $c, $val, $info['type']);
                }
            }
        }
        $zip->addFromString('xl/worksheets/sheet3.xml', $doc3->saveXML());
    }
}

// -------------------------------------------------------------
// 2. Process Awarded Projects & Milestones (sheet4.xml) if needed
// -------------------------------------------------------------
if ($targetType === 'projects' || $targetType === 'all') {
    $sheet4Xml = $zip->getFromName('xl/worksheets/sheet4.xml');
    if ($sheet4Xml !== false) {
        $doc4 = new DOMDocument();
        $doc4->loadXML($sheet4Xml);
        $xpath4 = new DOMXPath($doc4);
        $xpath4->registerNamespace('x', $NS);

        $projectColMap = [
            'B' => ['field' => 'project_manager', 'type' => 'text'],
            'C' => ['field' => 'project_name', 'type' => 'text'],
            'D' => ['field' => 'customer', 'type' => 'text'],
            'E' => ['field' => 'po_status', 'type' => 'text'],
            'F' => ['field' => 'po_no', 'type' => 'text'],
            'G' => ['field' => 'po_date', 'type' => 'date'],
            'H' => ['field' => 'total_po_value', 'type' => 'number'],
            'I' => ['field' => 'expected_closing', 'type' => 'date'],
            'K' => ['field' => 'milestone_no', 'type' => 'text'],
            'L' => ['field' => 'milestone_desc', 'type' => 'text'],
            'M' => ['field' => 'milestone_value', 'type' => 'number'],
            'N' => ['field' => 'milestone_status', 'type' => 'text'],
            'O' => ['field' => 'technical_report', 'type' => 'text'],
            'Q' => ['field' => 'invoice_no', 'type' => 'text'],
            'R' => ['field' => 'invoice_date', 'type' => 'date'],
            'S' => ['field' => 'invoice_amount', 'type' => 'number'],
            'T' => ['field' => 'collection_date', 'type' => 'date'],
            'U' => ['field' => 'collected_amount', 'type' => 'number'],
            'V' => ['field' => 'collection_status', 'type' => 'text'],
            'Y' => ['field' => 'notes', 'type' => 'text'],
            'Z' => ['field' => 'additional_notes', 'type' => 'text']
        ];

        for ($r = 5; $r <= 104; $r++) {
            $idx = $r - 5;
            $record = isset($projectsRows[$idx]) ? $projectsRows[$idx] : null;

            $nodesA = $xpath4->query("//x:row[@r='$r']/x:c[@r='A$r']");
            if ($nodesA->length > 0) {
                $cA = $nodesA->item(0);
                setCellContent($doc4, $NS, $cA, $record ? ($idx + 1) : '', $record ? 'number' : 'text');
            }

            foreach ($projectColMap as $col => $info) {
                $cellRef = $col . $r;
                $nodes = $xpath4->query("//x:row[@r='$r']/x:c[@r='$cellRef']");
                if ($nodes->length > 0) {
                    $c = $nodes->item(0);
                    $val = $record ? ($record[$info['field']] ?? '') : '';
                    setCellContent($doc4, $NS, $c, $val, $info['type']);
                }
            }

            // Update cached values of formula columns (J, P, W, X) so they display live figures immediately
            $monthsVal = ($record && isset($record['months_to_close']) && is_numeric($record['months_to_close'])) ? $record['months_to_close'] : '';
            updateCellByRef($doc4, $xpath4, $NS, "J$r", $monthsVal, 'number');

            $invStatusVal = computeProjectInvoiceStatus($record);
            updateCellByRef($doc4, $xpath4, $NS, "P$r", $invStatusVal, 'text');

            $msVal = $record ? floatval($record['milestone_value'] ?? 0) : 0.0;
            $invAmt = $record ? floatval($record['invoice_amount'] ?? 0) : 0.0;
            $colAmt = $record ? floatval($record['collected_amount'] ?? 0) : 0.0;
            updateCellByRef($doc4, $xpath4, $NS, "W$r", $record ? max(0.0, $invAmt - $colAmt) : '', 'number');
            updateCellByRef($doc4, $xpath4, $NS, "X$r", $record ? max(0.0, $msVal - $invAmt) : '', 'number');
        }
        $zip->addFromString('xl/worksheets/sheet4.xml', $doc4->saveXML());
    }
}

// -------------------------------------------------------------
// 2b. Sync Sales Dashboard (sheet1.xml) cached values
// -------------------------------------------------------------
$pipelineSlice = array_slice($pipelineRows, 0, 100);
if ($targetType === 'pipelines' || $targetType === 'all') {
    $sheet1Xml = $zip->getFromName('xl/worksheets/sheet1.xml');
    if ($sheet1Xml !== false) {
        $doc1 = new DOMDocument();
        $doc1->loadXML($sheet1Xml);
        $xpath1 = new DOMXPath($doc1);
        $xpath1->registerNamespace('x', $NS);

        $totalActivePipeline = 0.0;
        $wonVal = 0.0;
        $lostVal = 0.0;
        $underPricingVal = 0.0;

        $statusesOrder = [
            11 => 'Information Gathering',
            12 => 'Under Review',
            13 => 'Pricing in Progress',
            14 => 'Quotation Submitted',
            15 => 'Won',
            16 => 'Lost',
            17 => 'On Hold'
        ];
        $statusStats = [];
        foreach ($statusesOrder as $rowNum => $stName) {
            $statusStats[$stName] = ['count' => 0, 'val' => 0.0, 'dates' => []];
        }

        $repsOrder = [
            23 => 'Nasir',
            24 => 'Ahmed',
            25 => 'Wael',
            26 => 'Asayil'
        ];
        $repStats = [];
        foreach ($repsOrder as $rowNum => $repName) {
            $repStats[strtolower($repName)] = ['count' => 0, 'val' => 0.0];
        }

        foreach ($pipelineSlice as $r) {
            $val = floatval($r['total_sar'] ?? 0);
            $ds = trim((string)($r['decision_status'] ?? ''));
            $sp = strtolower(trim((string)($r['sales_person'] ?? '')));

            $totalActivePipeline += $val;
            if ($ds === 'Won') {
                $wonVal += $val;
            } elseif ($ds === 'Lost') {
                $lostVal += $val;
            } elseif ($ds === 'Pricing in Progress' || $ds === 'Under Review') {
                $underPricingVal += $val;
            }

            if (isset($statusStats[$ds])) {
                $statusStats[$ds]['count']++;
                $statusStats[$ds]['val'] += $val;
                $expClosing = trim((string)($r['expected_closing'] ?? ''));
                if ($expClosing !== '') {
                    $ts = strtotime($expClosing);
                    if ($ts) {
                        $statusStats[$ds]['dates'][] = $ts;
                    }
                }
            }

            if (isset($repStats[$sp])) {
                $repStats[$sp]['count']++;
                $repStats[$sp]['val'] += $val;
            }
        }

        $winRate = (($wonVal + $lostVal) > 0) ? ($wonVal / ($wonVal + $lostVal)) : 0.0;
        updateCellByRef($doc1, $xpath1, $NS, 'B5', $totalActivePipeline, 'number');
        updateCellByRef($doc1, $xpath1, $NS, 'D5', $wonVal, 'number');
        updateCellByRef($doc1, $xpath1, $NS, 'F5', $underPricingVal, 'number');
        updateCellByRef($doc1, $xpath1, $NS, 'H5', $winRate, 'number');

        $totalStatusCount = 0;
        $totalStatusVal = 0.0;
        foreach ($statusStats as $st) {
            $totalStatusCount += $st['count'];
            $totalStatusVal += $st['val'];
        }

        foreach ($statusesOrder as $rowNum => $stName) {
            $st = $statusStats[$stName];
            $pct = ($totalStatusVal > 0) ? ($st['val'] / $totalStatusVal) : 0.0;
            $expText = '-';
            if (!empty($st['dates'])) {
                $minTs = min($st['dates']);
                $maxTs = max($st['dates']);
                $minStr = date('M Y', $minTs);
                $maxStr = date('M Y', $maxTs);
                $expText = ($minStr === $maxStr) ? $minStr : ($minStr . ' - ' . $maxStr);
            }
            updateCellByRef($doc1, $xpath1, $NS, "C$rowNum", $st['count'], 'number');
            updateCellByRef($doc1, $xpath1, $NS, "D$rowNum", $st['val'], 'number');
            updateCellByRef($doc1, $xpath1, $NS, "E$rowNum", $pct, 'number');
            updateCellByRef($doc1, $xpath1, $NS, "F$rowNum", $expText, 'text');
        }
        updateCellByRef($doc1, $xpath1, $NS, 'C18', $totalStatusCount, 'number');
        updateCellByRef($doc1, $xpath1, $NS, 'D18', $totalStatusVal, 'number');
        updateCellByRef($doc1, $xpath1, $NS, 'E18', ($totalStatusVal > 0 ? 1 : 0), 'number');

        $totalRepCount = 0;
        $totalRepVal = 0.0;
        foreach ($repStats as $rs) {
            $totalRepCount += $rs['count'];
            $totalRepVal += $rs['val'];
        }
        foreach ($repsOrder as $rowNum => $repName) {
            $rs = $repStats[strtolower($repName)];
            $pct = ($totalRepVal > 0) ? ($rs['val'] / $totalRepVal) : 0.0;
            updateCellByRef($doc1, $xpath1, $NS, "C$rowNum", $rs['count'], 'number');
            updateCellByRef($doc1, $xpath1, $NS, "D$rowNum", $rs['val'], 'number');
            updateCellByRef($doc1, $xpath1, $NS, "E$rowNum", $pct, 'number');
        }
        updateCellByRef($doc1, $xpath1, $NS, 'C27', $totalRepCount, 'number');
        updateCellByRef($doc1, $xpath1, $NS, 'D27', $totalRepVal, 'number');
        updateCellByRef($doc1, $xpath1, $NS, 'E27', ($totalRepVal > 0 ? 1 : 0), 'number');

        $zip->addFromString('xl/worksheets/sheet1.xml', $doc1->saveXML());
    }
}

// -------------------------------------------------------------
// 2c. Sync Projects Dashboard (sheet2.xml) & Lists (sheet5.xml)
// -------------------------------------------------------------
$projectsSlice = array_slice($projectsRows, 0, 100);
$projTotalMsVal = 0.0;
$projTotalInvoiced = 0.0;
$projTotalCollected = 0.0;
$distinctProjects = [];

$poStatusOrder = [
    11 => 'In Progress',
    12 => 'On Hold',
    13 => 'Completed',
    14 => 'Cancelled'
];
$poStats = [];
foreach ($poStatusOrder as $st) {
    $poStats[$st] = ['count' => 0, 'val' => 0.0];
}

$invStatusOrder = [
    20 => 'Not Invoiced',
    21 => 'Partially Invoiced',
    22 => 'Fully Invoiced',
    23 => 'Overdue'
];
$invStats = [];
foreach ($invStatusOrder as $st) {
    $invStats[$st] = ['count' => 0, 'val' => 0.0];
}

$milestone123 = [
    'Milestone 1' => ['invoiced' => 0.0, 'collected' => 0.0, 'pending' => 0.0],
    'Milestone 2' => ['invoiced' => 0.0, 'collected' => 0.0, 'pending' => 0.0],
    'Milestone 3' => ['invoiced' => 0.0, 'collected' => 0.0, 'pending' => 0.0]
];

foreach ($projectsSlice as $r) {
    $pName = trim((string)($r['project_name'] ?? ''));
    if ($pName !== '' && !in_array($pName, $distinctProjects, true)) {
        $distinctProjects[] = $pName;
    }

    $msVal = floatval($r['milestone_value'] ?? 0);
    $invAmt = floatval($r['invoice_amount'] ?? 0);
    $colAmt = floatval($r['collected_amount'] ?? 0);
    $pendAmt = max(0.0, $invAmt - $colAmt);

    $projTotalMsVal += $msVal;
    $projTotalInvoiced += $invAmt;
    $projTotalCollected += $colAmt;

    $poSt = trim((string)($r['po_status'] ?? ''));
    if (isset($poStats[$poSt])) {
        $poStats[$poSt]['count']++;
        $poStats[$poSt]['val'] += $msVal;
    }

    $invSt = computeProjectInvoiceStatus($r);
    if (isset($invStats[$invSt])) {
        $invStats[$invSt]['count']++;
        $invStats[$invSt]['val'] += $msVal;
    }

    $msNo = trim((string)($r['milestone_no'] ?? ''));
    if (isset($milestone123[$msNo])) {
        $milestone123[$msNo]['invoiced'] += $invAmt;
        $milestone123[$msNo]['collected'] += $colAmt;
        $milestone123[$msNo]['pending'] += $pendAmt;
    }
}

$projBacklog = max(0.0, $projTotalMsVal - $projTotalInvoiced);
$projPendingCol = max(0.0, $projTotalInvoiced - $projTotalCollected);

if ($targetType === 'projects' || $targetType === 'all') {
    $sheet2Xml = $zip->getFromName('xl/worksheets/sheet2.xml');
    if ($sheet2Xml !== false) {
        $doc2 = new DOMDocument();
        $doc2->loadXML($sheet2Xml);
        $xpath2 = new DOMXPath($doc2);
        $xpath2->registerNamespace('x', $NS);

        // Reset C3 project selector from template sample to 'All Projects'
        updateCellByRef($doc2, $xpath2, $NS, 'C3', 'All Projects', 'text', false);

        updateCellByRef($doc2, $xpath2, $NS, 'B5', $projTotalMsVal, 'number');
        updateCellByRef($doc2, $xpath2, $NS, 'D5', $projTotalInvoiced, 'number');
        updateCellByRef($doc2, $xpath2, $NS, 'F5', $projBacklog, 'number');
        updateCellByRef($doc2, $xpath2, $NS, 'H5', $projTotalCollected, 'number');
        updateCellByRef($doc2, $xpath2, $NS, 'J5', $projPendingCol, 'number');

        $totalPoCount = 0;
        $totalPoRowVal = 0.0;
        foreach ($poStats as $ps) {
            $totalPoCount += $ps['count'];
            $totalPoRowVal += $ps['val'];
        }
        $sumPoPct = 0.0;
        foreach ($poStatusOrder as $rowNum => $stName) {
            $ps = $poStats[$stName];
            $pct = ($totalPoCount > 0) ? ($ps['count'] / $totalPoCount) : 0.0;
            $sumPoPct += $pct;
            updateCellByRef($doc2, $xpath2, $NS, "C$rowNum", $ps['count'], 'number');
            updateCellByRef($doc2, $xpath2, $NS, "D$rowNum", $ps['val'], 'number');
            updateCellByRef($doc2, $xpath2, $NS, "E$rowNum", $pct, 'number');
        }
        updateCellByRef($doc2, $xpath2, $NS, 'C15', $totalPoCount, 'number');
        updateCellByRef($doc2, $xpath2, $NS, 'D15', $totalPoRowVal, 'number');
        updateCellByRef($doc2, $xpath2, $NS, 'E15', ($totalPoCount > 0 ? $sumPoPct : 0), 'number');

        $totalInvCount = 0;
        $totalInvRowVal = 0.0;
        foreach ($invStats as $is) {
            $totalInvCount += $is['count'];
            $totalInvRowVal += $is['val'];
        }
        $sumInvPct = 0.0;
        foreach ($invStatusOrder as $rowNum => $stName) {
            $is = $invStats[$stName];
            $pct = ($totalInvRowVal > 0) ? ($is['val'] / $totalInvRowVal) : 0.0;
            $sumInvPct += $pct;
            updateCellByRef($doc2, $xpath2, $NS, "C$rowNum", $is['count'], 'number');
            updateCellByRef($doc2, $xpath2, $NS, "D$rowNum", $is['val'], 'number');
            updateCellByRef($doc2, $xpath2, $NS, "E$rowNum", $pct, 'number');
        }
        updateCellByRef($doc2, $xpath2, $NS, 'C24', $totalInvCount, 'number');
        updateCellByRef($doc2, $xpath2, $NS, 'D24', $totalInvRowVal, 'number');
        updateCellByRef($doc2, $xpath2, $NS, 'E24', ($totalInvRowVal > 0 ? $sumInvPct : 0), 'number');

        updateCellByRef($doc2, $xpath2, $NS, 'D30', $projTotalCollected, 'number');
        updateCellByRef($doc2, $xpath2, $NS, 'E30', ($projTotalMsVal > 0 ? ($projTotalCollected / $projTotalMsVal) : 0), 'number');
        updateCellByRef($doc2, $xpath2, $NS, 'D31', $projPendingCol, 'number');
        updateCellByRef($doc2, $xpath2, $NS, 'E31', ($projTotalMsVal > 0 ? ($projPendingCol / $projTotalMsVal) : 0), 'number');
        updateCellByRef($doc2, $xpath2, $NS, 'D32', $projBacklog, 'number');
        updateCellByRef($doc2, $xpath2, $NS, 'E32', ($projTotalMsVal > 0 ? ($projBacklog / $projTotalMsVal) : 0), 'number');
        updateCellByRef($doc2, $xpath2, $NS, 'D33', $projTotalInvoiced, 'number');
        updateCellByRef($doc2, $xpath2, $NS, 'E33', ($projTotalMsVal > 0 ? ($projTotalInvoiced / $projTotalMsVal) : 0), 'number');
        updateCellByRef($doc2, $xpath2, $NS, 'D34', $projTotalMsVal, 'number');
        updateCellByRef($doc2, $xpath2, $NS, 'E34', 1, 'number');

        $zip->addFromString('xl/worksheets/sheet2.xml', $doc2->saveXML());
    }
}

// Update Lists (sheet5.xml) so Project Selector dropdown & chart helper ranges stay in sync
$sheet5Xml = $zip->getFromName('xl/worksheets/sheet5.xml');
if ($sheet5Xml !== false) {
    $doc5 = new DOMDocument();
    $doc5->loadXML($sheet5Xml);
    $xpath5 = new DOMXPath($doc5);
    $xpath5->registerNamespace('x', $NS);

    updateCellByRef($doc5, $xpath5, $NS, 'I5', 'All Projects', 'text', false);
    for ($i = 0; $i < 20; $i++) {
        $rowNum = 6 + $i;
        $pVal = isset($distinctProjects[$i]) ? $distinctProjects[$i] : '';
        updateCellByRef($doc5, $xpath5, $NS, "I$rowNum", $pVal, 'text', false);
    }

    $scopeDenom = $projTotalInvoiced + $projBacklog;
    $billedPctLabel = 'Billed Scope (' . number_format($scopeDenom > 0 ? ($projTotalInvoiced / $scopeDenom) * 100 : 0, 1) . '%)';
    $unbilledPctLabel = 'Unbilled PO Balance (' . number_format($scopeDenom > 0 ? ($projBacklog / $scopeDenom) * 100 : 0, 1) . '%)';
    updateCellByRef($doc5, $xpath5, $NS, 'X5', $projTotalInvoiced, 'number');
    updateCellByRef($doc5, $xpath5, $NS, 'X6', $projBacklog, 'number');
    updateCellByRef($doc5, $xpath5, $NS, 'W5', $billedPctLabel, 'text');
    updateCellByRef($doc5, $xpath5, $NS, 'W6', $unbilledPctLabel, 'text');

    $msRowMap = [10 => 'Milestone 1', 11 => 'Milestone 2', 12 => 'Milestone 3'];
    foreach ($msRowMap as $rowNum => $msKey) {
        updateCellByRef($doc5, $xpath5, $NS, "W$rowNum", '', 'number');
        updateCellByRef($doc5, $xpath5, $NS, "X$rowNum", $milestone123[$msKey]['invoiced'], 'number');
        updateCellByRef($doc5, $xpath5, $NS, "Y$rowNum", $milestone123[$msKey]['collected'], 'number');
        updateCellByRef($doc5, $xpath5, $NS, "Z$rowNum", $milestone123[$msKey]['pending'], 'number');
    }

    $zip->addFromString('xl/worksheets/sheet5.xml', $doc5->saveXML());
}

// -------------------------------------------------------------
// 3. Update workbook calculation properties & filter sheets
// -------------------------------------------------------------
$wbXml = $zip->getFromName('xl/workbook.xml');
if ($wbXml !== false) {
    $docWb = new DOMDocument();
    $docWb->loadXML($wbXml);

    $calcPrList = $docWb->getElementsByTagName('calcPr');
    if ($calcPrList->length > 0) {
        $calcPr = $calcPrList->item(0);
        $calcPr->setAttribute('fullCalcOnLoad', '1');
        $calcPr->setAttribute('forceFullCalc', '1');
    }

    $sheetsParent = $docWb->getElementsByTagName('sheets')->item(0);
    if ($sheetsParent) {
        $sheetsToRemove = [];
        if ($targetType === 'pipelines') {
            $sheetsToRemove = ['Projects Dashboard', 'Projects'];
        } elseif ($targetType === 'projects') {
            $sheetsToRemove = ['Sales Dashboard', 'Pipeline'];
        }

        foreach (iterator_to_array($sheetsParent->childNodes) as $node) {
            if ($node instanceof DOMElement && in_array($node->getAttribute('name'), $sheetsToRemove)) {
                $sheetsParent->removeChild($node);
            }
        }
    }

    $zip->addFromString('xl/workbook.xml', $docWb->saveXML());
}

$zip->deleteName('xl/calcChain.xml');
$zip->close();

// -------------------------------------------------------------
// 4. Determine Download Filename
// -------------------------------------------------------------
if ($targetType === 'pipelines') {
    $downloadFilename = "MVS PipeLines Tracking.xlsx";
} elseif ($targetType === 'projects') {
    $downloadFilename = "MVS Projects Tracking.xlsx";
} else {
    $downloadFilename = "MVS Master Project Tracking.xlsx";
}

header('Content-Description: File Transfer');
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $downloadFilename . '"');
header('Content-Transfer-Encoding: binary');
header('Expires: 0');
header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
header('Pragma: public');
header('Content-Length: ' . filesize($tempExportFile));

while (ob_get_level()) {
    ob_end_clean();
}

readfile($tempExportFile);
@unlink($tempExportFile);
exit;
