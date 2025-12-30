<?php  
session_start();
include 'config/codes.php';
$co=new Codes();
if(isset($_POST['btnLogin'])){
	$user=$_POST['username'];
	$pass=$_POST['password'];
	$sql="select users.user_id, username, password_hash, role, people.email, people.image from users, people where people.p_id=users.p_id and username='$user' and password_hash='$pass'";
	$res=$co->search($sql);
	// echo $sql;
	if($res->num_rows==1){
		while($row=$res->fetch_array(MYSQLI_NUM)){
			$_SESSION['userid']=$row[0];
			$_SESSION['username']=$row[1];
			$_SESSION['password']=$row[2];
			$_SESSION['role']=$row[3];
			$_SESSION['email']=$row[4];
			$_SESSION['image']=$row[5];
		}
		// $_SESSION['login_status'] = 'success';
		header("location:index.php");
	}
	else{
		// $_SESSION['login_status'] = 'error';
        // $_SESSION['login_message'] = 'Invalid Username or Password';
		header("location:login.php");
	}
}
?>