<?php

$sub = klaviyoFrontEndOrderListAdd('rinku.rinkusharma@gmail.com', 'R7bz7N', 'Chad', 'Nelson', '8132982358', false, 'M', 'sku', '3100 Technology Pkwy', 'Tampa', 'Florida', '33619', 'United States');
$sub = json_decode($sub);
print_r($sub);
