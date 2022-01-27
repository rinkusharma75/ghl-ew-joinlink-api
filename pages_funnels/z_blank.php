<?php

$sub = klaviyoFrontEndOrderListAdd('rinku12.rink3usharma@gmail.com','X7f2er', 'Chad', 'Nelson', '8132982358', 'True', 'M',  '77', 'sku', 'http://google.com', '3100 Technology Pkwy', 'Tampa', 'Florida', '33619', 'United States');
$sub = json_decode($sub);
print_r($sub);
