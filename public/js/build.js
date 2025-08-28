var isMobile = false;
var isTablet = false;

if(window.innerWidth <= 1366 && window.innerWidth > 680){
	isMobile = false;
	isTablet = true;
}
else if(window.innerWidth <= 680){
	isMobile = true;
	isTablet = false;
}

const isDarkMode = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
$(function(){


	$('body').addClass((isDarkMode) ? 'dark-mode' : 'light-mode');


	setInterval(function(){ 
		loadNotifications();
	}, 30000);

  	loadNotifications();

	$('.notification-menu').on("click", "li", function(e){
		_data = $(this).data();
		$.get('/notification/setreaded/' + _data.notificationId, function(data){
		if(typeof data.total !== 'undefined'){
			buildNotifications(data);
		}
		});
	});

	if(isMobile){
		$(".menu-settings").show();
		$(".menu-toggle").show();
		$("#side-menu").hide();
		$("#settings-menu").hide();
	}
	else if(isTablet){
		$(".menu-toggle").show();
		$(".menu-settings").show();
		$('#app-menu').removeClass('on');
	}
	else{
		//$(".menu-settings").show();
		//$(".menu-toggle").hide();
	}

	$(".menu-toggle").on("click", function(e){
		e.preventDefault();
		menuToogle($(this));
	});

	$(".menu-settings").on("click", function(e){
		e.preventDefault();
		menuToogle($(this));
	});

	$(".preloader, #dfsoft-modal").hide();

	$(".select2").select2({language: "es"});

	$("body").on("click", "a.modal", function(e){
		e.preventDefault();
		let _d = $(this).data();
		let _t = _d.dfsTitle;
		DfsoftModal($(this).prop('href'), _t, _d);
	});

	$(".modal-header button").on("click", function(e){
		e.preventDefault();
		$(this).closest(".modal").fadeOut(300);
	})

	$('.clearCache').click(function(){
		$('.pageLoading').show();
		var url = $(this).attr('href');
		$.get( url, function( data ) {
			$('.pageLoading').hide();
			notyMessage(data.message);
		});
		return false;
	});

	$('.checkall').on('click', function(e){
		if($(this).is('a')){
			e.preventDefault();
			if($('input.checkall').is(':checked')){
				$('input.checkall').prop("checked", false);
			}
			else{
				$('input.checkall').prop("checked", true);
			}
		}
		checkAll();
	});

	$('#changemodule').on('change', function(e){
		e.preventDefault();
		let _url = $(this).val();
		if(_url){
			window.location = _url;
		}
	});

	/*
	$.dfstoast({
	    heading: 'Success',
	    text: 'toast de prueba',
	    position: 'top-right',
		type: 'success',
	    icon: 'check_circle',
	    hideAfter: false,
	    stack: 6
	});
	$.dfstoast({
	    heading: 'Info',
	    text: 'toast de prueba',
	    position: 'top-right',
		type: 'info',
	    icon: 'info',
	    hideAfter: false,
	    stack: 6
	});
	$.dfstoast({
	    heading: 'Warning',
	    text: 'toast de prueba, un mensaje mucho mas largo y alto<br>, mas contenido del mensaje de prueba',
	    position: 'top-right',
		type: 'warning',
	    icon: 'warning_amber',
	    hideAfter: false,
	    stack: 6
	});
	$.dfstoast({
	    heading: 'Error',
	    text: 'toast de prueba',
	    position: 'top-right',
		type: 'error',
	    icon: 'error_outline',
	    hideAfter: false,
	    stack: 6
	});
	$.dfstoast({
	    heading: 'Sin estilo',
	    text: 'toast de prueba',
	    position: 'top-right',
	    hideAfter: false,
	    stack: 6
	});
	*/

	$(".dfs-switch-tabs").on('click', 'li a', function(e){
		e.preventDefault();
		let _contT = $(this).closest('ul,ol');
		let _contT_data = _contT.data();
		let _tabContent = _contT_data.targetTabs;
		let _tgt = $(this).attr('href');
		if(!$(this).closest('li').hasClass('active')){
			_contT.find('li').removeClass('active');
			$('#' + _tabContent).find('.tab-pane').removeClass('active');
			$(this).closest('li').addClass('active');
			$(_tgt).addClass('active');
		}
	})

	$('.toggleHelp').on('click', function(e){
		e.preventDefault();
		$($(this).attr('href')).toggle();
	});

	$("body").on("click", "a.checkthis", function(e){
		e.preventDefault();
		e.stopPropagation();
		let box = $(this).closest(".card-box");
		if(!box.length) box = $(this).closest(".row");
		//console.log(box);
		if(box.find(".ids:checked").length > 0){
			box.find(".ids").prop("checked", false);
		}
		else{
			box.find(".ids").prop("checked", true);
		}
		updateCheckedList();
	});
	
});

