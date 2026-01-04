<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Vendeur | Tableau de bord</title>
    <link rel="stylesheet" href="/admin/assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="/admin/assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="/admin/assets/css/style.css">
    <link rel="shortcut icon" href="/admin/assets/images/favicon.png" />
</head>
<body>
    <div class="container-scroller">
        @include('seller.sidebar')
        <div class="container-fluid page-body-wrapper">
            @include('seller.navbar')
            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="row">
                        <div class="col-12">
                            <h3 class="font-weight-bold">Tableau de bord du vendeur</h3>
                            <h6 class="font-weight-normal mb-4">Bon retour, {{Auth::user()->name}} !</h6>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 stretch-card grid-margin">
                            <div class="card bg-gradient-info card-img-holder text-white">
                                <div class="card-body">
                                    <img src="/admin/assets/images/dashboard/circle.svg" class="card-img-absolute" alt="circle-image" />
                                    <h4 class="font-weight-normal mb-3">Total des produits <i class="mdi mdi-cart mdi-24px float-right"></i></h4>
                                    <h2 class="mb-5">{{$total_products}}</h2>
                                    <h6 class="card-text">Approuvés : {{$approved_products}}</h6>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 stretch-card grid-margin">
                            <div class="card bg-gradient-warning card-img-holder text-white">
                                <div class="card-body">
                                    <img src="/admin/assets/images/dashboard/circle.svg" class="card-img-absolute" alt="circle-image" />
                                    <h4 class="font-weight-normal mb-3">Produits en attente <i class="mdi mdi-clock mdi-24px float-right"></i></h4>
                                    <h2 class="mb-5">{{$pending_products}}</h2>
                                    <h6 class="card-text">En attente d’approbation</h6>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 stretch-card grid-margin">
                            <div class="card bg-gradient-success card-img-holder text-white">
                                <div class="card-body">
                                    <img src="/admin/assets/images/dashboard/circle.svg" class="card-img-absolute" alt="circle-image" />
                                    <h4 class="font-weight-normal mb-3">Revenus <i class="mdi mdi-cash mdi-24px float-right"></i></h4>
                                    <h2 class="mb-5">€{{number_format($revenue, 2)}}</h2>
                                    <h6 class="card-text">Gains totaux</h6>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <p class="card-title">Statistiques des commandes</p>
                                    <div class="mt-3">
                                        <div class="d-flex justify-content-between mb-3">
                                            <div class="d-flex align-items-center">
                                                <div class="mr-2">
                                                    <i class="mdi mdi-basket text-warning icon-md"></i>
                                                </div>
                                                <p class="mb-0">Total des commandes</p>
                                            </div>
                                            <h4 class="mb-0">{{$total_orders}}</h4>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <div class="mr-2">
                                                    <i class="mdi mdi-clock text-info icon-md"></i>
                                                </div>
                                                <p class="mb-0">Commandes en attente</p>
                                            </div>
                                            <h4 class="mb-0 text-warning">{{$pending_orders}}</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 grid-margin stretch-card">
                            <div class="card">
                                <div class="card-body">
                                    <p class="card-title">Actions rapides</p>
                                    <div class="mt-3">
                                        <a href="{{route('seller.add_product_view')}}" class="btn btn-primary btn-block">
                                            <i class="mdi mdi-plus-circle mr-2"></i>Ajouter un nouveau produit
                                        </a>
                                        <a href="{{route('seller.products')}}" class="btn btn-info btn-block">
                                            <i class="mdi mdi-cart mr-2"></i>Voir mes produits
                                        </a>
                                        <a href="{{route('seller.orders')}}" class="btn btn-warning btn-block">
                                            <i class="mdi mdi-basket mr-2"></i>Voir les commandes
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @include('seller.footer')
            </div>
        </div>
    </div>
    
    <script src="/admin/assets/vendors/js/vendor.bundle.base.js"></script>
    <script src="/admin/assets/js/off-canvas.js"></script>
    <script src="/admin/assets/js/hoverable-collapse.js"></script>
    <script src="/admin/assets/js/misc.js"></script>
</body>
</html>
