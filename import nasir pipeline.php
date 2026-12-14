<?php
// MVS Project Pulse - Diff-Only Smart Sync for Nasir (Sales Pipeline Register)
require_once __DIR__ . '/db.php';
header('Content-Type: text/html; charset=utf-8');

$pdo = Database::getConnection();
$message = '';
$status = '';
$updated = 0;
$inserted = 0;
$skipped = 0;

$rows = [
    [
        'excel_no' => 1,
        'sales_person' => 'Nasir',
        'project_name' => '',
        'client' => 'ECCA Group',
        'main_contractor' => 'AL ZAHRA AL MASREH AL WALA Company (ECCA Group)',
        'consultant' => 'NA',
        'scope_of_work' => 'Jetting V 2 , NE',
        'date_received' => '2026-06-21',
        'submission_date' => '2026-06-24',
        'quotation_no' => '1714',
        'quotation_status' => 'On Hold',
        'total_sar' => 152000.00,
        'expected_closing' => null,
        'quotation_valid_until' => null,
        'contact_person' => 'Mr. Ahmad',
        'contact_details' => '592834307',
        'decision_status' => 'On Hold',
        'missing_info' => '',
        'next_step' => '',
        'follow_up_date' => '2026-12-15',
        'notes' => '',
        'additional_notes' => 'The project is currently on hold from the client\'s side. I am still following up for further updates.'
    ],
    [
        'excel_no' => 2,
        'sales_person' => 'Nasir',
        'project_name' => 'O&M of Telecom systems at Jubail',
        'client' => 'Royal Commisison',
        'main_contractor' => 'Seder Group',
        'consultant' => 'NA',
        'scope_of_work' => 'Fiber Optic Cable 12CORE G657A Green MEFC',
        'date_received' => '2026-07-01',
        'submission_date' => '2026-06-04',
        'quotation_no' => '1665',
        'quotation_status' => 'Closed',
        'total_sar' => 27600.00,
        'expected_closing' => null,
        'quotation_valid_until' => null,
        'contact_person' => 'Mr. Faisal',
        'contact_details' => '534909940',
        'decision_status' => 'Won',
        'missing_info' => '',
        'next_step' => '',
        'follow_up_date' => null,
        'notes' => '',
        'additional_notes' => 'The PO has been closed following the successful delivery of the materials and submission of the invoice.'
    ],
    [
        'excel_no' => 3,
        'sales_person' => 'Nasir',
        'project_name' => 'O&M of Telecom systems at Jubail',
        'client' => 'Royal Commisison',
        'main_contractor' => 'Seder Group',
        'consultant' => 'NA',
        'scope_of_work' => 'TOA Consumables  Mosque at RC facilities.',
        'date_received' => '2026-09-05',
        'submission_date' => '2026-07-27',
        'quotation_no' => '1769',
        'quotation_status' => 'Closed',
        'total_sar' => 8958.50,
        'expected_closing' => null,
        'quotation_valid_until' => null,
        'contact_person' => 'Mr. Faisal',
        'contact_details' => '534909940',
        'decision_status' => 'Won',
        'missing_info' => '',
        'next_step' => '',
        'follow_up_date' => null,
        'notes' => '',
        'additional_notes' => 'The PO has been closed following the successful delivery of the materials and submission of the invoice.'
    ],
    [
        'excel_no' => 4,
        'sales_person' => 'Nasir',
        'project_name' => 'O&M of Telecom systems at Jubail',
        'client' => 'Royal Commisison',
        'main_contractor' => 'Seder Group',
        'consultant' => 'NA',
        'scope_of_work' => 'TOA Spare parts  Mosque at RC facilities.',
        'date_received' => '2026-09-07',
        'submission_date' => '2026-07-28',
        'quotation_no' => '1809',
        'quotation_status' => 'Closed',
        'total_sar' => 78717.50,
        'expected_closing' => null,
        'quotation_valid_until' => null,
        'contact_person' => 'Mr. Faisal',
        'contact_details' => '534909940',
        'decision_status' => 'Won',
        'missing_info' => '',
        'next_step' => '',
        'follow_up_date' => null,
        'notes' => '',
        'additional_notes' => 'The PO has been closed following the successful delivery of the materials and submission of the invoice.'
    ],
    [
        'excel_no' => 5,
        'sales_person' => 'Nasir',
        'project_name' => 'Dirriyah',
        'client' => 'Al-Seif',
        'main_contractor' => 'Al-Seif',
        'consultant' => 'NA',
        'scope_of_work' => 'Hikvision Thermal Cameras.',
        'date_received' => '2026-09-03',
        'submission_date' => '2026-09-10',
        'quotation_no' => '1890',
        'quotation_status' => 'On Hold',
        'total_sar' => 83662.50,
        'expected_closing' => null,
        'quotation_valid_until' => null,
        'contact_person' => 'Mr.Ikram',
        'contact_details' => '598424345',
        'decision_status' => 'On Hold',
        'missing_info' => '',
        'next_step' => '',
        'follow_up_date' => '2026-12-25',
        'notes' => '',
        'additional_notes' => 'The project is currently on hold from the client\'s side. I am still following up for further updates.'
    ],
    [
        'excel_no' => 6,
        'sales_person' => 'Nasir',
        'project_name' => 'EMERALD Village Residential Compound',
        'client' => 'EMERALD Village Residential Compound',
        'main_contractor' => 'EMERALD Village Residential Compound',
        'consultant' => 'NA',
        'scope_of_work' => 'Hikvision Bullet Cameras.',
        'date_received' => '2026-09-22',
        'submission_date' => '2026-09-22',
        'quotation_no' => '1892',
        'quotation_status' => 'On Hold',
        'total_sar' => 59536.65,
        'expected_closing' => null,
        'quotation_valid_until' => null,
        'contact_person' => 'Mr.Bilal',
        'contact_details' => '546612722',
        'decision_status' => 'On Hold',
        'missing_info' => '',
        'next_step' => '',
        'follow_up_date' => null,
        'notes' => '',
        'additional_notes' => 'The project is currently on hold from the client\'s side. I am still following up for further updates.'
    ],
    [
        'excel_no' => 7,
        'sales_person' => 'Nasir',
        'project_name' => 'Seven Entertainment',
        'client' => 'Seven Entertainment',
        'main_contractor' => 'EEC Emaar Executive',
        'consultant' => 'NA',
        'scope_of_work' => 'Air Conditioning consumables.',
        'date_received' => '2026-10-07',
        'submission_date' => '2026-09-27',
        'quotation_no' => '1902',
        'quotation_status' => 'Closed',
        'total_sar' => 86671.31,
        'expected_closing' => null,
        'quotation_valid_until' => null,
        'contact_person' => 'Mr. Parwez',
        'contact_details' => '596449134',
        'decision_status' => 'Won',
        'missing_info' => '',
        'next_step' => '',
        'follow_up_date' => null,
        'notes' => '',
        'additional_notes' => 'The PO has been closed following the successful delivery of the materials and submission of the invoice.'
    ],
    [
        'excel_no' => 8,
        'sales_person' => 'Nasir',
        'project_name' => 'Al- Diqah Project',
        'client' => 'EEC Emaar Executive',
        'main_contractor' => 'EEC Emaar Executive',
        'consultant' => 'NA',
        'scope_of_work' => 'Air Conditioner & consumables.',
        'date_received' => '2026-10-25',
        'submission_date' => '2026-10-18',
        'quotation_no' => '1962',
        'quotation_status' => 'Closed',
        'total_sar' => 12990.40,
        'expected_closing' => null,
        'quotation_valid_until' => null,
        'contact_person' => 'Mr. Parwez',
        'contact_details' => '596449134',
        'decision_status' => 'Won',
        'missing_info' => '',
        'next_step' => '',
        'follow_up_date' => null,
        'notes' => '',
        'additional_notes' => 'The PO has been closed following the successful delivery of the materials and submission of the invoice.'
    ],
    [
        'excel_no' => 9,
        'sales_person' => 'Nasir',
        'project_name' => 'Seven Entertainment  Shapurji',
        'client' => 'Shapurji',
        'main_contractor' => 'EEC Emaar Executive',
        'consultant' => 'NA',
        'scope_of_work' => 'Fiber Testing Supervision',
        'date_received' => '2026-10-28',
        'submission_date' => '2026-10-18',
        'quotation_no' => 'PI # 96',
        'quotation_status' => 'Closed',
        'total_sar' => 10838.75,
        'expected_closing' => null,
        'quotation_valid_until' => null,
        'contact_person' => 'Mr. Parwez',
        'contact_details' => '596449134',
        'decision_status' => 'Won',
        'missing_info' => '',
        'next_step' => '',
        'follow_up_date' => null,
        'notes' => '',
        'additional_notes' => 'The job has been successfully completed following the testing. It is now under the testing report submission stage.'
    ],
    [
        'excel_no' => 10,
        'sales_person' => 'Nasir',
        'project_name' => 'STC Project Aljouf Region',
        'client' => 'EEC Emaar Executive',
        'main_contractor' => 'EEC Emaar Executive',
        'consultant' => 'NA',
        'scope_of_work' => 'Cable Ladder & Accesseries',
        'date_received' => '2026-11-11',
        'submission_date' => '2026-10-26',
        'quotation_no' => '1982',
        'quotation_status' => 'Closed',
        'total_sar' => 35798.94,
        'expected_closing' => null,
        'quotation_valid_until' => null,
        'contact_person' => 'Mr. Parwez',
        'contact_details' => '596449134',
        'decision_status' => 'Won',
        'missing_info' => '',
        'next_step' => '',
        'follow_up_date' => null,
        'notes' => '',
        'additional_notes' => 'The PO has been closed following the successful delivery of the materials and submission of the invoice.'
    ],
    [
        'excel_no' => 11,
        'sales_person' => 'Nasir',
        'project_name' => 'STC Project Khamis Mushit Region',
        'client' => 'EEC Emaar Executive',
        'main_contractor' => 'EEC Emaar Executive',
        'consultant' => 'NA',
        'scope_of_work' => 'Cable Ladder & Accesseries',
        'date_received' => '2026-11-09',
        'submission_date' => '2026-10-15',
        'quotation_no' => '2012',
        'quotation_status' => 'Closed',
        'total_sar' => 33540.90,
        'expected_closing' => null,
        'quotation_valid_until' => null,
        'contact_person' => 'Mr. Parwez',
        'contact_details' => '596449134',
        'decision_status' => 'Won',
        'missing_info' => '',
        'next_step' => '',
        'follow_up_date' => null,
        'notes' => '',
        'additional_notes' => 'The PO has been closed following the successful delivery of the materials and submission of the invoice.'
    ],
    [
        'excel_no' => 12,
        'sales_person' => 'Nasir',
        'project_name' => 'STC MS',
        'client' => 'MME',
        'main_contractor' => 'MME',
        'consultant' => 'NA',
        'scope_of_work' => 'MPO Cables',
        'date_received' => '2026-11-09',
        'submission_date' => '2026-11-11',
        'quotation_no' => 'Manaual',
        'quotation_status' => 'Not Approved',
        'total_sar' => 1178.75,
        'expected_closing' => null,
        'quotation_valid_until' => null,
        'contact_person' => 'Mr. Zillur Rahman',
        'contact_details' => '510486217',
        'decision_status' => null,
        'missing_info' => '',
        'next_step' => '',
        'follow_up_date' => '2026-12-25',
        'notes' => '',
        'additional_notes' => 'Its still under review.'
    ],
    [
        'excel_no' => 13,
        'sales_person' => 'Nasir',
        'project_name' => 'STC MS',
        'client' => 'MME',
        'main_contractor' => 'MME',
        'consultant' => 'NA',
        'scope_of_work' => 'Patch Cords',
        'date_received' => '2026-11-04',
        'submission_date' => '2026-10-28',
        'quotation_no' => 'Manaual',
        'quotation_status' => 'Approved',
        'total_sar' => 19560.64,
        'expected_closing' => null,
        'quotation_valid_until' => null,
        'contact_person' => 'Mr. Zillur Rahman',
        'contact_details' => '510486217',
        'decision_status' => 'Won',
        'missing_info' => '',
        'next_step' => '',
        'follow_up_date' => null,
        'notes' => '',
        'additional_notes' => 'Po material is under delivery process.'
    ],
    [
        'excel_no' => 14,
        'sales_person' => 'Nasir',
        'project_name' => 'STC MS',
        'client' => 'MME',
        'main_contractor' => 'MME',
        'consultant' => 'NA',
        'scope_of_work' => 'Viavi Tools, OTDR,Power Meter, Comway Splicing machine Argus test tools',
        'date_received' => '2026-10-27',
        'submission_date' => '2026-10-28',
        'quotation_no' => 'Manaual',
        'quotation_status' => 'Not Approved',
        'total_sar' => 1009694.25,
        'expected_closing' => null,
        'quotation_valid_until' => null,
        'contact_person' => 'Mr. Zillur Rahman',
        'contact_details' => '510486217',
        'decision_status' => null,
        'missing_info' => '',
        'next_step' => '',
        'follow_up_date' => '2026-12-13',
        'notes' => 'MME procurement feedback our prices are higher but I am chasing them if they will confirm a Po. We  will see additional discount on this. I will meet them today.',
        'additional_notes' => 'MME procurement feedback our prices are higher but I am chasing them if they will confirm a Po. We  will see additional discount on this. I will meet them today.'
    ],
    [
        'excel_no' => 15,
        'sales_person' => 'Nasir',
        'project_name' => 'STC MS',
        'client' => 'MME',
        'main_contractor' => 'MME',
        'consultant' => 'NA',
        'scope_of_work' => 'MS Consumables Items.',
        'date_received' => '2026-11-03',
        'submission_date' => '2026-10-19',
        'quotation_no' => '1971',
        'quotation_status' => 'Approved',
        'total_sar' => 88051.76,
        'expected_closing' => null,
        'quotation_valid_until' => null,
        'contact_person' => 'Mr. Zillur Rahman',
        'contact_details' => '510486217',
        'decision_status' => 'Won',
        'missing_info' => '',
        'next_step' => '',
        'follow_up_date' => null,
        'notes' => '',
        'additional_notes' => 'Po material is under delivery process.'
    ],
    [
        'excel_no' => 16,
        'sales_person' => 'Nasir',
        'project_name' => '',
        'client' => 'Saudi Net Link',
        'main_contractor' => 'Saudi Net Link',
        'consultant' => 'NA',
        'scope_of_work' => 'Viavi Tools ONA800,MTS 5800 Comayway fiber splicing machine.',
        'date_received' => '2026-10-08',
        'submission_date' => '2026-10-12',
        'quotation_no' => 'Manaual',
        'quotation_status' => null,
        'total_sar' => 308748.36,
        'expected_closing' => null,
        'quotation_valid_until' => null,
        'contact_person' => 'Mr. Abdulellah',
        'contact_details' => '505913122',
        'decision_status' => 'Quotation Submitted',
        'missing_info' => '',
        'next_step' => '',
        'follow_up_date' => '2026-12-15',
        'notes' => '',
        'additional_notes' => 'Its still under review. I am following up with them.'
    ],
    [
        'excel_no' => 17,
        'sales_person' => 'Nasir',
        'project_name' => 'STC MS',
        'client' => 'MME',
        'main_contractor' => 'MME',
        'consultant' => 'NA',
        'scope_of_work' => 'Project Consumables Items.',
        'date_received' => '2026-10-29',
        'submission_date' => '2026-11-03',
        'quotation_no' => '1991',
        'quotation_status' => 'Approved',
        'total_sar' => 106406.05,
        'expected_closing' => null,
        'quotation_valid_until' => null,
        'contact_person' => 'Mr. Zillur Rahman',
        'contact_details' => '510486217',
        'decision_status' => 'Won',
        'missing_info' => '',
        'next_step' => '',
        'follow_up_date' => null,
        'notes' => '',
        'additional_notes' => 'Payment is under process.'
    ],
    [
        'excel_no' => 18,
        'sales_person' => 'Nasir',
        'project_name' => 'Dark Fiber',
        'client' => 'MOI',
        'main_contractor' => 'Awtad Al Tameria Contracting',
        'consultant' => 'NA',
        'scope_of_work' => 'Viavi Tools, OTDR,Power Meter, Light Source',
        'date_received' => '2026-11-16',
        'submission_date' => '2026-11-20',
        'quotation_no' => 'Manaual',
        'quotation_status' => null,
        'total_sar' => 1306963.30,
        'expected_closing' => null,
        'quotation_valid_until' => null,
        'contact_person' => 'Tariq',
        'contact_details' => '570180445',
        'decision_status' => null,
        'missing_info' => '',
        'next_step' => '',
        'follow_up_date' => '2026-12-15',
        'notes' => 'Its in the bidding Stage.',
        'additional_notes' => 'Its still under review. I have request a technical meeting with them.'
    ],
    [
        'excel_no' => 19,
        'sales_person' => 'Nasir',
        'project_name' => 'Seven',
        'client' => 'EEC Emaar Executive',
        'main_contractor' => 'EEC Emaar Executive',
        'consultant' => 'NA',
        'scope_of_work' => 'Rechargeable AGM VRLA Battery',
        'date_received' => '2026-11-21',
        'submission_date' => '2026-11-22',
        'quotation_no' => '2040',
        'quotation_status' => null,
        'total_sar' => 7728.00,
        'expected_closing' => null,
        'quotation_valid_until' => null,
        'contact_person' => 'Mr. Parwez',
        'contact_details' => '596449134',
        'decision_status' => 'Quotation Submitted',
        'missing_info' => '',
        'next_step' => '',
        'follow_up_date' => null,
        'notes' => '',
        'additional_notes' => 'Its still under review.'
    ],
    [
        'excel_no' => 20,
        'sales_person' => 'Nasir',
        'project_name' => 'EMERALD Village Residential Compound',
        'client' => 'EMERALD Village Residential Compound',
        'main_contractor' => 'EMERALD Village Residential Compound',
        'consultant' => 'NA',
        'scope_of_work' => 'Hikvision Bullet Cameras.',
        'date_received' => '2026-11-21',
        'submission_date' => '2026-11-26',
        'quotation_no' => '2050',
        'quotation_status' => null,
        'total_sar' => 52820.00,
        'expected_closing' => null,
        'quotation_valid_until' => null,
        'contact_person' => 'Mr.Bilal',
        'contact_details' => '546612722',
        'decision_status' => 'Quotation Submitted',
        'missing_info' => '',
        'next_step' => '',
        'follow_up_date' => null,
        'notes' => '',
        'additional_notes' => 'Its still under review.'
    ],
    [
        'excel_no' => 21,
        'sales_person' => 'Nasir',
        'project_name' => 'O&M of Telecom systems at Jubail',
        'client' => 'Royal Commisison',
        'main_contractor' => 'Seder Group',
        'consultant' => 'NA',
        'scope_of_work' => 'Planet Media Converter',
        'date_received' => '2026-11-22',
        'submission_date' => '2026-11-24',
        'quotation_no' => '2055',
        'quotation_status' => null,
        'total_sar' => 8050.00,
        'expected_closing' => null,
        'quotation_valid_until' => null,
        'contact_person' => 'Mr. Faisal',
        'contact_details' => '534909940',
        'decision_status' => 'Quotation Submitted',
        'missing_info' => '',
        'next_step' => '',
        'follow_up_date' => '2026-12-15',
        'notes' => '',
        'additional_notes' => 'Its still under RC review.'
    ],
    [
        'excel_no' => 22,
        'sales_person' => 'Nasir',
        'project_name' => 'Business Circle',
        'client' => 'Business Circle',
        'main_contractor' => 'Business Circle',
        'consultant' => 'NA',
        'scope_of_work' => 'OTDR ONA 800 A & MTS  accesseries',
        'date_received' => '2026-10-12',
        'submission_date' => '2026-10-18',
        'quotation_no' => '1967',
        'quotation_status' => 'Approved',
        'total_sar' => 133761.23,
        'expected_closing' => null,
        'quotation_valid_until' => null,
        'contact_person' => 'Mr. Farooq Baig',
        'contact_details' => '531428049',
        'decision_status' => 'Won',
        'missing_info' => '',
        'next_step' => '',
        'follow_up_date' => null,
        'notes' => 'Mr. Salman contact.',
        'additional_notes' => 'Partial delivered & remaining delivery last week of January.'
    ],
    [
        'excel_no' => 23,
        'sales_person' => 'Nasir',
        'project_name' => 'Seven',
        'client' => 'EEC Emaar Executive',
        'main_contractor' => 'EEC Emaar Executive',
        'consultant' => 'NA',
        'scope_of_work' => 'Out Door Fan Motor',
        'date_received' => '2026-12-01',
        'submission_date' => '2026-12-02',
        'quotation_no' => '2070',
        'quotation_status' => null,
        'total_sar' => 11672.50,
        'expected_closing' => null,
        'quotation_valid_until' => null,
        'contact_person' => 'Mr. Parwez',
        'contact_details' => '596449134',
        'decision_status' => 'Quotation Submitted',
        'missing_info' => '',
        'next_step' => '',
        'follow_up_date' => '2026-12-10',
        'notes' => '',
        'additional_notes' => 'It is still under peoject review.'
    ],
    [
        'excel_no' => 24,
        'sales_person' => 'Nasir',
        'project_name' => 'Seven',
        'client' => 'EEC Emaar Executive',
        'main_contractor' => 'EEC Emaar Executive',
        'consultant' => 'NA',
        'scope_of_work' => 'Fiber Testing Supervision',
        'date_received' => '2026-12-02',
        'submission_date' => '2026-12-03',
        'quotation_no' => '2075',
        'quotation_status' => null,
        'total_sar' => 8050.00,
        'expected_closing' => null,
        'quotation_valid_until' => null,
        'contact_person' => 'Mr. Parwez',
        'contact_details' => '596449134',
        'decision_status' => 'Won',
        'missing_info' => '',
        'next_step' => '',
        'follow_up_date' => '2026-12-14',
        'notes' => '',
        'additional_notes' => ''
    ],
    [
        'excel_no' => 25,
        'sales_person' => 'Nasir',
        'project_name' => 'Seven',
        'client' => 'EEC Emaar Executive',
        'main_contractor' => 'EEC Emaar Executive',
        'consultant' => 'NA',
        'scope_of_work' => 'Consumables Items Cable Srew Bolts Lugs',
        'date_received' => '2026-12-06',
        'submission_date' => '2026-12-08',
        'quotation_no' => '2092',
        'quotation_status' => null,
        'total_sar' => 4782.88,
        'expected_closing' => null,
        'quotation_valid_until' => null,
        'contact_person' => 'Mr. Parwez',
        'contact_details' => '596449134',
        'decision_status' => 'Quotation Submitted',
        'missing_info' => '',
        'next_step' => '',
        'follow_up_date' => '2026-12-14',
        'notes' => '',
        'additional_notes' => 'It is still under peoject review.'
    ],
    [
        'excel_no' => 26,
        'sales_person' => 'Nasir',
        'project_name' => 'Seven',
        'client' => 'EEC Emaar Executive',
        'main_contractor' => 'EEC Emaar Executive',
        'consultant' => 'NA',
        'scope_of_work' => 'Consumables Items Cable Srew Bolts Lugs electrical tapes',
        'date_received' => '2026-12-06',
        'submission_date' => '2026-12-08',
        'quotation_no' => '2093',
        'quotation_status' => null,
        'total_sar' => 15901.09,
        'expected_closing' => null,
        'quotation_valid_until' => null,
        'contact_person' => 'Mr. Parwez',
        'contact_details' => '596449134',
        'decision_status' => 'Quotation Submitted',
        'missing_info' => '',
        'next_step' => '',
        'follow_up_date' => '2026-12-14',
        'notes' => '',
        'additional_notes' => 'It is still under peoject review.'
    ]
];