function updateCheckedList(){
	if($(".ids").length == $(".ids:checked").length){
		$("a.checkall").addClass("btn-info");
		$("a.checkall").removeClass("btn-light");
	}
	else{
		$("a.checkall").addClass("btn-light");
		$("a.checkall").removeClass("btn-info");
	}

	$(".ids").each(function(idx){
		let box = $(this).closest(".card-box");
		if(!box.length) box = $(this).closest(".row");
		if(box.find(".ids:checked").length > 0){
			box.addClass("checked");
			box.data("checked", true);
			box.find(".checkthis").addClass("btn-info");
			box.find(".checkthis").removeClass("btn-light");
		}
		else{
			box.removeClass("checked");
			box.data("checked", false);
			box.find(".checkthis").addClass("btn-light");
			box.find(".checkthis").removeClass("btn-info");
		}
	});
}

function menuToogle(elm){
	let _tmenu = (elm.hasClass('menu-toggle')) ? 'app' : 'settings';
	if(isMobile || isTablet){
		if(_tmenu == 'app'){
			if($("#side-menu").is(':visible')){
				if($("#app-menu").hasClass('open')){
					$("#app-menu").removeClass('open');
				}
				else{
					$("#app-menu").addClass('open');
				}
			}
			else{
				$("#side-menu").show();
				$("#settings-menu").hide();
				if(!$("#app-menu").hasClass('open')){
					$("#app-menu").addClass('open');
				}
			}
		}
		else{
			if($("#settings-menu").is(':visible')){
				if($("#app-menu").hasClass('open')){
					$("#app-menu").removeClass('open');
				}
				else{
					$("#settings-menu").show();
					$("#app-menu").addClass('open');
				}
			}
			else{
				$("#side-menu").hide();
				$("#settings-menu").show();
				if(!$("#app-menu").hasClass('open')){
					$("#app-menu").addClass('open');
				}
			}
		}
	}
	else{
		if(_tmenu == 'app'){
			$(".menu-settings").show();
			$(".menu-toggle").hide();
			$("#side-menu").show();
			$("#settings-menu").hide();
		}
		else{
			$(".menu-settings").hide();
			$(".menu-toggle").show();
			$("#side-menu").hide();
			$("#settings-menu").show();
		}
	}
}

function loadNotifications(){
	$.get('/notification/load/',function(data){
		buildNotifications(data);
	});
}

function buildNotifications(data){
	$('.notif-alert').html(data.total);
	var html = '';
	$.each( data.note, function( key, val ) {     
	html += '<li data-notification-id="' + val.id + '"><div class="message-center"><a href="'+val.url+'" target="_blank"><div class="user-img">'+val.image+'</div><div class="mail-contnet"><h5>'+val.title+'</h5> <span class="mail-desc">'+val.text+'</span> <span class="time">'+val.date+'</span> </div></a></div></li>';
	});
	$('.notification-menu').html(html);
	if(data.total >=1) {
	$('.notify').show('');
	}
}

function DfsoftConfirmDelete( url )
{
	if(confirm('Are u sure deleting this record ? '))
	{
		window.location.href = url;	
	}
	return false;
}
function DfsoftDelete(  )
{	
	var total = $('input[class="ids"]:checkbox:checked').length;
	if(confirm('are u sure removing selected rows ?'))
	{
			$('#DfsoftTable').submit();// do the rest here	
	}	
}	

function DfsoftModal(url, title, _d = null)
{
	$('#dfsoft-modal-content').html(' ...Loading content, please wait ...');
	$('.modal-title').html(title);
	if(_d && _d.dfsFileType == 'pdf'){
		let _file = '<object data="' + url + '" type="application/pdf" width="100%" height="500" style="height: 70vh;">no es posible mostrar el archivo</object>';
		$('#dfsoft-modal-content').html(_file);
		$('#dfsoft-modal').show();
	}
	else if(_d && _d.dfsFileType == 'image'){
		let _img = '<img src="' + url + '" class="responsive" width="auto" height="auto" />';
		$('#dfsoft-modal-content').html(_img);
		$('#dfsoft-modal').show();
	}
	else{
		$('#dfsoft-modal-content').load(url, function(){
			$('#dfsoft-modal').show();
		});
	}

	if(_d && _d.dfsmodalClosecall != '' && typeof window[_d.dfsmodalClosecall] === 'function'){
		console.log(_d.dfsmodalClosecall)
		$('#dfsoft-modal .modal-header button.close').on('click', function (e) {
			window[_d.dfsmodalClosecall]();
		})
	}
}

function notyMessage(message)
{
	$.dfstoast({
	    heading: 'Success',
	    text: message,
	    position: 'top-right',
		type: 'success',
	    icon: 'check_circle',
	    hideAfter: 3000,
	    stack: 6
	});
}
function notyMessageError(message)
{
	$.dfstoast({
	    heading: 'Error',
	    text: message,
	    position: 'top-right',
		type: 'error',
	    icon: 'error_outline',
	    hideAfter: 3000,
	    stack: 6
	});
}

function checkAll(){
	let selecAll = $('input.checkall').is(':checked');
	//console.log(selecAll);
	if(selecAll){
		$('input.ids').prop("checked", true);
	}
	else{
		$('input.ids').prop("checked", false);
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
}

function getUrlPath(_url){
	let u = _url.split("?");
	let _p = u[0];
	return _p;
}