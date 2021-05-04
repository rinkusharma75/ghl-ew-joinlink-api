<?php

$sub = klaviyoFrontEndOrderListAdd('chad.nelson5@befulfilledsystems.com', 'RzQKwR', 'Chad', 'Nelson', '1234567890', false, 'M', 'sku', '3100 Technology Pkwy', 'Plano', 'Texas', '75004', 'United States');
$sub = json_decode($sub);
print_r($sub);