<?php
date_default_timezone_set('Africa/Douala');
$date_actuel = date('Y-m-d H:i:s');
echo $date_actuel;
 $expiry = date('Y-m-d H:i:s', strtotime('+10 minutes'));
 echo'<br>';
 echo $expiry;
?>

