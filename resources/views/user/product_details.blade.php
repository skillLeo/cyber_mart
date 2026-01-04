<!DOCTYPE html>
<html class="no-js" lang="fr">
<head>
    <base href="/public">
    <meta charset="utf-8">
    <title>{{$product->title}} - TetAnnonces</title>
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="{{$product->description}}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/x-icon" href="/user/assets/imgs/theme/favicon.ico">
    <link rel="stylesheet" href="/user/assets/css/main.css">
    <link rel="stylesheet" href="/user/assets/css/custom.css">
    <style>
        .product-detail-info {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }
        .detail-info-item {
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .detail-info-item:last-child {
            border-bottom: none;
        }
        .detail-label {
            font-weight: 600;
            color: #253D4E;
            margin-bottom: 5px;
        }
        .detail-value {
            color: #7E7E7E;
            font-size: 14px;
        }
        .seller-info-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
        }
        .seller-info-card h6 {
            color: #253D4E;
            font-weight: 700;
            margin-bottom: 15px;
        }
        .seller-detail {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }
        .seller-detail i {
            color: #3BB77E;
            margin-right: 10px;
            font-size: 16px;
        }
        .number {
            margin: 20px 0;
        }
        .minus, .plus {
            width: 45px;
            height: 45px;
            background: #f2f2f2;
            border-radius: 8px;
            padding: 10px;
            border: 2px solid #ddd;
            display: inline-block;
            vertical-align: middle;
            text-align: center;
            cursor: pointer;
            font-weight: 700;
            transition: all 0.3s ease;
        }
        .minus:hover, .plus:hover {
            background: #3BB77E;
            border-color: #3BB77E;
            color: #fff;
        }
        .number input {
            height: 45px;
            width: 100px;
            text-align: center;
            font-size: 18px;
            font-weight: 700;
            border: 2px solid #ddd;
            border-radius: 8px;
            display: inline-block;
            vertical-align: middle;
            margin: 0 10px;
        }
        .unclickable-input {
            pointer-events: none;
        }
        .product-image-main {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }
        .product-image-main img {
            width: 100%;
            height: auto;
        }
        .stock-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 15px;
        }
        .stock-available {
            background: #d1e7dd;
            color: #0f5132;
        }
        .stock-low {
            background: #fff3cd;
            color: #856404;
        }
        .stock-out {
            background: #f8d7da;
            color: #842029;
        }
        .description-box {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 10px;
            margin-top: 30px;
        }
        .description-box h5 {
            color: #253D4E;
            font-weight: 700;
            margin-bottom: 15px;
        }
        .description-box p {
            color: #7E7E7E;
            line-height: 1.8;
            margin: 0;
        }
        .tags-container {
            margin-top: 20px;
        }
        .tag-badge {
            display: inline-block;
            padding: 6px 12px;
            background: #e8f5e9;
            color: #2e7d32;
            border-radius: 15px;
            font-size: 12px;
            margin-right: 8px;
            margin-bottom: 8px;
        }
    </style>
</head>

