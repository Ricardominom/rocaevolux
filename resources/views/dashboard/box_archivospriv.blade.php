@if(isset($privfiles) && $privfiles)
<div class="dfs-mt-30">
    <h3>Archivos Privados / Private Files</h3>
    <ul class="list-rowcards">
        <li class="col-left"><h4 class="dfs-pl-10 dfs-pv-10 dfs-mv-0">Español</h4></li>
        <li class="col-right"><h4 class="dfs-pl-10 dfs-pv-10 dfs-mv-0">English</h4></li>
        @foreach($privfiles as $kf => $pf)
        <li class="col-left">
            <p>{{ $kf }}</p>
            <ul style="display: none;">
                @foreach($pf as $file)
                @if($file->file_es)
                <li><a href="/privatefiles/download/es/{{ $file->file_id }}" target="_blank">{{ $file->title_es }}</a></li>
                @endif
                @endforeach
            </ul>
        </li>
        <li class="col-right">
            <p>{{ $kf }}</p>
            <ul style="display: none;">
                @foreach($pf as $file)
                @if($file->file_en)
                <li><a href="/privatefiles/download/en/{{ $file->file_id }}" target="_blank">{{ $file->title_en }}</a></li>
                @endif
                @endforeach
            </ul>
        @endforeach
        </li>
    </ul>
</div>
@endif