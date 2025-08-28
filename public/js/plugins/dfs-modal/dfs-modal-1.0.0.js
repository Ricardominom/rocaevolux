/**
 * Simple modal box 
 * Author: DFSOFT (Iván Gil Idueta)
 * data-dfsmodal-title: Title of modal box
 * data-dfsmodal-url: Url to load whith parameters
 * data-dfsmodal-class: class to add to modal box
 * data-dfsmodal-closebtn: <Default: true> [true, false], show close button
 */

(function( $ ){
    let mediaList = [];
    $.fn.dfsModal = function(options) {

        var _container = $('#dfs-modal');
            
        if ( _container.length === 0 ) {
            
            _container = $('<div></div>',{
                class : 'dfs-modal-overlay',
                id : 'dfs-modal',
                tabindex : '-1',
                role : 'dialog',
                style : 'display:none;'
            });

            // For the loader on top
            _modalContent = '<div class="modal-dialog"><div class="modal-content"><div class="modal-header">';
            _modalContent += '<button type="button " class="close" data-dismiss="modal" aria-hidden="true">&times;</button>';
            // creamos el titulo
            _modalContent += '<h4 class="modal-title">Modal title</h4></div>';
            // creamos el contenedor del mensaje
            _modalContent += '<div class="modal-body" id="dfs-modal-content"></div></div>';
            
            _container.html( _modalContent );
            
            $('body').append( _container );
        }

        let dfs = this;


        dfs.each(function(){
            let elem = jQuery(this);
            //console.log(elem);
            let _time = Date.now();
            let _url = elem.attr('href') || elem.data('dfsmodalUrl');
            //console.log(_url);
            jQuery.fn.defaults.config.dfsmodalUrl = _url;
            let _defaults = jQuery.extend(true, {}, jQuery.fn.defaults, options);
            
            elem._dfs = _defaults;
            if(elem.prop('nodeName') == "SELECT"){
                elem.on("change", function(e){
                    let _data = elem.data();
                    let _d = jQuery.extend(true, {}, elem._dfs, {config: _data});
                    loadModal(_d);
                });
            }
            else{
                elem.on("click", function(e){
                    e.preventDefault();
                    let _data = elem.data();
                    let _d = jQuery.extend(true, {}, elem._dfs, {config: _data});
                    //console.log(_d);
                    loadModal(_d);
                });
            }

            if(elem._dfs.config.dfsmodalClass.indexOf('videomodal') >= 0){
                if(mediaList.indexOf(_url) < 0){
                    $('html head').append(`<link rel="preload" as="video" href="${_url}">`);
                }
            }
        });

    };

    jQuery.fn.defaults = {
        config:{
            dfsmodalClosebtn: true,
            dfsmodalUrl: '',
            dfsmodalTitle: '',
            dfsmodalClass: ''
        },
        onLoad: function(){},
        onClose: function(){}
    };

    function loadModal(_opts){
        _path = _opts.config.dfsmodalUrl;
        _isAnchor = _path.indexOf("#") == 0;
        jQuery('.modal-header .modal-title').html(_opts.config.dfsmodalTitle);
        if(!_opts.config.dfsmodalClosebtn) jQuery('.modal-header .close').hide();

        jQuery('#dfs-modal').removeClass();
        jQuery('#dfs-modal').addClass('dfs-modal-overlay');
        if(_opts.config.dfsmodalClass != ''){
            jQuery('#dfs-modal').addClass(_opts.config.dfsmodalClass);
        }

        if(_isAnchor){
            jQuery('#dfs-modal-content').html(jQuery(_path).html());
            jQuery('#dfs-modal').show();
        }
        else{
            if(jQuery('#dfs-modal').hasClass('videomodal')){
                let _video = `<video autoplay="" preload="metadata" src="${_path}"></video>`;
                jQuery('#dfs-modal-content').html(_video);
                jQuery('#dfs-modal').show();
            }
            else if(jQuery('#dfs-modal').hasClass('imagemodal')){
                let _content = `<div style="text-align:center; width: 100%; max-width:calc(100vw - 52px); max-height:calc(100vh - 52px); overflow:auto;"><img alt="${_opts.config.dfsmodalTitle}" src="${_path}" width="800" heigth="auto" class="responsive" style="width: auto; height: auto; max-width: calc(100vw - 54px); max-height: calc(100vh - 54px);" /></div>`;
                jQuery('#dfs-modal-content').html(_content);
                jQuery('#dfs-modal').show();
            }
            else{
                jQuery.ajax({ type: "GET", url: _path, success : function(response){
                    jQuery('#dfs-modal-content').html(response);
                    jQuery('#dfs-modal').fadeIn(300);
                } });
            }
        }

        
        jQuery('#dfs-modal, .modal-header .close').on('click', function (e) {
            e.preventDefault();
            jQuery('#dfs-modal').hide();
            jQuery('#dfs-modal video').stop();
            jQuery('#dfs-modal-content').html('');
            if(typeof _opts.config.dfsmodalClosecall != 'undefined' && _opts.config.dfsmodalClosecall != '' && typeof window[_opts.config.dfsmodalClosecall] === 'function'){
                window[_opts.config.dfsmodalClosecall]();
            }
        });
        jQuery('.modal-dialog').on('click', function (e) {
            e.stopPropagation();
        });
    }

})( jQuery );
$(".modal").dfsModal();