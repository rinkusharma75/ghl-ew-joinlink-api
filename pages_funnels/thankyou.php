<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<style>
    .funnel .salescopy {
        padding: 15px 5%;
    }
    #order-wrapper {
        font-size: 100%;
    }
    h2 {
        margin: 30px auto;
    }
    .product-info {
        border-bottom: 2px solid #bbb;
        padding: 30px 15px;
    }
    .product-info:nth-child(even) {
        background: #eee;
    }
    .product-info:last-of-type {
        border: none;
    }
    .product-info img {
        width: 100%;
        max-width: 300px;
    }
    .ty-dl-link {
        margin-bottom: 4px;
        display: inline-block;
    }
    .how-to-dl {
        font-size: 90%;
        cursor: pointer;
    }
    .dl-info {
        position: relative;
        top: 5px;
        margin: 0 2px 12px 0;
        font-size: 22px;
        opacity: 0.9;
    }
    .ty-order-summary {
        border-collapse:collapse;
        font-size: 90%;
        width: 100%;
        background: #eee;
    }
    .ty-summary-thead {
        background: #000;
        color: #fff;
        text-align: left;
    }
    ty-summary-tbody {
        color: #555;
    }
    .ty-summary-tr {
        border-bottom: 1px solid #edecdc;
    }
</style>
<?php
$orderFunnel = $_SESSION['FunnelId'];
$orderFunnelFlow = $_SESSION['funnelFlow'];
$OrderId = $_SESSION['OrderId'];
$response = orderGet($_SESSION['OrderId'], $_SESSION['ContactId']);
$response = json_decode($response, true);

?>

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
    <div class="progress_tip">You&rsquo;ve started your order. Please finish the special announcement below to complete your order.</div>
</div>
<!--END V2 PROGRESS BAR-->

<hr/>
<div id="order-wrapper">
    <?php
    if($response['success']){

        $OrderDate = $response['Order'][$OrderId]['DateCreated'];
        $OrderItems = $response['Order'][$OrderId]['OrderItems'];
        $ContactId = $response['Order'][$OrderId]['ContactId'];
        $Email = $response['Order'][$OrderId]['Email'];
        $Password = $response['Order'][$OrderId]['Password'];
        $Now = date('U');

        echo '<h1 class="text-center">Thank you for your order!</h1>';
        echo '<p>Congratulations on taking charge of your health! Below you&apos;ll find details of your order, product shipments and access to subscriptions and memberships. You&apos;ll also find links to all bonus reports and digital products. To download your bonus reports or digital products, click on the &ldquo;DOWNLOAD&rdquo; link(s) to access each item.</p>';

        echo '<p><strong>Please Note:</strong> All physical products will be shipped to the address you provided and should arrive in 5 to 7 business days if you are in the US (international orders may take up to 3 weeks).</p>';

        echo '<p>A receipt has been sent to the email you provided at purchase.</p>';

        echo '<h2 class="text-center">Your Products:</h2>';

        # make download links for all the products.
        foreach($OrderItems as $item){

            $productTitle = html_entity_decode($item['ItemTitle']);
            $productImage = $item['ProductImage'];
            $productText = $item['thankyou_text'] != '' ? html_entity_decode($item['thankyou_text']) : html_entity_decode($item['ProductDesc']);
            $productPdf = $item['PdfName'];
            $productSku = $item['Sku'];

            # we are pulling out shipping and tax and nhc(shown above)
            if($item['ProductId'] != 0){
                echo '<div class="row product-info">';

                echo '<div class="col-md-4">';
                echo '<img src="' . $productImage . '" class="responsive" />';
                echo '</div>';

                echo '<div class="col-md-8">';
                echo '<h3>' . $productTitle . '</h3>';
                echo '<p>' . $productText . '</p>';
                if ($productPdf != '') {
                    echo '<p><strong>Your Downloads:</strong></p>';
                    $Names = explode(',', $productPdf);
                    foreach($Names as $Name){
                        $File = base64_encode($Name);
                        $thisName = str_replace('_.pdf', '', $Name);
                        $thisName = str_replace('.pdf', '', $thisName);
                        $thisName = str_replace('_', ' ', $thisName);
                        $Pass = base64_encode($ContactId.$Now);
                        $downloadSku = base64_encode($productSku);
                        echo '<a class="ty-dl-link" target="_blank" href="https://' . CDN . '/secure_downloads/?file='.$File.'&pass='.$Pass.'&sku='.$downloadSku.'" >DOWNLOAD ('.$thisName.')</a><br/>';
                    }
                    echo '<a class="how-to-dl" onclick="openModal(\'footer/how_to_dl.php\')"><i class="material-icons dl-info">info</i>How do I download?</a><br />';
                }

                echo '</div>';
                echo '</div>';
            }

        }

        echo '<h2 class="text-center">Order Summary:</h2>';
        echo "<table class='table ty-order-summary' border='0'>";
        echo "<thead class='ty-summary-thead'>";
        echo '<tr>';
        echo '<td> Description</td>';
        echo '<td>Price / Unit</td>';
        echo '<td>Amount</td>';
        echo '</tr>';

        echo '</thead>';

        echo '<tbody class="ty-summary-tbody">';
        foreach($OrderItems as $item){
            $itemAmount = $item['Amount'];
            $itemQty = $item['Qty'];
            echo "<tr class='ty-summary-tr'>";
            echo '<td>'.$item['ItemTitle'].'</td>';
            echo '<td>$'.number_format(($itemAmount.' x '. $itemQty),2).'</td>';
            echo '<td>$'.number_format(($itemAmount * $itemQty),2).'</td>';
            echo '</tr>';

            $Total = $Total + $itemAmount * $itemQty;
        }
        echo '<tr>';
        echo '<td colspan="2"><strong>Order Total</strong></td>';
        echo '<td><strong>$'.number_format($Total, 2).'</strong></td>';
        echo '</tr>';

        echo '</tbody>';
        echo '</table>';

        echo '<p>As always, if you have any questions about your order, please contact us at  ' . SUPPORT_EMAIL . ', or call us at ' . PHONE . ' ' . SUPPORT_HOURS . '.';


    } else {
        echo'<h1 class="featured">We weren&apos;t able to find your order details</h1>';
        echo'<p><strong>If you just placed your order</strong> please try refreshing this page; it&apos;s possible we were still building your order when the page loaded.</p>';
        echo'<p><strong>If your order was placed more than 2 hours ago</strong> your confirmation page has expired for your security. You should have received an email containing your order details (if you don&apos;t see it make sure to check your junk/spam folder).</p> ';
        echo'<p>If you need any further assistance please call our customer support team at ' . PHONE . ' or you can email us using the email address you used to place your order at ' . SUPPORT_EMAIL . '</p>';

    }

    ?>
    <p>All the best,</p>
    <p>The Primal Health Team</p>

</div><!--close #order-wrapper-->

<?php #echo '<small><pre>'; print_r($response); echo '</pre></small>'; ?>
<script>
    // dynamically change the page title.
    jQuery(document).prop('title', 'Thank You');
</script>