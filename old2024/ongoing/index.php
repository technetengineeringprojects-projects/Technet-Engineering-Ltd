<?php
	session_start();
	if(isset($_POST['submit'])){
		if(empty($_POST['username'])){
			$_SESSION['msg'] = "Please enter a username";
		}else if(empty($_POST['password'])){
			$_SESSION['msg'] = "Please enter a password";
		}else{
			if(($_POST['username'] == "rutah") && ($_POST['password'] == "technet55")){
				header("Location:home.php");
			}else{
				$_SESSION['msg'] = "Username/Password combination incorrect";
			}
		}
	}
?>
<html>
	<head>
		<title>Technet Engineering</title>
		<link href="css/style.css" rel="stylesheet" type="text/css" />	
	</head>
	<body>
		<div id="login">
			<h2>Please enter your login credentials</h2>
			<?php
				if(isset($_SESSION['msg'])){
					echo "<p style='color:red;'>" . $_SESSION['msg'] . "</p>";
				}
			?>
			<form action="index.php" method="POST">
				<table>
					<tr>
						<td><label>Username:</label></td><td><input type="text" name="username"></td>
					</tr>
					<tr>
						<td><label>Password:</label></td><td><input type="password" name="password"></td>
					</tr>
					<tr>						
						<td></td><td><input type="submit" name="submit" value="Login"></td>
					</tr>
				</table>
			</form>
		</div>
	</body>
</html>