<?php
	include("layout/header.php");?>
			<div id="bottom">
				<a href="index.php" id="back">Back to home</a>
				<div style="clear:both;"></div>	
				<div id="bottomleftlinks">
					<a href="#" id="priority">Ways of Banking</a>
				</div>
				<div id="bottomcenter">
					<div id="bottomcenterinner">
						<?php include("content/priority.php");?>
					</div>
				</div>
<?php
	include("layout/bottomright.php");
	include("layout/footer.php");
?>