$totalPipelineVal = 0.0;
foreach ($rows as $r) {
    $totalPipelineVal += floatval($r['total_sar']);
}

/**
 * Matches an Excel row to an existing Nasir row in v4_pipeline without deleting any records.
 * Returns the full DB row associative array so we can detect field-level changes.
 */
function findExistingNasirRow(PDO $pdo, array $r): ?array {
    $qNo = trim((string)($r['quotation_no'] ?? ''));
    $qLower = strtolower($qNo);
    $placeholders = ['', 'manaual', 'manual', 'na', 'n/a', '-'];

    if (!in_array($qLower, $placeholders, true)) {
        $stmt = $pdo->prepare("
            SELECT * FROM v4_pipeline
            WHERE LOWER(TRIM(sales_person)) = 'nasir'
              AND LOWER(TRIM(COALESCE(quotation_no, ''))) = LOWER(TRIM(?))
            ORDER BY id ASC LIMIT 1
        ");
        $stmt->execute([$qNo]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            return $row;
        }
    }

    $client = trim((string)($r['client'] ?? ''));
    $dateRec = trim((string)($r['date_received'] ?? ''));
    $subDate = trim((string)($r['submission_date'] ?? ''));
    $totalSar = floatval($r['total_sar'] ?? 0);

    // Match manual/blank quotation rows by Client + Date Received + Total SAR
    $stmt = $pdo->prepare("
        SELECT * FROM v4_pipeline
        WHERE LOWER(TRIM(sales_person)) = 'nasir'
          AND LOWER(TRIM(COALESCE(client, ''))) = LOWER(TRIM(?))
          AND COALESCE(date_received, '') = ?
          AND ABS(COALESCE(total_sar, 0) - ?) < 0.05
        ORDER BY id ASC LIMIT 1
    ");
    $stmt->execute([$client, $dateRec, $totalSar]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        return $row;
    }

    // Fallback: match by Client + Date Received + Submission Date + Quotation No.
    $stmt = $pdo->prepare("
        SELECT * FROM v4_pipeline
        WHERE LOWER(TRIM(sales_person)) = 'nasir'
          AND LOWER(TRIM(COALESCE(client, ''))) = LOWER(TRIM(?))
          AND COALESCE(date_received, '') = ?
          AND COALESCE(submission_date, '') = ?
          AND LOWER(TRIM(COALESCE(quotation_no, ''))) = LOWER(TRIM(?))
        ORDER BY id ASC LIMIT 1
    ");
    $stmt->execute([$client, $dateRec, $subDate, $qNo]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ?: null;
}

/**
 * Compares DB row and Excel row across all 20 tracked fields.
 * Returns array of changed field names (empty => 100% identical, skip).
 */
function computeRowDiffs(array $dbRow, array $excelRow): array {
    $fields = [
        'project_name', 'client', 'main_contractor', 'consultant',
        'scope_of_work', 'date_received', 'submission_date', 'quotation_no',
        'quotation_status', 'total_sar', 'expected_closing', 'quotation_valid_until',
        'contact_person', 'contact_details', 'decision_status', 'missing_info',
        'next_step', 'follow_up_date', 'notes', 'additional_notes'
    ];
    $diffs = [];
    foreach ($fields as $f) {
        if ($f === 'total_sar') {
            if (abs(floatval($dbRow[$f] ?? 0) - floatval($excelRow[$f] ?? 0)) >= 0.01) {
                $diffs[] = $f;
            }
        } else {
            $dbVal = trim((string)($dbRow[$f] ?? ''));
            $exVal = trim((string)($excelRow[$f] ?? ''));
            if ($dbVal !== $exVal) {
                $diffs[] = $f;
            }
        }
    }
    return $diffs;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['confirm'])) {
    $applyUpdates = ($_SERVER['REQUEST_METHOD'] === 'POST') ? !empty($_POST['apply_updates']) : true;
    try {
        $pdo->beginTransaction();

        $maxRowStmt = $pdo->query("SELECT COALESCE(MAX(row_no), 0) FROM v4_pipeline");
        $baseRowNo = intval($maxRowStmt->fetchColumn());

        $stmtUpdate = $pdo->prepare("
            UPDATE v4_pipeline SET
                project_name = ?, client = ?, main_contractor = ?, consultant = ?,
                scope_of_work = ?, date_received = ?, submission_date = ?, quotation_no = ?,
                quotation_status = ?, total_sar = ?, expected_closing = ?, quotation_valid_until = ?,
                contact_person = ?, contact_details = ?, decision_status = ?, missing_info = ?,
                next_step = ?, follow_up_date = ?, notes = ?, additional_notes = ?
            WHERE id = ?
        ");

        $stmtInsert = $pdo->prepare("
            INSERT INTO v4_pipeline (
                row_no, sales_person, project_name, client, main_contractor, consultant,
                scope_of_work, date_received, submission_date, quotation_no, quotation_status,
                total_sar, expected_closing, quotation_valid_until, contact_person, contact_details,
                decision_status, missing_info, next_step, follow_up_date, notes, additional_notes
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        foreach ($rows as $r) {
            $existingRow = findExistingNasirRow($pdo, $r);
            if ($existingRow !== null) {
                $diffs = computeRowDiffs($existingRow, $r);
                if (empty($diffs) || !$applyUpdates) {
                    $skipped++;
                } else {
                    $stmtUpdate->execute([
                        $r['project_name'],
                        $r['client'],
                        $r['main_contractor'],
                        $r['consultant'],
                        $r['scope_of_work'],
                        $r['date_received'],
                        $r['submission_date'],
                        $r['quotation_no'],
                        $r['quotation_status'],
                        $r['total_sar'],
                        $r['expected_closing'],
                        $r['quotation_valid_until'],
                        $r['contact_person'],
                        $r['contact_details'],
                        $r['decision_status'],
                        $r['missing_info'],
                        $r['next_step'],
                        $r['follow_up_date'],
                        $r['notes'],
                        $r['additional_notes'],
                        (int)$existingRow['id']
                    ]);
                    $updated++;
                }
            } else {
                $baseRowNo++;
                $stmtInsert->execute([
                    $baseRowNo,
                    'Nasir',
                    $r['project_name'],
                    $r['client'],
                    $r['main_contractor'],
                    $r['consultant'],
                    $r['scope_of_work'],
                    $r['date_received'],
                    $r['submission_date'],
                    $r['quotation_no'],
                    $r['quotation_status'],
                    $r['total_sar'],
                    $r['expected_closing'],
                    $r['quotation_valid_until'],
                    $r['contact_person'],
                    $r['contact_details'],
                    $r['decision_status'],
                    $r['missing_info'],
                    $r['next_step'],
                    $r['follow_up_date'],
                    $r['notes'],
                    $r['additional_notes']
                ]);
                $inserted++;
            }
        }

        $pdo->commit();
        $status = 'success';
        $message = "Kamyabi! {$inserted} new entries add ho gayin, {$updated} changed entries update ho gayin, aur {$skipped} unchanged purani entries ko bilkul touch nahi kia gaya!";
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $status = 'error';
        $message = "Database error during diff sync: " . $e->getMessage();
    }
}

// Build Live Dry-Run Preview against current DB state
$previewRows = [];
$willInsertCount = 0;
$willUpdateCount = 0;
$willSkipCount = 0;

foreach ($rows as $r) {
    $existingRow = findExistingNasirRow($pdo, $r);
    if ($existingRow === null) {
        $willInsertCount++;
        $r['_action'] = 'insert';
        $r['_match_id'] = null;
        $r['_diffs'] = [];
    } else {
        $diffs = computeRowDiffs($existingRow, $r);
        if (empty($diffs)) {
            $willSkipCount++;
            $r['_action'] = 'skip';
        } else {
            $willUpdateCount++;
            $r['_action'] = 'update';
        }
        $r['_match_id'] = (int)$existingRow['id'];
        $r['_diffs'] = $diffs;
    }
    $previewRows[] = $r;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>MVS - Diff-Only Smart Sync: Nasir Sales Pipeline (26 Records)</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; background: #F8FAFC; color: #0F172A; padding: 30px 20px; }
    .card { max-width: 1280px; margin: 0 auto; background: #fff; border-radius: 12px; border: 1px solid #E2E8F0; padding: 32px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
    h1 { font-size: 1.45rem; color: #0F172A; margin-bottom: 6px; font-weight: 800; }
    p { color: #64748B; font-size: 0.92rem; margin-bottom: 16px; }
    .safety-note { background: #EFF6FF; border: 1px solid #BFDBFE; color: #1E3A8A; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 0.86rem; line-height: 1.5; }
    .stats-bar { display: flex; gap: 22px; background: #F1F5F9; padding: 14px 18px; border-radius: 8px; margin-bottom: 22px; font-size: 0.88rem; flex-wrap: wrap; }
    .stats-bar strong { color: #0284C7; }
    .alert-success { background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; padding: 14px 18px; border-radius: 8px; margin-bottom: 20px; font-weight: 600; }
    .alert-error { background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; padding: 14px 18px; border-radius: 8px; margin-bottom: 20px; font-weight: 600; }
    .checkbox-wrap { margin-bottom: 16px; background: #FFFBEB; border: 1px solid #FDE68A; padding: 10px 14px; border-radius: 8px; font-size: 0.87rem; color: #92400E; }
    .btn { display: inline-flex; align-items: center; gap: 8px; font-weight: 600; padding: 12px 24px; border-radius: 8px; cursor: pointer; text-decoration: none; border: none; font-size: 0.95rem; }
    .btn-primary { background: #10B981; color: #fff; }
    .btn-primary:hover { background: #059669; }
    .btn-secondary { background: #E2E8F0; color: #334155; margin-left: 10px; }
    table { width: 100%; border-collapse: collapse; margin-top: 16px; font-size: 0.82rem; }
    th, td { padding: 9px 11px; border: 1px solid #E2E8F0; text-align: left; vertical-align: top; }
    th { background: #F8FAFC; font-weight: 700; color: #334155; }
    .sar { text-align: right; font-family: monospace; font-weight: 600; color: #0F172A; white-space: nowrap; }
    .badge { padding: 3px 8px; border-radius: 4px; font-weight: 600; font-size: 0.74rem; display: inline-block; white-space: nowrap; }
    .badge-won { background: #ECFDF5; color: #059669; }
    .badge-hold { background: #FEF3C7; color: #B45309; }
    .badge-sub { background: #E0F2FE; color: #0369A1; }
    .badge-blank { background: #F1F5F9; color: #64748B; border: 1px dashed #CBD5E1; }
    .badge-action-insert { background: #DCFCE7; color: #166534; border: 1px solid #86EFAC; }
    .badge-action-update { background: #FEF3C7; color: #92400E; border: 1px solid #FDE68A; }
    .badge-action-skip { background: #F1F5F9; color: #64748B; border: 1px solid #CBD5E1; }
    .diff-tags { display: block; margin-top: 4px; font-size: 0.72rem; color: #B45309; }
  </style>
</head>
<body>
  <div class="card">
    <h1>Diff-Only Smart Sync: Nasir Sales Pipeline (26 Records)</h1>
    <p>Sales Person: <strong>Nasir</strong> | Source File: <code>MVS PipeLines Tracking (1) (1) (1).xlsx</code></p>

    <div class="safety-note">
      <strong>100% Safe Diff-Only Sync:</strong> Koi purana record delete nahi hoga, aur jo <strong><?= $willSkipCount ?> purane records</strong> bilkul unchanged hain unhe database mein bilkul touch nahi kia jayega (SKIP). Sirf naye records (<strong><?= $willInsertCount ?></strong>) insert honge aur agar kisi purane record ke notes/follow-up mein change aya hai (<strong><?= $willUpdateCount ?></strong>) to aapki marzi se sirf woi update honge. Baqi users (Wael, etc.) 100% untouched rahenge.
    </div>

    <div class="stats-bar">
      <div>Total Excel Rows: <strong><?= count($rows) ?></strong></div>
      <div>New Inserts: <strong style="color:#059669;"><?= $willInsertCount ?></strong></div>
      <div>Changed Updates: <strong style="color:#B45309;"><?= $willUpdateCount ?></strong></div>
      <div>Unchanged (Skipped): <strong style="color:#64748B;"><?= $willSkipCount ?></strong></div>
      <div>Total Pipeline Value: <strong><?= number_format($totalPipelineVal, 2) ?> SAR</strong></div>
    </div>

    <?php if ($status === 'success'): ?>
      <div class="alert-success">&#10003; <?= htmlspecialchars($message) ?></div>
      <div style="margin-bottom: 24px;">
        <a href="sales_portal.php" class="btn btn-primary">&rarr; Open Sales Portal</a>
        <a href="executive_portal.php" class="btn btn-secondary">&rarr; Open Executive Command Center</a>
      </div>
    <?php elseif ($status === 'error'): ?>
      <div class="alert-error"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="checkbox-wrap">
        <label style="cursor:pointer; font-weight:600;">
          <input type="checkbox" name="apply_updates" value="1" checked>
          Also apply updates to the <?= $willUpdateCount ?> changed existing rows (uncheck if you want ONLY the <?= $willInsertCount ?> new entries inserted)
        </label>
      </div>
      <button type="submit" class="btn btn-primary">&#10003; Run Smart Sync (<?= $willInsertCount ?> New, <?= $willUpdateCount ?> Updates, <?= $willSkipCount ?> Skipped)</button>
      <a href="sales_portal.php" class="btn btn-secondary">&larr; Go to Sales Portal</a>
    </form>

    <h3 style="margin-top: 26px; font-size: 1rem; color: #1E293B;">Live Dry-Run Preview (Current Database Comparison):</h3>
    <table>
      <thead>
        <tr>
          <th>No.</th>
          <th>Sync Action</th>
          <th>Project / Scope</th>
          <th>Client</th>
          <th>Main Contractor</th>
          <th>Quotation #</th>
          <th>Submission Date</th>
          <th style="text-align:right;">Total incl. VAT (SAR)</th>
          <th>Decision Status</th>
          <th>Follow-up</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($previewRows as $r): ?>
          <tr>
            <td><?= $r['excel_no'] ?></td>
            <td>
              <?php if ($r['_action'] === 'insert'): ?>
                <span class="badge badge-action-insert">NEW INSERT</span>
              <?php elseif ($r['_action'] === 'update'): ?>
                <span class="badge badge-action-update">UPDATE (#<?= (int)$r['_match_id'] ?>)</span>
                <span class="diff-tags">Changed: <?= htmlspecialchars(implode(', ', $r['_diffs'])) ?></span>
              <?php else: ?>
                <span class="badge badge-action-skip">UNCHANGED (SKIP)</span>
              <?php endif; ?>
            </td>
            <td>
              <strong><?= htmlspecialchars($r['project_name'] ?: $r['scope_of_work']) ?></strong>
              <?php if ($r['project_name'] && $r['scope_of_work'] !== $r['project_name']): ?>
                <br><small style="color:#64748B;"><?= htmlspecialchars($r['scope_of_work']) ?></small>
              <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($r['client'] ?: '-') ?></td>
            <td><small><?= htmlspecialchars($r['main_contractor'] ?: '-') ?></small></td>
            <td><code><?= htmlspecialchars($r['quotation_no'] ?: '-') ?></code><br><small style="color:#64748B;"><?= htmlspecialchars($r['quotation_status'] ?: '') ?></small></td>
            <td><?= htmlspecialchars($r['submission_date'] ?: '-') ?></td>
            <td class="sar"><?= number_format($r['total_sar'], 2) ?></td>
            <td>
              <?php
                $ds = trim((string)($r['decision_status'] ?? ''));
                if ($ds === 'Won') echo '<span class="badge badge-won">Won</span>';
                elseif ($ds === 'On Hold') echo '<span class="badge badge-hold">On Hold</span>';
                elseif ($ds === 'Quotation Submitted') echo '<span class="badge badge-sub">Quotation Submitted</span>';
                elseif ($ds === '') echo '<span class="badge badge-blank">Not Decided</span>';
                else echo '<span class="badge">' . htmlspecialchars($ds) . '</span>';
              ?>
            </td>
            <td><small><?= htmlspecialchars($r['follow_up_date'] ?: '-') ?></small></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
