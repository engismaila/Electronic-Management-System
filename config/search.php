<?php  
include 'codes.php';
$co=new Codes();
$res=$co->search($_REQUEST['qry']);
if($row=$res->fetch_array(MYSQLI_ASSOC)){
	foreach ($row as $key => $value) {
		echo "$value,";
	}// end of foreach loop
}// end of if
?>