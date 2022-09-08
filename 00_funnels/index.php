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
    require_once(ROOT.'/themes/'.THEME.'/header.php');
    ?>


    <?php
    $_SESSION['pageUrl'] = $_SERVER['REQUEST_URI'];
    $_SESSION['domain'] = $_SERVER['HTTP_HOST'];
    $_SESSION['gateway'] = GATEWAY;
    $_SESSION['nextUrl'] = 'https://' . FULLDOMAIN . '/news/' . $FunnelId . '/rotate_funnel';
    $_SESSION['tagId'] = TAGDEFAULT;
    $_SESSION['listId'] = LISTDEFAULT;
    $_SESSION['secureUrl'] = SECURE;
	$_SESSION['utm_campaign'] = $_GET['utm_campaign'];
	$_SESSION['utm_content'] = $_GET['utm_content'];
	$_SESSION['utm_term'] = $_GET['utm_term'];
	$_SESSION['utm_source'] = $_GET['utm_source'];
	$_SESSION['utm_medium'] = $_GET['utm_medium'];
    ?>


    <?php
    echo '<div class="container white">';
    echo '<div class="salescopy">';
    require_once(ROOT."/pages_funnels/".$File.".php");
    echo '</div><!-- /.salescopy -->';
    echo '</div><!-- /.container -->';



																					   
							 
																																																											  
																	
															
																																																																													 
															  
				
																																																																																	
		 
	 
    ?>
							   
			 
												  
		   
   
																
										   
												 
			 
										  
												 
			 
											   
												 
			 
											   
												 
			 
											   
												 
			 
											   
												 
			 
												 
												   
			 
												 
												   
			 
												 
												   
			 
												 
												   
			 
												 
												   
			 
												 
												   
			 
   

    <script>
						 
												
							 
						  
											   
				  
									  
								 
									 
														   
																  
									 
								  
													   
						  
														 
															
																		   
						   
																									   
														  

							
						  
																				   
																			  
						 
					  
				  
								   
																																			 
				 
			   
		 
  


															 
										   
												 
			 
										  
												 
			 
											   
												 
			 
											   
												 
			 
											   
												 
			 
											   
												 
			 
												 
												   
			 
												 
												   
			 
												 
												   
			 
												 
												   
			 
												 
												   
			 
												 
												   
			 
   

																								   
						 
												
							 
						  
											   
				  
									  
								 
									 
														   
																  
									 
								  
													   
						  
														 
															
																		   
						   
																									  
														  

							
						  
																				   
																			  
						 
					  
				  
								   
																																			 
				 
			   
		 
  
		 
  
 
 
															
										  
												 
			 
										  
												 
			 
											   
												 
			 
											   
												 
			 
											   
												 
			 
											   
												 
			 
												 
												   
			 
												 
												   
			 
												 
												   
			 
												 
												   
			 
												 
												   
			 
												 
												   
			 
   
   

																								   
						 
												
							 
						  
											   
				  
									  
								 
									 
														   
																  
									 
								  
													   
						  
														 
															
																		   
												   
																	   
														  

							 
						  
																				   
																			  
						 
					  
				  
								   
																																			 
				 
			   
		 
  
  
  
  

  
  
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
 
																										

    <?php
    require_once(ROOT.'/themes/'.THEME.'/footer.php');

}//close rotate_funnel check
else {
    require_once(ROOT."/pages_funnels/".$File.".php");
}
?>
	   
	   
