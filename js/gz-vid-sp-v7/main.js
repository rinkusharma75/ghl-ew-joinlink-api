/*** faq section ****/
	var $question = $('.accordion_head');
	var $answer = $('.accordion_body');
	$question.click(function(){
		// Hide all answers
		$answer.slideUp();
		// Check if this answer is already open
		if($(this).hasClass('active')){
			// If already open, remove 'open' class and hide answer
			$(this).removeClass('active').next($answer).slideUp();
		// If it is not open...
		}else{
			// Remove 'open' class from all other questions
			$question.removeClass('active');
			// Open this answer and add 'open' class
			$(this).addClass('active').next($answer).slideDown();
          	
				   
		}
	});
	$(window).scroll(function(){
    if ($(this).scrollTop() > 300) {
       $('.scroll-top').addClass('open');
    } else {
       $('.scroll-top').removeClass('open');
    }
});	

$('.reclaim_life .feature_box').on('mouseenter', function () {
	$(this).addClass('active').parent().siblings().find('.feature_box').removeClass('active');
})