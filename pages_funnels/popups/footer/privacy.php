<?php
define('ROOT', $_SERVER['DOCUMENT_ROOT']);
require_once (ROOT.'/includes/configs.php');

$url = CDN . '/footer_pages/privacy.php';
$fields = array(
    'email' => urlencode(SUPPORT_EMAIL),
    'phone' => urlencode(PHONE),
    'company' => urlencode(COMPANY),
    'address' => urlencode(ADDRESS_2LINE),
    'hours' => urlencode(SUPPORT_HOURS)
);
$data = sendCurl($url, $fields);

?>

<style>
    .modal-body h2 { display:none; }
</style>

<div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title"><?=COMPANY?> Privacy Policy</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <?php echo $data ?>
        </div>
        <div class="modal-footer">
        </div>
    </div>
</div>