<html>
	<head>
		<title>Technet Engineering</title>
		<link href="css/style.css" rel="stylesheet" type="text/css" />
    <script type="text/javascript" src="js/jquery-1.9.1.min.js"></script>
    <script type="text/javascript" src="js/jssor.slider.mini.js"></script>
    <!-- use jssor.slider.debug.js instead for debug -->
    <script>
        jQuery(document).ready(function ($) {
            
            var jssor_1_SlideshowTransitions = [
              {$Duration:1200,$Opacity:2}
            ];
            
            var jssor_1_options = {
              $AutoPlay: true,
              $SlideshowOptions: {
                $Class: $JssorSlideshowRunner$,
                $Transitions: jssor_1_SlideshowTransitions,
                $TransitionsOrder: 1
              },
              $ArrowNavigatorOptions: {
                $Class: $JssorArrowNavigator$
              },
              $BulletNavigatorOptions: {
                $Class: $JssorBulletNavigator$
              }
            };
            
            var jssor_1_slider = new $JssorSlider$("jssor_1", jssor_1_options);
            
            //responsive code begin
            //you can remove responsive code if you don't want the slider scales while window resizing
            function ScaleSlider() {
                var refSize = jssor_1_slider.$Elmt.parentNode.clientWidth;
                if (refSize) {
                    refSize = Math.min(refSize, 1000);
                    jssor_1_slider.$ScaleWidth(refSize);
                }
                else {
                    window.setTimeout(ScaleSlider, 30);
                }
            }
            ScaleSlider();
            $(window).bind("load", ScaleSlider);
            $(window).bind("resize", ScaleSlider);
            $(window).bind("orientationchange", ScaleSlider);
            //responsive code end
        });
    </script>

  
	</head>
	<body>
		<div id="container">
			<div id="header">
				<div class="logo">
					<img src="images/logo.jpg" width="150px" />
				</div>
				<h2>PHONE: +230 5885-1000</h2>
				<h3>info@technetengineering.com</h3>
			</div>
			<div id="menubar">
				<ul class="dropdown">
					<li><a href="">Home</a></li>
					<li><a href="">Engineering Designs</a>
						<ul class="sub_menu">
							<li><a href="">Layouts</a></li>
							<li><a href="">Electrical Dsitribution Networks</a></li>
							<li><a href="">Troubleshooting Details</a></li>
							<li><a href="">Lighting Designs</a></li>
							<li><a href="">Control System Designs</a></li>
						</ul>
					</li>
					<li><a href="">Construction Services</a>
						<ul class="sub_menu">
							<li><a href="">LV Panel Fabrication and Installation</a></li>
							<li><a href="">Motor Installation</a></li>
							<li><a href="">LV Cable Pulling and Termination</a></li>
							<li><a href="">Access Control Devices</a></li>
							<li><a href="">Lighting Fixtures</a></li>
							<li><a href="">Earthing Systems</a></li>
						</ul>							
					</li>
					<li><a href="">Inspection & Testing</a>
						<ul class="sub_menu">
							<li><a href="">Precom & Com Expertise</a></li>
							<li><a href="">Factory Acceptance Testing</a></li>
							<li><a href="">Installation Integrity Checks</a></li>
						</ul>
					</li>
					<li><a href="">Maintenance Services</a>
						<ul class="sub_menu">
							<li><a href="">General Maintenance Contracts</a></li>
							<li><a href="">Preventive Maintenance</a></li>
							<li><a href="">Corrective Maintenance</a></li>
							<li><a href="">General Consultation</a></li>
						</ul>
					</li>
					<li><a href="">Contact Us</a></li>
				</ul>
			</div>
			<div id="banner">
    <div id="jssor_1" style="position: relative; margin: 0 auto; top: 0px; left: 0px; width: 1000px; height: 350px; overflow: hidden; visibility: hidden;">
        <!-- Loading Screen -->
        <div data-u="loading" style="position: absolute; top: 0px; left: 0px;">
            <div style="filter: alpha(opacity=70); opacity: 0.7; position: absolute; display: block; top: 0px; left: 0px; width: 100%; height: 100%;"></div>
            <div style="position:absolute;display:block;background:url('img/loading.gif') no-repeat center center;top:0px;left:0px;width:100%;height:100%;"></div>
        </div>
        <div data-u="slides" style="cursor: default; position: relative; top: 0px; left: 0px; width: 1000px; height: 350px; overflow: hidden;">
            <div data-p="112.50" style="display: none;">
                <img data-u="image" src="images/banner1.jpg" />
            </div>
            <div data-p="112.50" style="display: none;">
                <img data-u="image" src="images/banner2.jpg" />
            </div>
            <div data-p="112.50" style="display: none;">
                <img data-u="image" src="images/banner3.jpg" />
            </div>
            <div data-p="112.50" style="display: none;">
                <img data-u="image" src="images/banner4.jpg" />
            </div>
        </div>
    </div>
