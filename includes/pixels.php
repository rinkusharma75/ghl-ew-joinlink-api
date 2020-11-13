<div style="display:none">

    <?php if(!isset($_SESSION['pixels'])) { ?>
        <?php $_SESSION['pixels'] = true;
        $fields = array('test' => urlencode('something'));
        $mypixels=sendCurl('http://' . CRM . '/pixelframe.php?did='.DOMAINID.'&ptype=c&otype=f&oid='.$_SESSION['OrderId'].'&amnt='.$_SESSION['Total'].'&cid='.$_SESSION['cid'].'&tid='.$_SESSION['tid'], $fields);
        echo $mypixels;
        ?>
        <img src="https://<?=CRM?>/IPN2/visits_pixel.php?tid=<?=$_GET['tid']?>&cid=<?=$_GET['cid']?>&OrderId=<?=$_GET['o']?>" width="1" height="1" style="display:none"/>

        <!-- BEGIN DOMAIN SPECIFIC PIXELS -->

        <?php
        $OrderId = $_SESSION['OrderId'];
        $response = orderGet($OrderId, $_SESSION['ContactId']);
        $response = json_decode($response, true);
        $Email = $response['Order'][$OrderId]['Email'];
					   
$response = getProfile($_SESSION['ContactId']);
$response = json_decode($response, true);
$_SESSION['contactEmail'] = $response['value']['Email'];
$_SESSION['contactFirstName'] = $response['value']['FirstName'];
$_SESSION['contactLastName'] = $response['value']['LastName'];
$_SESSION['contactPhone'] = $response['value']['Phone'];
$_SESSION['contactBillingZip'] = $response['value']['BillingZip'];
					   
$_SESSION['contactEmail'] = $Email;
        if($FunnelId == 547) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 50, $_SESSION['contactFirstName'], $_SESSION['contactLastName'],$_SESSION['contactPhone'],$_SESSION['contactBillingZip']);

        }
		elseif($FunnelId == 553) {
           
			$data=activeCampaignAdd($_SESSION['contactEmail'], 55, $_SESSION['contactFirstName'], $_SESSION['contactLastName'],$_SESSION['contactPhone'],$_SESSION['contactBillingZip']);

        }
		elseif($FunnelId == 554) {
			$data=activeCampaignAdd($_SESSION['contactEmail'], 56, $_SESSION['contactFirstName'], $_SESSION['contactLastName'], $_SESSION['contactPhone'], $_SESSION['contactBillingZip']);

     }
		elseif($FunnelId == 555) {
			$data=activeCampaignAdd($_SESSION['contactEmail'], 57, $_SESSION['contactFirstName'], $_SESSION['contactLastName'],$_SESSION['contactPhone'],$_SESSION['contactBillingZip']);
        }
		elseif($FunnelId == 557) {
        $data=activeCampaignAdd($_SESSION['contactEmail'], 61, $_SESSION['contactFirstName'], $_SESSION['contactLastName'],$_SESSION['contactPhone'],$_SESSION['contactBillingZip']);

        }
		elseif($FunnelId == 558) {
			$data=activeCampaignAdd($_SESSION['contactEmail'], 62, $_SESSION['contactFirstName'], $_SESSION['contactLastName'],$_SESSION['contactPhone'],$_SESSION['contactBillingZip']);
        }
	elseif($FunnelId == 556) {
          $data=activeCampaignAdd($_SESSION['contactEmail'], 60, $_SESSION['contactFirstName'], $_SESSION['contactLastName'],$_SESSION['contactPhone'],$_SESSION['contactBillingZip']);

        }
		elseif($FunnelId == 552) {
            $data=activeCampaignAdd($Email, 59);
        }
		elseif($FunnelId == 559) {
            $data=activeCampaignAdd($Email, 58);
        }
        else {
            $data=activeCampaignAdd($Email);
        }
        ?>

        <!-- END DOMAIN SPECIFIC PIXELS -->


    <?php } ?>

</div>
