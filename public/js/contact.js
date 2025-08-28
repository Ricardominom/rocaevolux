var mndFileds=new Array('First Name','Last Name','Email','LEADCF5','Description');
var fldLangVal=new Array('First Name','Last Name','Email','U.S State / International Region','Interested In?');
var name='';
var email='';

/* Do not remove this code. */
function reloadImg() {
    if(document.getElementById('imgid').src.indexOf('&d') !== -1 ) {
        document.getElementById('imgid').src=document.getElementById('imgid').src.substring(0,document.getElementById('imgid').src.indexOf('&d'))+'&d'+new Date().getTime();
    }  else {
        document.getElementById('imgid').src = document.getElementById('imgid').src+'&d'+new Date().getTime();
    } 
}

function checkMandatory3574167000001204087() {
    for(i=0;i<mndFileds.length;i++) {
        var fieldObj=document.forms['WebToLeads3574167000001204087'][mndFileds[i]];
        if(fieldObj) {
            if (((fieldObj.value).replace(/^\s+|\s+$/g, '')).length==0) {
                if(fieldObj.type =='file')
                { 
                    alert('Please select a file to upload.'); 
                    fieldObj.focus(); 
                    return false;
                } 
                alert(fldLangVal[i] +' cannot be empty.'); 
                fieldObj.focus();
                return false;
            }  else if(fieldObj.nodeName=='SELECT') {
                if(fieldObj.options[fieldObj.selectedIndex].value=='-None-') {
                    alert(fldLangVal[i] +' cannot be none.'); 
                    fieldObj.focus();
                    return false;
                }
            } else if(fieldObj.type =='checkbox'){
                if(fieldObj.checked == false){
                    alert('Please accept  '+fldLangVal[i]);
                    fieldObj.focus();
                    return false;
                }
            }
            try {
                if(fieldObj.name == 'Last Name') {
                    name = fieldObj.value;
                }
            } catch (e) {}
        }
    }
    trackVisitor();
}

var $zoho= $zoho || {};$zoho.salesiq = $zoho.salesiq || {widgetcode:'b4c6240b88380f0a0da0cef956ea174b5df1be421bc824ea09d57601990354bd747033036f9833632c3ef077e6bbe338', values:{},ready:function(){$zoho.salesiq.floatbutton.visible('hide');}};var d=document;s=d.createElement('script');s.type='text/javascript';s.id='zsiqscript';s.defer=true;s.src='https://salesiq.zoho.com/widget';t=d.getElementsByTagName('script')[0];t.parentNode.insertBefore(s,t);function trackVisitor(){try{if($zoho){var LDTuvidObj = document.forms['WebToLeads3574167000001204087']['LDTuvid'];if(LDTuvidObj){LDTuvidObj.value = $zoho.salesiq.visitor.uniqueid();}var firstnameObj = document.forms['WebToLeads3574167000001204087']['First Name'];if(firstnameObj){name = firstnameObj.value +' '+name;}$zoho.salesiq.visitor.name(name);var emailObj = document.forms['WebToLeads3574167000001204087']['Email'];if(emailObj){email = emailObj.value;$zoho.salesiq.visitor.email(email);}}} catch(e){}}

$(function(){
    $('.reloadCaptcha').on('click', function(e){
        e.preventDefault();
        reloadImg();
    });

    $('form#WebToLeads3574167000001204087').on('submit', function(e){
        //e.preventDefault();
        return checkMandatory3574167000001204087();
    });
})
/* $(function(){
    $('form').on('submit', function(e){
        e.preventDefault();
    });
});
function sendForm(data){
    
    // console.log('data', data);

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
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    })
    .then((res) => res.json())
    .then((resp) => {
        // console.log('resp:', resp);
        let _form = $('form');
        let _contaner = _form.parent();

        if(_contaner.children('.response').length == 0){
            _contaner.prepend(`<div class="response ${resp.status}">${resp.message}</div>`);
        };

        if(resp.status == 'ok'){
            _form.hide();
            setTimeout(function(){
                _form.show();
                _form[0].reset();
                _contaner.children('.response').remove();
            }, 5000);
        }
        else if(resp.errors){
            // console.log('errores:', resp.errors);
            
            Object.entries(resp.errors).forEach(entry => {
                const [key, _field] = entry;
                for (const _err of _field) {
                $('.response').append('<p class="error">' + _err + '</p>');
                }
                setTimeout(()=>{
                    $('.response p').fadeOut(500);
                }, 4000);
            });
        }
        else{
            setTimeout(function(){
                _form.show();
                _contaner.children('.response').remove();
            }, 5000);
        }
    })
    .catch((resp) => {
        if(_contaner.children('.response').length == 0){
            _contaner.prepend(`<div class="response error">${resp.errors.message}</div>`);
            setTimeout(()=>{
                _contaner.children('.response').fadeOut(500).remove();
            }, 4000);
        };
    });

} */