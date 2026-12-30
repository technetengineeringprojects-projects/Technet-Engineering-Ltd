<?php 	
	include("includes/initialise.php");
	if(isset($_SESSION['id'])){
		unset($_SESSION['id']);
		redirect_to('index.php');
	}else{
		redirect_to('index.php');
	}
	
?>