<div class="dfs-flex dfs-h-left" id="box-config-vendedor" style="@if(!isset($user->seller) || $user->seller === 0) display: none; @endif">
    <div class="dfs-card c1 dfs-pb-0">
        <div class="stepper-h">
            @if(!isset($dashboard))
            <a href="/user/profile" class="">
                <p class="highlight">Perfil comprador</p>
                <span class="description">Ir a tu perfil de comprador</span>
            </a>
            @endif

            <a href="/user/seller/deposits" class="@if(isset($seccion) && $seccion == 'deposits') active @endif @if(isset($user->deposits) && !empty($user->deposits)) filled @endif">
                <span class="material-icons-outlined complete">task_alt</span>
                <span class="material-icons-outlined">pending</span>
                <p>Cobros y Pagos</p>
                <span class="description"><i><b>Si vas a vender</b></i><br>Es importante registrar la cuenta en la que quieres recibir tus pagos.</span>
            </a>
            <a href="/user/seller/deliveryzone" class="@if(isset($seccion) && $seccion == 'deliveryzone') active @endif @if(isset($user->deliveryzone) && !empty($user->deliveryzone)) filled @endif">
                <span class="material-icons-outlined complete">task_alt</span>
                <span class="material-icons-outlined">pending</span>
                <p>Entregas</p>
                <span class="description">Define que opciones tienes para tus entregas.</span>
            </a>
            <a href="/products" class="@if(isset($seccion) && $seccion == 'products') active @endif @if(isset($products) && !empty($products)) filled @endif">
                <span class="material-icons-outlined complete">task_alt</span>
                <span class="material-icons-outlined">pending</span>
                <p>Productos / Servicios</p>
                <span class="description">Registra al menos un producto o servicio.</span>
            </a>
            <a href="/user/seller/marketing" class="@if(isset($seccion) && $seccion == 'marketing') active @endif @if(isset($user->marketing) && !empty($user->marketing)) filled @endif">
                <span class="material-icons-outlined complete">task_alt</span>
                <span class="material-icons-outlined">pending</span>
                <p>Marketing</p>
                <span class="description">Promocionate para vender más.</span>
            </a>
            <!--
            @if(isset($user) && $user->_id == '62b75e0ba41eff7aec00c656')
            <a href="/user/seller/codi" class="@if(isset($seccion) && $seccion == 'codi') active @endif @if(isset($user->codi) && !empty($user->codi)) filled @endif">
                <span class="material-icons-outlined complete">task_alt</span>
                <span class="material-icons-outlined">pending</span>
                <p>CODI</p>
                <span class="description">Usa la forma mas facil de cobrar en tus ventas y recibe confirmación en tiempo real cuando te paguen.</span>
            </a>
            @endif
            -->
            @if(!isset($dashboard))
            <a href="/user/profile/toggleseller" class="activateseller">
                <span class="material-icons-outlined">remove_circle_outline</span>
                <p class="highlight">¿Ya no quiero vender?</p>
                <span class="description"><i><b>Desactiva tu perfil de venta.</b></i></span>
            </a>
            @endif
        </div>
    </div>
</div>