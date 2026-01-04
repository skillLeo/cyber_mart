<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <div class="sidebar-brand-wrapper d-none d-lg-flex align-items-center justify-content-center fixed-top">
        <a class="sidebar-brand brand-logo" href="{{route('seller.dashboard')}}">
            <h2 class="text-white">Panneau Vendeur</h2>
        </a>
        <a class="sidebar-brand brand-logo-mini" href="{{route('seller.dashboard')}}">
            <h2 class="text-white">PV</h2>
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
                        <span>Vendeur</span>
                    </div>
                </div>
            </div>
        </li>
        <li class="nav-item nav-category">
            <span class="nav-link">Navigation</span>
        </li>
        <li class="nav-item menu-items">
            <a class="nav-link" href="{{route('seller.dashboard')}}">
                <span class="menu-icon"><i class="mdi mdi-speedometer"></i></span>
                <span class="menu-title">Tableau de bord</span>
            </a>
        </li>
        <li class="nav-item menu-items">
            <a class="nav-link" data-toggle="collapse" href="#products" aria-expanded="false">
                <span class="menu-icon"><i class="mdi mdi-cart"></i></span>
                <span class="menu-title">Produits</span>
                <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="products">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item"><a class="nav-link" href="{{route('seller.add_product_view')}}">Ajouter un produit</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{route('seller.products')}}">Voir les produits</a></li>
                </ul>
            </div>
        </li>
        <li class="nav-item menu-items">
            <a class="nav-link" href="{{route('seller.orders')}}">
                <span class="menu-icon"><i class="mdi mdi-basket"></i></span>
                <span class="menu-title">Commandes</span>
            </a>
        </li>
        <li class="nav-item menu-items">
            <a class="nav-link" href="{{route('user.logout')}}">
                <span class="menu-icon"><i class="mdi mdi-logout"></i></span>
                <span class="menu-title">Déconnexion</span>
            </a>
        </li>
    </ul>
</nav>
