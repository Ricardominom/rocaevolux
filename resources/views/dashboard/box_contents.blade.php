<div class="dfs-flex dfs-h-left" id="box-config-usuario">
    <div class="dfs-card c1 dfs-pb-0">
        <div class="stepper-h">
            <a href="/core/pages" class="@if(isset($seccion) && $seccion == 'profile') active @endif @if(isset($user->phone) && !empty($user->phone)) filled @else middle @endif">
                <span class="material-icons-outlined complete">task_alt</span>
                <span class="material-icons-outlined">pending</span>
                <p>Páginas FibraDanhos</p>
                <span class="description">Administra las páginas del sitio</span>
            </a>
            <a href="/portafolio" class="@if(isset($seccion) && $seccion == 'social') active @endif @if(isset($user->social) && !empty($user->social)) filled @endif">
                <span class="material-icons-outlined complete">task_alt</span>
                <span class="material-icons-outlined">pending</span>
                <p>Portafolio</p>
                <span class="description">Adminstración de portafolio inmobiliario</span>
            </a>
            <a href="/reportes" class="@if(isset($seccion) && $seccion == 'address') active @endif @if(isset($user->address) && !empty($user->address)) filled @endif">
                <span class="material-icons-outlined complete">task_alt</span>
                <span class="material-icons-outlined">pending</span>
                <p>Reportes</p>
                <span class="description">Administración de los reportes e informes anuales.</span>
            </a>
        </div>
    </div>
</div>

@if(isset($paginas) && $paginas)
<h4>Páginas mas recientes (10)</h4>
<ul class="list-rowcards">
    <li><a href="/core/pages/update/id">Titulo de la página</a></li>
    <li><a href="/core/pages/update/id">Titulo de la página</a></li>
    <li><a href="/core/pages/update/id">Titulo de la página</a></li>
    <li><a href="/core/pages/update/id">Titulo de la página</a></li>
    <li><a href="/core/pages/update/id">Titulo de la página</a></li>
</ul>
@else
<div class="dfs-flex dfs-h-left">
    <div class="dfs-card c1 dfs-pv-30">
        <h3>Aún no tenemos páginas registradas.</h3>
    </div>
</div>
@endif