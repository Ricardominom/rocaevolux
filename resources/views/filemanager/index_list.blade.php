{!! Form::open(array('url'=>'filemanager/delete/', 'class'=>'form-horizontal' ,'id' =>'DfsoftTable' )) !!}
<div class="row row-header">
    <div>
        <a href="#selectall" class="btn btn-sm btn-circle checkall" title="Select all"><i class="material-icons-outlined">done_all</i></a>
    </div>
    <div class="text-left"> Filename <a href="#"><i class="fa fa-angle-double-up"></i></a></div>
    <div class="text-right"> Last update <a href="#"><i class="fa fa-angle-double-down"></i></a></div>
    <div class="text-right"></div>
</div>
@foreach ($rowData as $row)
@php
$conf = ($row->info) ? json_decode($row->info, true) : [];
$path = (isset($conf['basepath'])) ? $conf['basepath'] : '';
$path = (isset($conf['basename'])) ? $conf['dirname'] . DIRECTORY_SEPARATOR . $conf['basename'] : $path;
$path = str_replace($base_path, '', $path);
@endphp
<div class="row">
    <div>
        <input type="checkbox" class="ids checkbox" name="ids[]" value="{{ $row->id_archivo }}" style="display: none;" />
        <a href="#select_{{ $row->id_archivo }}" class="tips btn btn-sm btn-light btn-circle checkthis" title="Seleccionar"><i class="material-icons-outlined">done</i></a>
    </div>
    <div class="text-left">
        @if($row->tipo == 'folder')
        <a href="/filemanager?fk={{ $row->id_archivo }}&page=1" class="tips folder-link" title="{{ $path }}"><i class="icon-filter icono-{{ $row->tipo }}">
        @else
        <a href="#" class="tips file-detail-link" title="{{ $path }}" data-file-key="{{ $row->id_archivo }}"><i class="icon-filter icono-{{ $row->tipo }}">
        @endif
        </i> <span class="text-truncate">{{ $row->nombre_archivo }}</span></a></div>
    <div class="text-right tips" title="{{ Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $row->updated_at)->isoFormat('D MMM YYYY, HH:mm:ss') }}">{{ Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $row->updated_at)->isoFormat('D MMM YYYY') }}</div>
    <div class="text-right"><a href="#"><i class="icon-options-vertical"></i></a></div>
</div>
@endforeach
{!! Form::close() !!}
<script>
    curr_det = 0;
    $(document).ready(function(){
        $("#dir-breadcrumbs").html("<a href='/filemanager?fk=0&page=1' class='folder-link dfs_cursor' title='Inicio'><i class='material-icons-outlined'>home</i></a> {!! $dir_breadcrums ?? '' !!}");
        $(".folder-link").ajaxLink({
            config:{
                dfslinkTarget: '#list-rows',
                dfslinkMaintainurl: true,
                dfslinkAddHistory: false
            },
            onComplete: function(){
                let _params = getUrlParams(window.location.href);
                let _url = '/filemanager/pagination?';
                $("#ajax-pagination").load(_url + $.param(_params));
                showUpload();
            }
        });

    });
</script>