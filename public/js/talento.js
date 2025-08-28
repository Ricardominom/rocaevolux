$(function(){
    //$('#sec2').hide();
    $('#sec3').not('.nohide').hide();

    $('#btn_siguiente1').on('click', function(e){
        e.preventDefault();
        let _area = $('input[name=company_areas]:checked').val();
        if(_area){
            loadVacantes(_area);
            $('#sec1').fadeOut(300);
            $('#sec2').fadeIn(300);
            $('#sec3').hide();
        }
        else{
            let _mess = 'Selecciona un área a la que deseas aplicar';
            if(typeof lang != 'undefined' && lang == 'en'){
                _mess = 'Select an area you want to apply';
            }
            alert(_mess);
        }
    });
    $('.tabla-vacante tbody').on('click', '.select_job_position', function(e){
        e.preventDefault();
        let _d = $(this).data();
        $('#job_position_id').val(_d.positionId);
        $('#sec1').hide();
        $('#sec2').fadeOut(300);
        $('#sec3').fadeIn(300);
    });
    $('#btn_regresar2').on('click', function(e){
        e.preventDefault();
        $('#sec1').hide();
        $('#sec2').fadeIn(300);
        $('#sec3').fadeOut(300);
    });
    $('#btn_regresar1').on('click', function(e){
        e.preventDefault();
        $('#sec1').fadeIn(300);
        $('#sec2').fadeOut(300);
        $('#sec3').hide();
    });

    // detectamos cuando se selecciono un archivo
    // $('#job_applicant_presentation').on('change', function(e){
    //     let _selFile = e.target.files[0];
    //     let _preText = 'Carta Presentación:';
    //     if(typeof lang != 'undefined' && lang == 'en'){
    //         _preText = 'Cover Letter:';
    //     }
    //     $('#nombre_presentacion').html(`<b>${_preText}</b> ${_selFile.name}`);
    // });

    $('#job_applicant_cv').on('change', function(e){
        let _selFile = e.target.files[0];
        $('#nombre_cv').html('<b>CV:</b> ' + _selFile.name);
    });

    $('.tabla-vacante tbody').on('click', 'tr:not(.descriptions)', function(e){
        let _d = $(this).data();
        $('.tabla-vacante tbody tr.active').removeClass('active');
        $(this).addClass('active');
        //$('.tabla-vacante tbody tr.descriptions').hide();
        $('.tabla-vacante tbody').find(_d.posId).toggle();
    })
    loadVacantes('');
})

function loadVacantes(_area){
    $.ajax({
        url: '/talento/vacantes',
        method: 'GET',
        data:{area: _area},
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    })
    .done(function(resp){
        //console.log(resp);
        $('.tabla-vacante > tbody > tr').remove();

        let _nextText = 'POSTULAR';
        if(typeof lang != 'undefined' && lang == 'en'){
            _nextText = 'SUBMIT';
        }
        for (const vacante of resp) {
            let _row = `<tr data-pos-id="#desc_${vacante.job_position_id}"><td>${vacante.job_title}</td><td>${vacante.job_position_area}</td><td>${vacante.job_location}</td><td>${vacante.created_at}</td></tr>`;
            _row += `<tr id="desc_${vacante.job_position_id}" class="descriptions" style="display:none;"><td colspan="4" style="padding-top:20px;"><p class="t-vacante">${vacante.job_title}</p>${vacante.job_description}`;
            _row += `<div style="display:flex; justify-content:right"><a href="#" id="btn_siguiente_${vacante.job_position_id}" data-position-id="${vacante.job_position_id}" class="siguiente select_job_position">${_nextText}</a></div></td></tr>`;
            $('.tabla-vacante > tbody').append(_row);
        }

    })
    .fail(function(e){
        alert(e.message);
    });
}