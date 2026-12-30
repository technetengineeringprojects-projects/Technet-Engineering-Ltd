<?php require_once("panelsrequire.php");?>
<div id="panel">
	<h3>Products</h3>
	<form id="updateform" method="POST">
		<label>Product name:</label>
		<input type="text" id="name" name="name" placeholder="Enter product name" class="niceinput" />
		<label>Product description</label>
		<textarea id="description" name="description"></textarea><br />
		<input type="submit" id="add" name="add" value="Add" class="nicebtn"/><br />
	</form>
		<script type="text/javascript">
			$(document).ready(function(e){
				$("#updateform").on('submit',(function(e) {
					e.preventDefault();
					if($("#name").val() == ""){
						$('#name').css('border', '1px solid #ff0000');
						$('#targetlayer').show().text('Please type something on the PRODUCT NAME field above').delay(3000).fadeOut();
					}else if($("#description").val() == ""){
						$('#description').css('border', '1px solid #ff0000');
						$('#targetlayer').show().text('Please type something on the PRODUCT DESCRIPTION field above').delay(3000).fadeOut();
					}else{
						$("#add").attr('value', 'Adding...').attr('disabled', 'disabled');						
						$.ajax({
							url: "crud/products.php",
							type: "POST",
							data:  new FormData(this),
							contentType: false,
							cache: false,
							processData:false,
							success: function(html){
								$("#name").val("");
								$("#description").val("");
								$('#add').attr('value', 'add').removeAttr('disabled');
								$("#newproduct").html(html);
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
		<div id="newproduct"></div>				
		<div style="clear:both;"></div>	
			<?php
				$products = Products::find_all();
				foreach($products as $product){
					echo "<div class='post'>";
					echo "<h3>" . $product->name . "</h3>";
					echo $product->description . "</div>";	
				}
			?>
</div>