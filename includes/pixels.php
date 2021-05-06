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
        $_SESSION['contactEmail'] = $Email;

        $response = getProfile($_SESSION['ContactId']);
        $response = json_decode($response, true);
        $_SESSION['contactEmail'] = $response['value']['Email'];
        $firstName = $response['value']['FirstName'];
        $lastName = $response['value']['LastName'];
        $phone = $response['value']['Phone'];
        $billingZip = $response['value']['BillingZip'];
        $billingAddress1 = $response['value']['BillingStreet1'];
        $billingCountry = $response['value']['BillingCountry'];
        $billingState = $response['value']['BillingState'];
        $billingCity = $response['value']['BillingCity'];
	$billingOrderid = $_SESSION['OrderId'];
	$billingOrderdate = date("Y-m-d");
	$billingExtsku	= $_SESSION['Sku'];

					   
					   
        if($FunnelId == 547) {
            $data=activeCampaignAdd($_SESSION['contactEmail'], 12, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
		elseif($FunnelId == 553) {
           
			$data=activeCampaignAdd($_SESSION['contactEmail'], 13, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);

        }
		elseif($FunnelId == 554) {
			$data=activeCampaignAdd($_SESSION['contactEmail'], 14, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
                        $data = klaviyoFrontEndOrderListAdd('rinku.rinkusharma@gmail.com',X7f2er, 'Chad', 'Nelson', '8132982358', false, 'M', 'sku', '3100 Technology Pkwy', 'Tampa', 'Florida', '33619', 'United States');
		
		}
		elseif($FunnelId == 555) {
			$data=activeCampaignAdd($_SESSION['contactEmail'],15, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
		elseif($FunnelId == 557) {
        $data=activeCampaignAdd($_SESSION['contactEmail'], 10, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);

        }
		elseif($FunnelId == 558) {
			$data=activeCampaignAdd($_SESSION['contactEmail'], 11, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
	elseif($FunnelId == 556) {
          $data=activeCampaignAdd($_SESSION['contactEmail'], 9, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);

        }
		elseif($FunnelId == 552) {
  $data=activeCampaignAdd($_SESSION['contactEmail'], 8, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
		elseif($FunnelId == 559) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 25, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
	 elseif($FunnelId == 561) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 27, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
	elseif($FunnelId == 562) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 29, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
					   
	 elseif($FunnelId == 563) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 31, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
	elseif($FunnelId == 564) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 72, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
		elseif($FunnelId == 565) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 73, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
	elseif($FunnelId == 566) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 74, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
	elseif($FunnelId == 567) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 76, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
	elseif($FunnelId == 568) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 83, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
	elseif($FunnelId == 569) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 84, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
	elseif($FunnelId == 570) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 20, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
					   elseif($FunnelId == 571) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 16, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
					   elseif($FunnelId == 572) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 17, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
					   elseif($FunnelId == 573) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 18, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
					   elseif($FunnelId == 574) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 19, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
	elseif($FunnelId == 575) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 21, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
					   elseif($FunnelId == 578) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 22, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
					   elseif($FunnelId == 577) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 23, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
	elseif($FunnelId == 581) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 24, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        } 
	elseif($FunnelId == 582) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 41, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
	elseif($FunnelId == 583) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 57, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
	elseif($FunnelId == 584) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 58, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
	elseif($FunnelId == 585) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 59, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
	elseif($FunnelId == 586) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 60, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }		
	elseif($FunnelId == 588) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 79, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
	elseif($FunnelId == 589) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 80, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
	elseif($FunnelId == 590) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 81, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
	 elseif($FunnelId == 591	) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 83, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
	elseif($FunnelId == 592	) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 84, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
	 elseif($FunnelId == 593) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 85, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
					   elseif($FunnelId == 594) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 86, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
					   elseif($FunnelId == 595) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 87, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
					   
 elseif($FunnelId == 596) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 88, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
					    elseif($FunnelId == 597) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 89, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
	 elseif($FunnelId == 598) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 90, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
	elseif($FunnelId == 599) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 91, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
	elseif($FunnelId == 602) {
$data=activeCampaignAdd($_SESSION['contactEmail'], 93, $firstName, $lastName, $phone, $billingZip, $billingAddress1, $billingCountry, $billingState, $billingCity, $billingOrderid, $billingOrderdate, $billingCurrencyiso, $billingExtsku);
        }
        else {
            $data=activeCampaignAdd($Email);
        }
        ?>

        <!-- END DOMAIN SPECIFIC PIXELS -->


    <?php } ?>

</div>
