<?php
$a=explode(".", (microtime(true) . ""));
echo "a=";print_r($a[1]);

echo date('ymdHis').substr($a[1], 0, 3);

?>

