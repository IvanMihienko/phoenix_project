$(document).ready(function(){
	nowTime();
	experienceCount();
	lessonShow();
	reviewImg();
	reviewResult();
	heartCount();
	ratingChild();
	lessonproShow();

	//alert("https://youtu.be/ICYzkG-kowE".replace( "https://youtu.be/", "https://www.youtube.com/embed/"));

	$("[name='user_phone']").mask("+7 (999) 999-99-99");

	$('.form-input').focus(function(){
		$('.error-form').css('opacity', '0');
	});

	$('.menu-xs__link').click(function(){
		$(this).toggleClass('menu-xs__active');
		$('.menu-left').toggleClass('menu-active');
	});

	$('[data-fancybox="gallery"]').fancybox({
		buttons : [
			'zoom',
			'thumbs',
			'close'
		]
	});

	$('.menu-left a').click(function(){
		$('.menu-left a').removeClass('active');
		$(this).addClass('active');
	});

	$('.review-submit').click(function(){
		var now = new Date();
		var date = now.getDate();
		var month = now.getMonth() + 1;
		var hour = now.getHours();
		var minute = now.getMinutes();

		var lesson_month = $(this).parent('form').find("[name='lesson_month']").val();
		var lesson_day = $(this).parent('form').find("[name='lesson_day']").val();

		if((month == lesson_month)&((date == lesson_day))){
			var review_result = 1;
		}
		else {
			var review_result = 0;
		}

		if (date < 10){
		  var date = '0' + String(date);
		}
		if (month < 10){
		  var month = '0' + String(month);
		}
		if (hour < 10){
		  var hour = '0' + String(hour);
		}
		if (minute < 10){
		  var minute = '0' + String(minute);
		}
		var review_date = String(date) + '.' + String(month) + ' ' + String(hour) + ':' + String(minute);
		$("[name='review_date']").val(review_date);
		$("[name='review_result']").val(review_result);
	})

	$('.review-pro').click(function(){
		var now = new Date();
		var date = now.getDate();
		var month = now.getMonth() + 1;
		var hour = now.getHours();
		var minute = now.getMinutes();

		if (date < 10){
		  var date = '0' + String(date);
		}
		if (month < 10){
		  var month = '0' + String(month);
		}
		if (hour < 10){
		  var hour = '0' + String(hour);
		}
		if (minute < 10){
		  var minute = '0' + String(minute);
		}
		var review_date = String(date) + '.' + String(month) + ' ' + String(hour) + ':' + String(minute);
		$("[name='review_date']").val(review_date);
	})

	function nowTime(){
		var now = new Date();
		var date = now.getDate();
		var month = now.getMonth() + 1;
		var hour = now.getHours();
		var minute = now.getMinutes();

		$("[name='counter_month']").val(month);
		$("[name='counter_day']").val(date);

		var counter_link = 'counter.php?day='+date+'&month='+month+'';
		$('.counter-link').attr('href', counter_link);

		if (date < 10){
		  var date = '0' + String(date);
		}
		if (month < 10){
		  var month = '0' + String(month);
		}
		if (hour < 10){
		  var hour = '0' + String(hour);
		}
		if (minute < 10){
		  var minute = '0' + String(minute);
		}
		var menu_time = String(date) + '.' + String(month) + ' - ' + String(hour) + ':' + String(minute);
		$('.menu-time b').text(menu_time);
	}

	function lessonShow(){
		var now = new Date();
		var date = now.getDate();
		var month = now.getMonth() + 1;
		var hour = now.getHours();

		$('.lesson-item').each(function(){
			var lesson_day = $(this).attr('data-day');
			var lesson_month = $(this).attr('data-month');
			var lesson_time = $(this).attr('data-time');
			var item = $(this).parent('.lesson-item__wrap');

			if(month > lesson_month){
				$(item).show();
			}
			else {
				if(month == lesson_month){
					if(date > lesson_day){
						$(item).show();
					}
					else {
						if(date == lesson_day){
							if(hour >= lesson_time){
								$(item).show();
							}
						}
					}
				}
			}
		})
	}

	function lessonproShow(){	
		$('.lessonpro-item__wrap').each(function(){
			var active = $(this).find('.lesson-item').attr('data-active');
			if (active == 1){
				$(this).find('.lesson-item').show();
				$(this).next('.lessonpro-item__wrap').find('.lesson-item').show();
			}
			else {
				if($(this).prev('.lessonpro-item__wrap').find('.lesson-item').attr('data-active') == 1){
					$(this).find('.lesson-item').show();
				}
				else {
					$(this).find('.lesson-item').hide();
				}
			}
		})
		$('.lessonpro-item__wrap').eq(0).find('.lesson-item').show();
	}

	function reviewImg(){
		$('.lesson-review').each(function(){
			$(this).find('a').each(function(){
				var review_img = $(this).attr('href');
				if(review_img == 'img/uploads/noimg.png'){
					$(this).removeAttr('data-fancybox');
					$(this).hide();
				}
			})
		})
	}

	function reviewResult(){
		$('.lesson-review').each(function(){
			var review_result = $(this).find('.lesson-review__result').attr('data-result');
			if(review_result == 1){
				$(this).find('.lesson-review__result').text('Принято');
				$(this).find('.lesson-review__result').css('background', 'green');
			}
			if(review_result == 0){
				$(this).find('.lesson-review__result').text('Не принято');
				$(this).find('.lesson-review__result').css('background', 'red');
			}
			if(review_result == 2){
				$(this).find('.lesson-review__result').text('Проверяется');
				$(this).find('.lesson-review__result').css('background', 'grey');
			}
		})
	}

	function heartCount(){
		var heart = 1;
		var heart_num = $('.heart-items').attr('data-heart');
		$('.heart-img').each(function(){
			if(heart_num >= heart){
				$(this).css('opacity', '1');
				heart = heart + 1;
			}
			else {
				$(this).css('opacity', '.35');
				heart = heart + 1;
			}
		})
	}

	function experienceCount(){
		var level_now = $('.level-shield').text();
		var exp_now = $('.main-profile__exp span b').text();
		var exp_next = 100 * (Math.pow(1.8,level_now));
		if(level_now == 1){
			var exp_prev = 0;
		}
		else {
			var exp_prev = 100 * (Math.pow(1.8,level_now-1));
		}
		var exp_procent = (exp_next - exp_prev)/100;
		var procent_now = (exp_now - exp_prev)/exp_procent;
		$('.profile-exp__line').css('width', procent_now+'%');
	}

	function ratingChild(){
		$('.rating-items').eq(0).addClass('rating-items1');
		$('.rating-items').eq(1).addClass('rating-items2');
		$('.rating-items').eq(2).addClass('rating-items3');
	}

	$('.sort-list__link').click(function(){
		if($(this).attr('data-show') == 0){
			$('.sort-list').slideDown(200);
			$(this).attr('data-show', '1');
		}
		else {
			$('.sort-list').slideUp(200);
			$(this).attr('data-show', '0');
		}
	})

});