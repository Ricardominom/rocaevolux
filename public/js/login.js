$(function(){
	$(".forgetpassword").on("click", function(e){
		e.preventDefault();
		$('#login-form').hide();
		$('#recover-form').show();
	});

	$(".showlogin").on("click", function(e){
		e.preventDefault();
		$('#login-form').show();
		$('#recover-form').hide();
	});
});

function hideCustomErrors(){
	document.querySelectorAll('.invalid').forEach((el) => {
		el.classList.remove('invalid');
	});
}

function showCustomErrors(){
	//alert('errores custom');
	document.querySelectorAll(':invalid').forEach((input) => {
		input.classList.add('invalid');
	});
}

// Example starter JavaScript for disabling form submissions if there are invalid fields
(function() {
	'use strict';
	window.addEventListener('load', function() {
		hideCustomErrors();
		let _recaptchaKey = (window.location.href.indexOf('dfsoft.mx') >= 1) ? '6LdX3AskAAAAANWwZKCh2O0232RJhLUej8DcWOml' : '6Lc-7x0oAAAAAPoNINEuGb9jaDi0sMhK9wVESGBM';
		// Fetch all the forms we want to apply custom Bootstrap validation styles to
		var forms = document.querySelectorAll('.recaptcha');
		// Loop over them and prevent submission
		var validation = Array.prototype.filter.call(forms, function(form) {
			form.noValidate = true;

			form.querySelectorAll('input').forEach((e) => {
				e.addEventListener("blur", ()=>{
					hideCustomErrors();
					showCustomErrors();
				});
			});

			form.addEventListener('submit', function(event) {
				event.preventDefault();
				hideCustomErrors();
				showCustomErrors();

				let recaptchaAction = (form.id == 'recover-form') ? 'recoverpass' : 'login';
				if (form.checkValidity() === false) {
					event.stopPropagation();
				}
				else{
					$(event.target).find('button[type=submit]').prop('disabled', true).hide();
					grecaptcha.ready(function() {
						grecaptcha.execute(_recaptchaKey, {action: recaptchaAction}).then(function(token) {
							$(event.target).prepend('<input type="hidden" name="tokenRecaptcha" value="' + token + '">');
							$(event.target).prepend('<input type="hidden" name="actionRecaptcha" value="' + recaptchaAction + '">');
							$(event.target).unbind('submit').submit();

						});
					});
				}

			}, false);
		});
	}, false);
})();

// establecemos un timeout si no ha iniciado el login lo mandamos a la pagina principal
setTimeout(()=>{ window.Location = '/'}, 300000);