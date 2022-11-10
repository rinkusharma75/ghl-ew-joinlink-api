<?php
define('ROOT', $_SERVER['DOCUMENT_ROOT']);
require_once (ROOT.'/includes/configs.php');

// we don't need any of this stuff on rotate_funnel
if(strpos($_SERVER['REQUEST_URI'], 'rotate_funnel') === false) {

#############################
### MOBILE DETECTION      ###
#############################
# This uses the library mobile detect
    require_once '../vendor/mobiledetect/mobiledetectlib/namespaced/Detection/MobileDetect.php';
    $md = new Detection\MobileDetect;

# Set global $mobile
    $mobile = $md->isMobile();

    $Title = 'Special Offer';
    $Body = 'funnel vsl';

    require_once(ROOT.'/themes/'.THEME.'/head.php');
    /*require_once(ROOT.'/themes/'.THEME.'/header.php');*/
    ?>


    <?php
    $_SESSION['pageUrl'] = $_SERVER['REQUEST_URI'];
    $_SESSION['domain'] = $_SERVER['HTTP_HOST'];
    $_SESSION['gateway'] = GATEWAY;
    $_SESSION['nextUrl'] = 'https://' . FULLDOMAIN . '/news/' . $FunnelId . '/rotate_funnel';
    $_SESSION['tagId'] = TAGDEFAULT;
    $_SESSION['listId'] = LISTDEFAULT;
    $_SESSION['secureUrl'] = SECURE;
    ?>


    <?php
    echo '<div class="container1 white1">';
    echo '<div class="salescopy1">';
    require_once(ROOT."/pages_funnels/".$File.".php");
    echo '</div><!-- /.salescopy -->';
    echo '</div><!-- /.container -->';



//build the cart if we didn't do something custom on the offer page (set on offer page)
    if (!isset($jsondata1)) {
        $jsondata1 = json_encode(array('products' => $productnames, 'items' => $sku, 'prices' => $price, 'quantities' => $qty, 'shipping' => $shipping, 'subscriptions' => $subscription, 'subamounts' => $monthly, 'override' => $override));
        $jsondata1 = openssl_encrypt($jsondata1, 'aes128', JSONKEY);
        if (strpos($_SESSION['secureUrl'], '?') !== false) {
            $url = $_SESSION['secureUrl'] . '&json=' . $jsondata1 . '&pageUrl=' . $_SESSION['pageUrl'] . '&domain=' . $_SESSION['domain'] . '&gateway=' . $_SESSION['gateway'] . '&nextUrl=' . $_SESSION['nextUrl'] . '&funnelid=' . $_SESSION['FunnelId'] . '&tid=' . $_SESSION['tid'] . '&cid=' . $_SESSION['cid'];
            $url = str_replace('?', '/setstorage.php?', $url);
        } else {
            $url = $_SESSION['secureUrl'] . '/setstorage.php?json=' . $jsondata1 . '&pageUrl=' . $_SESSION['pageUrl'] . '&domain=' . $_SESSION['domain'] . '&gateway=' . $_SESSION['gateway'] . '&nextUrl=' . $_SESSION['nextUrl'] . '&funnelid=' . $_SESSION['FunnelId'] . '&tid=' . $_SESSION['tid'] . '&cid=' . $_SESSION['cid'];
        }
    }
    ?>
<script type="text/javascript">

    function addLead(listId, email, firstName, phone, nextUrl='', noticeText='') {
        console.log('signup');
        jQuery('.notice').html('Validating your information');
        jQuery('.notice').show();

        jQuery('.notice').load('/handlers/optin.php?listId=' + listId + '&email=' + email + '&firstName=' + firstName + '&phone=' + phone + '&noticeText=' + noticeText + '&nextUrl=' + nextUrl, function () {
            setTimeout(function () {
                jQuery('.notice').slideUp();
            }, 5000);
        });
    }
             
			 let formData = 'firstName=name&lastName=name';

    function addItemFormPlusLead(dataname = "jsondata1", formData, listId, email, firstName, phone) {
        console.log('signup');
        jQuery('.notice').html('Validating your information');
        jQuery('.notice').show();

        jQuery('.notice').load('/handlers/optin.php?listId=' + listId + '&email=' + email + '&firstName=' + firstName + '&phone=' + phone + '&noticeText=' + noticeText + '&nextUrl=' + nextUrl, function () {
            setTimeout(function () {
                jQuery('.notice').slideUp();
                if (dataname == "jsondata1") {
                    var jsondata = "<?=$jsondata1?>";
                }
                if (dataname == "jsondata2") {
                    var jsondata = "<?=$jsondata2?>";
                }
                else if (dataname == "jsondata3") {
                    var jsondata = "<?=$jsondata3?>";
                }
                else if (dataname == "jsondata4") {
                    var jsondata = "<?=$jsondata4?>";
                }
                else if (dataname == "jsondata5") {
                    var jsondata = "<?=$jsondata5?>";
                }
                else if (dataname == "jsondata6") {
                    var jsondata = "<?=$jsondata6?>";
                }
                else if (dataname == "jsondataAS1") {
                    var jsondata = "<?=$jsondataAS1?>";
                }
                else if (dataname == "jsondataAS2") {
                    var jsondata = "<?=$jsondataAS2?>";
                }
                else if (dataname == "jsondataAS3") {
                    var jsondata = "<?=$jsondataAS3?>";
                }
                else if (dataname == "jsondataAS4") {
                    var jsondata = "<?=$jsondataAS4?>";
                }
                else if (dataname == "jsondataAS5") {
                    var jsondata = "<?=$jsondataAS5?>";
                }
                else if (dataname == "jsondataAS6") {
                    var jsondata = "<?=$jsondataAS6?>";
                }


                //make sure we're emptying the cart in cases where someone has made a selection already
                jQuery.ajax({
                    url: '/handlers/clear_cart.php',
                    cache: false,
                    headers: {
                        "cache-control": "no-cache"
                    },
                    success: function () {
                        jQuery.ajax({
                            type: 'POST',
                            url: '/includes/cartfunctions.php',
                            data: {jsondata: jsondata, action: 'add'},
                            cache: false,
                            headers: {
                                "cache-control": "no-cache"
                            },
                            success: function (msg, status) {
                                var n = msg.includes("success");
                                console.log("function() ajaxPost : " + status);

                                var url = "<?=$_SESSION['secureUrl']?>?" + decodeURIComponent(formData);
                                window.location = url;


                            },
                            error: function (XMLHttpRequest, textStatus, errorThrown) {
                                alert("error" + textStatus + " - " + errorThrown);
                            }
                        })
                    },
                    error: function() {
                        alert('There was a problem adding this item. If this problem persists please refresh the page or call us at <?=PHONE?>');
                    }
                });
            }, 5000);
        });
    }
			
        function addItemform(dataname = "jsondata1", formData) {
           		if (dataname == "jsondata1") {
                var jsondata = "<?=$jsondata1?>";
            }
            if (dataname == "jsondata2") {
                var jsondata = "<?=$jsondata2?>";
            }
            else if (dataname == "jsondata3") {
                var jsondata = "<?=$jsondata3?>";
            }
            else if (dataname == "jsondata4") {
                var jsondata = "<?=$jsondata4?>";
            }
            else if (dataname == "jsondata5") {
                var jsondata = "<?=$jsondata5?>";
            }
            else if (dataname == "jsondata6") {
                var jsondata = "<?=$jsondata6?>";
            }
            else if (dataname == "jsondataAS1") {
                var jsondata = "<?=$jsondataAS1?>";
            }
            else if (dataname == "jsondataAS2") {
                var jsondata = "<?=$jsondataAS2?>";
            }
            else if (dataname == "jsondataAS3") {
                var jsondata = "<?=$jsondataAS3?>";
            }
            else if (dataname == "jsondataAS4") {
                var jsondata = "<?=$jsondataAS4?>";
            }
            else if (dataname == "jsondataAS5") {
                var jsondata = "<?=$jsondataAS5?>";
            }
            else if (dataname == "jsondataAS6") {
                var jsondata = "<?=$jsondataAS6?>";
            }
			

            //make sure we're emptying the cart in cases where someone has made a selection already
            jQuery.ajax({
                url: '/handlers/clear_cart.php',
                cache: false,
                headers: {
                    "cache-control": "no-cache"
                },
                success: function () {
                    jQuery.ajax({
                        type: 'POST',
                        url: '/includes/cartfunctions.php',
                        data: {jsondata: jsondata, action: 'add'},
                        cache: false,
                        headers: {
                            "cache-control": "no-cache"
                        },
                        success: function (msg, status) {
                            var n = msg.includes("success");
                            console.log("function() ajaxPost : " + status);
                           
                               var url = "<?=$_SESSION['secureUrl']?>?" + decodeURIComponent(formData);
                                window.location = url;

                            
                        },
                        error: function (XMLHttpRequest, textStatus, errorThrown) {
                            alert("error" + textStatus + " - " + errorThrown);
                        }
                    })
                },
                error: function() {
                    alert('There was a problem adding this item. If this problem persists please refresh the page or call us at <?=PHONE?>');
                }
            });
        }
		


		function addItemredirect(dataname = "jsondata1", utmData) {
           		if (dataname == "jsondata1") {
                var jsondata = "<?=$jsondata1?>";
            }
            if (dataname == "jsondata2") {
                var jsondata = "<?=$jsondata2?>";
            }
            else if (dataname == "jsondata3") {
                var jsondata = "<?=$jsondata3?>";
            }
            else if (dataname == "jsondata4") {
                var jsondata = "<?=$jsondata4?>";
            }
            else if (dataname == "jsondata5") {
                var jsondata = "<?=$jsondata5?>";
            }
            else if (dataname == "jsondata6") {
                var jsondata = "<?=$jsondata6?>";
            }
            else if (dataname == "jsondataAS1") {
                var jsondata = "<?=$jsondataAS1?>";
            }
            else if (dataname == "jsondataAS2") {
                var jsondata = "<?=$jsondataAS2?>";
            }
            else if (dataname == "jsondataAS3") {
                var jsondata = "<?=$jsondataAS3?>";
            }
            else if (dataname == "jsondataAS4") {
                var jsondata = "<?=$jsondataAS4?>";
            }
            else if (dataname == "jsondataAS5") {
                var jsondata = "<?=$jsondataAS5?>";
            }
            else if (dataname == "jsondataAS6") {
                var jsondata = "<?=$jsondataAS6?>";
            }
			

            //make sure we're emptying the cart in cases where someone has made a selection already
            jQuery.ajax({
                url: '/handlers/clear_cart.php',
                cache: false,
                headers: {
                    "cache-control": "no-cache"
                },
                success: function () {
                    jQuery.ajax({
                        type: 'POST',
                        url: '/includes/cartfunctions.php',
                        data: {jsondata: jsondata, action: 'add'},
                        cache: false,
                        headers: {
                            "cache-control": "no-cache"
                        },
                        success: function (msg, status) {
                            var n = msg.includes("success");
                            console.log("function() ajaxPost : " + status);
                           
                               var url = "<?=$_SESSION['secureUrl']?>?" + decodeURIComponent(utmData);
                               window.location = url;

                            
                        },
                        error: function (XMLHttpRequest, textStatus, errorThrown) {
                            alert("error" + textStatus + " - " + errorThrown);
                        }
                    })
                },
                error: function() {
                    alert('There was a problem adding this item. If this problem persists please refresh the page or call us at <?=PHONE?>');
                }
            });
        }
		
		       
		
	
	
        function addItem(dataname = "jsondata1", redirect) {
            if (dataname == "jsondata1") {
                var jsondata = "<?=$jsondata1?>";
            }
            if (dataname == "jsondata2") {
                var jsondata = "<?=$jsondata2?>";
            }
            else if (dataname == "jsondata3") {
                var jsondata = "<?=$jsondata3?>";
            }
            else if (dataname == "jsondata4") {
                var jsondata = "<?=$jsondata4?>";
            }
            else if (dataname == "jsondata5") {
                var jsondata = "<?=$jsondata5?>";
            }
            else if (dataname == "jsondata6") {
                var jsondata = "<?=$jsondata6?>";
            }
            else if (dataname == "jsondataAS1") {
                var jsondata = "<?=$jsondataAS1?>";
            }
            else if (dataname == "jsondataAS2") {
                var jsondata = "<?=$jsondataAS2?>";
            }
            else if (dataname == "jsondataAS3") {
                var jsondata = "<?=$jsondataAS3?>";
            }
            else if (dataname == "jsondataAS4") {
                var jsondata = "<?=$jsondataAS4?>";
            }
            else if (dataname == "jsondataAS5") {
                var jsondata = "<?=$jsondataAS5?>";
            }
            else if (dataname == "jsondataAS6") {
                var jsondata = "<?=$jsondataAS6?>";
            }
			
			

            //make sure we're emptying the cart in cases where someone has made a selection already
            jQuery.ajax({
                url: '/handlers/clear_cart.php',
                cache: false,
                headers: {
                    "cache-control": "no-cache"
                },
                success: function () {
                    jQuery.ajax({
                        type: 'POST',
                        url: '/includes/cartfunctions.php',
                        data: {jsondata: jsondata, action: 'add'},
                        cache: false,
                        headers: {
                            "cache-control": "no-cache"
                        },
                        success: function (msg, status) {
                            var n = msg.includes("success");
                            console.log("function() ajaxPost : " + status);
                            if (redirect == true) {
                               var url = "<?=$_SESSION['secureUrl']?>";
                               window.open(url, '_blank');

                            }
                        },
                        error: function (XMLHttpRequest, textStatus, errorThrown) {
                            alert("error" + textStatus + " - " + errorThrown);
                        }
                    })
                },
                error: function() {
                    alert('There was a problem adding this item. If this problem persists please refresh the page or call us at <?=PHONE?>');
                }
            });
        }
		
        var refreshSn = function () {
            var time = 600000; // 10 mins
            setTimeout(
                function () {
                    jQuery.ajax({
                        url: '/session_keep_alive.php',
                        cache: false,
                        complete: function () {
                            refreshSn();
                        }
                    });
                },
                time
            );
        };
        refreshSn();

        //set player based on ios version
        const iVer = iOSversion();
        if (iVer >= 11) {
            jQuery('video').attr('playsinline', '');
        }
    </script>
 
    <iframe src="<?= $url ?>" style="width:0;height:0;border:0;border:none;position:absolute;"></iframe>

    <?php
  require_once(ROOT.'/themes/'.THEME.'/footer.php');

}//close rotate_funnel check
else {
    require_once(ROOT."/pages_funnels/".$File.".php");
}
?>
</body>
</html>
