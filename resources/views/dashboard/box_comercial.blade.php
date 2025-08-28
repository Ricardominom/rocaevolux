<div id="box-config-usuario" >
    <div class="dfs-card c1 dfs-pb-0" style="display: inline-block; width: auto;">
        <div class="stepper-h">
            <a href="/commercialcontacts" class="@if(isset($seccion) && $seccion == 'profile') active @endif @if(isset($user->phone) && !empty($user->phone)) filled @else middle @endif">
                <span class="material-icons-outlined complete">task_alt</span>
                <span class="material-icons-outlined">pending</span>
                <p>Solicitudes de información</p>
                <span class="description">Administra las solicitudes de información</span>
            </a>
        </div>
    </div>
</div>
@if(isset($comercial) && $comercial)
<h4>Solicitudes mas recientes (10)</h4>
<ul class="list-rowcards">
    @foreach($comercial as $com)
    <li class="dfs-pv-10"><a href="/commercialcontacts/show/{{ $com->contact_id }}">{{ $com->contact_firstname }} {{ $com->contact_lastname }} ({{ $com->contact_commercialname }}) Tel: {{ $com->contact_phone }} {{ $com->contact_email }} - Entre {{ $com->contact_min_meters }} y {{ $com->contact_max_meters }}Mts2 en {{ $com->contact_location_selected }}</a></li>
    @endforeach
</ul>
@else
<div class="dfs-flex dfs-h-left">
    <div class="dfs-card c1 dfs-pv-30">
        <h3>Aún no tenemos solicitudes de información registradas.</h3>
    </div>
</div>
@endif