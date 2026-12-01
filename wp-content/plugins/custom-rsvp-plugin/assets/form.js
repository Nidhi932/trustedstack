// var rsvp_js = $.noConflict();
(function($){
	$(function() {
        $('.rsvp-form .select-dropdown .__csrvp_dropdown').on('click',function () {
            $(this).closest('.dropdown-toggle').attr('aria-expanded', function (i, attr) {return attr == true ? false : true});
         });

		$('.rsvp-form .select-dropdown .dropdown-item').on('click', function() {
            $(this).closest('.select-dropdown').find('.dropdown-toggle input').val($(this).text());
            $('.rsvp-form .dropdown-toggle').attr('aria-expanded','false');
        });

		$('.rsvp-form input[type="submit"]').after('<span class="loading"></span>');
		var rsvpForm = document.getElementById('rsvp-form');
		if(rsvpForm != '' || rsvpForm != null){
			var url = rsvpForm.dataset.url;
		}
		var params = new FormData(rsvpForm);

		var file_data,form_data;

	    $('#rsvp-file').on('change',function(){
		    file_data = $('#rsvp-file').prop('files')[0];
		    form_data = new FormData();
		    form_data.append('file', file_data);
		    form_data.append('action', 'file_upload');
	    })

		// $.validator.methods.text = function( value, element ) {
		// 	var textRegex = /^[A-Za-z0-9 ']+$/;
		//     return this.optional(element) || (!!value.trim().toLocaleLowerCase().match(textRegex));
		// }

		// $.validator.methods.email = function( value, element ) {
		// 	var emailRegex = /^([\w-\.]+)@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.)|(([\w-]+\.)+))([a-zA-Z]{2,14}|[0-9]{1,3})(\]?)$/;
		// 	var domain = value.split('@')[1];
		//     return this.optional(element) || (!!value.trim().toLocaleLowerCase().match(emailRegex));
		// }

		$.validator.methods.url = function( value, element ) {
			var webRegex = /^(http:\/\/|https:\/\/)?[\w-]+(\.[\w-]+)+([\w.,@?^=%&amp;:\/~+#-]*[\w@?^=%&amp;\/~+#-])?/;
			return this.optional(element) || (!!value.trim().toLocaleLowerCase().match(webRegex));
		}

		$.validator.methods.phone = function( value, element ) {
			var phoneRegex = /^[+]*[]{0,1}[0-9]{1,4}[]{0,1}[-/0-9]*$/;
			return phoneRegex.test(value.trim());
		    return this.optional(element) || (!!value.trim().match(phoneRegex));
		}

		$.validator.methods.filesize = function( value, element, param ) {
			return this.optional(element) || (element.files[0].size <= param);
		}

		$.extend(jQuery.validator.messages, {
			 phone: jQuery.validator.format("The telephone number is invalid."),
		// 	// text: jQuery.validator.format("Letters, Numbers, Apostrophe and Space only please"),
			filesize: jQuery.validator.format("File size must be less than {0}"),
		});
		try{
			$.validator.addMethod("textValidation", function(value, element) {
				var textRegex = /^\w|^\d[A-Za-z0-9 \\\\']+$/;
				return this.optional(element) || (!!value.trim().toLocaleLowerCase().match(textRegex));
			}, "Letters and Space only please!");
			$.validator.addMethod("emailValidation", function(value, element) {
				var emailRegex = /^([\w-\.]+)@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.)|(([\w-]+\.)+))([a-zA-Z]{2,14}|[0-9]{1,3})(\]?)$/;
				var domain = value.split('@')[1];
			    return this.optional(element) || (!!value.trim().toLocaleLowerCase().match(emailRegex));
			}, "Please enter a valid email!");
			// $.validator.addMethod("urlValidation", function(value, element) {
			// 	var webRegex = /^(http:\/\/|https:\/\/)?[\w-]+(\.[\w-]+)+([\w.,@?^=%&amp;:\/~+#-]*[\w@?^=%&amp;\/~+#-])?/;
			// 	return this.optional(element) || (!!value.trim().toLocaleLowerCase().match(webRegex));
			// }, "Please enter a valid url!");
			// $.validator.addMethod("phoneValidation", function(value, element) {
			// 	var phoneRegex = /^[+]*[]{0,1}[0-9]{1,4}[]{0,1}[-/0-9]*$/;
			// 	return phoneRegex.test(value.trim());
			//     return this.optional(element) || (!!value.trim().match(phoneRegex));
			// }, "Please enter a valid phone number!" );
			// $.validator.addMethod("fileValidation", function(value, element, param) {
			// 	return this.optional(element) || (element.files[0].size <= param);
			// }, "File size must be less than {0}");
		} catch(ex){
			console.log("Error caught adding custom validation rules: ", ex);
		}
		$.validator.addClassRules({
			'__csrvp_textfield':{
				textValidation: true,
			},
			'__csrvp_emailfield':{
				emailValidation: true,
			},
			// '__csrvp_urlfield':{
			// 	urlValidation: true,
			// },
			// '__csrvp_phonefield':{
			// 	phoneValidation: true,
			// },
			// '__csrvp_filefield':{
			// 	fileValidation: true,
			// }
		});
		$('form[name="rsvp-form"]').each(function () {
			$_crsvp_form = $(this);
			$_crsvp_form.validate({
				errorClass: 'error',
				errorElement: 'p',
				submitHandler: function (form) {
					var fd = new FormData(form);
					var file = $('form[name="rsvp-form"] input[type="file"]');
					$($_crsvp_form).addClass('submited');
					$($_crsvp_form).trigger('rsvpSubmit');
					$('form[name="rsvp-form"] input,form[name="rsvp-form"] textarea').attr('disabled', true);
					if (file.length > 0) {
						// var individual_file = file[0].files[0];
						// fd.append("file", individual_file);
						$.each($('input[type="file"]'), function (i, obj) {
							$.each(obj.files, function (j, file) {
								fd.append('file[' + i + ']', file);
							});
						});
					}
					fd.append('action', 'rsvp_submit');

					var recaptchaSource = document.getElementById('recaptcha_source');
					if (!!recaptchaSource) {
						window.dataLayer = window.dataLayer || [];
						grecaptcha.ready(function () {
							// do request for recaptcha token
							// response is promise with passed token
							grecaptcha.execute(recaptchaSource.dataset.skey, {action: 'validate_captcha'}).then(function (token) {
								// add token to form
								$('#submit-btn').prepend('<input type="hidden" name="g-recaptcha-response" value="' + token + '">');
								fd.append('token', token);
								if(window._isValidated === true){
									fd.append('isSecondaryCaptchaValid', true)
								}
								var postXHR = $.ajax({
									url: url,
									type: "POST",
									data: fd,
									dataType: 'json',
									cache: false,
									contentType: false,
									processData: false,
									success: function (resp) {
									}
								});
								postXHR.done( function( resp ){
									if(resp.status == false && resp.attempt == '2' && (window._isValidated !== true || resp.reattempt == '1')){
										let doesCaptchaExist = document.querySelector('canvas')
										if(!doesCaptchaExist || resp.reattempt == '1'){
											if($('.captcha-wrapper').length){
												$(".captcha-wrapper").remove();
												$('.user-text').val('');
											}
											//$('.user-text').val('');
											generateSecondaryCaptchaMarkup();
											if($('.server_resp').length){
												$('.server_resp').remove();
												let serverRespTag = document.createElement('p');
												serverRespTag.classList.add('server_resp');
												let submitBtnEle = document.querySelector('.submit-btn').closest('.form-input-wrap');
												submitBtnEle.parentNode.insertBefore(serverRespTag,submitBtnEle);
											}

											if(!! window.sec_captcha_loaded === false) {
												let scriptElement = document.createElement('script');
												scriptElement.src = form_scripts_extended_data.secondary_captcha_url;
												scriptElement.async = true;
												document.getElementsByTagName( "head" )[0].appendChild( scriptElement );
												scriptElement.onload = ()=>{
													let captchaObj = new window.SecondaryCaptcha({
														'text' : getCookie('rsvp_scpt_hvm'),
														'randomText' : false
													});
													captchaObj.generate();
													window.sec_captcha_loaded = true;
												}
											} else {
												let captchaObj = new window.SecondaryCaptcha({
													'text' : getCookie('rsvp_scpt_hvm'),
													'randomText' : false
												});
												captchaObj.generate();		
											}

											document.querySelector('.captcha-chat').style.display = "block";
										}
									} else {
										if(resp.status == true || resp.message == "user already registered"){
											$(rsvpForm)[0].reset();
										}
										if(resp.message == 'Request completed successfully!'){
											$($_crsvp_form).trigger('mailSent');
											$('body').addClass('form-submit-active');
											if(globalObj.is_contact_page){ window.location = globalObj.is_site_url+"/success/"; }
											else{ window.location = globalObj.is_site_url+"/thankyou/"; }
										}else if(resp.message == 'There was an error trying to send your message. Please try again later.'){
											$($_crsvp_form).trigger('mailFailed');
										}
									}
									$('.server_resp').show();
									$('.server_resp').text(resp.message);
									setTimeout(function () {
										$('.server_resp').hide();
									}, 10000);
									$($_crsvp_form).removeClass('submited');

									$('form[name="rsvp-form"] input,form[name="rsvp-form"] textarea').attr('disabled', false);
									if (resp.invalid == true) {
										$($_crsvp_form).trigger('InvalidData');
										$('.server_resp').addClass("invalid");
									} else {
										$('.server_resp').removeClass("invalid");
									}
									if (resp.message == 'Request completed successfully!') {
										$($_crsvp_form).trigger('mailSent');
										$('body').addClass('form-submit-active');

										const isGTMAvailable = window.dataLayer.find(element => element['gtm.start']);

										if (globalObj.is_contact_page) {
											if (isGTMAvailable) {
												window.dataLayer.push({
													event: 'contact-submit',
													eventCallback: function () {
														window.location = globalObj.is_site_url + "/success/";
													}
												});
											} else {
												window.location = globalObj.is_site_url + "/success/";
											}
										}

										if (globalObj.is_signup_page) {

											if (isGTMAvailable) {
												window.dataLayer.push({
													event: 'signup-submit',
													eventCallback: function () {
														window.location = globalObj.is_site_url + "/thankyou/";
													}
												});
											} else {
												window.location = globalObj.is_site_url + "/thankyou/";
											}
										}

									} else if (resp.message == 'There was an error trying to send your message. Please try again later.') {
										$($_crsvp_form).trigger('mailFailed');
									}
								});
								postXHR.fail(function (resp) {
									$($_crsvp_form).removeClass('submited');
									$('form[name="rsvp-form"] input,form[name="rsvp-form"] textarea').attr('disabled', false);
								});
							});
						});
					} else {
						var postXHR = $.ajax({
							url: url,
							type: "POST",
							data: fd,
							dataType: 'json',
							cache: false,
							contentType: false,
							processData: false,
							success: function (resp) {
							}
						});
						postXHR.done(function (resp) {
							if (resp.status == true || resp.message == "user already registered") {
								$(rsvpForm)[0].reset();
							}
							$('.server_resp').show();
							$('.server_resp').text(resp.message);
							setTimeout(function () {
								$('.server_resp').hide();
							}, 10000);
							$($_crsvp_form).removeClass('submited');
							$('form[name="rsvp-form"] input,form[name="rsvp-form"] textarea').attr('disabled', false);
							if (resp.invalid == true) {
								$($_crsvp_form).trigger('InvalidData');
								$('.server_resp').addClass("invalid");
							} else {
								$('.server_resp').removeClass("invalid");
							}
							if (resp.message == 'Request completed successfully!') {
								$($_crsvp_form).trigger('mailSent');
								$('body').addClass('form-submit-active');
								if (globalObj.is_contact_page) {
									window.location = globalObj.is_site_url + "/success/";
								} else {
									window.location = globalObj.is_site_url + "/thankyou/";
								}
							} else if (resp.message == 'There was an error trying to send your message. Please try again later.') {
								$($_crsvp_form).trigger('mailFailed');
							}
						});
						postXHR.fail(function (resp) {
							$($_crsvp_form).removeClass('submited');
							$('form[name="rsvp-form"] input,form[name="rsvp-form"] textarea').attr('disabled', false);
						});
					}
					return false;
				}
			});
		});

		function generateSecondaryCaptchaMarkup(){
			let secondaryCaptcha = `<div class="captcha-chat" style="display:none">
			<div class="captcha-container media">
				<div id="captcha">
					<input class="user-text btn-common" placeholder="Type here" type="text" name="captchaData"/>
				</div>
				<p class="secondary-captcha-error"></p>
				</div>
			</div>`;
			let secondaryCaptchaWrap = document.createElement('div');
			secondaryCaptchaWrap.classList.add('captcha-wrapper')
			secondaryCaptchaWrap.innerHTML = secondaryCaptcha;
			let submitBtn = document.querySelector('.submit-btn').closest('.form-input-wrap');
			submitBtn.parentNode.insertBefore(secondaryCaptchaWrap,submitBtn);
		}

		function getCookie(cookieName) {
			var name = cookieName + "=";
			var decodedCookie = decodeURIComponent(document.cookie);
			var cookieArray = decodedCookie.split(';');
		  
			for (var i = 0; i < cookieArray.length; i++) {
			  var cookie = cookieArray[i];
			  while (cookie.charAt(0) === ' ') {
				cookie = cookie.substring(1);
			  }
			  if (cookie.indexOf(name) === 0) {
				return cookie.substring(name.length, cookie.length);
			  }
			}
			return "";
		  }

	});
})(jQuery);
