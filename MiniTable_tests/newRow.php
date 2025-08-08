<?php
    // newRow saves a new row in the database when called. Args in the query string
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    // var_dump($_GET);
    require_once "MiniTable4.php";
    
    $tabl = new MiniTable();

    $res = $tabl->newRow((object)$_GET);
    if ($res)
        die(json_encode($res));
    else
        die("{}");
?>
<!-- <meta http-equiv="refresh" content="0; url=asd.php" /> -->
