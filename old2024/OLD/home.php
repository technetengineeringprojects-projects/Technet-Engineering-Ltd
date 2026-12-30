<?php
	include("layout/homeheader.php");

?>
<div id="bottom">
	<div id="bottomlogin">
	<?php $user = User::find_by_id($_SESSION['id']);?>
	<span class="redtabheading">Welcome <?php echo $user->firstname;?></span><br />
	<a href="logout.php">Logout</a>
	<div style="clear:both;"></div>
		
	</div>	
<?php
	include("layout/bottomright.php");
	include("layout/footer.php");
?>