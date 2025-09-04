<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <div class="demo justify-content-center align-items-center">
            <img style="width: 180px" class="img-fluid" src="{{ asset('backend/assets/img/logo_big.png') }}"
                alt="{{ config('settings.APP_NAME') }}" />
        </div>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="ti menu-toggle-icon d-none d-xl-block align-middle"></i>
            <i class="ti ti-x d-block d-xl-none ti-md align-middle"></i>
        </a>
    </div>
    <div class="menu-inner-shadow"></div>
    <ul class="menu-inner py-1">
        <li class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <a href="{{ route('admin.dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-dashboard"></i>
                <div data-i18n="Dashboard">Dashboard</div>
            </a>
        </li>
        <li class="menu-item {{ request()->routeIs('adminList') ? 'active' : '' }}">
            <a href="{{ route('adminList') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-user"></i>
                <div data-i18n="Manage Admins">Manage Admins</div>
            </a>
        </li>
        <li class="menu-item {{ request()->routeIs('photosList') ? 'active' : '' }}">
            <a href="{{ route('photosList') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-photo"></i>
                <div data-i18n="Manage Photos">Manage Photos</div>
            </a>
        </li>
        <li class="menu-item {{ request()->routeIs('liveCmesList') ? 'active' : '' }}">
            <a href="{{ route('liveCmesList') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-list"></i>
                <div data-i18n="Manage Live CMEs">Manage Live CMEs</div>
            </a>
        </li>
        <li class="menu-item {{ request()->routeIs('reportCmesList') ? 'active' : '' }}">
            <a href="{{ route('reportCmesList') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-list"></i>
                <div data-i18n="Manage Report CMEs">Manage Report CMEs</div>
            </a>
        </li>
        <li class="menu-item {{ request()->routeIs('contactList') ? 'active' : '' }}">
            <a href="{{ route('contactList') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-phone"></i>
                <div data-i18n="Contact Us">Contact Us</div>
            </a>
        </li>
        <li class="menu-item {{ request()->routeIs('inquiryList') ? 'active' : '' }}">
            <a href="{{ route('inquiryList') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-phone"></i>
                <div data-i18n="Inquiry">Inquiry</div>
            </a>
        </li>
        <li class="menu-item {{ request()->routeIs('logout') ? 'active' : '' }}">
            <a href="{{ route('logout') }}"
                onclick="event.preventDefault();
                document.getElementById('logout-form').submit();"
                class="menu-link">
                <i class="menu-icon tf-icons ti ti-logout"></i>
                <div data-i18n="Logout">Logout</div>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </li>
    </ul>
    @include('admin.layouts.footer');
</aside>
