var isMobile = false;
var isTablet = false;
var btn_toggle = document.querySelector('.menu_toggle');
function checkMobile(){
	//console.log('window.innerWidth', window.innerWidth);
	if(window.innerWidth <= 1023){
		isMobile = false;
		isTablet = true;
		document.querySelector('#menu').style.display = 'none';
		btn_toggle.style.display = '';
		if(window.innerWidth <= 767){
			isMobile = true;
			isTablet = false;
		}
	}
	else{
		isMobile = false;
		document.querySelector('#menu').style.display = 'block';
	}
}

function toggle(id){
	let _elm = document.querySelector(id);
	if(isHidden(_elm)){
		_elm.style.display = 'block';
		document.querySelector('body').classList.add('menuopened');
	}
	else{
		_elm.style.display = 'none';
		document.querySelector('body').classList.remove('menuopened');
	}
}
function isHidden(el) {
    return (el.offsetParent === null)
}

btn_toggle.addEventListener("click", function(e){
	e.preventDefault();
	toggle('#menu');
});

window.onresize = checkMobile;
checkMobile();


var submenuActive = false;
var subCategory = false;
var timeOutSubcat = 0;

$(document).ready(function(){
	
	$('.has-submenu').on('click', function(e){ e.preventDefault();});
	$('.has-submenu').on('mouseenter', function(){
		if(!isMobile){
			$(this).addClass('active');
			let _d = $(this).data();
			showSubmenu();
			//console.log('mouseenter');
			let _menu = $(this).closest('li').children('ul').clone();
			$('#submenuWeb .container').html(_menu.wrap('<div/>').parent().html() + '<div class="' + _d.submenuClass + '"></div>');
			_menu.unwrap();
		}
	})

	$('.has-submenu').on('mouseleave', function(){
		if(!isMobile){
			submenuActive = false;
			clearTimeout(timeOutSubcat);
			timeOutSubcat = setTimeout(function(){
				if(!submenuActive){
					hideSubmenu();
				}
			}, 500);
		}
	})

	$('.submenu').on( "mouseenter", showSubmenu ).on( "mouseleave", hideSubmenu );
	$("#submenuWeb").css("display","");


	// funciones para el menu categorias
	$('#menu-colecciones>li>a').on('click', function(e){
		if($(this).parent().children('ul').length > 0){
			e.preventDefault();
		}
	});
	$('#menu-colecciones>li>a').on('mouseenter', function(){
		subCategory = true;
		$('#menu-colecciones>li>a.hover').removeClass('hover');
		$('#subCats').html('');
		// console.log('mouseenter', subCategory);
		$(this).addClass('hover');
		let _menu = $(this).closest('li').children('ul').clone();
		$('#subCats').html(_menu.wrap('<div/>').parent().html());
		$('#subCats').addClass('menuAnimation animatedFast');
		_menu.unwrap();
	})

	$('#menu-colecciones>li>a').on('mouseleave', function(){
		hideSubcat();
	})

	$('#subCats').on( "mouseenter", "li", showSubcat ).on( "mouseleave", "li", hideSubcat );
	
	$('.searchField').on('click', function(e){
		e.preventDefault();
		let _searchField = $(this).closest('ul').parent().children('.searchInput');
		if(_searchField.is(":visible")){
			_searchField.removeClass('animatedFast zoomInRight').css('display', 'none');
		}
		else{
			_searchField.addClass('animatedFast zoomInRight').css('display', 'block');
			_searchField.focus();
		}
	})

	$('.searchInput').on('keypress', function(e){
		if(e.keyCode == 13){
			window.location = '/?s=' + $(this).val();
		}
	});

	$('video').prop('preload', 'metadata');

	$('.accordionContent').hide();

	$('.accordionLink').each(function(idx){
		$(this).prepend('<span class="open"><img src="/img/expand_more_black_24dp.svg" /></span><span class="close"><img src="/img/expand_less_black_24dp.svg" /></span>');
	});
	$('.accordionLink').on('click', function(e){
		e.preventDefault();
		$($(this).attr('href')).slideToggle();
		$(this).toggleClass('active');
		
	});

	//$('.tiles_list .dfs-card-shadow a').data('dfsmodalClass', 'imagemodal noheader');
	//$('.tiles_list .dfs-card-shadow a').dfsModal();

	$('#filters').on('change', 'input[type=checkbox]', function(){
		updateFilters();
	});

	$('#breadcrumbsBox').on('click', 'span.filterButton', function(e){
		$('#filtersBox').show();
	});

	$('#filtersBox .close').on('click', function(e){
		$('#filtersBox').hide();
	});
	
	mobileFilters();
});

function mobileFilters(){
	if($('.filterButton').length > 0){
		if(isMobile){
			$('.filterButton').appendTo('#breadcrumbsBox');
			$('#filtersBox').hide();
		}
		else if($('#breadcrumbsBox .filterButton').length > 0){
			$('.filterButton').prependTo('#filtersBox>div');
			$('#filtersBox').show();
		}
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

function showSubmenu(){
	if(!isMobile){
		submenuActive = true;
		$('#submenuWeb').addClass('active');
		$('#submenuWeb').addClass('menuAnimation animatedFast');
	}
}
function hideSubmenu(){
	if(!isMobile){
		$('#submenuWeb').removeClass('menuAnimation animatedFast');
		$('#submenuWeb').addClass('menuAnimation animatedFast');
		$('.has-submenu').removeClass('active');
		$('#submenuWeb').removeClass('active');
		submenuActive = false;
	}
}

function showSubcat(){
	subCategory = true;
}
function hideSubcat(){
	// console.log('hideSubcat', subCategory);
	subCategory = false;
	clearTimeout(timeOutSubcat);
	timeOutSubcat = setTimeout(function(){
		if(!subCategory){
			$('#subCats').removeClass('menuAnimation animatedFast');
			$('#subCats').html('');
			$('#menu-colecciones>li>a.hover').removeClass('hover');
		}
	}, 1000);
}

function updateFilters(){
	let _state = {
		'filters': []
	};
	$('#filters input:checked').each(function(idx){
		_state.filters.push($(this).val());
	});
	console.log(_state);
	let _url = window.location.href.split('?');
	history.pushState(_state, "", _url[0] + '?f=' + _state.filters.join(','));
	updateCollections();
}

function updateCollections(){
	let _params = getUrlParams(window.location.href);
	_params.format = 'json';
	let _url = getUrlPath(window.location.href) + '?' + $.param(_params);

	$.ajax({
		url: _url,
		type: 'GET',
		dataType: 'json',
		success: function(data){
			console.log(data);
			updateCollectionsList(data);	
		}
	});
}

function updateCollectionsList(collections){
	$('#collectionsList').html('');

	if(collections.length == 0){
		$('#collectionsList').append('<p>No products found</p>');
	}
	else{
		collections.forEach(function(collection){
			let _colObj = '<div class="c3 dfs-card dfs-card-shadow dfs-pv-0 dfs-ph-0">';
			if(typeof collection.product_photo != 'undefined' && collection.product_photo != ''){
				_colObj += `<a href="/collections/${collection.product_slug}"><img src="${collection.product_photo}" alt="${collection.product_name}" class="responsive" width="300" height="300" style="height: 300px;" /></a>`;
			}
			_colObj += `<div class="dfs-card-content"><h3 class="dfs-mt-0 dfs-txt-center"><a href="/collections/${collection.product_slug}">${collection.product_name}</a></h3></div></div>`;
			$('#collectionsList').append(_colObj);
		});
	}
}