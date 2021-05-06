<?php

$sub = klaviyoFrontEndOrderListAdd('rinku.rinkusharma@gmail.com', 'R7bz7N', 'Chad', 'Nelson', '1234567890', false, 'M', 'sku', '3100 Technology Pkwy', 'Plano', 'Texas', '75004', 'United States');
$sub = json_decode($sub);
print_r($sub);
