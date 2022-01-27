<?php

$sub = klaviyoFrontEndOrderListAdd('rinku1.rink3usharma1@gmail.com','X7f2er', 'Chad55', 'Nelson', '8132982358', true, 'M',  '77', 'sku', 'http://google.com', '3100 Technology Pkwy', 'Tampa', 'Florida', '33619', 'United States');
$sub = json_decode($sub);
print_r($sub);
