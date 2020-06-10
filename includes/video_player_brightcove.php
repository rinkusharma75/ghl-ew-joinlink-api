<?php
$fields = array('player' => urlencode('H1e91qp9Z'),'video' => urlencode($videoid),'controls' => urlencode($controls),'autoplay' => urlencode($autoplay),'posterimg' => urlencode($startimg),'endimg' => urlencode($endimg),'cookiename' => urlencode($cookiename),'buttondrop' => urlencode($btndrop),'buttondropreturn' => urlencode($btndroprtn),'failpage' => urlencode($failurl),'fid' => urlencode($FunnelId),'tid' => urlencode($tid),'cid' => urlencode($cid),'domain' => urlencode(DOMAIN));
$myplayer=sendCurl(CDN . '/brightcove/player.php', $fields);
echo $myplayer;