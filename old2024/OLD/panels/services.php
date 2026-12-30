<?php require_once("panelsrequire.php");?>
<div id="panel">
	<h3>Services</h3>
	<form id="updateform" method="POST">
		<label>Service name:</label>
		<input type="text" id="name" name="name" placeholder="Enter service name" class="niceinput" />
		<label>Service description</label>
		<textarea id="description" name="description"></textarea><br />
		<input type="submit" id="add" name="add" value="Add" class="nicebtn"/><br />
	</form>
		<script type="text/javascript">
			$(document).ready(function(e){
				$("#updateform").on('submit',(function(e) {
					e.preventDefault();
					if($("#name").val() == ""){
						$('#name').css('border', '1px solid #ff0000');
						$('#targetlayer').show().text('Please type something on the SERVICE NAME field above').delay(3000).fadeOut();
					}else if($("#description").val() == ""){
						$('#description').css('border', '1px solid #ff0000');
						$('#targetlayer').show().text('Please type something on the SERVICE DESCRIPTION field above').delay(3000).fadeOut();
					}else{
						$("#add").attr('value', 'Adding...').attr('disabled', 'disabled');						
						$.ajax({
							url: "crud/services.php",
							type: "POST",
							data:  new FormData(this),
							contentType: false,
							cache: false,
							processData:false,
							success: function(html){
								$("#name").val("");
								$("#description").val("");
								$('#add').attr('value', 'add').removeAttr('disabled');
								$("#newservice").html(html);
							},
							error: function() 
							{
							} 	        
					   });
				   }
				}));
			});
		</script>
		<div id="targetlayer"></div>				
		<div id="newservice"></div>				
		<div style="clear:both;"></div>	
			<?php
				$services = Services::find_all();
				foreach($services as $service){
					echo "<div class='post'>";
					echo "<h3>" . $service->name . "</h3>";
					echo $service->description . "</div>";	
				}
			?>
</div>