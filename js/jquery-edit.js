$(document).ready(function(){
			
	$(window).scroll(function(){

		if($(window).scrollTop() > 130)
		{
			$(".top_arrow").fadeIn();
			$(".fix_nav").css("position", "fixed");
			$(".fix_nav").css("top", 0);
		}
		else
		{
			$(".top_arrow").fadeOut();
			$(".fix_nav").css("position", "static");
		}
	});

	//////////////////////////////////////
	
	$(".top_arrow").click(function(){
		$("body,html").animate({
			"scrollTop":0
		});
	});

	
});
