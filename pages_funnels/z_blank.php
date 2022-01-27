<?php

$sub = klaviyoFrontEndOrderListAdd('rinku.rinkusharm4@gmail.com','X7f2er', 'Chad1', 'Nelson1', '8132982358', true, 'M',  '77', 'sku', 'http://google.com', '3100 Technology Pkwy', 'Tampa', 'Florida', '33619', 'United States', 'test');
$sub = json_decode($sub);
print_r($sub);
