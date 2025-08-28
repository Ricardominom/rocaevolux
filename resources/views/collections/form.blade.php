@extends('layouts.app')
@section('content')

<div class="container">
	<div>
		<h1> {{ $pageTitle }} <small> {{ $pageNote }} </small></h1>
		<ol class="breadcrumb">
			<li><a href="{{ url('dashboard') }}"> Dashboard </a></li>
			<li><a href="{{ url('collections?return='.$return) }}"> {{ $pageTitle }} </a></li>
			<li class="active"> Editar / Crear </li>
		</ol>
	</div>

	<div class="content dfs-clear">

		<ul class="dfs-tabs tools dfs-fl">
			<li><a href="{{ url($pageModule.'?return='.$return) }}" title="{{ Lang::get('core.btn_back') }}" ><span class="material-icons-outlined">arrow_back_ios</span></a> </li>
		</ul>

		@if(Session::get('gid') == 1)
		<ul class="dfs-tabs tools dfs-fr">
			<li><a href="{{ URL::to('dfsoft/module/config/'.$pageModule) }}" title="{{ Lang::get('core.btn_config') }}"><span class="material-icons-outlined">build_circle</span></a></li>
		</ul>
		@endif

		<div class="dfs-card dfs-clear">
			@if(!empty($errors->all()))
			<ul class="parsley-error-list">
				@foreach($errors->all() as $error)
				<li>{{ $error }}</li>
				@endforeach
			</ul>
			@endif

			{!! Form::open(array('url'=>'collections/save?return='.$return, 'class'=>'form-horizontal','files' => true)) !!}
				<div class="">
					<div class="card-box shadow-upover">
						<fieldset>
							<legend> Product Collection</legend>
							<input type='hidden' name='collection_id' id='collection_id' value='{{ $row['collection_id'] ?? '' }}' />
							<div class="form-g" >
								<div class="dfs-txt-right dfs-pb-10"><a href="#editorHeader" class="toggleHelp">&#60; Custom Header &#62;</a></div>
								<div id="editorHeader" style="display: none;">
									<textarea name="product_custom_header" id="product_custom_header" rows="10" class="editor">{{ $row['product_custom_header'] ?? '' }}</textarea>
								</div>
							</div>
							<div class="dfs-flex">
								<div>
									<div class="dfs-card-shadow dfs-ml-20 dfs-mt-20" style="max-width: 264px; width: 264px;">
										<a href="/filemanager/getmodal" class="modal selPhotoProd selModalFilemanager dfs-flex dfs-v-center" data-dfs-title="Select an image" data-dfs-filemanager-success="selectFileProduct" style="min-height: 300px; background-repeat: no-repeat; background-size: cover; background-position: center; background-image: url({{ $row['product_photo'] ?? '' }})"><span>Upload or select your picture</span></a>
										<input  type='text' name='product_name' id='product_name' value='{{ $row['product_name'] ?? '' }}' placeholder="Product Name" /> 
										<input  type='hidden' name='product_photo' id='product_photo' value='{{ $row['product_photo'] ?? '' }}' /> 
										<div class="form-g  ">
											<div class="field">
												<input type="radio" name="status" value="published" class="minimal-red" @if((isset($row['status']) && $row['status'] == 'published') || !isset($row['status']) ) checked="checked" @endif> Published 
												<input type="radio" name="status" value="draft" class="minimal-red" @if(isset($row['status']) && $row['status']== 'draft') checked="checked" @endif> Draft 
											</div>
										</div>
									</div>
								</div>
								<div class="item-grow1">
									<label class="dfs-mb-10" style="display: block"><b>Categories</b></label>
									<ul class="collection-cats">
										@foreach($cats as $cat)
										<li><label>@if(!isset($cat['childs']) || empty($cat['childs']))<input type="checkbox" name="product_categories[]" value="{{ $cat['url'] }}" @if(isset($product_categories) && in_array($cat['url'], $product_categories)) checked @endif style="vertical-align: text-bottom;" />@endif {{ $cat['menu_name'] }}</label>
											@if(isset($cat['childs']) && !empty($cat['childs']))
											<ul>
											@foreach($cat['childs'] as $_cat)
											<li><label><input type="checkbox" name="product_categories[]" value="{{ $_cat['url'] }}" @if(isset($product_categories) && in_array($_cat['url'], $product_categories)) checked @endif /> {{ $_cat['menu_name'] }}</label></li>
											@endforeach
											</ul>
											@endif
										</li>
										@endforeach
									</ul>
								</div>
							</div>

							
							<div class="form-g">
								<label class="dfs-mb-10" style="display: block"><b>Attributes</b></label>
								<ul class="collection-cats">
									@foreach($attributes as $attr)
									<li><label>@if(!isset($attr['childs']) || empty($attr['childs']))<input type="checkbox" name="product_attributes[]" value="{{ $attr['url'] }}" @if(isset($product_attributes) && in_array($attr['url'], $product_attributes)) checked @endif style="vertical-align: text-bottom;" />@endif {{ $attr['menu_name'] }}</label>
										@if(isset($attr['childs']) && !empty($attr['childs']))
										<ul>
										@foreach($attr['childs'] as $_attr)
										<li><label><input type="checkbox" name="product_attributes[]" value="{{ $_attr['url'] }}" @if(isset($product_attributes) && in_array($_attr['url'], $product_attributes)) checked @endif /> {{ $_attr['menu_name'] }}</label></li>
										@endforeach
										</ul>
										@endif
									</li>
									@endforeach
								</ul>
							</div>
							
							
							<div class="form-g sliderEditor">
								<label>Detail slider &raquo; 
									<a href="/filemanager/getmodal" class="modal selPhotoSlider selModalFilemanager dfs-mr-10" title="Select an image" data-dfs-title="Select an image" data-dfs-filemanager-success="selectImageSlider" style="min-height: 35px;">
										<span class="material-icons-outlined">add_photo_alternate</span>
									</a>
									<a href="/filemanager/getmodal" class="modal selVideoSlider selModalFilemanager dfs-mr-10" title="Select Video" data-dfs-title="Select Video" data-dfs-filemanager-success="selectVideoSlider" style="min-height: 35px;">
										<span class="material-icons-outlined">video_call</span>
									</a>
									<a href="#editcontent" class="editContent dfs-mr-10" title="Order" style="min-height: 35px;">
										<span class="material-icons-outlined">low_priority</span>
									</a>
								</label>

								<div class="form-g sliderEditor">
									<div class="bg-grey posRelative">
										<div class="positionSelector posAbsolute" style="display: none;">
											<a href="#alignTopLeft" data-align="top left" class="setPos posTL">&#8689;</a>
											<a href="#alignTopCenter" data-align="top center" class="setPos posTC">&UpArrowBar;</a>
											<a href="#alignTopRight" data-align="top right" class="setPos posTR flipH">&#8689;</a>
					
											<a href="#alignCenterLeft" data-align="center left" class="setPos posCL">&#8676;</a>
											<a href="#alignCenterCenter" data-align="center" class="setPos posCC">&#9746;</a>
											<a href="#alignCenterRight" data-align="center right" class="setPos posCR">&#8677;</a>
					
											<a href="#alignBottomLeft" data-align="bottom left" class="setPos posBL flipH">&#8690;</a>
											<a href="#alignBottomCenter" data-align="bottom center" class="setPos posBC">&DownArrowBar;</a>
											<a href="#alignBottomRight" data-align="bottom right" class="setPos posBR">&#8690;</a>
										</div>
					
										<div class="internal-swiper" style="width: 990px; max-width: 67vw;">
											<div class="swiper-slides swiper" dir="ltr" style="cursor: grab;">
												<div id="sliderPreview" class="swiper-wrapper rocatileusa-slides">
													@if(isset($slider) && !empty($slider))
													@foreach($slider as $i => $slide)
													<div class="swiper-slide" data-swiper-slide-index="{{ $i }}" style="background-image: url('{{ $slide['bg'] ?? '' }}'); background-position: {{ $slide['bgposition'] ?? '' }};">
														<ul class="dfs-tabs tools">
															<li><a href="/filemanager/getmodal" class="modal selPhotoSlider selModalFilemanager" title="Select an image" data-dfs-title="Select an image" data-dfs-filemanager-success="setBG"><span class="material-icons-outlined">image</span></a></li>
															<li><a href="/filemanager/getmodal" class="modal selVideoSlider selModalFilemanager" data-dfs-title="Select Video" data-dfs-filemanager-success="setVideo"><span class="material-icons-outlined">video_camera_front</span></a></li>
															<li><a href="#editcontent" class="editContent" title="Edit content"><span class="material-icons-outlined">edit_note</span></a></li>
															<li><a href="#addOpacity" class="addOpacity" title="Add opacity"><span class="material-icons-outlined">add</span></a> <span class="material-icons-outlined">contrast</span> <a href="#lessOpacity" class="lessOpacity" title="Less opacity"><span class="material-icons-outlined">remove</span></a></li>
															<li><a href="#bgPosition" class="setPosition" title="Set BG position"><span class="material-icons-outlined">control_camera</span></a></li>
															<li><a href="#removeSlide" class="removeSlide"><span class="material-icons-outlined">highlight_off</span></a></li>
														</ul>
														
														<div class="swiper-slide-inner">
															<div id="slideContent" class="swiper-slide-content">{!! $slide['content'] ?? '' !!}</div>
														</div>
														@if(isset($slide['video']) && !empty($slide['video']))
														<div class="video-background"><video src="{{ $slide['video'] }}" autoplay playsinline loop muted preload="metadata"></video></div>
														@endif
													</div>
													@endforeach
													@else
													
													@endif
												</div>
												
												<div class="rocatileusa-swiper-button swiper-button-prev" role="button" tabindex="0" aria-label="Previous">&nbsp;</div>
												<div class="rocatileusa-swiper-button swiper-button-next" role="button" tabindex="0" aria-label="Next">&nbsp;</div>
												
											</div>
										</div>
										
									</div>
									{!! Form::hidden('product_slider', $row['product_slider'] ?? '') !!}
					
								</div>

							</div>
							<hr>
							<div class="form-g" >
								<div class="">
									<input  type='text' name='tiles_catalog_title' id='tiles_catalog_title' value='{{ $row['tiles_catalog_title'] ?? '' }}' placeholder="Product Collection Title" /> 
								</div>
							</div>
							<div class="form-g">
								<textarea name="product_info_content" id="product_info_content" rows="10" class="editor">{{ $row['product_info_content'] ?? '' }}</textarea>
							</div>
							<hr>
							<div class="form-g">
								<div class="dfs-flex dfs-h-left dfs-v-center dfs-mb-20">
									<label>Tiles Catalog <a href="#addTile" class="addTile"><span class="material-icons-outlined">control_point</span></a></label>
									<div class="dfs-flex dfs-v-center dfs-h-left">
										<label><input type="radio" name="tiles_catalog_cols" id="tiles_catalogs_cols2" value="2" @if(isset($row['tiles_catalog_cols']) && $row['tiles_catalog_cols'] == '2') checked @endif/> <svg width="25" height="20">
											<g transform="translate(3,2)">
												<rect class="bar" x="0" width="3" y="0" height="15"></rect>
												<rect class="bar" x="5" width="3" y="0" height="14"></rect>
											</g>
										</svg></label>
										<label><input type="radio" name="tiles_catalog_cols" id="tiles_catalogs_cols3" value="3" @if(isset($row['tiles_catalog_cols']) && $row['tiles_catalog_cols'] == '3') checked @endif/> <svg width="25" height="20">
											<g transform="translate(3,2)">
												<rect class="bar" x="0" width="3" y="0" height="15"></rect>
												<rect class="bar" x="5" width="3" y="0" height="14"></rect>
												<rect class="bar" x="10" width="3" y="0" height="13"></rect>
											</g>
										</svg></label>
										<label><input type="radio" name="tiles_catalog_cols" id="tiles_catalogs_cols4" value="4" @if(empty($row['tiles_catalog_cols']) || is_null($row['tiles_catalog_cols']) || $row['tiles_catalog_cols'] == '4') checked @endif /> <svg width="25" height="20">
											<g transform="translate(3,2)">
												<rect class="bar" x="0" width="3" y="0" height="15"></rect>
												<rect class="bar" x="5" width="3" y="0" height="14"></rect>
												<rect class="bar" x="10" width="3" y="0" height="13"></rect>
												<rect class="bar" x="15" width="3" y="0" height="11"></rect>
											</g>
										</svg></label>
										<label><input type="radio" name="tiles_catalog_cols" id="tiles_catalogs_cols5" value="5" @if(empty($row['tiles_catalog_cols']) || is_null($row['tiles_catalog_cols']) || $row['tiles_catalog_cols'] == '5') checked @endif /> <svg width="26" height="20">
											<g transform="translate(3,2)">
												<rect class="bar" x="0" width="3" y="0" height="15"></rect>
												<rect class="bar" x="5" width="3" y="0" height="14"></rect>
												<rect class="bar" x="10" width="3" y="0" height="13"></rect>
												<rect class="bar" x="15" width="3" y="0" height="11"></rect>
												<rect class="bar" x="20" width="3" y="0" height="9"></rect>
											</g>
										</svg></label>
									</div>

								</div>
								<div class="listTiles dfs-flex grid dfs-h-left">
									@if(isset($row['tiles_catalog_content']) && !empty($row['tiles_catalog_content']))
										@foreach(json_decode($row['tiles_catalog_content']) as $tile)
										<div class="dfs-card-shadow c{{ $row['tiles_catalog_cols'] ?? '4' }}">
											<div class="dfs-txt-right bg-grey" style="padding: 3px;"><a href="#removeTile" class="removeTile"><span class="material-icons-outlined">highlight_off</span></a></div>
											<a href="/filemanager/getmodal" class="modal tilePhoto selModalFilemanager dfs-flex dfs-v-center" data-dfs-title="Select an image" data-dfs-filemanager-success="selectImageTileType" style="min-height: 200px;">
												@if(!isset($tile->tile_product_photo) || empty($tile->tile_product_photo))
												<span>Upload or select tile image</span>
												@else
												<img src="{{ $tile->tile_product_photo }}" width="auto" height="auto" class="responsive" style="width: 100%; @if(isset($tile->tile_product_height)) height: {{ $tile->tile_product_height }}; @else max-height: 300px; @endif" />
												@endif
											</a>
											<input  type='text' name='tile_product_name[]' value='{{ $tile->tile_product_name }}' placeholder="Tile Name" />
											<textarea name="tile_product_desc[]" rows="3" placeholder="Tile Description">{{ $tile->tile_product_desc }}</textarea>
											<input  type='text' name='tile_product_height[]' class='resampleHeight' value='{{ $tile->tile_product_height ?? '' }}' placeholder="Image height (eg. 100px)" />
											<input  type='hidden' name='tile_product_photo[]' value='{{ $tile->tile_product_photo }}' />
										</div>
										@endforeach
									@else
										<div class="dfs-card-shadow c4">
											<div class="dfs-txt-right bg-grey" style="padding: 3px;"><a href="#removeTile" class="removeTile"><span class="material-icons-outlined">highlight_off</span></a></div>
											<a href="/filemanager/getmodal" class="modal tilePhoto selModalFilemanager dfs-flex dfs-v-center" data-dfs-title="Select an image" data-dfs-filemanager-success="selectImageTileType" style="min-height: 200px; background-repeat: no-repeat; background-size: cover; background-position: center;"><span>Upload or select tile image</span></a>
											<input  type='text' name='tile_product_name[]' value='' placeholder="Tile Name" />
											<textarea name="tile_product_desc[]" rows="3" placeholder="Tile Description"></textarea>
											<input  type='text' name='tile_product_height[]' class='resampleHeight' value='' placeholder="Image height (eg. 100px)" />
											<input  type='hidden' name='tile_product_photo[]' value='' />
										</div>
									@endif
								</div>
								{!! Form::hidden('tiles_catalog_content', $row['tiles_catalog_content'] ?? '') !!}					
							</div>

							<div class="form-g">
								<textarea name="product_info_content2" id="product_info_content2" rows="10" class="editor">{{ $row['product_info_content2'] ?? '' }}</textarea>
							</div>
							<hr>
							<div class="form-g" >
								<div class="">
									<input  type='text' name='tech_specs_title' id='tech_specs_title' value='{{ $row['tech_specs_title'] ?? 'Technical Specifications' }}' placeholder="Tech Specs Title" /> 
								</div>
								@php $techSpecs = (isset($row['tech_specs_content']) && !empty($row['tech_specs_content'])) ? json_decode($row['tech_specs_content']) : []; @endphp
								<div class="dfs-flex dfs-v-center dfs-h-left dfs-mv-10">
									<label>Files list <a href="#addSpec" class="addFile" data-dfs-target="listSpecs"><span class="material-icons-outlined">control_point</span></a></label>
									<span> - </span>
									<label><input type="radio" name="techspec_type" id="techspec_type_tile" value="tile" @if(!isset($techSpecs[0]->file_rtype) || $techSpecs[0]->file_rtype != 'lvt') checked @endif> Tile</label>
									<span> / </span>
									<label><input type="radio" name="techspec_type" id="techspec_type_lvt" value="lvt" @if(isset($techSpecs[0]->file_rtype) && $techSpecs[0]->file_rtype == 'lvt') checked @endif> LVT</label>
								</div>
								
								<div id="listSpecs" class="linkList" data-dfs-field="tech_specs_content">
									@if(isset($row['tech_specs_content']) && !empty($row['tech_specs_content']))
										@foreach($techSpecs as $file)
									<div class="list_link_box dfs-flex dfs-h-left dfs-v-center dfs-mb-10">
										<a href="#removeFile" class="removeFile"><span class="material-icons-outlined">highlight_off</span></a>
										<input  type='text' name='listSpecs_link_title[]' class="c3" value='{{ $file->file_title ?? '' }}' placeholder="Text or Title" />
										<input  type='text' name='listSpecs_link_dcof[]' value='{{ $file->file_dcof ?? '' }}' placeholder="DCOF" />
										<input  type='text' name='listSpecs_link_thickness[]' value='{{ $file->file_thickness ?? '' }}' placeholder="Tile Thickness" />
										<a href="/filemanager/getmodal" class="modal selModalFilemanager" data-dfs-title="Select file" data-dfs-filemanager-success="selectFile"><img src="/img/file-pdf-regular.svg" width="15" height="auto" class="icon" alt="icon pdf" style="vertical-align: middle" /></a>
										<span class="c3">{{ $file->file_url ?? '' }}</span>
										<input  type='hidden' name='listSpecs_link_url[]' value='{{ $file->file_url ?? '' }}' />
									</div>
										@endforeach
									@else
									<div class="list_link_box dfs-flex dfs-h-left dfs-v-center dfs-mb-10">
										<a href="#removeFile" class="removeFile"><span class="material-icons-outlined">highlight_off</span></a>
										<input  type='text' name='listSpecs_link_title[]' value='' placeholder="Title" />
										<input  type='text' name='listSpecs_link_dcof[]' value='' placeholder="DCOF" />
										<input  type='text' name='listSpecs_link_thickness[]' value='' placeholder="Tile Thickness" />
										<a href="/filemanager/getmodal" class="modal selModalFilemanager" data-dfs-title="Select file" data-dfs-filemanager-success="selectFile"><img src="/img/file-pdf-regular.svg" width="15" height="auto" class="icon" alt="icon pdf" style="vertical-align: middle" /></a>
										<span ></span>
										<input  type='hidden' name='listSpecs_link_url[]' value='' />
									</div>
									@endif
								</div>

								{!! Form::hidden('tech_specs_content', $row['tech_specs_content'] ?? '') !!}					
							</div>
							
							<hr>
							<div class="form-g" >
								<div class="">
									<input  type='text' name='project_title' id='project_title' value='{{ $row['project_title'] ?? 'Projects' }}' placeholder="Project Title" /> 
								</div>
								<label>Projects showroom <a href="#addProject" class="addProject"><span class="material-icons-outlined">control_point</span></a></label>
								<div class="listProjects dfs-flex grid dfs-h-left">
									@if(isset($row['projects_content']) && !empty($row['projects_content']))
									@foreach(json_decode($row['projects_content']) as $project)
									<div class="dfs-card-shadow c4">
										<div class="dfs-txt-right bg-grey" style="padding: 3px;"><a href="#removeProject" class="removeProject"><span class="material-icons-outlined">highlight_off</span></a></div>
										<a href="/filemanager/getmodal" class="modal projectPhoto dfs-flex dfs-v-center selModalFilemanager" data-dfs-title="Select an image" data-dfs-filemanager-success="selectProjectImage" style="min-height: 200px;">
											<img src="{{ $project->project_photo }}" width="auto" height="auto" class="responsive" style="width: 100%; height: auto; max-height: 200px;" />
										</a>
										<textarea name="project_desc[]" rows="3" placeholder="Project Description">{{ $project->project_desc }}</textarea>
										<input type='hidden' name='project_photo[]' value='{{ $project->project_photo }}' />
									</div>
									@endforeach
									@endif
								</div>
								{!! Form::hidden('projects_content', $row['projects_content'] ?? '') !!}					
							</div>

							<hr>
							<div class="form-g" >
								<div class="">
									<input  type='text' name='roomscenes_title' id='roomscenes_title' value='{{ $row['roomscenes_title'] ?? 'Roomscenes' }}' placeholder="Project Title" /> 
								</div>
								<label>Roomscenes showroom <a href="#addRoomscene" class="addRoomscene"><span class="material-icons-outlined">control_point</span></a></label>
								<div class="listRoomscenes dfs-flex grid dfs-h-left">
									@if(isset($row['roomscenes_content']) && !empty($row['roomscenes_content']))
									@foreach(json_decode($row['roomscenes_content']) as $roomscene)
									<div class="dfs-card-shadow c4">
										<div class="dfs-txt-right bg-grey" style="padding: 3px;"><a href="#removeRoomscene" class="removeRoomscene"><span class="material-icons-outlined">highlight_off</span></a></div>
										<a href="/filemanager/getmodal" class="modal roomscenePhoto dfs-flex dfs-v-center selModalFilemanager" data-dfs-title="Select an image" data-dfs-filemanager-success="selectRoomsceneImage" style="min-height: 200px;">
											<img src="{{ $roomscene->room_photo }}" width="auto" height="auto" class="responsive" style="width: 100%; height: auto; max-height: 200px;" />
										</a>
										<textarea name="room_desc[]" rows="3" placeholder="Roomscene Description">{{ $roomscene->room_desc }}</textarea>
										<input type='hidden' name='room_photo[]' value='{{ $room->room_photo }}' />
									</div>
									@endforeach
									@endif
								</div>
								{!! Form::hidden('roomscenes_content', $row['roomscenes_content'] ?? '') !!}					
							</div>
							
							<hr>
							<div class="form-g" >
								<div class="">
									<input type='text' name='brochure_sellsheet_title' id='brochure_sellsheet_title' value='{{ $row['brochure_sellsheet_title'] ?? 'Art Brochure & Sell Sheet' }}' placeholder="Brochure Sellsheet Title" /> 
								</div>
								<label class="dfs-mv-10">Files list <a href="#addSpec" class="addFile" data-dfs-target="listBrochureSell"><span class="material-icons-outlined">control_point</span></a></label>
								<div id="listBrochureSell" class="linkList" data-dfs-field="brochure_sellsheet_content">
									@if(isset($row['brochure_sellsheet_content']) && !empty($row['brochure_sellsheet_content']))
										@foreach(json_decode($row['brochure_sellsheet_content']) as $file)
										@if($file)
									<div class="list_link_box dfs-flex dfs-h-left dfs-v-center dfs-mb-10">
										<a href="#removeFile" class="removeFile"><span class="material-icons-outlined">highlight_off</span></a>
										<a href="/filemanager/getmodal" class="modal selModalFilemanager" data-dfs-title="Select file" data-dfs-filemanager-success="selectFile"><img src="/img/file-pdf-regular.svg" width="15" height="auto" class="icon" alt="icon pdf" style="vertical-align: middle" /></a>
										<input  type='text' name='listBrochureSell_link_title[]' class="c3" value='{{ $file->file_title ?? '' }}' placeholder="Text or Title" />
										<span class="c3">{{ $file->file_url ?? '' }}</span>
										<input  type='hidden' name='listBrochureSell_link_url[]' value='{{ $file->file_url ?? '' }}' />
									</div>
										@endif
										@endforeach
									@else
									<div class="list_link_box dfs-flex dfs-h-left dfs-v-center dfs-mb-10">
										<a href="#removeFile" class="removeFile"><span class="material-icons-outlined">highlight_off</span></a>
										<a href="/filemanager/getmodal" class="modal selModalFilemanager" data-dfs-title="Select file" data-dfs-filemanager-success="selectFile"><img src="/img/file-pdf-regular.svg" width="15" height="auto" class="icon" alt="icon pdf" style="vertical-align: middle" /></a>
										<input  type='text' name='listBrochureSell_link_title[]' class="c3" value='' placeholder="Text or Title" />
										<span class="c3"></span>
										<input  type='hidden' name='listBrochureSell_link_url[]' value='' />
									</div>
									@endif
								</div>
								{!! Form::hidden('brochure_sellsheet_content', $row['brochure_sellsheet_content'] ?? '') !!}					
							</div>
							
							<hr>
							<div class="form-g" >
								<div class="">
									<input  type='text' name='video_title' id='video_title' value='{{ $row['video_title'] ?? 'Collection Video' }}' placeholder="Video Title" /> 
								</div>
								<ul id="toggleVideo" class="dfs-tabs">
									<li class="active"><a href="#video_selector"><span class="material-icons-outlined" style="vertical-align: middle">video_camera_front</span></a></li>
									<li><a href="#youtube_selector"><img src="/img/youtube-168-svgrepo-com.svg" width="17" height="17" style="vertical-align: middle" /></a></li>
								</ul>
								<div id="videoFields">
									<div id="video_selector" class="dfs-flex dfs-v-center dfs-h-left">
										<a href="/filemanager/getmodal" class="modal selModalFilemanager" data-dfs-title="Select video file" data-dfs-filemanager-success="selectVideo"><span class="material-icons-outlined">video_call</span></a>
										<span>{!! (isset($row['video_content']) && strpos($row['video_content'], 'iframe') === false) ? $row['video_content'] : '' !!}</span>
									</div>
									<input id="youtube_selector" type='text' name='youtube_url' id='youtube_url' value='{!! (isset($row['video_content']) && strpos($row['video_content'], 'iframe')) ? $row['video_content'] : '' !!}' placeholder="Youtube Video URL" style="display: none;" />
								</div>
								{!! Form::hidden('video_content', $row['video_content'] ?? '') !!}
							</div>

							<hr>
							<div class="form-g" >
								<label>Custom Footer</label>
								<div id="editorFooter">
									<textarea name="product_custom_footer" id="product_custom_footer" rows="10" class="editor">{{ $row['product_custom_footer'] ?? '' }}</textarea>
								</div>
							</div>
							
						</fieldset>
					</div>
				</div>
			
				
				<div class="action-buttons dfs-mt-30">
					<div class="field">
						<button type="submit" name="submit" class="btn btn-primary"> {{ Lang::get('core.sb_save') }}</button>
						<button type="button" onclick="location.href='{{ URL::to('collections?return='.$return) }}'" class="btn btn-danger"> {{ Lang::get('core.sb_cancel') }} </button>
					</div>
				</div>
			{!! Form::close() !!}
		</div>
	</div>
