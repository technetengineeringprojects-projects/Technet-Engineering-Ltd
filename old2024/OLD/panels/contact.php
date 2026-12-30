<?php require_once("panelsrequire.php");?>
<div id="panel">
	<form id="updateform" method="POST">
		<h3>Contact Address</h3>
		<textarea id="contactaddress" name="contactaddress"></textarea><br />
		<input type="submit" id="update" name="update" value="Update" class="nicebtn"/><br />
	</form>
		<script type="text/javascript">
			$(document).ready(function(e){
				$("#updateform").on('submit',(function(e) {
					e.preventDefault();
					if($("#contactaddress").val() == ""){
						$('#contactaddress').css('border', '1px solid #ff0000');
						$('#targetlayer').show().text('Please type you contactaddress address in the field above').delay(3000).fadeOut();
					}else{
						$("#update").attr('value', 'Updating...').attr('disabled', 'disabled');						
						$.ajax({
							url: "crud/contact.php",
							type: "POST",
							data:  new FormData(this),
							contentType: false,
							cache: false,
							processData:false,
							success: function(html){
								$('#contactaddress').css('border', '1px solid #aaaaaa');
								$("#contactaddress").val("");
								$('#update').attr('value', 'Update').removeAttr('disabled');
								$("#targetlayer").after(html);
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
		<div style="clear:both;"></div>	
		<?php
			$homeposts = Content::find_all_contact();
			foreach($homeposts as $homepost){
				echo "<div class='post'>" . $homepost->content . "</div>";
			}
		?>
</div>