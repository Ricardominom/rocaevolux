/**
 * Simple ajax links 
 * Author: DFSOFT (Iván Gil Idueta)
 * data-dfslink-target: Id or class to select and load url to ej: --> #my_container, .load_here
 * data-dfslink-url: Url to load whith parameters
 * data-dfslink-params-add: <Default: true> [true, false], append the currrent url parameters to the url
 * data-dfslink-maintainurl: <Default: false> [true, false], mantiene la url actual y en caso de actualizar los parametros solo los actualizará sobre la misma url
 */
(function( $ ){
    $.fn.ajaxLink = function(options) {

        let dfs = this;
        let popStateSet = false;
        dfs.addClass("dfs_cursor");

        dfs.each(function(){
            let elem = jQuery(this);
            //console.log(elem);
            let _time = Date.now();
            let _data = elem.data();
            let _url = window.location.href.split("?");
            jQuery.fn.defaults.config.dfslinkUrl = elem.prop('href') || _url[0];
            let _defaults = jQuery.extend(true, {}, jQuery.fn.defaults, options, {config: _data});
            
            elem._dfs = _defaults;
            if(elem.prop('nodeName') == "SELECT"){
                elem.on("change", function(e){
                    let _data = elem.data();
                    let _d = jQuery.extend(true, {}, elem._dfs, {config: _data});
                    let params = {};
                    if(_d.config.dfslinkParamsAdd == true)
                        jQuery.extend(true, params, getUrlParams(window.location.href), getUrlParams(_d.config.dfslinkUrl) );
                    else
                        jQuery.extend(true, params, getUrlParams(_d.config.dfslinkUrl) );

                    params[elem.attr("name")] = elem.val();
                    _d.config["params"] = params;
                    loadCont(_d);
                });
            }
            else if(elem.prop('nodeName') == "INPUT"){
                elem.on("keypress", function(e){
                    if(e.which == 13) {
                        let _data = elem.data();
                        let _d = jQuery.extend(true, {}, elem._dfs, {config: _data});
                        let params = {};
                        if(_d.config.dfslinkParamsAdd == true)
                            jQuery.extend(true, params, getUrlParams(window.location.href), getUrlParams(_d.config.dfslinkUrl) );
                        else
                            jQuery.extend(true, params, getUrlParams(_d.config.dfslinkUrl) );

                        params[elem.attr("name")] = elem.val();
                        _d.config["params"] = params;
                        loadCont(_d);
                    }
                });
            }
            else{
                elem.on("click", function(e){
                    e.preventDefault();
                    let _data = elem.data();
                    let _d = jQuery.extend(true, {}, elem._dfs, {config: _data});
                    let params = {};
                    if(_d.config.dfslinkParamsAdd == true)
                        params = jQuery.extend(params, getUrlParams(window.location.href), getUrlParams(_d.config.dfslinkUrl) );
                    else
                        params = jQuery.extend(params, getUrlParams(_d.config.dfslinkUrl) );

                    _d.config["params"] = params;
                    //console.log(_d);
                    loadCont(_d);
                });
            }
        });

        if(!popStateSet){
            window.addEventListener('popstate', (event) => {
                popStateSet = true;
                if(event.state && typeof event.state.isAjaxLink != "undefined" && event.state.isAjaxLink){
                    //loadCont(event.state, true);
                    console.log(event.state);
                    //window.location = event.state.dfslinkUrl;
                }
            });
        }
    };

    jQuery.fn.defaults = {
        config:{
            dfslinkParamsAdd: true,
            dfslinkUrl: '',
            dfslinkRelocation: true,
            dfslinkTarget: '.content',
            dfslinkMaintainurl: false
        },
        onComplete: function(){}
    };

    var last_call = '';
    function loadCont(_opts, isHistory = false){
        opts = (isHistory) ? _opts : _opts.config;
        _u = opts.dfslinkUrl.split("?");
        _path = _u[0];
        if(_path == '') _path = window.location.href.split("?")[0];
        _url = _path + '?' + jQuery.param(opts.params);
        if(_url !== last_call){
            last_call = _url;
            jQuery.ajax({ type: "GET", url: _url, success : function(response){
                jQuery(opts.dfslinkTarget).html(response);
                if(opts.dfslinkRelocation == true && !isHistory){
                    opts["isAjaxLink"] = true;
                    let __url = (opts.dfslinkMaintainurl == true) ? window.location.href.split("?")[0] + "?" + jQuery.param(opts.params) : _url;
                    history.pushState(opts, "", __url);
                }
                jQuery(opts.dfslinkTarget).find(".ajax-link").ajaxLink();
                if(!isHistory) _opts.onComplete.call();
            } });
        }
    }

    function getUrlParams(_url){
        let u = _url.split("?");
        p = {}
        if(u.length > 1){
            _u = u[1].replace("&amp;","&");
            parms_url = decodeURIComponent(_u);
            _p = parms_url.split("&");
            _p.forEach(e => { _e = e.split("="); p[_e[0]] = _e[1]; });
        }
        return p;
    };

})( jQuery );
$(".ajax-link").ajaxLink();