

<?php if(strpos($ThePage, 'thankyou') === false) { ?>
    <!--START V2 PROGRESS BAR-->
    <div id="progress_wrapper">
        <div class="progress_step progress_1 progress_complete">
            <div class="progress_number">&#10003;</div>
            <div class="progress_label">Started Order</div>
            <div class="progress_fill progress_fill_filling"></div>
        </div>
        <div class="progress_step progress_2 progress_current">
            <div class="progress_number">2</div>
            <div class="progress_label">Special Announcement</div>
            <div class="progress_fill progress_fill_empty"></div>
        </div>
        <div class="progress_step progress_3 progress_upcoming">
            <div class="progress_number">3</div>
            <div class="progress_label">Order Complete</div>
        </div>
        <div class="progress_tip">You&rsquo;ve started your order. Please finish the special announcement below to complete your order.</div>
    </div>
    <!--END V2 PROGRESS BAR-->
    <h2 id="wait" class="center red"><strong>Wait... Order Not Yet Complete!</strong></h2>
    <div id="noback" class="center">Do not hit the “back” button as it may cause multiple charges to your card.</div>
    <br />

    <script type="text/javascript">
        jQuery('.progress_step').click(function() {
            jQuery('.progress_tip').show();
            setTimeout(function(){ jQuery('.progress_tip').fadeOut(1000); }, 4000);
        });
        jQuery('.progress_tip').click(function() {
            jQuery(this).hide();
        });
    </script>
<?php } else { ?>
    <!--START V2 PROGRESS BAR-->
    <div id="progress_wrapper">
        <div class="progress_step progress_1 progress_complete">
            <div class="progress_number">&#10003;</div>
            <div class="progress_label">Started Order</div>
            <div class="progress_fill progress_fill_full"></div>
        </div>
        <div class="progress_step progress_2 progress_complete">
            <div class="progress_number">&#10003;</div>
            <div class="progress_label">Special Announcement</div>
            <div class="progress_fill progress_fill_full"></div>
        </div>
        <div class="progress_step progress_3 progress_complete">
            <div class="progress_number">&#10003;</div>
            <div class="progress_label">Order Complete</div>
        </div>
    </div>
    <!--END V2 PROGRESS BAR-->
<?php } ?>
