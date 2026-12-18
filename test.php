<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "PHP IS WORKING";

require_once 'db.php';

echo "<br>DATABASE CONNECTED";

require_once 'auth.php';

echo "<br>AUTH FILE CONNECTED";

require_login();

echo "<br>LOGIN CHECK PASSED";

echo "<br>DASHBOARD TEST SUCCESSFUL";
?>