<body>
    @include('sweetalert::alert')
    @include('user.header')
    @include('user.mobile_header')
    
    <main class="main">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="/" rel="nofollow">Accueil</a>
                    <span></span> <a href="{{route('user.shop')}}">Boutique</a>
                    <span></span> {{$product->category}}
                    <span></span> {{$product->title}}
                </div>
            </div>
        </div>

        <section class="mt-50 mb-50">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="row">
                            <!-- Image du produit -->
                            <div class="col-md-6 mb-30">
                                <div class="product-image-main">
                                    <img src="/products_images/{{$product->image}}" alt="{{$product->title}}">
                                </div>
                            </div>

                            <!-- Infos produit -->
                            <div class="col-md-6 mb-30">
                                <div class="detail-info">
                                    <!-- Statut du stock -->
                                    @if($product->quantity > 20)
                                        <span class="stock-badge stock-available">
                                            <i class="fi-rs-check-circle"></i> En stock
                                        </span>
                                    @elseif($product->quantity > 0)
                                        <span class="stock-badge stock-low">
                                            <i class="fi-rs-exclamation"></i> Plus que {{$product->quantity}} en stock
                                        </span>
                                    @else
                                        <span class="stock-badge stock-out">
                                            <i class="fi-rs-cross-circle"></i> Rupture de stock
                                        </span>
                                    @endif

                                    <!-- Titre -->
                                    <h2 class="title-detail mb-10">{{$product->title}}</h2>

                                    <!-- Catégorie -->
                                    <div class="product-detail-rating mb-20">
                                        <div class="pro-details-brand">
                                            <span><i class="fi-rs-apps mr-5"></i> Catégorie : <a href="#">{{$product->category}}</a></span>
                                        </div>
                                    </div>

                                    <!-- Prix -->
                                    <div class="clearfix product-price-cover mb-20">
                                        <div class="product-price primary-color">
                                            <ins><span class="text-brand" style="font-size: 32px;">€{{number_format($product->discount_price, 2)}}</span></ins>
                                            @if($product->price > $product->discount_price)
                                                <ins><span class="old-price font-md ml-15">€{{number_format($product->price, 2)}}</span></ins>
                                                @php
                                                    $discount = (($product->price - $product->discount_price) / $product->price) * 100;
                                                @endphp
                                                <span class="save-price font-md color3 ml-15">{{round($discount)}}% de réduction</span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="bt-1 border-color-1 mt-20 mb-20"></div>

                                    <!-- Avantages produit -->
                                    <div class="product_sort_info font-xs mb-30">
                                        <ul>
                                            <li class="mb-10"><i class="fi-rs-refresh mr-5"></i> Politique de retour sous 30 jours</li>
                                            <li class="mb-10"><i class="fi-rs-credit-card mr-5"></i> Paiement à la livraison disponible</li>
                                            <li><i class="fi-rs-shield-check mr-5"></i> Qualité garantie</li>
                                        </ul>
                                    </div>

                                    <div class="bt-1 border-color-1 mt-30 mb-30"></div>

                                    <!-- Formulaire Ajouter au panier -->
                                    <form action="{{url('add-to-cart',$product->id)}}" method="post">
                                        @csrf
                                        <div class="detail-extralink">
                                            <div class="number">
                                                <span class="minus">-</span>
                                                <input class="unclickable-input" name="quantity" type="number" value="1" min="1" max="{{$product->quantity}}"/>
                                                <span class="plus">+</span>
                                            </div>
                                            <div class="product-extra-link2 mt-20">
                                                @if($product->quantity < 1)
                                                    <button style="opacity: 0.5; cursor: not-allowed;" disabled type="submit" class="button button-add-to-cart w-100">
                                                        <i class="fi-rs-cross-circle mr-10"></i>Rupture de stock
                                                    </button>
                                                @else
                                                    <button type="submit" class="button button-add-to-cart w-100">
                                                        <i class="fi-rs-shopping-cart mr-10"></i>Ajouter au panier
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Description du produit -->
                        <div class="description-box">
                            <h5><i class="fi-rs-align-left mr-10"></i>Description du produit</h5>
                            <p>{{$product->description}}</p>
                        </div>

                        <!-- Tags produit -->
                        @if($product->tags)
                            <div class="tags-container">
                                <h6 class="mb-15" style="color: #253D4E; font-weight: 700;">
                                    <i class="fi-rs-label mr-5"></i>Tags :
                                </h6>
                                @foreach(explode(',', $product->tags) as $tag)
                                    <span class="tag-badge">{{trim($tag)}}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Barre latérale -->
                    <div class="col-lg-4">
                        <!-- Informations vendeur -->
                        <div class="seller-info-card">
                            <h6><i class="fi-rs-user mr-10"></i>Informations du vendeur</h6>
                            <div class="seller-detail">
                                <i class="fi-rs-marker"></i>
                                <span><strong>Vendeur :</strong> {{$product->seller->name}}</span>
                            </div>
                            <div class="seller-detail">
                                <i class="fi-rs-envelope"></i>
                                <span>{{$product->seller->email}}</span>
                            </div>
                            <div class="seller-detail">
                                <i class="fi-rs-phone-call"></i>
                                <span>{{$product->seller->phone}}</span>
                            </div>
                            <div class="seller-detail">
                                <i class="fi-rs-home"></i>
                                <span>{{$product->seller->address}}</span>
                            </div>
                        </div>

                        <!-- Détails du produit -->
                        <div class="product-detail-info mt-30">
                            <h6 class="mb-20" style="color: #253D4E; font-weight: 700;">
                                <i class="fi-rs-info mr-10"></i>Détails du produit
                            </h6>
                            <div class="detail-info-item">
                                <div class="detail-label">ID du produit</div>
                                <div class="detail-value">#{{$product->id}}</div>
                            </div>
                            <div class="detail-info-item">
                                <div class="detail-label">Catégorie</div>
                                <div class="detail-value">{{$product->category}}</div>
                            </div>
                            <div class="detail-info-item">
                                <div class="detail-label">Disponibilité</div>
                                <div class="detail-value">
                                    @if($product->quantity > 0)
                                        <span class="text-success">{{$product->quantity}} articles en stock</span>
                                    @else
                                        <span class="text-danger">Rupture de stock</span>
                                    @endif
                                </div>
                            </div>
                            <div class="detail-info-item">
                                <div class="detail-label">Statut</div>
                                <div class="detail-value">
                                    <span class="badge badge-success">{{ucfirst($product->status)}}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </main>

    @include('user.footer')

    <!-- Vendor JS -->
    <script src="/user/assets/js/vendor/modernizr-3.6.0.min.js"></script>
    <script src="/user/assets/js/vendor/jquery-3.6.0.min.js"></script>
    <script src="/user/assets/js/vendor/jquery-migrate-3.3.0.min.js"></script>
    <script src="/user/assets/js/vendor/bootstrap.bundle.min.js"></script>
    <script src="/user/assets/js/main.js?v=3.3"></script>
    
    <script>
        $(document).ready(function() {
            const maxQuantity = {{$product->quantity}};
            
            $('.minus').click(function () {
                var $input = $(this).parent().find('input');
                var count = parseInt($input.val()) - 1;
                count = count < 1 ? 1 : count;
                $input.val(count);
                $input.change();
                return false;
            });
            
            $('.plus').click(function () {
                var $input = $(this).parent().find('input');
                var currentVal = parseInt($input.val());
                if (currentVal < maxQuantity) {
                    $input.val(currentVal + 1);
                    $input.change();
                }
                return false;
            });
        });
    </script>
</body>
</html>
