$('#document').ready(function(){
	function validate_loginemail(email){
		$.post('newphpfiles/emailvalidate.php', { email: email }, function(data){
			$('#login_feedback').text(data);
		});
	}	
	function validate_createmail(email){
		$.post('newphpfiles/emailvalidate.php', { email: email }, function(data){
			$('#create_feedback').text(data);
		});
	}

	$('#loginemail').focusin(function(){
		if($('#loginemail').val() === ''){
			
		}else{
			validate_loginemail($('#loginemail').val());		
		}
		}).blur(function(){
			$('#login_feedback').text('');	
	}).blur(function(){
		if($('#loginemail').val() === ''){
			
		}else{
			validate_loginemail($('#loginemail').val());		
		}
	});
	
	$('#login').click(function(){
		$(this).attr('value', 'Processing').attr('disabled', 'disabled');
		if($('#noticeid')){
			noticeid = $('#noticeid').val();
		}else{
			noticeid = "";		
		}		
		if($('#loginemail').val() === ''){
			$(this).attr('value', 'Login').removeAttr('disabled');
			$('#login_feedback').text('Please enter your email');
		}else if($('#password').val() === ''){
			$(this).attr('value', 'Login').removeAttr('disabled');
			$('#login_feedback').text('Please enter your password');
		}else{
			$.post('newphpfiles/emailcheck.php', { 
				email: $('#loginemail').val(),
				password: $('#password').val(),
				noticeid: noticeid
				}, function(data){
					if(data == "Please check your username/password combination"){
						$('#login').attr('value', 'Login').removeAttr('disabled');					
						$('#login_feedback').text(data);
					}else if(data == "This account is not yet activated."){
						$('#login').attr('value', 'Login').removeAttr('disabled');					
						$('#login_feedback').text(data);
					}else{
						window.location = data;
					}
			});		
		}
		return false;		
	});	
	$('.lists').click(function(){
		$('#login_alert').fadeIn().text('Sorry, but you must be logged in to view posts').delay(3000).fadeOut();
	});
	
	// $('#signupbtn').click(function(){
		// if($('#firstname').val() === ''){
			// $('#new_feedback').fadeIn().text('Please enter your firstname').delay(3000).fadeOut();
		// }else if($('#lastname').val() === ''){
			// $('#new_feedback').fadeIn().text('Please enter your lastname').delay(3000).fadeOut();
		// }else if($('#createmail').val() === ''){
			// $('#new_feedback').fadeIn().text('Please enter your email').delay(3000).fadeOut();
		// }else if($('#remail').val() === ''){
			// $('#new_feedback').fadeIn().text('Please re-enter your email').delay(3000).fadeOut();
		// }else if($('#createpassword').val() === ''){
			// $('#new_feedback').fadeIn().text('Please enter your password').delay(3000).fadeOut();
		// }else{
			// $.post('newphpfiles/emailvalidate.php', { email: $('#createmail').val() }, function(data){
				// if(data == "That doesn't appear to be a valid email address..."){
					// $('#new_feedback').text(data);				
				// }else{
					// $.post('newphpfiles/createnew.php', { 
						// firstname: $('#firstname').val(),
						// lastname: $('#lastname').val(),
						// email: $('#createmail').val(),
						// password: $('#createpassword').val()
						// }, function(data){
						// if(data == 'successful'){						
							// $('#new_feedback').text(data);
							// window.location = "activate.php";				
						// }else{
							// $('#new_feedback').fadeIn().text(data);
						// }							
					// });
				// }
			// });
		// }
		// return false;
	// });
			$("#signupform").on('submit',(function(e) {
				e.preventDefault();
				if($('#firstname').val() === ''){
					$('#new_feedback').fadeIn().text('Please enter your firstname').delay(3000).fadeOut();
				}else if($('#lastname').val() === ''){
					$('#new_feedback').fadeIn().text('Please enter your lastname').delay(3000).fadeOut();
				}else if($('#createmail').val() === ''){
					$('#new_feedback').fadeIn().text('Please enter your email').delay(3000).fadeOut();
				}else if($('#remail').val() === ''){
					$('#new_feedback').fadeIn().text('Please re-enter your email').delay(3000).fadeOut();
				}else if($('#createpassword').val() === ''){
					$('#new_feedback').fadeIn().text('Please enter your password').delay(3000).fadeOut();
				}else{
					$('#new_feedback').fadeIn().text("Creating account");
					$("#signupbtn").attr('value', 'Processing').attr('disabled', 'disabled');
					$.ajax({
						url: "newphpfiles/createnew.php",
						type: "POST",
						data:  new FormData(this),
						contentType: false,
						cache: false,
						processData:false,
						success: function(html){
							if(html == 'successful'){						
								$('#new_feedback').fadeIn().text(html);
								window.location = "activate.php";				
							}else{
								$('#new_feedback').fadeIn().text(html);
								$('#signupbtn').attr('value', 'Sign Up').removeAttr('disabled');
							}
						},
						error: function() 
						{
						} 	        
				   });
			   }
			}));	
	
	$('#createmail').focusin(function(){
		if($('#createmail').val() === ''){

		}else{
			validate_createmail($('#createmail').val());		
		}
		}).blur(function(){
			$('#create_feedback').fadeIn().text('');	
	}).blur(function(){
		if($('#createmail').val() === ''){
			
		}else{
			validate_createmail($('#createmail').val());		
		}
	});		
	$('#remail').focusin(function(){
		if($('#createmail').val() == ''){
			$('#r_feedback').fadeIn().text('Please enter your email address in the above field').delay(3000).fadeOut();
		}else{
			if($('#remail').val() == ''){
				$('#r_feedback').fadeIn().text('re-enter your email address...').delay(3000).fadeOut();
			}
		}
		}).blur(function(){
			if($('#createmail').val() != $('#remail').val()){
				$('#r_feedback').fadeIn().text('email addresses do not match').delay(3000).fadeOut();
			}else{
				$('#r_feedback').fadeIn().text('');	
			}
	}).keyup(function(){
		if($('#createmail').val() == ''){
			
		}else{
			if($('#remail').val() == ''){
				$('#r_feedback').text('re-enter your email address...').delay(3000).fadeOut();
			}
		}
	});	
});