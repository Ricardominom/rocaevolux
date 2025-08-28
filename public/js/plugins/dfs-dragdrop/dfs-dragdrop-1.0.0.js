/**
 * Simple drag and drop 
 * Author: DFSOFT (Iván Gil Idueta)
 * data-dfs-dragdrop-target: Id or class to select and load url to ej: --> #my_container, .load_here
 * data-dfs-dragdrop-url: Url to load whith parameters
 * data-dfs-dragdrop-params-add: <Default: true> [true, false], append the currrent url parameters to the url
 * data-dfs-dragdrop-maintainurl: <Default: false> [true, false], mantiene la url actual y en caso de actualizar los parametros solo los actualizará sobre la misma url
 */
(function( $ ){
	$.fn.dfsDragdrop = function(options) {

		let dfs = this;

		dfs.each(function(idx){
			let _container = jQuery(this);
			//console.log(_containerElName);
			let _time = Date.now();
			let _data = _container.data();
			let _defaults = jQuery.extend(true, {}, jQuery.fn.defaults, options, {config: _data});
			_defaults.containerElName = _container[0].nodeName;
			if(_container.attr('id') == undefined || _container.attr('id') == ''){
				_container.attr('id', 'dfs_ddcont_' + idx);
			}
			_container.addClass('dfs_dragdrop_container');
			
			_container.on('drop', function(ev) {
				ev.preventDefault();
				var data = ev.originalEvent.dataTransfer.getData("elm_id");
				let _tgt = $(ev.target);
				let _elm_drop = $('#' + data);
				let _cont_tgt = $(_tgt).closest('.dfs_dragdrop_container');
				//console.log(data + ':', ev.target.nodeName);
				//dfsDragdropAllowNested
				//console.log(ev.target.nodeName, _cont_tgt[0].nodeName);
				if(!_defaults.dfsDragdropAllowNested){
					let _tgt2 = $(_tgt).closest('.dfs_dragdrop_element');
					if(_tgt2){
						_tgt2.after($('#' + data));
					}
					else if(_tgt.hasClass('dfs_dragdrop_element')){
						_tgt.after($('#' + data));
					}
					else{
						_container.append($('#' + data));
					}
				}
				else if(ev.target.nodeName == _cont_tgt[0].nodeName){
					ev.target.appendChild(document.getElementById(data));
				}
				else{
					//_tgt.closest('tr').after($('#' + data));
					if(data && ev.target.nodeName == _elm_drop[0].nodeName){
						_tgt.after($('#' + data));
					}
					else if(_defaults.dfsDragdropAllowNested){
						_tgt.append($('#' + data));
					}
					else{
						_tgt = $(_tgt).closest('.dfs_dragdrop_element');
						_tgt.after($('#' + data));
					}
				}
				_defaults.onComplete.call();
			});
			_container.on('dragover', function(ev) {
				ev.preventDefault();
			});
			
			_container.children().each(function(_idx){
				let _elm = jQuery(this);
				_defaults.draggableElName = _elm[0].nodeName;
				let _in_data = _elm.data();

				if(_elm.attr('id') == undefined || _elm.attr('id') == ''){
					_elm.attr('id', 'dfs_ddelem_' + idx + '_' + _idx);
				}
				_elm.addClass('dfs_dragdrop_element');
				
				//console.log('ID:', _container.attr('id'));

				if(typeof _in_data.dfsAllowDrag == 'undefined' || _in_data.dfsAllowDrag != 'disable'){
					_elm.prop('draggable','true');
					_elm.off('dragstart').on('dragstart', function(ev) {
						ev.originalEvent.dataTransfer.setData("elm_id", ev.originalEvent.target.id);
					});
				}
			})

			_container._dfs = _defaults;
		});

	};

	jQuery.fn.defaults = {
		config:{
			dfsDragdropClone: false,
			dfsDragdropAllowNested: false
		},
		onComplete: function(){}
	};

})( jQuery );