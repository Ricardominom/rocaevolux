<div class="dfs-flex dfs-h-left" id="box-config-usuario">
    <div class="dfs-card c1 dfs-pb-0">
        <div class="stepper-h">
            <a href="/user/profile" class="@if(isset($seccion) && $seccion == 'profile') active @endif @if(isset($user->phone) && !empty($user->phone)) filled @else middle @endif">
                <span class="material-icons-outlined complete">task_alt</span>
                <span class="material-icons-outlined">pending</span>
                <p>Generales</p>
                <span class="description">Registra tu nombre, correo electrónico e información básica</span>
            </a>
            <a href="/user/profile/social" class="@if(isset($seccion) && $seccion == 'social') active @endif @if(isset($user->social) && !empty($user->social)) filled @endif">
                <span class="material-icons-outlined complete">task_alt</span>
                <span class="material-icons-outlined">pending</span>
                <p>Redes Sociales</p>
                <span class="description">Da de alta tus redes sociales para saber donde seguirte</span>
            </a>
            <a href="/user/profile/address" class="@if(isset($seccion) && $seccion == 'address') active @endif @if(isset($user->address) && !empty($user->address)) filled @endif">
                <span class="material-icons-outlined complete">task_alt</span>
                <span class="material-icons-outlined">pending</span>
                <p>Direcciones de entrega</p>
                <span class="description">Define una o varias direcciones para recibir tus productos o servicios</span>
            </a>
            <!--
            @if(isset($user) && $user->_id == '62b75e0ba41eff7aec00c656')
            <a href="/user/profile/payments" class="@if(isset($seccion) && $seccion == 'payments') active @endif @if(isset($user->payments) && !empty($user->payments)) filled @endif">
                <span class="material-icons-outlined complete">task_alt</span>
                <span class="material-icons-outlined">pending</span>
                <p>Información para pagos</p>
                <span class="description">Da de alta tu tarjeta para que puedas pagar de forma automática tus compras.<br><i><b>Nosotros no guardamos tus datos, el medio de pago genera un identificador relacionado a tu tarjeta para no correr riesgos.</b></i></span>
            </a>
            @endif
            -->
            @if(!isset($dashboard))
            @if(isset($user->seller) && $user->seller == 1)
            <a href="/user/seller/deposits" class="@if(isset($seccion) && $seccion == 'deposits') active @endif @if(isset($products) && $products)filled @endif">
                <span class="material-icons-outlined complete">task_alt</span>
                <span class="material-icons-outlined">pending</span>
                <p class="highlight">Perfil de Vendedor</p>
                <span class="description">Ir a tu información de venta.</span>
            </a>
            @else
            <a href="/user/seller/deposits" class="activateseller">
                <span class="material-icons-outlined">pending</span>
                <p class="highlight">Perfil de Vendedor</p>
                <span class="description"><i><b>¿Quieres vender?.</b></i><br>Activa tu perfil de venta.</span>
            </a>
            @endif
            @endif
        </div>
    </div>
</div>