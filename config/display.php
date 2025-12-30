<?php  
include 'codes.php';
$co=new Codes();
$qry=$_POST['qry'];
$co->table($qry);
?>