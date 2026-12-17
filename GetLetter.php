<?php
namespace Stanford\LetterProjectPDF;

/** @var \Stanford\LetterProjectPDF\LetterProjectPDF $module */

include_once "LetterPDF.php";
use Stanford\LetterProject\LetterPDF;
use REDCap;


if (!empty($_REQUEST['record'])) {
    $record_id = (string) $_REQUEST['record'];
} else {
    die("Please check this link from the context of a record.");
}

// GetLetter is a no-auth page. Without a REDCap login (NOAUTH), a link signed for this record by
// redcap_survey_complete() is required. Staff use the project link, which is an authenticated page.
if (defined('NOAUTH') && !$module->verifyLetterLink($record_id, $_REQUEST['exp'] ?? '', $_REQUEST['sig'] ?? '')) {
    http_response_code(403);
    exit('This letter link is not valid or has expired.');
}

$date = date('Ymd_his', time());
$fname = 'LETTER_PROJECT_'.$record_id_.'_' . $date . '.pdf';

$pdf = $module->setupLetter($record_id);


$action = $_REQUEST['action'];

switch ($action) {
    case 'P':
        $pdf->IncludeJS("print();");
        $pdf->Output($fname, 'I');
        break;
    case 'D':
        $pdf->Output($fname, 'D');
        break;
    default:
        $pdf->Output($fname, 'I');
}
