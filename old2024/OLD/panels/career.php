<?php require_once("panelsrequire.php");?>
<div id="panel">
	<form id="updateform" method="POST">
		<h3>Jobs</h3>
		<label>Job title:</label>
		<input type="text" name="title" id="title" placeholder="Enter a job title" class="niceinput"  />
		<label>Description:</label>
		<textarea id="description" name="description"></textarea><br />
		<input type="submit" id="update" name="update" value="Update" class="nicebtn"/><br />
	</form>
		<script type="text/javascript">
			$(document).ready(function(e){
				$("#updateform").on('submit',(function(e) {
					e.preventDefault();
					if($("#title").val() == ""){
						$('#title').css('border', '1px solid #ff0000');
						$('#targetlayer').show().text('Please type a JOB TITLE in the field above').delay(3000).fadeOut();
					}else if($("#description").val() == ""){
						$('#description').css('border', '1px solid #ff0000');
						$('#targetlayer').show().text('Please type a JOB DESCRIPTION in the field above').delay(3000).fadeOut();
					}else{
						$("#update").attr('value', 'Updating...').attr('disabled', 'disabled');						
						$.ajax({
							url: "crud/career.php",
							type: "POST",
							data:  new FormData(this),
							contentType: false,
							cache: false,
							processData:false,
							success: function(html){
								$('#title').css('border', '1px solid #aaaaaa');
								$('#description').css('border', '1px solid #aaaaaa');
								$("#title").val("");
								$("#description").val("");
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
			$careerposts = Career::find_all();
			foreach($careerposts as $careerpost){
				echo "<div class='post'>";
				echo "<h3>" . $careerpost->title . "</h3>";
				echo $careerpost->description . "</div>";	
			}
		?>
</div>