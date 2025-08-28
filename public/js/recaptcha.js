// Example starter JavaScript for disabling form submissions if there are invalid fields
function hideCustomErrors(){
    document.querySelectorAll('.invalid').forEach((el) => {
        el.classList.remove('invalid');
    });
}
  
function showCustomErrors(){
    //alert('errores custom');
    document.querySelectorAll(':invalid').forEach((input) => {
        input.classList.add('invalid');

        let _p = input.parentElement;
        if(_p.classList.contains('uk-form-custom')){
            _p.classList.add('invalid');
            if(_p.id){
                UIkit.tooltip('#' + _p.id).show();
            }
        }
    });
}

(function() {
    'use strict';
    window.addEventListener('load', function() {
        hideCustomErrors();
        let _recaptchaKey = (window.location.href.indexOf('dfsoft.mx') >= 1) ? '6LdX3AskAAAAANWwZKCh2O0232RJhLUej8DcWOml' : '6Lc-7x0oAAAAAPoNINEuGb9jaDi0sMhK9wVESGBM';
        // Fetch all the forms we want to apply custom Bootstrap validation styles to
        var forms = document.getElementsByClassName('recaptcha');
        // Loop over them and prevent submission
        var validation = Array.prototype.filter.call(forms, function(form) {
            form.noValidate = true;
    
            form.querySelectorAll('input, textarea, select').forEach((e) => {
                e.addEventListener("blur", ()=>{
                    hideCustomErrors();
                    showCustomErrors();
                    // let _p1 = document.querySelector('#signuppassword');
                    // let _p2 = document.querySelector('#signuprepassword');
                    // if(_p1 && _p2 && _p1.value != _p2.value){
                    //   _p2.parentElement.classList.add('invalid');
                    // }
                });
            });
    
            form.addEventListener('submit', function(event) {
            event.preventDefault();
            hideCustomErrors();
            showCustomErrors();
    
            //   let _p1 = document.querySelector('#signuppassword');
            //   let _p2 = document.querySelector('#signuprepassword');
    
            let _action = form.id;

            if (form.checkValidity() === false) {
                event.stopPropagation();
            }
            // else if(_p1 && _p2 && _p1.value != _p2.value){
            //     event.stopPropagation();
            //     _p2.parentElement.classList.add('invalid');
            // }
            else{
                $(event.target).find('#sending').show();
                $(event.target).find('button[type=submit]').prop('disabled', true).hide();
                
                grecaptcha.ready(function() {
                grecaptcha.execute(_recaptchaKey, {action: _action}).then(function(token) {
                    console.log(token);
                    form.classList.add('was-validated');
        
                    let data = [];
    
                    data['action'] = form.action;
                    form.querySelectorAll('input, textarea, select').forEach((input) => {
                        data[input.getAttribute('name')] = input.value;
                    })
                    
                    if(typeof sendForm == 'function'){
                        data['actionRecaptcha'] = _action;
                        data['tokenRecaptcha'] = token;
                        sendForm(data);
                        $(event.target).find('button[type=submit]').prop('disabled', false).show();
                        $(event.target).find('#sending').hide();
                    }
                    else{
                        $(event.target).prepend('<input type="hidden" name="tokenRecaptcha" value="' + token + '">');
                        $(event.target).prepend('<input type="hidden" name="actionRecaptcha" value="' + _action + '">');
                        $(event.target).unbind('submit').submit();
                    }
                });
                });
            }
    
            }, false);
        });
  
  
    }, false);
  })();