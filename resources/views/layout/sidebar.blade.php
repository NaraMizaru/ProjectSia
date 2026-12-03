@php
    $isLightSidebar = $appSetting->isLightSidebar();
    $sidebarTextClass = $isLightSidebar ? 'text-dark' : 'text-white';
    $sidebarMutedClass = $isLightSidebar ? 'text-black-50' : 'text-white-50';
@endphp

<nav id="sidebar" class="col-md-3 col-lg-2 d-md-block sidebar collapse {{ $sidebarTextClass }} min-vh-100 p-3"
    style="background-color: {{ $appSetting->sidebar_color }};">
    <div class="position-sticky pt-3">
        <h4 class="text-center mb-4"><i class="bi bi-wallet2"></i> {{ $appSetting->app_name }}</h4>
        <ul class="nav flex-column nav-pills">
            <li class="nav-item mb-2">
                <a href="{{ route('dashboard.index') }}"
                    class="nav-link {{ request()->routeIs('dashboard.index') ? 'active text-white' : $sidebarMutedClass }}"
                    @if (request()->routeIs('dashboard.index')) aria-current="page" @endif>
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="{{ route('kasmasuk.index') }}"
                    class="nav-link {{ request()->routeIs('kasmasuk.*') ? 'active text-white' : $sidebarMutedClass }}">
                    <i class="bi bi-arrow-down-circle me-2 text-success"></i> Kas Masuk
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('kaskeluar.index') }}"
                    class="nav-link {{ request()->routeIs('kaskeluar.*') ? 'active text-white' : $sidebarMutedClass }}">
                    <i class="bi bi-arrow-up-circle me-2 text-danger"></i> Kas Keluar
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('bukubesar.index') }}"
                    class="nav-link {{ request()->routeIs('bukubesar.*') ? 'active text-white' : $sidebarMutedClass }}">
                    <i class="bi bi-journals me-2"></i> Buku Besar
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('settings.index') }}"
                    class="nav-link {{ request()->routeIs('settings.*') ? 'active text-white' : $sidebarMutedClass }}">
                    <i class="bi bi-gear me-2"></i> Pengaturan
                </a>
            </li>
            <hr>
            <li class="nav-item mb-2">
                <a href="/logout" class="nav-link {{ $sidebarMutedClass }}">
                    <i class="bi bi-box-arrow-left me-2 text-danger"></i> Logout
                </a>
            </li>
        </ul>
    </div>
</nav>
