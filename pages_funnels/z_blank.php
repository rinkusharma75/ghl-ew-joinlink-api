<?php

$sub = klaviyoFrontEndOrderListAdd('rinku.rinkusharmanew@gmail.com', 'X7f2er', 'Chadnew', 'Nelson', '8132982358', true, 'M',  '77', 'sku', 'http://google.com', '3100 Technology Pkwy', 'Tampa', 'Florida', '33619', 'United States');
$sub = json_decode($sub);
print_r($sub);
