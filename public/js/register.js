function hideCustomErrors(){
  document.querySelectorAll('.invalid').forEach((el) => {
    el.classList.remove('invalid');
  });
}

function showCustomErrors(){
  //alert('errores custom');
  document.querySelectorAll(':invalid').forEach((input) => {
    input.parentElement.classList.add('invalid');
  });
}

function sendForm(data){

  let formData = new FormData();

  for (const key in data) {
    if(key != 'action'){
      formData.append(key, data[key]);
    }
  }

  fetch(data['action'],
  {
      body: formData,
      method: "post",
      headers: {
        'X-Requested-With': 'XMLHttpRequest'
      }
  })
  .then((res) => res.json())
  .then((resp) => {
    console.log('resp:', resp);
    if(resp.status == 'ok'){
      //notyMessage(resp.message);
      $('.messages').append('<p>' + resp.message + '</p>');
      setTimeout(()=>{
        $('.messages p').fadeOut(500);
      }, 10000);
    }
    else if(resp.validator){
      console.log('errores:', resp.validator);
      Object.entries(resp.validator).forEach(entry => {
        const [key, _field] = entry;
        for (const _err of _field) {
          $('.messages').append('<p class="error">' + _err + '</p>');
        }
        setTimeout(()=>{
          $('.messages p').fadeOut(500);
        }, 3000);
        //console.log(key, value);
      });

    }
    else{
      $('.messages').append('<p class="error">' + resp.message + '</p>');
      setTimeout(()=>{
        $('.messages p').fadeOut(300);
      }, 3000);
    }
  })
  .catch((resp) => {
    notyMessageError(resp.errors.message);
    if(resp.errors.errors && resp.errors.errors.length){
      for (const _field of resp.errors.errors) {
        for (const _err of _field) {
          notyMessageError(_err);
        }
      }
    }
  });
}

// Example starter JavaScript for disabling form submissions if there are invalid fields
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

      form.querySelectorAll('input').forEach((e) => {
        e.addEventListener("blur", ()=>{
          hideCustomErrors();
          showCustomErrors();
          let _p1 = document.querySelector('#signuppassword');
          let _p2 = document.querySelector('#signuprepassword');
          if(_p1 && _p2 && _p1.value != _p2.value){
            _p2.parentElement.classList.add('invalid');
          }
        });
      });

      form.addEventListener('submit', function(event) {
        event.preventDefault();
        hideCustomErrors();
        showCustomErrors();

        let _p1 = document.querySelector('#signuppassword');
        let _p2 = document.querySelector('#signuprepassword');

        if (form.checkValidity() === false) {
          event.stopPropagation();
        }
        else if(_p1 && _p2 && _p1.value != _p2.value){
          event.stopPropagation();
          _p2.parentElement.classList.add('invalid');
        }
        else{
          grecaptcha.ready(function() {
            grecaptcha.execute(_recaptchaKey, {action: 'registration_tribumarket'}).then(function(token) {
              console.log(token);
                form.classList.add('was-validated');
  
                let data = [];

                data['action'] = form.action;
                form.querySelectorAll('input').forEach((input) => {
                  data[input.getAttribute('name')] = input.value;  
                })
                data['actionRecaptcha'] ='registration_tribumarket';
                data['tokenRecaptcha'] = token;
  
                sendForm(data);
            });
          });
        }

      }, false);
    });


  }, false);
})();