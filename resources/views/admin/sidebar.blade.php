<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <div class="sidebar-brand-wrapper d-none d-lg-flex align-items-center justify-content-center fixed-top">
        <a class="sidebar-brand brand-logo" href="{{route('superadmin.dashboard')}}">
            <h2 class="text-white">MarketPlace</h2>
        </a>
        <a class="sidebar-brand brand-logo-mini" href="{{route('superadmin.dashboard')}}">
            <h2 class="text-white">MP</h2>
        </a>
    </div>
    <ul class="nav">
        <li class="nav-item profile">
            <div class="profile-desc">
                <div class="profile-pic">
                    <div class="count-indicator">
                        <img class="img-xs rounded-circle" src="/admin/assets/images/faces/face15.jpg" alt="">
                        <span class="count bg-success"></span>
                    </div>
                    <div class="profile-name">
                        <h5 class="mb-0 font-weight-normal">{{ Auth::user()->name }}</h5>
                        <span>Super administrateur</span>
                    </div>
                </div>
            </div>
        </li>
        <li class="nav-item nav-category">
            <span class="nav-link">Navigation</span>
        </li>
        <li class="nav-item menu-items">
            <a class="nav-link" href="{{route('superadmin.dashboard')}}">
                <span class="menu-icon"><i class="mdi mdi-speedometer"></i></span>
                <span class="menu-title">Tableau de bord</span>
            </a>
        </li>
        <li class="nav-item menu-items">
            <a class="nav-link" href="{{ route('admin.category') }}">
                <span class="menu-icon"><i class="mdi mdi-playlist-play"></i></span>
                <span class="menu-title">Catégories</span>
            </a>
        </li>
        <li class="nav-item menu-items">
            <a class="nav-link" href="{{route('admin.products')}}">
                <span class="menu-icon"><i class="mdi mdi-cart"></i></span>
                <span class="menu-title">Produits</span>
            </a>
        </li>
        <li class="nav-item menu-items">
            <a class="nav-link" href="{{route('admin.orders')}}">
                <span class="menu-icon"><i class="mdi mdi-basket"></i></span>
                <span class="menu-title">Commandes</span>
            </a>
        </li>
        <li class="nav-item menu-items">
            <a class="nav-link" data-toggle="collapse" href="#users" aria-expanded="false">
                <span class="menu-icon"><i class="mdi mdi-account-multiple"></i></span>
                <span class="menu-title">Utilisateurs</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="users">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item"><a class="nav-link" href="{{route('admin.sellers')}}">Vendeurs</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{route('admin.buyers')}}">Acheteurs</a></li>
                </ul>
            </div>
        </li>
        <li class="nav-item menu-items">
            <a class="nav-link" href="{{route('user.logout')}}">
                <span class="menu-icon"><i class="mdi mdi-logout"></i></span>
                <span class="menu-title">Déconnexion</span>
            </a>
        </li>
    </ul>
</nav>
