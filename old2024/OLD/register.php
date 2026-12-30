<?php
	include("includes/initialise.php");
	include("layout/header.php");
	
	if (isset($_POST['create'])){
		if(!empty($_POST['firstname'])){
			if(!empty($_POST['lastname'])){
				if(!empty($_POST['email'])){
					if(!empty($_POST['password'])){
						if(!empty($_POST['occupation'])){
							if(!empty($_POST['phone'])){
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
										$session->login($newuser);
										redirect_to("home.php");	
									}
								}else{
									$_SESSION['msg'] = "This email is already registered with us, please choose another.";
								}			
							}else{
								$_SESSION['msg'] = "Please enter a phone number";
							}
						}else{
							$_SESSION['msg'] = "Please enter your occupation";
						}
					}else{
						$_SESSION['msg'] = "Please enter your password";
					}
				}else{
					$_SESSION['msg'] =  "Please enter an email address";
				}
			}else{
				$_SESSION['msg'] = "Please enter a last name";
			}
		}else{
			$_SESSION['msg'] = "Please enter a first name";
		}
	}	
?>
<div id="bottom">
	<div id="bottomlogin">
		<span class="redtabheading">Online Banking Registration</span>
		<div style="clear:both;"></div>
			<?php
				if($_SESSION['msg']){
					echo "<span style='color:#ff0000;'>" . $_SESSION['msg'] . "</span>";
					unset($_SESSION['msg']);
				}
			?>		
			<form action="register.php" method="POST" id="createuser">
				<table>
					<tr>
						<td><label>First name:</label></td><td><input type="text" name="firstname"  id="firstname" class="niceinput" value="<?php if(isset($_POST['firstname'])){echo $_POST['firstname'];}?>" /></td>
					</tr>
					<tr>
						<td><label>Last name:</label></td><td><input type="text" name="lastname" id="lastname" class="niceinput" value="<?php if(isset($_POST['lastname'])){echo $_POST['lastname'];}?>" /></td>
					</tr>
					<tr>
						<td><label>Email:</label></td><td><input type="text" name="email" id="email" class="niceinput" value="<?php if(isset($_POST['email'])){echo $_POST['email'];}?>" /></td>
					</tr>
					<tr>
						<td><label>Password:</label></td><td><input type="password" name="password"  id="password" class="niceinput" value="<?php if(isset($_POST['password'])){echo $_POST['password'];}?>"/></td>
					</tr>											
					<tr>
						<td><label>Occupation:</label></td><td><input type="text" name="occupation" id="occupation" class="niceinput" value="<?php if(isset($_POST['occupation'])){echo $_POST['occupation'];}?>"/></td>
					</tr>											
					<tr>
						<td><label>Phone:</label></td><td><input type="text" name="phone" id="phone" class="niceinput" value="<?php if(isset($_POST['phone'])){echo $_POST['phone'];}?>"/></td>
					</tr>
					<tr>
						<td></td><td><input type="submit" name="create" value="Create account" id="submitform" class="nicebtn"/></td>
					</tr>
				</table>
			</form>
	</div>	
<?php
	include("layout/bottomright.php");
	include("layout/footer.php");
?>