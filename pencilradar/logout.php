<?php 
require('mysql.inc.php');
require('configinc.php');

session_destroy();
unset($_SESSION['usrid']);
unset($_SESSION['usrname']);
unset($_SESSION['emladd']);
unset($_SESSION['logged']);

header('Location:index.php');

?>