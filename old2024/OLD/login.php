<?php
	include("layout/header.php");	

	if(isset($_POST['login'])){
		if(!empty($_POST['email'])){	
			if(!empty($_POST['password'])){	
				$email = trim($_POST['email']);
				$password = trim($_POST['password']);
				$found_user = User::authenticate($email, $password);
				if ($found_user) {
					$session->login($found_user);
					redirect_to("home.php");						
				}else {
					$_SESSION['msg'] = "Please check your email/password combination";
				}
			}else{
				$_SESSION['msg'] = "Please fill the Password field";
			}	
		}else{
			$_SESSION['msg'] = "Please fill the email field";
		}	
	}

?>
<div id="bottom">
	<div id="bottomlogin">
		<span class="redtabheading">Online Banking Login</span>
		<div style="clear:both;"></div>
			<?php
				if($_SESSION['msg']){
					echo "<span style='color:#ff0000;'>" . $_SESSION['msg'] . "</span>";
					unset($_SESSION['msg']);
				}
			?>
		<form action="login.php" method="POST">
			<table>
				<tr>
					<td><label>Email:</label></td><td><input type="text" name="email" class="niceinput" value="<?php if(isset($_POST['email'])){echo $_POST['email'];}?>" /></td>
				</tr>
				<tr>
					<td><label>Password:</label></td><td><input type="password" name="password" class="niceinput" value="<?php if(isset($_POST['password'])){echo $_POST['password'];}?>" /></td>
				</tr>
				<tr>
					<td></td><td><input type="submit" name="login" value="Login" /></td>
				</tr>
			</table>
		</form>	
	</div>	
<?php
	include("layout/bottomright.php");
	include("layout/footer.php");
?>