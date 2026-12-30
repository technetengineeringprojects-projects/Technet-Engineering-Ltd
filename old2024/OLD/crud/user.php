<?php
	require_once("../includes/config.php");
	require_once("../includes/functions.php");
	require_once("../includes/session.php");
	require_once("../includes/database.php");
	require_once("../includes/user.php");
	

	
	if (isset($_POST['create'])){
		$exist = User::checkExistingUser($_POST['email']);
		if(!$exist){
			$firstname = $_POST['firstname'];
			$lastname = $_POST['lastname'];
			$email = $_POST['email'];
			$password = $_POST['password'];
			$occupation = $_POST['occupation'];	
			$phone = $_POST['phone'];	
			$status = "online";
			$newuser = User::make($id, $firstname, $lastname, $email, $password, $occupation, $phone, $status);
			if($newuser->save()){	
				redirect_to("index.php");
			}
		}else{
			echo "This email is already registered with us, please choose another.";
		}
	}
?>