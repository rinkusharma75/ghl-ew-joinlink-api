<?php
define('ROOT', $_SERVER['DOCUMENT_ROOT']); 
require_once (ROOT.'/includes/configs.php');
?>

<style>
.modal-body h2 { display:none; }
.modal-content {
    max-width: 80%;
    margin: auto;
}
</style>

<div class="modal-dialog modal-lg" role="document">
    <div class="modal-content pop-container ">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h2>How to Download Your Reports</h2>
        </div>
        <div class="modal-body">
            <ol>
                <li style="font-size: 130%">Right click the link you want to download.</li>
                <li style="font-size: 130%">In the menu that appears click the "Save as..." or "Download as..." text.</li>
                <li style="font-size: 130%">Take note of the location you are saving the file to on your computer.</li>
                <li style="font-size: 130%">Click the Save button and go to the location you noted above to open the file.</li>
            </ol>
        </div>
        <div class="modal-footer" style="text-align:center;">
            
        </div>
    </div>
</div>