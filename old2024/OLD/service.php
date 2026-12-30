<?php include("layout/header.php");?>
			<div id="bottom">
				<a href="index.php" id="back">Back to home</a>
				<div style="clear:both;"></div>
				<div id="bottomleftlinks">
					<a href="#" id="service">Service name</a>
					<a href="#" id="service">Service name</a>
					<a href="#" id="service">Service name</a>
					<a href="#" id="service">Service name</a>
					<a href="#" id="service">Service name</a>
					<a href="#" id="service">Service name</a>
					<a href="#" id="service">Service name</a>

				</div>
				<div id="bottomcenter">
					<div id="bottomcenterinner">
						<?php
							if($_GET['service']){
								if($_GET['service'] == "service"){
									include("content/service.php");								
								}else if($_GET['service'] == "service"){
									include("content/service.php");
								}else if($_GET['service'] == "service"){
									include("content/service.php");
								}else if($_GET['service'] == "service"){
									include("content/service.php");
								}else if($_GET['service'] == "service"){
									include("content/service.php");
								}else if($_GET['service'] == "service"){
									include("content/service.php");
								}else if($_GET['service'] == "service"){
									include("content/service.php");
								}							
							}else{
								include("content/service.php");	
							}							
						?>							
					</div>
				</div>
<?php
	include("layout/bottomright.php");
	include("layout/footer.php");
?>