<div class="dfs-flex dfs-h-left" id="box-config-usuario">
    <div class="dfs-card c1 dfs-pb-0">
        <div class="stepper-h">
            <a href="/jobpositions/update" class="@if(isset($seccion) && $seccion == 'profile') active @endif @if(isset($user->phone) && !empty($user->phone)) filled @else middle @endif">
                <span class="material-icons-outlined complete">task_alt</span>
                <span class="material-icons-outlined">pending</span>
                <p>Nueva Vacante</p>
                <span class="description">Registrar una nueva vacante</span>
            </a>
            <a href="/jobpositions" class="@if(isset($seccion) && $seccion == 'social') active @endif @if(isset($user->social) && !empty($user->social)) filled @endif">
                <span class="material-icons-outlined complete">task_alt</span>
                <span class="material-icons-outlined">pending</span>
                <p>Todas las Vacantes</p>
                <span class="description">Administrar el listado de vacantes</span>
            </a>
            <a href="/jobapplications" class="@if(isset($seccion) && $seccion == 'address') active @endif @if(isset($user->address) && !empty($user->address)) filled @endif">
                <span class="material-icons-outlined complete">task_alt</span>
                <span class="material-icons-outlined">pending</span>
                <p>Postulaciones</p>
                <span class="description">Ver el listado completo de postulaciones</span>
            </a>
        </div>
    </div>
</div>
@if(isset($postulaciones) && $postulaciones)
<h4>Postulaciones mas recientes (10)</h4>
<ul class="list-rowcards">
    @foreach($postulaciones as $post)
    <li><a href="/jobapplications/show/{{ $post->job_application_id }}">{{ $post->job_applicant_firstname }} {{ $post->job_applicant_lastname }} - {{ $post->job_title }}</a></li>
    @endforeach
</ul>
@else
<div class="dfs-flex dfs-h-left">
    <div class="dfs-card c1 dfs-pv-30">
        <h3>Aún no tenemos postulaciones a las vacantes.</h3>
    </div>
</div>
@endif