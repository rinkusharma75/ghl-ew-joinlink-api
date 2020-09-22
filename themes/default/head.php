<!doctype html>
<html>
<head>
    <!-- head -->
    <meta charset="utf-8">
    <meta http-equiv="cache-control" content="max-age=0" />
    <meta http-equiv="cache-control" content="no-cache" />
    <meta http-equiv="expires" content="0" />
    <meta http-equiv="expires" content="Tue, 01 Jan 1980 1:00:00 GMT" />
    <meta http-equiv="pragma" content="no-cache" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?=$Description?>">
    <meta name="author" content="<?=COMPANY?>">

    <?php if(strpos($_SERVER['REQUEST_URI'], 'news/') !== false || strpos($_SERVER['REQUEST_URI'], 'story/') !== false) { ?>
        <meta name="robots" content="noindex,nofollow">
    <?php } ?>

    <!--title><?=$Title?></title-->
    <title>Thyrozine - A Thyroid Resistance Formula To Help You Reboot Your</title>
<link rel="icon" href="/images/favicon.png" type="image/gif" sizes="16x16"> 

    <script src="<?=CDN10X?>/global/js/jquery.js"></script>
    <link href="<?=CDN10X?>/global/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?=CDN10X?>/global/css/default.css" rel="stylesheet">
    <link href="/themes/<?=THEME?>/css/site.css" rel="stylesheet">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    		<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
		<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
		<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500&display=swap" rel="stylesheet">
		<link href="https://fonts.googleapis.com/css2?family=Lato&display=swap" rel="stylesheet">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
		 <link rel="icon" href="/images/favicon.png" type="image/gif" sizes="16x16"> 

    <script src="<?=CDN10X?>/global/js/10x-crm-global.js"></script>

    <!-- ouibounce -->
    <script src="<?=CDN10X?>/global/js/ouibounce.js"></script>

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

    <?php
    //Don't track stage
    if(strpos($_SERVER['HTTP_HOST'], 'stage.') === false) {?>

        <?php if(HEAP != '') { ?>
        <!-- Heap -->
        <script type="text/javascript">
            // your heap analytics tracking code here
            window.heap=window.heap||[],heap.load=function(e,t){window.heap.appid=e,window.heap.config=t=t||{};var r=t.forceSSL||"https:"===document.location.protocol,a=document.createElement("script");a.type="text/javascript",a.async=!0,a.src=(r?"https:":"http:")+"//cdn.heapanalytics.com/js/heap-"+e+".js";var n=document.getElementsByTagName("script")[0];n.parentNode.insertBefore(a,n);for(var o=function(e){return function(){heap.push([e].concat(Array.prototype.slice.call(arguments,0)))}},p=["addEventProperties","addUserProperties","clearEventProperties","identify","removeEventProperty","setEventProperties","track","unsetEventProperty"],c=0;c<p.length;c++)heap[p[c]]=o(p[c])};
            heap.load('<?=HEAP?>');
        </script>
    <?php } else {?>
        <script>
            //if Heap isn't defined we need a way to handle calls to it
            const heap = new Proxy({'name': 'Heap'}, proxyHandler);
        </script>
    <?php } ?>

    <?php if(GA != '') { ?>
        <script>
            (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
                (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
                m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
            })(window,document,'script','https://www.google-analytics.com/analytics.js','ga');

            ga('create', '<?=GA?>', 'auto');
            ga('require', 'displayfeatures');
        </script>
        <script>
            // store funnel id
            <?php if(isset($_SESSION['FunnelId'])) { ?>
            ga('set', 'dimension1', '<?=$_SESSION['FunnelId']?>');
            heap.addUserProperties({'Last FID' : '<?=$_SESSION['FunnelId']?>'});
            heap.addEventProperties({'FID' : '<?=$_SESSION['FunnelId']?>'});
            <?php } ?>

            // store ip address
            ga('set', 'dimension3', '<?=$_SERVER['HTTP_X_FORWARDED_FOR']?>');
            heap.addUserProperties({'IP' : '<?=$_SERVER['HTTP_X_FORWARDED_FOR']?>'});

            // store tid
            <?php if(isset($_SESSION['tid'])) { ?>
            ga('set', 'dimension4', '<?=$_SESSION['tid']?>');
            heap.addUserProperties({'Last TID': '<?=$_SESSION['tid']?>'});
            heap.addEventProperties({'TID' : '<?=$_SESSION['tid']?>'});
            <?php } ?>

            ga('send', 'pageview', {
                'page': '<?=$_SERVER['REQUEST_URI']?>',
                'title': '<?=$_SERVER['REQUEST_URI']?>'
            });
        </script>
    <?php } else {?>
    <script>
        //if GA isn't defined we need a way to handle calls to it
        const ga = new Proxy({'name': 'Google Analytics'}, proxyHandler);
    </script>
    <?php } ?>

    <?php if(HOTJAR != '') { ?>
        <!-- Hotjar -->
        <script>
            (function(h,o,t,j,a,r){
                h.hj=h.hj||function(){(h.hj.q=h.hj.q||[]).push(arguments)};
                h._hjSettings={hjid:<?=HOTJAR?>,hjsv:5};
                a=o.getElementsByTagName('head')[0];
                r=o.createElement('script');r.async=1;
                r.src=t+h._hjSettings.hjid+j+h._hjSettings.hjsv;
                a.appendChild(r);
            })(window,document,'//static.hotjar.com/c/hotjar-','.js?sv=');
        </script>
    <?php } ?>

    <?php } //end stage check for tracking?>
