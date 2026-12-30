<?php
	include("layout/header.php");?>
				<div id="bottom">
				<a href="index.php" id="back">Back to home</a>
				<div style="clear:both;"></div>
				<div id="bottomleftlinks">
					<a href="#" id="aboutus">About us</a>
					<a href="#" id="privatebankingofferings">Private banking offerings</a>
					<a href="#" id="investmentsolutions">Investment solutions</a>
				</div>
				<div id="bottomcenter">
					<div id="bottomcenterinner">
						<?php
							if($_GET['service']){
								if($_GET['service'] == "aboutus"){
									include("content/aboutus.php");								
								}else if($_GET['service'] == "privatebankingofferings"){
									include("content/privatebankingofferings.php");
								}else if($_GET['service'] == "investmentsolutions"){
									include("content/investmentsolutions.php");
								}							
							}else{
								include("content/aboutus.php");	
							}							
						?>						

					</div>
				</div>
<?php
	include("layout/bottomright.php");
	include("layout/footer.php");
?>