</div>
			
			<div id="bottom">
				<div id="bottombanner">
					<div class="bottombannertabs">
						<div class="bottombannertabimage">
							<img src="images/panel.jpg" class="tabimage" />
						</div>
						<h3>Construction</h3>
						<p>Panel Building & Installation</p>
						<img src="images/arrow.png" class="arrow" />						
					</div>
					<div class="bottombannertabs">
						<div class="bottombannertabimage">
							<img src="images/testing.jpg" class="tabimage" />
						</div>
						<h3>Testing & Inspection</h3>
						<p>Experience our expertise in Testing and Inspection</p>
						<img src="images/arrow.png" class="arrow" />						
					</div>
					<div class="bottombannertabs">
						<div class="bottombannertabimage">
							<img src="images/maintenance.jpg" class="tabimage" />
						</div>
						<h3>Maintenance Services</h3>
						<p>Your installation remains safe in our hands</p>
						<img src="images/arrow.png" class="arrow" />						
					</div>
				</div>
				<div id="bottomleft">
					<div id="bottomintro">
						<h2>Technet Engineering Services</h2>
						<p><strong>Technet Engineering</strong> responds with licensed electricians for your residential, commercial and industrial repairs, remodels, new construction and maintenance contracts. Our professional, uniformed team is licensed, bonded and insured. We'll respond same-day for an emergency and arrive on time for an appointment. We'll walk your property and give you a free estimate for electrical, low-voltage LED and photovoltaic energy systems. We'll do the job on the spot and clean-up after ourselves too. In the case of a complex project, we'll meet construction deadlines and pass inspection the first time, saving you time and money.</p>
					</div>
					<div id="bottomgetstarted">
						<div id="bottomgetstartedleft">
							<h2>Excellent Service Delivery and Professional Expertise</h2>
							<p>We're proud of our track record & our customer testimonials underscore our reputation for fine service, exceptional workmanship, & detailed clean-up when the job is done.</p>
						</div>
						<div id="bottomgetstartedright">
							<div class="getstarted">Let's Get Started</div>						
							<span class="call">CALL US NOW AT</span>
							<span class="callno">+230 5885-1000</span>
						</div>
					</div>
					<div id="range">
						<h2>Our Range of Electrical Services</h2>
						<div class="rangediv">
							<ul>
								<li><a href="">Engineering Designs</a>
									<ul>
										<li><a href="">Layouts</a></li>
										<li><a href="">Electrical Dsitribution Networks</a></li>
										<li><a href="">Troubleshooting Details</a></li>
										<li><a href="">Lighting Designs</a></li>
										<li><a href="">Control System Designs</a></li>
									</ul>
								</li>
								<li><a href="">Construction Services</a>
									<ul>
										<li><a href="">LV Panel Fabrication and Installation</a></li>
										<li><a href="">Motor Installation</a></li>
										<li><a href="">LV Cable Pulling and Termination</a></li>
										<li><a href="">Access Control Devices</a></li>
										<li><a href="">Lighting Fixtures</a></li>
										<li><a href="">Earthing Systems</a></li>
									</ul>							
								</li>
							</ul>
						</div>
						<div class="rangediv">
							<ul>
								<li><a href="">Inspection & Testing</a>
									<ul>
										<li><a href="">Precommissioning and Commissioning Expertise</a></li>
										<li><a href="">Factory Acceptance Testing</a></li>
										<li><a href="">Electrical Installation Integrity Checks</a></li>
									</ul>
								</li>
								<li><a href="">Maintenance Services</a>
									<ul>
										<li><a href="">General Maintenance Contracts</a></li>
										<li><a href="">Preventive Maintenance</a></li>
										<li><a href="">Corrective Maintenance</a></li>
										<li><a href="">General Troubleshooting & Consultation Services</a></li>
									</ul>
								</li>
							</ul>
						</div>
					</div>
					<div id="alliance">
						<h2>Our Clients and Alliances</h2>
						<img src="images/alliance.png" class="alliances"/>
					</div>					
				</div>
				<div id="bottomright">		
					<div id="articles">
						<h2>EXPERT ARTICLES</h2>
						<div id="articlesinner">
							<h3>EXPERT ARTICLES</h3>
							<p>Please creat some articles for this section... <a href="" class="readmore">Read More</a></p>
							<h3>EXPERT ARTICLES</h3>
							<p>Please creat some articles for this section... <a href="" class="readmore">Read More</a></p>
							<h3>EXPERT ARTICLES</h3>
							<p>Please creat some articles for this section... <a href="" class="readmore">Read More</a></p>
							<h3>EXPERT ARTICLES</h3>
							<p>Please creat some articles for this section... <a href="" class="readmore">Read More</a></p>
						</div>
					</div>
				</div>
				<div style="clear:both;"></div>
			</div>
		</div>
		<div id="footer">
			<div id="footerinner">
				<div class="footerblock">
					<a href="">About Us</a>					
				</div>
				<div class="footerblock">
					<a href="">Engineering Designs</a>
					<ul>
						<li><a href="">Layouts</a></li>
						<li><a href="">Electrical Dsitribution Networks</a></li>
						<li><a href="">Troubleshooting Details</a></li>
						<li><a href="">Lighting Designs</a></li>
						<li><a href="">Control System Designs</a></li>
					</ul>
				</div>
				<div class="footerblock">
					<a href="">Construction Services</a>
					<ul>
						<li><a href="">LV Panel Fabrication and Installation</a></li>
						<li><a href="">Motor Installation</a></li>
						<li><a href="">LV Cable Pulling and Termination</a></li>
						<li><a href="">Access Control Devices</a></li>
						<li><a href="">Lighting Fixtures</a></li>
						<li><a href="">Earthing Systems</a></li>
					</ul>	
				</div>
				<div class="footerblock">
					<a href="">Inspection & Testing</a>
					<ul>
						<li><a href="">Precommissioning and Commissioning Expertise</a></li>
						<li><a href="">Factory Acceptance Testing</a></li>
						<li><a href="">Electrical Installation Integrity Checks</a></li>
					</ul>
				</div>
				<div class="footerblock">
					<a href="">Maintenance Services</a>
					<ul>
						<li><a href="">General Maintenance Contracts</a></li>
						<li><a href="">Preventive Maintenance</a></li>
						<li><a href="">Corrective Maintenance</a></li>
						<li><a href="">General Troubleshooting & Consultation Services</a></li>
					</ul>
				</div>
				<p class="copy">Copyright &copy 2016 Allstar Electrical. All rights reserved.</p>
			</div>
		</div>
	</body>
</html>