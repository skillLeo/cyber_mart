<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Super Admin | Tableau de bord</title>
    <link rel="stylesheet" href="/admin/assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="/admin/assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="/admin/assets/css/style.css">
    <link rel="shortcut icon" href="/admin/assets/images/favicon.png" />
</head>
<body>
    <div class="container-scroller">
        @include('admin.sidebar')
        <div class="container-fluid page-body-wrapper">
            @include('admin.navbar')
            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="row">
                        <div class="col-12">
                            <h3 class="font-weight-bold">Tableau de bord Super Admin</h3>
                            <h6 class="font-weight-normal mb-4">Aperçu de la marketplace</h6>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-3 stretch-card grid-margin">
                            <div class="card bg-gradient-danger card-img-holder text-white">
                                <div class="card-body">
                                    <img src="/admin/assets/images/dashboard/circle.svg" class="card-img-absolute" alt="circle-image" />
                                    <h4 class="font-weight-normal mb-3">Total des vendeurs <i class="mdi mdi-account-multiple mdi-24px float-right"></i></h4>
                                    <h2 class="mb-5">{{$total_sellers}}</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 stretch-card grid-margin">
                            <div class="card bg-gradient-info card-img-holder text-white">
                                <div class="card-body">
                                    <img src="/admin/assets/images/dashboard/circle.svg" class="card-img-absolute" alt="circle-image" />
                                    <h4 class="font-weight-normal mb-3">Total des acheteurs <i class="mdi mdi-account-group mdi-24px float-right"></i></h4>
                                    <h2 class="mb-5">{{$total_buyers}}</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 stretch-card grid-margin">
                            <div class="card bg-gradient-success card-img-holder text-white">
                                <div class="card-body">
                                    <img src="/admin/assets/images/dashboard/circle.svg" class="card-img-absolute" alt="circle-image" />
                                    <h4 class="font-weight-normal mb-3">Total des produits <i class="mdi mdi-cart mdi-24px float-right"></i></h4>
                                    <h2 class="mb-5">{{$total_products}}</h2>
                                    <h6 class="card-text">En attente : {{$pending_products}}</h6>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 stretch-card grid-margin">
                            <div class="card bg-gradient-warning card-img-holder text-white">
                                <div class="card-body">
                                    <img src="/admin/assets/images/dashboard/circle.svg" class="card-img-absolute" alt="circle-image" />
                                    <h4 class="font-weight-normal mb-3">Total des commandes <i class="mdi mdi-basket mdi-24px float-right"></i></h4>
                                    <h2 class="mb-5">{{$total_orders}}</h2>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 stretch-card grid-margin">
                            <div class="card">
                                <div class="card-body">
                                    <p class="card-title">Statistiques des commandes</p>
                                    <div class="mt-3">
                                        <div class="d-flex justify-content-between mb-2">
                                            <div class="d-flex align-items-center">
                                                <p class="mb-0">Commandes en attente</p>
                                            </div>
                                            <p class="mb-0">{{$pending_orders}}</p>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <div class="d-flex align-items-center">
                                                <p class="mb-0">Commandes terminées</p>
                                            </div>
                                            <p class="mb-0 text-success">{{$completed_orders}}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 stretch-card grid-margin">
                            <div class="card">
                                <div class="card-body">
                                    <p class="card-title text-md-center text-xl-left">Revenus</p>
                                    <div class="d-flex flex-wrap justify-content-between justify-content-md-center justify-content-xl-between align-items-center">
                                        <h3 class="mb-0 mb-md-2 mb-xl-0 order-md-1 order-xl-0">€{{number_format($revenue, 2)}}</h3>
                                        <i class="mdi mdi-cash-multiple icon-md text-muted mb-0 mb-md-3 mb-xl-0"></i>
                                    </div>
                                    <p class="mb-0 mt-2 text-success">Revenus totaux générés</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 stretch-card grid-margin">
                            <div class="card">
                                <div class="card-body">
                                    <p class="card-title">Actions rapides</p>
                                    <div class="mt-3">
                                        <a href="{{route('admin.products')}}" class="btn btn-sm btn-primary btn-block">Gérer les produits</a>
                                        <a href="{{route('admin.user_orders')}}" class="btn btn-sm btn-warning btn-block">Voir les commandes</a>
                                        <a href="{{route('admin.sellers')}}" class="btn btn-sm btn-info btn-block">Gérer les vendeurs</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @include('admin.footer')
            </div>
        </div>
    </div>
    
    <script src="/admin/assets/vendors/js/vendor.bundle.base.js"></script>
    <script src="/admin/assets/js/off-canvas.js"></script>
    <script src="/admin/assets/js/hoverable-collapse.js"></script>
    <script src="/admin/assets/js/misc.js"></script>
</body>
</html>