</div>	
@stop
@section('posjs')
<link href="https://cdn.jsdelivr.net/npm/swiper@10.2.0/swiper-bundle.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/swiper@10.2.0/swiper-bundle.min.js"></script>
<link href="{{ asset('js/plugins/dfs-dragdrop/dfs-dragdrop-1.0.0.css') }}" rel="stylesheet" />
<script src="{{ asset('js/plugins/dfs-dragdrop/dfs-dragdrop-1.0.0.js') }}"></script>
<script src="https://cdn.tiny.cloud/1/v0o4pemmofj4zn1nvdk7zt7b9zvb6si3rnwnjqsxa91q4818/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script>
<script type="text/javascript">
	const d = new Date();
	var modalFileManagerSelectFile = null;
	var tinyConfInline = {
		selector: '#slideContent',
		plugins: 'link',
		menubar: false,
		visualblocks_default_state: true,
		end_container_on_empty_block: true,
		content_style: 'body { font-size:12px }',
		relative_urls : false,
		remove_script_host : true,
		document_base_url : 'https://rocatileusa.dfsoft.mx/',
		allow_html_in_named_anchor: true,
		cleanup_on_startup: false,
		trim_span_elements: false,
		verify_html: false,
		cleanup: false,
		convert_urls: false,
		inline: true,
		toolbar: 'undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | outdent indent | link',
		style_formats: [
			{title: 'Headers', items: [
				{title: 'Header 1', format: 'h1'},
				{title: 'Header 2', format: 'h2'},
				{title: 'Header 3', format: 'h3'},
			]},
			{title: 'Inline', items: [
				{title: 'Superscript', icon: 'superscript', format: 'superscript'},
				{title: 'Subscript', icon: 'subscript', format: 'subscript'},
				{title : 'Small text', inline : 'small'},
				{title : 'Big text', inline : 'big'}
			]},
			{title: 'Blocks', items: [
				{title: 'Paragraph', format: 'p'},
				{title: 'Blockquote', format: 'blockquote'}
			]},
			{title: 'Alignment', items: [
				{title: 'Left', icon: 'alignleft', format: 'alignleft'},
				{title: 'Center', icon: 'aligncenter', format: 'aligncenter'},
				{title: 'Right', icon: 'alignright', format: 'alignright'},
				{title: 'Justify', icon: 'alignjustify', format: 'alignjustify'}
			]},
			{title: 'CSS', items: [
				{ title: 'Button', selector: 'a', classes: 'btn' }
			]}
		],
		init_instance_callback: function(editor) {
			editor.on('blur', function(e) {
				updateSliderContent();
			});
		}
    };

	var slidesHome = $('.swiper-slides .swiper-slide');
	const swiperHome = new Swiper('.swiper-slides', {
		speed: 500,
		loop: true,
		autoplay: false,
		loop: true,
		navigation: {
			nextEl: ".swiper-button-next",
			prevEl: ".swiper-button-prev",
		}
	});

	$(document).ready(function() {
		
		$('form').on('click', 'a.selModalFilemanager', function(e){
			e.preventDefault();
			let _d = $(this).data();
			modalFileManagerSelectFile = window[_d.dfsFilemanagerSuccess];
		});

		// Actions slider
		$('#sliderPreview').on('click', 'a.removeSlide', function(e){
			e.preventDefault();
			$(this).closest('.swiper-slide').remove();
			swiperHome.update();
			updateSliderContent();
		})

		$('.setPos').on('click', function(e){
			e.preventDefault();
			let _align = $(this).data('align');
			setPosition(_align);
		});

		$('#sliderPreview').on('click', 'a.setPosition', function(e){
			e.preventDefault();
			$('.positionSelector').toggle();
		});

		$('#sliderPreview').on('click', 'a.editContent', function(e){
			e.preventDefault();
			editContent();
		});

		$('#sliderPreview').on('click', 'a.addOpacity', function(e){
			e.preventDefault();
			addOpacity();
		});

		$('#sliderPreview').on('click', 'a.lessOpacity', function(e){
			e.preventDefault();
			lessOpacity();
		});

		// Actions tiles list
		$('.addTile').on('click', function(e){
			e.preventDefault();
			let _nexIdx = $('.listTiles').children().length;
			let _div = `<div class="dfs-card-shadow c${listCols}">
							<div class="dfs-txt-right bg-grey" style="padding: 3px;"><a href="#removeTile" class="removeTile"><span class="material-icons-outlined">highlight_off</span></a></div>
							<a href="/filemanager/getmodal" class="modal tilePhoto selModalFilemanager dfs-flex dfs-v-center" data-dfs-title="Select an image" data-dfs-filemanager-success="selectImageTileType" style="min-height: 200px;"><span>Upload or select tile image</span></a>
							<input  type='text' name='tile_product_name[]' value='' placeholder="Tile Name" />
							<textarea name="tile_product_desc[]" rows="3" placeholder="Tile Description"></textarea>
							<input  type='text' name='tile_product_height[]' class='resampleHeight' value='' placeholder="Image height (eg. 100px)" />
							<input type='hidden' name='tile_product_photo[]' value='' />
						</div>`;
			$('.listTiles').append(_div);
			$('.listTiles').children().eq(_nexIdx).find(".modal").on("click", function(e){
				e.preventDefault();
				let _d = $(this).data();
				let _t = _d.dfsTitle;
				DfsoftModal($(this).prop('href'), _t, _d);
			});
		});

		$('.listTiles').on('click', 'a.tilePhoto', function(e){
			let _idx = $('.listTiles').children().index($(this).parent());
			//console.log($(this).parent());
			console.log('index', _idx);
			currTileIndex = _idx;
		});

		$('.listTiles').on('blur', 'input, textarea', function(e){
			updateTilesCatalogContent();
		});

		$('.listTiles').on('blur', 'input.resampleHeight', function(e){
			let _height = $(this).val();
			if(_height != ''){
				$(this).parent().find('a.tilePhoto img').css('max-height', 'auto');
				$(this).parent().find('a.tilePhoto img').css('height', _height);
			}
		});

		$('.listTiles').on('click', 'a.removeTile', function(e){
			e.preventDefault();
			$(this).parent().parent().remove();
			updateTilesCatalogContent();
		})

		// Actions files list -> tech specs, brochure, etc

		$('.addFile').on('click', function(e){
			e.preventDefault();
			let _d = $(this).data();
			let _nexIdx = $('#' + _d.dfsTarget).children().length;
			let _div = "";
			
			if(_d.dfsTarget == 'listSpecs'){
				_div = `<div class="list_link_box dfs-flex dfs-h-left dfs-v-center dfs-mb-10">
							<a href="#removeFile" class="removeFile"><span class="material-icons-outlined">highlight_off</span></a>
							<input  type='text' name='${_d.dfsTarget}_link_title[]' value='' placeholder="Title" />
							<input  type='text' name='${_d.dfsTarget}_link_dcof[]' value='' placeholder="DCOF" />
							<input  type='text' name='${_d.dfsTarget}_link_thickness[]' value='' placeholder="Tile Thickness" />
							<a href="/filemanager/getmodal" class="modal selModalFilemanager" data-dfs-title="Select file" data-dfs-filemanager-success="selectFile"><img src="/img/file-pdf-regular.svg" width="15" height="auto" class="icon" alt="icon pdf" style="vertical-align: middle" /></a>
							<span ></span>
							<input  type='hidden' name='${_d.dfsTarget}_link_url[]' value='' />
						</div>`;
			}
			else{
				_div = `<div class="list_link_box dfs-flex dfs-h-left dfs-v-center dfs-mb-10">
								<a href="#removeFile" class="removeFile"><span class="material-icons-outlined">highlight_off</span></a>
								<a href="/filemanager/getmodal" class="modal selModalFilemanager" data-dfs-title="Select file" data-dfs-filemanager-success="selectFile"><img src="/img/file-pdf-regular.svg" width="15" height="auto" class="icon" alt="icon pdf" style="vertical-align: middle" /></a>
								<input  type='text' name='${_d.dfsTarget}_link_title[]' class="c3" value='' placeholder="Text or Title" />
								<span class="c3"></span>
								<input  type='hidden' name='${_d.dfsTarget}_link_url[]' value='' />
							</div>`;
			}
			$('#' + _d.dfsTarget).append(_div);
			$('#' + _d.dfsTarget).children().eq(_nexIdx).find(".modal").on("click", function(e){
				e.preventDefault();
				let _d = $(this).data();
				let _t = _d.dfsTitle;
				DfsoftModal($(this).prop('href'), _t, _d);
			});
		});

		$('.linkList').on('click', 'a.modal', function(e){
			$('.linkList > *.selected').removeClass('selected');
			$(this).parent().addClass('selected');
		});

		$('.linkList').on('click', 'a.removeFile', function(e){
			e.preventDefault();
			$(this).parent().remove();
			updateFilesBoxContent();
		});

		$('.linkList').on('blur', 'input', function(e){
			updateFilesBoxContent();
		});

		$('input[name="techspec_type"]').on('change', function(e){
			updateFilesBoxContent();
		});

		// Actions projects list
		$('.addProject').on('click', function(e){
			e.preventDefault();
			let _nexIdx = $('.listProjects').children().length;
			let _div = `<div class="dfs-card-shadow c4">
							<div class="dfs-txt-right bg-grey" style="padding: 3px;"><a href="#removeProject" class="removeProject"><span class="material-icons-outlined">highlight_off</span></a></div>
							<a href="/filemanager/getmodal" class="modal projectPhoto dfs-flex dfs-v-center selModalFilemanager" data-dfs-title="Select an image" data-dfs-filemanager-success="selectProjectImage" style="min-height: 200px;"><span>Upload or select project image</span></a>
							<textarea name="project_desc[]" rows="3" placeholder="Project Description"></textarea>
							<input type='hidden' name='project_photo[]' value='' />
						</div>`;
			$('.listProjects').append(_div);
			$('.listProjects').children().eq(_nexIdx).find(".modal").on("click", function(e){
				e.preventDefault();
				let _d = $(this).data();
				let _t = _d.dfsTitle;
				DfsoftModal($(this).prop('href'), _t, _d);
			});
		});

		$('.listProjects').on('click', 'a.projectPhoto', function(e){
			let _idx = $('.listProjects').children().index($(this).parent());
			console.log('index', _idx);
			currProjIndex = _idx;
		});

		$('.listProjects').on('blur', 'textarea', function(e){
			updateProjectsBoxContent();
		});

		$('.listProjects').on('click', 'a.removeProject', function(e){
			e.preventDefault();
			$(this).parent().parent().remove();
			updateProjectsBoxContent();
		})

		// Actions roomscenes list
		$('.addRoomscene').on('click', function(e){
			e.preventDefault();
			let _nexIdx = $('.listRoomscenes').children().length;
			let _div = `<div class="dfs-card-shadow c4">
							<div class="dfs-txt-right bg-grey" style="padding: 3px;"><a href="#removeRoomscene" class="removeRoomscene"><span class="material-icons-outlined">highlight_off</span></a></div>
							<a href="/filemanager/getmodal" class="modal roomscenePhoto dfs-flex dfs-v-center selModalFilemanager" data-dfs-title="Select an image" data-dfs-filemanager-success="selectRoomsceneImage" style="min-height: 200px;"><span>Upload or select room image</span></a>
							<textarea name="room_desc[]" rows="3" placeholder="Roomscene Description"></textarea>
							<input type='hidden' name='room_photo[]' value='' />
						</div>`;
			$('.listRoomscenes').append(_div);
			$('.listRoomscenes').children().eq(_nexIdx).find(".modal").on("click", function(e){
				e.preventDefault();
				let _d = $(this).data();
				let _t = _d.dfsTitle;
				DfsoftModal($(this).prop('href'), _t, _d);
			});
		});

		$('.listRoomscenes').on('click', 'a.roomscenePhoto', function(e){
			let _idx = $('.listRoomscenes').children().index($(this).parent());
			console.log('index', _idx);
			currProjIndex = _idx;
		});

		$('.listRoomscenes').on('blur', 'textarea', function(e){
			updateProjectsBoxContent();
		});

		$('.listRoomscenes').on('click', 'a.removeRoomscene', function(e){
			e.preventDefault();
			$(this).parent().parent().remove();
		})
		

		// Actions video
		$('#toggleVideo li a').on('click', function(e){
			e.preventDefault();
			$('#toggleVideo li').removeClass('active');
			$(this).parent().addClass('active');

			$('#videoFields>*').hide();

			$($(this).attr('href')).show();
		});

		$('#videoFields').on('blur', 'input', function(e){
			if($('#youtube_selector').val() != ''){
				$('#video_selector > span').text('');
			}
			$('input[name="video_content"]').val($('#youtube_selector').val());
		});
		$('#youtube_selector').on('change', function(e){
			$('#video_selector > span').text('');
			$('input[name="video_content"]').val($(this).val());
		});

		$('input[name="tiles_catalog_cols"]').on('change', function(e){
			updateColsFormat();
		});
		
		/* $('#sliderPreview').dfsDragdrop({
			onComplete: function(){
				updateSliderContent();
			}
		}); */

		updateFilesBoxContent();
	});

	var listCols = 4;
	function updateColsFormat(){
		let _cols = $('input[name="tiles_catalog_cols"]:checked').val();
		console.log('cols', _cols);
		listCols = _cols;
		$('.listTiles>div').removeClass('c1 c2 c3 c4 c5 c6');
		$('.listTiles>div').addClass('c' + _cols);
	}

	var modalFileManagerTinyMCE = null;
	tinymce.init({
		selector: '.editor',
		plugins: 'visualblocks fullscreen lists link image imagetools code table',
		content_css: '/css/layout.css,/css/site.css',
		visualblocks_default_state: true,
		end_container_on_empty_block: true,
		content_style: 'body { font-size:14px }',
		relative_urls : false,
		remove_script_host : true,
		document_base_url : 'https://rocatileusa.dfsoft.mx/',
		file_picker_callback : function(callback, value, meta) {
			// Provide file and text for the link dialog
			if (meta.filetype == 'file') {
				modalFileManagerTinyMCE = callback;
				// callback('mypage.html', {text: 'My text'});
			}

			// Provide image and alt text for the image dialog
			if (meta.filetype == 'image') {
				modalFileManagerTinyMCE = callback;
				// callback('myimage.jpg', {alt: 'My alt text'});
			}

			// Provide alternative source and posted for the media dialog
			if (meta.filetype == 'media') {
				modalFileManagerTinyMCE = callback;
				// callback('movie.mp4', {source2: 'alt.ogg', poster: 'image.jpg'});
			}

			var x = window.innerWidth || document.documentElement.clientWidth || document.getElementsByTagName('body')[0].clientWidth;
			var y = window.innerHeight|| document.documentElement.clientHeight|| document.getElementsByTagName('body')[0].clientHeight;

			var fmURL = '/filemanager/gettinymce?field=' + meta.fieldname;

			tinyMCE.activeEditor.windowManager.openUrl({
				url : fmURL,
				title : 'Select File',
				width : x * 0.8,
				height : y * 0.8,
				resizable : "yes",
				close_previous : "no",
				onMessage: (api, message) => {
					api.close();
					console.log('message', message);
					if(message.mceAction == 'setUrl')
					callback(message.url);
				}
			});
		},
		style_formats: [
			{title: 'Headers', items: [
				{title: 'Header 1', format: 'h1'},
				{title: 'Header 2', format: 'h2'},
				{title: 'Header 3', format: 'h3'},
				{title: 'Header 4', format: 'h4'},
				{title: 'Header 5', format: 'h5'},
				{title: 'Header 6', format: 'h6'}
			]},
			{title: 'Inline', items: [
				{title: 'Superscript', icon: 'superscript', format: 'superscript'},
				{title: 'Subscript', icon: 'subscript', format: 'subscript'},
				{title: 'Code', icon: 'code', format: 'code'},
				{title : 'Small text', inline : 'small'},
				{title : 'Big text', inline : 'big'}
			]},
			{title: 'Blocks', items: [
				{title: 'Paragraph', format: 'p'},
				{title: 'Blockquote', format: 'blockquote'},
				{title: 'Div', format: 'div'},
				{title: 'Pre', format: 'pre'}
			]},
			{title: 'Alignment', items: [
				{title: 'Left', icon: 'alignleft', format: 'alignleft'},
				{title: 'Center', icon: 'aligncenter', format: 'aligncenter'},
				{title: 'Right', icon: 'alignright', format: 'alignright'},
				{title: 'Justify', icon: 'alignjustify', format: 'alignjustify'}
			]},
			{title: 'CSS', items: [
				{ title: 'Unstyled list', selector: 'ul,ol', classes: 'list-nolist' },
				{ title: 'Responsive', selector: 'img', classes: 'responsive' },
				{ title: 'Alternate bg', selector: 'table', classes: 'specs-table' },
				{ title: 'Font Roca', selector: 'p,span,h1,h2,h3,h4,h5,div', classes: 'font-rocausa, font-roca-light, font-heebo, font-questrial' }
			]}
		],
		fontsize_formats: '12pt 14pt 18pt 24pt 36pt 1rem 1.4rem 1.8rem 2.4rem 3.6rem',
		block_formats: 'Paragraph=p;Header 1=h1;Header 2=h2;Header 3=h3,Header 4=h4,Header 5=h5',
		allow_html_in_named_anchor: true,
		cleanup_on_startup: false,
		trim_span_elements: false,
		verify_html: false,
		cleanup: false,
		convert_urls: false,
		menubar: 'custom',
		toolbar: 'insertfile undo redo | styleselect | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image | table tabledelete | tableprops tablerowprops tablecellprops | code fullscreen'
	});

	function selectFileTinyMCE(filePath){
		console.log(filePath);
		$('.selPhotoProd').css('background-image', 'url(' + filePath + ')');
		$('#product_photo').val(filePath);
		$('.modal-header button').trigger('click');
		modalFileManagerTinyMCE(filePath, {});
	}

	// function when select file from filemanager to set tile image
	function selectFileProduct(filePath){
		console.log(filePath);
		$('.selPhotoProd').css('background-image', 'url(' + filePath + ')');
		$('#product_photo').val(filePath);
		$('.modal-header button').trigger('click');
	}

	// function when select file from filemanager to set slider images
	function selectImageSlider(filePath){
		console.log(filePath);
		let _idx = swiperHome.slides.length;

		let _tools = '<ul class="dfs-tabs tools">';
			_tools += '<li><a href="/filemanager/getmodal" class="modal selPhotoSlider selModalFilemanager" title="Select an image" data-dfs-title="Select an image" data-dfs-filemanager-success="setBG"><span class="material-icons-outlined">image</span></a></li>';
			_tools += '<li><a href="/filemanager/getmodal" class="modal selVideoSlider selModalFilemanager" data-dfs-title="Select Video" data-dfs-filemanager-success="setVideo"><span class="material-icons-outlined">video_camera_front</span></a></li>';
			_tools += '<li><a href="#editcontent" class="editContent" title="Edit content"><span class="material-icons-outlined">edit_note</span></a></li>';
			_tools += '<li><a href="#addOpacity" class="addOpacity" title="Add opacity"><span class="material-icons-outlined">add</span></a> <span class="material-icons-outlined">contrast</span> <a href="#lessOpacity" class="lessOpacity" title="Less opacity"><span class="material-icons-outlined">remove</span></a></li>';
			_tools += '<li><a href="#bgPosition" class="setPosition" title="Set BG position"><span class="material-icons-outlined">control_camera</span></a></li>';
			_tools += '<li><a href="#removeSlide" class="removeSlide"><span class="material-icons-outlined">highlight_off</span></a></li></ul>';
		//$('#sliderPreview').append('<div style="background-image:url(' + filePath + ');"><a href="#removeSlide" class="removeSlide dfs-fr"><span class="material-icons-outlined">highlight_off</span></a><div class="swiper-slide-inner"><div id="' + _id + '" class="swiper-slide-content"><h2>Titulo</h2><p>Contenido</p></div></div></div>');
		swiperHome.appendSlide(`<div class="swiper-slide" data-swiper-slide-index="${_idx}" style="background-image:url('${filePath}');">${_tools}<div class="swiper-slide-inner"></div></div>`);
		//swiperHome.enable();
		swiperHome.init();
		swiperHome.slideTo(_idx, 0, false);
		$('.modal-header button').trigger('click');
		updateSliderContent();

		/* $('#sliderPreview').dfsDragdrop({
			onComplete: function(){
				updateSliderContent();
			}
		}); */
	}

	function selectVideoSlider(filePath){
		console.log(filePath);
		let _idx = swiperHome.slides.length;

		let _tools = '<ul class="dfs-tabs tools">';
			_tools += '<li><a href="/filemanager/getmodal" class="modal selPhotoSlider selModalFilemanager" title="Select an image" data-dfs-title="Select an image" data-dfs-filemanager-success="setBG"><span class="material-icons-outlined">image</span></a></li>';
			_tools += '<li><a href="/filemanager/getmodal" class="modal selVideoSlider selModalFilemanager" data-dfs-title="Select Video" data-dfs-filemanager-success="setVideo"><span class="material-icons-outlined">video_camera_front</span></a></li>';
			_tools += '<li><a href="#editcontent" class="editContent" title="Edit content"><span class="material-icons-outlined">edit_note</span></a></li>';
			_tools += '<li><a href="#addOpacity" class="addOpacity" title="Add opacity"><span class="material-icons-outlined">add</span></a> <span class="material-icons-outlined">contrast</span> <a href="#lessOpacity" class="lessOpacity" title="Less opacity"><span class="material-icons-outlined">remove</span></a></li>';
			_tools += '<li><a href="#bgPosition" class="setPosition" title="Set BG position"><span class="material-icons-outlined">control_camera</span></a></li>';
			_tools += '<li><a href="#removeSlide" class="removeSlide"><span class="material-icons-outlined">highlight_off</span></a></li></ul>';
		swiperHome.appendSlide(`<div class="swiper-slide" data-swiper-slide-index="${_idx}">${_tools}<div class="swiper-slide-inner"></div><div class="video-background"><video src="${filePath}" autoplay playsinline loop muted preload="metadata"></video></div></div>`);
		//swiperHome.enable();
		swiperHome.init();
		swiperHome.slideTo(_idx, 0, false);
		$('.modal-header button').trigger('click');
		updateSliderContent();

		/* $('#sliderPreview').dfsDragdrop({
			onComplete: function(){
				updateSliderContent();
			}
		}); */
	}

	function editContent(){
		let _id = 'slideContent' + Math.floor(Math.random() * 1000);
		let _slides = swiperHome.slides;
		let _content = $('.swiper-slide-active').find('.swiper-slide-content');
		console.log('_content', _content.length);
		if(_slides.length == 1){
			let _id_1 = $('.swiper-slides .swiper-slide .swiper-slide-inner > div').attr('id');
			if(!_id_1){
				$('.swiper-slides .swiper-slide').find('.swiper-slide-inner').html(`<div id="${_id}" class="swiper-slide-content"><h2>Title</h2><p>Content</p></div>`);
			}
			else{
				_id = _id_1;
			}
		}
		else if(_content.length <= 0){
			$('.swiper-slide-active').find('.swiper-slide-inner').html(`<div id="${_id}" class="swiper-slide-content"><h2>Title</h2><p>Content</p></div>`);
		}
		else{
			_id = _content.attr('id');
		}
		console.log(_id);
		tinyConfInline.selector = '#' + _id;
		tinymce.init(tinyConfInline);
	}

	function updateSliderContent(){

		let sliderArray = [];
		$('#sliderPreview .swiper-slide').each(function(){
			let _slide = {};
			let _img = $(this).css('background-image');
			_img = _img.replace('url(','').replace(')','').replace(/\"/gi, "").replace('https://rocatileusa.dfsoft.mx','');
			_slide.bg = _img;
			_slide.bgposition = $(this).css('background-position');
			if(_slide.bgposition == undefined){
				_slide.bgposition = 'center center';
			}
			_slide.opacity = $(this).find('.rocatileusa-background-overlay').length;
			console.log($(this).find('.swiper-slide-content').length);
			_slide.content = ($(this).find('.swiper-slide-content').length) ? $(this).find('.swiper-slide-content').html() : '';
			_slide.video = '';
			if($(this).find('.video-background').length){
				_slide.video = $(this).find('.video-background video').attr('src');
			}
			sliderArray.push(_slide);
		});
		console.log('sliderArray', sliderArray);
		$('input[name="product_slider"]').val(JSON.stringify(sliderArray));
	}

	// function when select file from filemanager to set tiles type images
	var currTileIndex = 0;
	function selectImageTileType(filePath){
		console.log(filePath, currTileIndex);
		let _currTile = $('.listTiles>div').eq(currTileIndex);
		_currTile.children('.tilePhoto').html('<img src="' + filePath + '" class="responsive" width="auto" height="auto" style="width: 100%; height: auto; max-height: 300px;" />');
		_currTile.children('input[name="tile_product_photo[]"]').val(filePath);
		$('.modal-header button').trigger('click');
		updateTilesCatalogContent();
	}

	function updateTilesCatalogContent(){
		let tilesArray = [];
		$('.listTiles').children().each(function(){
			let _tile = $(this);
			let _tileIdx = _tile.index();
			let _tileName = _tile.find('input[name="tile_product_name[]"]').val();
			let _tileDesc = _tile.find('textarea[name="tile_product_desc[]"]').val();
			let _tileHeight = _tile.find('input[name="tile_product_height[]"]').val();
			let _tilePhoto = _tile.find('input[name="tile_product_photo[]"]').val();
			tilesArray.push({
				'tile_product_name': _tileName,
				'tile_product_desc': _tileDesc,
				'tile_product_height': _tileHeight,
				'tile_product_photo': _tilePhoto
			});
		});
		$('input[name="tiles_catalog_content"]').val(JSON.stringify(tilesArray));
		console.log('tilesArray', tilesArray);
	}

	// function when select file from filemanager to set files list
	function selectFile(filePath){
		console.log(filePath);
		let _currFile = $('.linkList>div.selected');
		let _currContainer = _currFile.parent().attr('id');
		_currFile.children('input[name="' + _currContainer + '_link_url[]"]').val(filePath);
		_currFile.children('span').text(filePath);
		$('.modal-header button').trigger('click');
		updateFilesBoxContent();
	}

	function updateFilesBoxContent(){
		$('.linkList').each(function(){
			let filesArray = [];
			let _currContainer = $(this).attr('id');
			let _d = $(this).data();
			$(this).children().each(function(){
				let _file = $(this);
				let _fileIdx = _file.index();
				let _fileTitle = _file.find('input[name="' + _currContainer + '_link_title[]"]').val();
				let _fileUrl = _file.find('input[name="' + _currContainer + '_link_url[]"]').val();
				let _obj = {};
				if(_fileTitle != '' || _fileUrl != ''){
					_obj['file_title'] = _fileTitle;
					_obj['file_url'] = _fileUrl;

					if(_currContainer == 'listSpecs'){
						let _fileDCOF = _file.find('input[name="' + _currContainer + '_link_dcof[]"]').val();
						let _fileThickness = _file.find('input[name="' + _currContainer + '_link_thickness[]"]').val();
						let _fileRecordType = $('input[name="techspec_type"]:checked').val();

						_obj['file_dcof'] = _fileDCOF;
						_obj['file_thickness'] = _fileThickness;
						_obj['file_rtype'] = _fileRecordType;
					}

					filesArray.push(_obj);
				}
			});

			$('input[name="' + _d.dfsField + '"]').val(JSON.stringify(filesArray));
			console.log(_currContainer + ' -> filesArray', filesArray);
		});
	}

	// function when select file from filemanager to set project images
	var currProjIndex = 0;
	function selectProjectImage(filePath){
		console.log(filePath);
		let _currProj = $('.listProjects>div').eq(currProjIndex);
		_currProj.children('.projectPhoto').html('<img src="' + filePath + '" class="responsive" width="auto" height="auto" />');
		_currProj.children('input[name="project_photo[]"]').val(filePath);
		$('.modal-header button').trigger('click');
		updateProjectsBoxContent();
	}

	function updateProjectsBoxContent(){
		projectsArray = [];
		$('.listProjects').children().each(function(){
			let _proj = $(this);
			let _projDesc = _proj.find('textarea[name="project_desc[]"]').val();
			let _projPhoto = _proj.find('input[name="project_photo[]"]').val();
			projectsArray.push({
				'project_desc': _projDesc,
				'project_photo': _projPhoto
			});
		});
		$('input[name="projects_content"]').val(JSON.stringify(projectsArray));
		console.log('projectsArray', projectsArray);
	}

	// function when select file from filemanager to set roomscenes images
	var currProjIndex = 0;
	function selectRoomsceneImage(filePath){
		console.log(filePath);
		let _currProj = $('.listRoomscenes>div').eq(currProjIndex);
		_currProj.children('.roomscenePhoto').html('<img src="' + filePath + '" class="responsive" width="auto" height="auto" />');
		_currProj.children('input[name="room_photo[]"]').val(filePath);
		$('.modal-header button').trigger('click');
		updateRoomscenesBoxContent();
	}

	function updateRoomscenesBoxContent(){
		roomscenesArray = [];
		$('.listProjects').children().each(function(){
			let _room = $(this);
			let _roomDesc = _room.find('textarea[name="room_desc[]"]').val();
			let _roomPhoto = _room.find('input[name="room_photo[]"]').val();
			roomscenesArray.push({
				'room_desc': _roomDesc,
				'room_photo': _roomPhoto
			});
		});
		$('input[name="roomscenes_content"]').val(JSON.stringify(roomscenesArray));
		console.log('roomscenesArray', roomscenesArray);
	}

	// function when select file from filemanager to set video
	function selectVideo(filePath){
		$('input[name="video_content"]').val(filePath);
		$('#youtube_selector').val('');
		$('#video_selector > span').text(filePath);
		$('.modal-header button').trigger('click');
	}

	function addOpacity(){
		let _slide = $('.swiper-slide-active');
		_slide.prepend('<div class="rocatileusa-background-overlay"></div>');
		updateSliderContent();
	}

	function lessOpacity(){
		let _slide = $('.swiper-slide-active');
		if(_slide.find('.rocatileusa-background-overlay').length){
			_slide.find('.rocatileusa-background-overlay').first().remove();
		}
		updateSliderContent();
	}

	function setPosition(_align){
		let _slide = $('.swiper-slide-active');
		_slide.css('background-position', _align);
		updateSliderContent();
	}

	function setBG(_img){
		let _slide = $('.swiper-slide-active');
		_slide.css('background-image', 'url(' + _img + ')');
		updateSliderContent();
		$('.modal-header button').trigger('click');
	}

	function setVideo(_path){
		let _slide = $('.swiper-slide-active');
		if(_slide.find('.video-background').length){
			_slide.find('.video-background').remove();
		}
		//_slide.css('background-image', 'url(' + _path + ')');
		_slide.append('<div class="video-background"><video src="' + _path + '" autoplay playsinline loop muted preload="metadata"></video></div>');
		updateSliderContent();
		$('.modal-header button').trigger('click');
	}

	/* var slidesHome = $('.swiper-slides .swiper-slide');
	const swiperHome = new Swiper('.swiper-slides', {
		speed: 500,
		loop: true,
		autoplay: {
			delay: 10000,
			pauseOnMouseEnter: true,
		},
		loop: true,
		navigation: {
			nextEl: ".swiper-button-next",
			prevEl: ".swiper-button-prev",
		}
	}); */

</script>
@endsection
