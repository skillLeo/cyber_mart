{{-- resources/views/user/header.blade.php --}}
<header class="header-area header-style-1 header-height-2">
    {{-- TOP BAR --}}
    <div class="header-top header-top-ptb-1 d-none d-lg-block">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-3 col-lg-4">
                    <div class="header-info">
                        <ul>
                            <li>
                                <a class="language-dropdown-active" href="#">
                                    <i class="fi-rs-world"></i> Français <i class="fi-rs-angle-small-down"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-4">
                    <div class="text-center">
                        <div id="news-flash" class="d-inline-block">
                            <ul>
                                <li>Obtenez des appareils incroyables jusqu’à -50% <a href="#">Voir les détails</a></li>
                                <li>Super offres avantageuses – Économisez davantage avec des coupons</li>
                                <li>Bijoux tendance en argent, jusqu’à -35% aujourd’hui <a href="#">Acheter maintenant</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-4">
                    <div class="header-info header-info-right">
                        <ul>
                            @auth
                                <li><a href="{{ route('user.logout') }}">Déconnexion</a></li>
                            @else
                                <li>
                                    <i class="fi-rs-key"></i>
                                    <a href="{{ route('login') }}">Connexion</a> / <a href="{{ route('register') }}">Inscription</a>
                                </li>
                            @endauth
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- MIDDLE --}}
    <div class="header-middle header-middle-ptb-1 d-none d-lg-block">
        <div class="container">
            <div class="header-wrap">
                <div class="logo logo-width-1">
                    <a href="/"><img src="/user/assets/imgs/logo/app_logo.png" alt="logo"></a>
                </div>

                <div class="header-right">
                    {{-- SEARCH --}}
                    <div class="search-style-1">
                        <form action="{{ url('/search-a-product') }}" method="GET">
                            <input type="text" name="search" placeholder="Rechercher des produits...">
                        </form>
                    </div>

                    {{-- CART --}}
                    @php
                        $cartData = $cartData ?? collect();
                        $cartCount = $cartData->count();
                        $totalPrice = (float) $cartData->sum('price');
                    @endphp

                    <div class="header-action-right">
                        <div class="header-action-2">
                            <div class="header-action-icon-2">
                                @auth
                                    <a class="mini-cart-icon" href="{{ route('user.cart') }}">
                                        <img alt="Panier" src="/user/assets/imgs/theme/icons/icon-cart.svg">
                                        <span class="pro-count blue">{{ $cartCount }}</span>
                                    </a>

                                    <div class="cart-dropdown-wrap cart-dropdown-hm2">
                                        @if($cartData->isEmpty())
                                            <div class="p-3">
                                                <p class="mb-0">Le panier est vide</p>
                                            </div>
                                        @else
                                            <ul>
                                                @foreach ($cartData as $cart)
                                                    <li>
                                                        <div class="shopping-cart-img">
                                                            <a href="{{ url('product_details', $cart->product_id) }}">
                                                                <img alt="Image du produit" src="products_images/{{ $cart->image }}">
                                                            </a>
                                                        </div>

                                                        <div class="shopping-cart-title">
                                                            <h4>
                                                                <a href="{{ url('product_details', $cart->product_id) }}">
                                                                    {{ $cart->product_title }}
                                                                </a>
                                                            </h4>
                                                            <h4>
                                                                <span>{{ $cart->quantity }} × </span>
                                                                ${{ number_format(($cart->price / max(1, $cart->quantity)), 2) }}
                                                            </h4>
                                                        </div>

                                                        <div class="shopping-cart-delete">
                                                            <a href="{{ url('remove-product-from-cart', $cart->id) }}">
                                                                <i class="fi-rs-cross-small"></i>
                                                            </a>
                                                        </div>
                                                    </li>
                                                @endforeach
                                            </ul>

                                            <div class="shopping-cart-footer">
                                                <div class="shopping-cart-total">
                                                    <h4>Total <span>${{ number_format($totalPrice, 2) }}</span></h4>
                                                </div>
                                                <div class="shopping-cart-button">
                                                    <a href="{{ route('user.cart') }}" class="outline">Voir le panier</a>
                                                    <a href="{{ route('user.checkout') }}">Commander</a>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @else
                                    <a class="mini-cart-icon" href="{{ route('login') }}">
                                        <img alt="Panier" src="/user/assets/imgs/theme/icons/icon-cart.svg">
                                        <span class="pro-count blue">0</span>
                                    </a>

                                    <div class="cart-dropdown-wrap cart-dropdown-hm2">
                                        <div class="shopping-cart-footer p-3">
                                            <center>
                                                <img style="width: 50%" src="/user/assets/imgs/empty-cart-img.png" alt="">
                                                <h4 class="mt-2">Veuillez vous connecter d’abord !</h4>
                                                <div class="shopping-cart-button mt-2">
                                                    <a href="{{ route('login') }}" class="outline">Connexion</a>
                                                </div>
                                            </center>
                                        </div>
                                    </div>
                                @endauth
                            </div>
                        </div>
                    </div>
                    {{-- /CART --}}
                </div>
            </div>
        </div>
    </div>

    {{-- BOTTOM NAV --}}
    <div class="header-bottom header-bottom-bg-color sticky-bar">
        <div class="container">
            <div class="header-wrap header-space-between position-relative">
                <div class="logo logo-width-1 d-block d-lg-none">
                    <a href="/"><img src="/user/assets/imgs/logo/app_logo.png" alt="logo"></a>
                </div>

                <div class="header-nav d-none d-lg-flex">
                    <div class="main-menu main-menu-padding-1 main-menu-lh-2 d-none d-lg-block">
                        <nav>
                            <ul>
                                <li><a class="active" href="{{ url('/') }}">Accueil</a></li>
                                <li><a href="{{ route('user.shop') }}">Boutique</a></li>

                                @auth
                                    @if((int)Auth::user()->usertype === 0)
                                        <li><a href="{{ route('user.orders') }}">Mes commandes</a></li>
                                    @endif

                                    <li>
                                        <a href="{{ route('user.account') }}">
                                            Mon compte <i class="fi-rs-angle-down"></i>
                                        </a>
                                        <ul class="sub-menu">
                                            <li><a href="{{ route('user.account') }}">Tableau de bord</a></li>
                                            <li><a href="{{ route('user.orders') }}">Commandes</a></li>
                                            <li><a href="{{ route('user.logout') }}">Déconnexion</a></li>
                                        </ul>
                                    </li>
                                @endauth
                            </ul>
                        </nav>
                    </div>
                </div>

                <div class="hotline d-none d-lg-block">
                    <p><i class="fi-rs-smartphone"></i><span>Numéro gratuit</span> +33 1 84 25 36 78</p>
                </div>
            </div>
        </div>
    </div>
</header>
