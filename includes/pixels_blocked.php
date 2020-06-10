<?php

$BrowserAgent = $_SERVER['HTTP_USER_AGENT'];
$bot = false;

# kill bots
$pos = strpos($BrowserAgent, 'bot');
if ($pos !== false) { $bot = true; };

# kill bots
$pos = strpos($BrowserAgent, 'Bot');
if ($pos !== false) { $bot = true; };

$pos = strpos($BrowserAgent, 'genieo');
if ($pos !== false) { $bot = true; };

$pos = strpos($BrowserAgent, 'A6-Indexer');
if ($pos !== false) { $bot = true; };

$pos = strpos($BrowserAgent, 'admantx');
if ($pos !== false) { $bot = true; };

$pos = strpos($BrowserAgent, 'CRAZYWEBCRAWLER');
if ($pos !== false) { $bot = true; };

$pos = strpos($BrowserAgent, 'ia_archiver');
if ($pos !== false) { $bot = true; };

$pos = strpos($BrowserAgent, 'Jakarta');
if ($pos !== false) { $bot = true; };

$pos = strpos($BrowserAgent, 'JetBrains');
if ($pos !== false) { $bot = true; };

$pos = strpos($BrowserAgent, 'MaxPointCrawler');
if ($pos !== false) { $bot = true; };

$pos = strpos($BrowserAgent, 'grapeshot');
if ($pos !== false) { $bot = true; };

$pos = strpos($BrowserAgent, 'majestic');
if ($pos !== false) { $bot = true; };

$pos = strpos($BrowserAgent, 'netseer');
if ($pos !== false) { $bot = true; };

$pos = strpos($BrowserAgent, 'yahoo.com');
if ($pos !== false) { $bot = true; };

$pos = strpos($BrowserAgent, 'TweetmemeBot');
if ($pos !== false) { $bot = true; };

$pos = strpos($BrowserAgent, 'pinterest');
if ($pos !== false) { $bot = true; };


# kill facebook bot
$pos = strpos($BrowserAgent, 'Facebot');
if ($pos !== false) { $bot = true; };

# kill facebook bot
$pos = strpos($BrowserAgent, 'Face');
if ($pos !== false) { $bot = true; };

# kill facebook bot
$pos = strpos($BrowserAgent, 'facebook');
if ($pos !== false) { $bot = true; };

# kill bot
$pos = strpos($BrowserAgent, 'spider');
if ($pos !== false) { $bot = true; };

# kill 404
$pos = strpos($QueryString, '404');
if ($pos !== false) { $bot = true; };

# kill handlers
$pos = strpos($Page, 'handlers');
if ($pos !== false) { $bot = true; };

if(!$bot){
    include('pixels.php');
}

?>



