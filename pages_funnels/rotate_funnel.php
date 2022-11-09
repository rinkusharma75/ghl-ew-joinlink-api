<?php
# NUMER FOR SPLIT TESTING 
$num = rand(1, 100);


if(!isset($_SESSION['funnelFlow'])){
	$_SESSION['Place'] = 0;
	
	# Default
    $funnelFlow = array('path','path','thankyou');

    ########################
	# Add more funnel flows
	
	# Funnel 9999 + Description
	if($FunnelId == 547){
		$funnelFlow = array('tz-vid-oto1-6b-v1','glucozine-vid-oto2-v1','tz-vid-oc-v1');
	}
	
	if($FunnelId == 553){
		$funnelFlow = array('tz-vid-oto1-6b-v2','glucozine-vid-oto2-v2','tz-vid-oc-v2');
	}
	if($FunnelId == 554){
		$funnelFlow = array('tz-vid-oto1-6b-v3','glucozine-vid-oto2-v3','tz-vid-oc-v3');
	}
	
	if($FunnelId == 555){
		$funnelFlow = array('tz-vid-oto1-6b-v4','glucozine-vid-oto2-v4','tz-vid-oc-v4');
	}
	
	if($FunnelId == 552){
		$funnelFlow = array('tz-oto1-6b-v1','glucozine-oto2-v1','tz-oc-v1');
	}
	if($FunnelId == 556){
		$funnelFlow = array('tz-oto1-6b-v2','glucozine-oto2-v2','tz-oc-v2');
	}
	if($FunnelId == 557){
		$funnelFlow = array('tz-oto1-6b-v3','glucozine-oto2-v3','tz-oc-v3');
	}
	if($FunnelId == 558){
		$funnelFlow = array('tz-oto1-6b-v4','glucozine-oto2-v4','tz-oc-v4');
	}
	if($FunnelId == 559){
		$funnelFlow = array('fs-vid-oto1-ig-v1','fs-vid-oto2-mp-v1','fs-vid-oc-v1');
	}
	if($FunnelId == 561){
		$funnelFlow = array('fs-vid-oto1-ig-v2','fs-vid-oto2-mp-v2','fs-vid-oc-v2');
	}
	if($FunnelId == 562){
		$funnelFlow = array('fs-vid-oto1-ig-v3','fs-vid-oto2-mp-v3','fs-vid-oc-v3');
	}
	if($FunnelId == 563){
		$funnelFlow = array('fs-vid-oto1-ig-v4','fs-vid-oto2-mp-v4','fs-vid-oc-v4');
	}
	if($FunnelId == 564){
		$funnelFlow = array('fs-ml-vid-oto1-ig-v1','fs-ml-vid-oto2-mp-v1','fs-ml-vid-oc-v1');
	}
	if($FunnelId == 565){
		$funnelFlow = array('fs-ml-vid-oto1-ig-v2','fs-ml-vid-oto2-mp-v2','fs-ml-vid-oc-v2');
	}
	if($FunnelId == 566){
		$funnelFlow = array('fs-ml-vid-oto1-ig-v3','fs-ml-vid-oto2-mp-v3','fs-ml-vid-oc-v3');
	}
	if($FunnelId == 567){
		$funnelFlow = array('fs-ml-vid-oto1-ig-v4','fs-ml-vid-oto2-mp-v4','fs-ml-vid-oc-v4');
	}
	
	if($FunnelId == 568){
		$funnelFlow = array('fs-cm-vid-oto1-ig-v1','fs-cm-vid-oto2-mp-v1','fs-cm-vid-oc-v1');
	}
	if($FunnelId == 569){
		$funnelFlow = array('fs-cm-ml-vid-oto1-ig-v1','fs-cm-ml-vid-oto2-mp-v1','fs-cm-ml-vid-oc-v1');
	}
	if($FunnelId == 570){
		$funnelFlow = array('tz-ml-oto1-6b-v1','glucozine-ml-oto2-v1','tz-ml-oc-v1');
	}
	if($FunnelId == 571){
		$funnelFlow = array('tz-vid-ml-oto1-6b-v1','glucozine-vid-ml-oto2-v1','tz-vid-ml-oc-v1');
	}
	if($FunnelId == 572){
		$funnelFlow = array('tz-vid-ml-oto1-6b-v2','glucozine-vid-ml-oto2-v2','tz-vid-ml-oc-v2');
	}
	if($FunnelId == 573){
		$funnelFlow = array('tz-vid-ml-oto1-6b-v3','glucozine-vid-ml-oto2-v3','tz-vid-ml-oc-v3');
	}
	if($FunnelId == 574){
		$funnelFlow = array('tz-vid-ml-oto1-6b-v4','glucozine-vid-ml-oto2-v4','tz-vid-ml-oc-v4');
	}
	if($FunnelId == 575){
		$funnelFlow = array('tz-ml-oto1-6b-v2','glucozine-ml-oto2-v2','tz-ml-oc-v2');
	}
	if($FunnelId == 578){
		$funnelFlow = array('tz-ml-oto1-6b-v2','glucozine-ml-oto2-v2','tz-ml-oc-v2');
	}
	if($FunnelId == 577){
		$funnelFlow = array('tz-ml-oto1-6b-v2','glucozine-ml-oto2-v2','tz-ml-oc-v2');
	}
	if($FunnelId == 581){
		$funnelFlow = array('tz-ml-oto1-6b-v5','glucozine-ml-oto2-v5','tz-ml-oc-v5');
	}
	if($FunnelId == 582){
		$funnelFlow = array('tz-vid-ml-oto1-6b-v5','glucozine-vid-ml-oto2-v5','tz-vid-ml-oc-v5');
	}
	if($FunnelId == 583){
		$funnelFlow = array('gz-vid-oto1-6b-v1','thyrozine-vid-oto2-v1','gz-vid-oc-v1');
	}
	if($FunnelId == 584){
		$funnelFlow = array('gz-vid-oto1-6b-v2','thyrozine-vid-oto2-v2','gz-vid-oc-v2');
	}
	if($FunnelId == 585){
		$funnelFlow = array('gz-vid-oto1-6b-v3','thyrozine-vid-oto2-v3','gz-vid-oc-v3');
	}
	if($FunnelId == 586){
		$funnelFlow = array('gz-vid-oto1-6b-v4','thyrozine-vid-oto2-v4','gz-vid-oc-v4');
	}
	if($FunnelId == 587){
		$funnelFlow = array('gz-vid-oto1-6b-v5','thyrozine-vid-oto2-v5','gz-vid-oc-v5');
	}
	
	
	if($FunnelId == 588){
		$funnelFlow = array('gz-vid-ml-oto1-6b-v1','thyrozine-vid-ml-oto2-v1','gz-vid-ml-oc-v1');
	}
	if($FunnelId == 589){
		$funnelFlow = array('gz-vid-ml-oto1-6b-v2','thyrozine-vid-ml-oto2-v2','gz-vid-ml-oc-v2');
	}
	if($FunnelId == 590){
		$funnelFlow = array('gz-vid-ml-oto1-6b-v3','thyrozine-vid-ml-oto2-v3','gz-vid-ml-oc-v3');
	}
	if($FunnelId == 591){
		$funnelFlow = array('gz-vid-ml-oto1-6b-v4','thyrozine-vid-ml-oto2-v4','gz-vid-ml-oc-v4');
	}
	
	
	if($FunnelId == 592){
		$funnelFlow = array('igpm-vid-oto1-6b-v1','ignite-vid-oto2-v1','igpm-vid-oc-v1');
	}
	if($FunnelId == 593){
		$funnelFlow = array('igpm-vid-oto1-6b-v2','ignite-vid-oto2-v2','igpm-vid-oc-v2');
	}
	if($FunnelId == 594){
		$funnelFlow = array('igpm-vid-oto1-6b-v3','ignite-vid-oto2-v3','igpm-vid-oc-v3');
	}
	if($FunnelId == 595){
		$funnelFlow = array('igpm-vid-oto1-6b-v4','ignite-vid-oto2-v4','igpm-vid-oc-v4');
	}
	
	
	if($FunnelId == 596){
		$funnelFlow = array('igpm-vid-ml-oto1-6b-v1','ignite-vid-ml-oto2-v1','igpm-vid-ml-oc-v1');
	}
	if($FunnelId == 597){
		$funnelFlow = array('igpm-vid-ml-oto1-6b-v2','ignite-vid-ml-oto2-v2','igpm-vid-ml-oc-v2');
	}
	if($FunnelId == 598){
		$funnelFlow = array('igpm-vid-ml-oto1-6b-v3','ignite-vid-ml-oto2-v3','igpm-vid-ml-oc-v3');
	}
	if($FunnelId == 599){
		$funnelFlow = array('igpm-vid-ml-oto1-6b-v4','ignite-vid-ml-oto2-v4','igpm-vid-ml-oc-v4');
	}
	if($FunnelId == 602){
		$funnelFlow = array('gz-vid-ml-oto1-6b-v5','thyrozine-vid-ml-oto2-v5','gz-vid-ml-oc-v5');
	}
	if($FunnelId == 600){
		$funnelFlow = array('igpm-vid-oto1-6b-v5','ignite-vid-oto2-v5','igpm-vid-oc-v5');
	}
	if($FunnelId == 601){
		$funnelFlow = array('igpm-vid-ml-oto1-6b-v5','ignite-vid-ml-oto2-v5','igpm-vid-ml-oc-v5');
	}
	if($FunnelId == 603){
		$funnelFlow = array('gz-vid-oto1-6b-v6','thyrozine-vid-oto2-v6','gz-vid-oc-v6');
	}
	if($FunnelId == 604){
        $funnelFlow = array('tz-vid-oto1-6b-v6','glucozine-vid-oto2-v6','tz-vid-oc-v6');
        }
	if($FunnelId == 605){
        $funnelFlow = array('ff-vid-oto1-6b-v1','ig-vid-oto2-v1','ff-vid-oc-v1');
        }
       if($FunnelId == 606){
        $funnelFlow = array('ff-vid-oto1-6b-v2','ig-vid-oto2-v2','ff-vid-oc-v2');
        }
    if($FunnelId == 607){
        $funnelFlow = array('ff-vid-oto1-6b-v3','ig-vid-oto2-v3','ff-vid-oc-v3');
        }
     if($FunnelId == 608){
        $funnelFlow = array('ff-vid-oto1-6b-v4','ig-vid-oto2-v4','ff-vid-oc-v4');
        }
	if($FunnelId == 610){
        $funnelFlow = array('mf-vid-oto1-6b-v1','igm-vid-oto2-v1','mf-vid-oc-v1');
        }
	if($FunnelId == 611){
        $funnelFlow = array('mf-vid-oto1-6b-v2','igm-vid-oto2-v2','mf-vid-oc-v2');
        }
	if($FunnelId == 612){
        $funnelFlow = array('mf-vid-oto1-6b-v3','igm-vid-oto2-v3','mf-vid-oc-v3');
        }
	if($FunnelId == 613){
        $funnelFlow = array('mf-vid-oto1-6b-v4','igm-vid-oto2-v4','mf-vid-oc-v4');
        }
	if($FunnelId == 614){
        $funnelFlow = array('ff-oto1-6b-v1','ig-oto2-v1','ff-oc-v1');
        }
	if($FunnelId == 616){
        $funnelFlow = array('ff-oto1-6b-v2','ig-oto2-v2','ff-oc-v2');
        }
	if($FunnelId == 617){
        $funnelFlow = array('ff-oto1-6b-v3','ig-oto2-v3','ff-oc-v3');
        }
	if($FunnelId == 618){
        $funnelFlow = array('ig-vid-oto1-6b-v1','igpm-vid-oto2-v1','ig-vid-oc-v1');
        }
	if($FunnelId == 619){
        $funnelFlow = array('ig-vid-oto1-6b-v2','igpm-vid-oto2-v2','ig-vid-oc-v2');
        }
	if($FunnelId == 620){
        $funnelFlow = array('ig-vid-oto1-6b-v3','igpm-vid-oto2-v3','ig-vid-oc-v3');
        }
       if($FunnelId == 621){
        $funnelFlow = array('ig-vid-oto1-6b-v4','igpm-vid-oto2-v4','ig-vid-oc-v4');
        }
	  if($FunnelId == 622){
        $funnelFlow = array('ig-vid-ml-oto1-6b-v1','igpm-vid-ml-oto2-v1','ig-vid-ml-oc-v1');
        }
	  if($FunnelId == 623){
        $funnelFlow = array('ig-vid-ml-oto1-6b-v2','igpm-vid-ml-oto2-v2','ig-vid-ml-oc-v2');
        }
	
	  if($FunnelId == 624){
        $funnelFlow = array('ig-vid-ml-oto1-6b-v3','igpm-vid-ml-oto2-v3','ig-vid-ml-oc-v3');
        }
	  if($FunnelId == 625){
        $funnelFlow = array('ig-vid-ml-oto1-6b-v4','igpm-vid-ml-oto2-v4','ig-vid-ml-oc-v4');
        }
	if($FunnelId == 626){
        $funnelFlow = array('ff-ft-oto1-6b-v1','ig-ft-oto2-v1','ff-ft-oc-v1');
        }
	
	if($FunnelId == 627){
        $funnelFlow = array('igpm-ft-oto1-6b-v1','ignite-ft-oto2-v1','igpm-ft-oc-v1');
        }
	if($FunnelId == 628){
        $funnelFlow = array('mf-ft-oto1-6b-v1','igm-ft-oto2-v1','mf-ft-oc-v1');
        }
	if($FunnelId == 634){
        $funnelFlow = array('','','prolean-oc');
        }
	if($FunnelId == 636){
        $funnelFlow = array('','','nitrofuel-oc');
        }
	if($FunnelId == 637){
        $funnelFlow = array('ff-vip-oto1-v1','vip-ff-vid-oc-v1');
        }
	if($FunnelId == 644){
        $funnelFlow = array('ff-vip-oto1-v2','vip-ff-vid-oc-v2');
        }
	if($FunnelId == 645){
        $funnelFlow = array('ff-vip-oto1-v3','vip-ff-vid-oc-v3');
        }
	if($FunnelId == 647){
        $funnelFlow = array('ff-ft-oto1-6b-v2','ig-ft-oto2-v2','ff-ft-oc-v2');
        }
	if($FunnelId == 648){
        $funnelFlow = array('tz-ft-oto1-6b-v1','gz-ft-oto2-v1','tz-ft-oc-v1');
        }
	if($FunnelId == 652){
        $funnelFlow = array('ig-ft-oto1-6b-v1','igpm-igft-oto2-v1','ig-ft-oc-v1');
        }
	if($FunnelId == 651){
        $funnelFlow = array('gz-ft-oto1-6b-v1','tz-ft-oto2-v1','gz-ft-oc-v1');
        }
	if($FunnelId == 656){
        $funnelFlow = array('mf-oto1-6b-v1','igm-oto2-v1','tz-oto3-v1','mf-oc-v1');
        }
	if($FunnelId == 658){
        $funnelFlow = array('mf-oto1-6b-v1-st','igm-oto2-v1-st','tz-oto3-v1-st','mf-oc-v1-st');
        }
	if($FunnelId == 659){
        $funnelFlow = array('mf-oto1-6b-v2','igm-oto2-v2','tz-oto3-v2','mf-oc-v2');
        }
	if($FunnelId == 661){
        $funnelFlow = array('mf-oto1-6b-v4','igm-oto2-v4','tz-oto3-v4','mf-oc-v4');
        }
	if($FunnelId == 662){
        $funnelFlow = array('mf-oto1-6b-v3','igm-oto2-v3','tz-oto3-v3','mf-oc-v3');
        }
	if($FunnelId == 664){
        $funnelFlow = array('mf-oto1-6b-v2-st','igm-oto2-v2-st','tz-oto3-v2-st','mf-oc-v2-st');
        }
	if($FunnelId == 665){
        $funnelFlow = array('mf-oto1-6b-v3-st','igm-oto2-v3-st','tz-oto3-v3-st','mf-oc-v3-st');
        }
	if($FunnelId == 666){
        $funnelFlow = array('mf-oto1-6b-v4-st','igm-oto2-v4-st','tz-oto3-v4-st','mf-oc-v4-st');
        }
	if($FunnelId == 667){
        $funnelFlow = array('mf-oto1-6b-v5','igm-oto2-v5','tz-oto3-v5','mf-oc-v5');
        }
	if($FunnelId == 668){
        $funnelFlow = array('mf-oto1-6b-v6','igm-oto2-v6','tz-oto3-v6','mf-oc-v6');
        }
	if($FunnelId == 669){
			$funnelFlow = array('ff-oto1-6b-v1','ff-igm-oto2-v1','ff-tz-oto3-v1','ff-oc-v1');
		}
	if($FunnelId == 670){
			$funnelFlow = array('ff-oto1-6b-v2','ff-igm-oto2-v2','ff-tz-oto3-v2','ff-oc-v2');
		}
	if($FunnelId == 671){
			$funnelFlow = array('ff-oto1-6b-v3','ff-igm-oto2-v3','ff-tz-oto3-v3','ff-oc-v3');
		}
	if($FunnelId == 672){
			$funnelFlow = array('ff-oto1-6b-v4','ff-igm-oto2-v4','ff-tz-oto3-v4','ff-oc-v4');
		}
	if($FunnelId == 673){
			$funnelFlow = array('ff-oto1-6b-v1-st','ff-igm-oto2-v1-st','ff-tz-oto3-v1-st','ff-oc-v1-st');
		}
	if($FunnelId == 674){
			$funnelFlow = array('ff-oto1-6b-v2-st','ff-igm-oto2-v2-st','ff-tz-oto3-v2-st','ff-oc-v2-st');
		}
	if($FunnelId == 675){
			$funnelFlow = array('ff-oto1-6b-v3-st','ff-igm-oto2-v3-st','ff-tz-oto3-v3-st','ff-oc-v3-st');
		}
	if($FunnelId == 676){
			$funnelFlow = array('ff-oto1-6b-v4-st','ff-igm-oto2-v4-st','ff-tz-oto3-v4-st','ff-oc-v4-st');
		}
	
	if($FunnelId == 679){
			$funnelFlow = array('gz-vid-ml-oto1-6b-v6','glucozine-vid-ml-oto2-v6','gz-vid-ml-oc-v6');
		}
	if($FunnelId == 680){
			$funnelFlow = array('gz-vid-ml-oto1-6b-v7','glucozine-vid-ml-oto2-v7','gz-vid-ml-oc-v7');
		}

    if($FunnelId == 681){
        if(isset($_GET['Sku']) && $_GET['Sku'] == 'MALE-VIP-BUNDLE') {
            $funnelFlow = array('mfct-proami-oto2-v1','mfct-oc-v1');
	}
		elseif (isset($_GET['Sku']) && $_GET['Sku'] == 'FEMALE-VIP-BUNDLE') {
		$funnelFlow = array('mfct-proami-oto2-v1','mfct-oc-v1');
}
        else {
                $funnelFlow = array('mfct-glucothy-noto1-v1','mfct-oc-v1');
            }
        }
        
		



	# End funnel flows  
	########################
	
	$_SESSION['funnelFlow'] = $funnelFlow;
}



####################################
### LEAVE EVERYTHING BELOW HERE ALONE

# store session as variable so it less to type; 
$funnelFlow = $_SESSION['funnelFlow'];

# add one to store next step
$_SESSION['Place'] = $_SESSION['Place'] + 1;

# set a max amount of steps
if($_SESSION['Place'] > count($funnelFlow) ){ $_SESSION['Place'] = 1; }
 

if($funnelFlow[$_SESSION['Place'] - 1 ] != ''){
	redirect("/news/$FunnelId/".$funnelFlow[$_SESSION['Place'] - 1 ] ."?".$getVariables);
} else {
	redirect("/news/$FunnelId/thankyou?".$getVariables);
}
?>
