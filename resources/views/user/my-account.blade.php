<!DOCTYPE html>
<html class="no-js" lang="fr">

<head>
    <meta charset="utf-8">
    <title>TetAnnonces | Mon compte</title>
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/x-icon" href="/user/assets/imgs/theme/favicon.ico">
    <link rel="stylesheet" href="/user/assets/css/main.css">
    <link rel="stylesheet" href="/user/assets/css/custom.css">
</head>

<body>
    @include('user.header')
    @include('user.mobile_header')    

    <main class="main">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{ url('/home') }}" rel="nofollow">Accueil</a>
                    <span></span> Mon compte
                </div>
            </div>
        </div>

        <section class="pt-150 pb-150">
            <div class="container">
                <div class="row">
                    <div class="col-lg-10 m-auto">
                        <div class="row">

                            <!-- SIDEBAR -->
                            <div class="col-md-4">
                                <div class="dashboard-menu">
                                    <ul class="nav flex-column" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active" id="dashboard-tab" data-bs-toggle="tab" href="#dashboard">
                                                <i class="fi-rs-settings-sliders mr-10"></i>Tableau de bord
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="address-tab" data-bs-toggle="tab" href="#address">
                                                <i class="fi-rs-marker mr-10"></i>Mes adresses
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="account-detail-tab" data-bs-toggle="tab" href="#account-detail">
                                                <i class="fi-rs-user mr-10"></i>Détails du compte
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="{{ route('user.logout') }}">
                                                <i class="fi-rs-sign-out mr-10"></i>Déconnexion
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <!-- CONTENT -->
                            <div class="col-md-8">
                                <div class="tab-content dashboard-content">

                                    <!-- DASHBOARD -->
                                    <div class="tab-pane fade active show" id="dashboard">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5 class="mb-0">Bonjour {{ $user->name }} !</h5>
                                            </div>
                                            <div class="card-body">
                                                <p>
                                                    Depuis votre tableau de bord, vous pouvez consulter vos
                                                    <a href="#">commandes récentes</a>, gérer vos
                                                    <a href="#">adresses de livraison et de facturation</a>
                                                    et <a href="#">modifier votre mot de passe et vos informations personnelles</a>.
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- ADDRESSES -->
                                    <div class="tab-pane fade" id="address">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="card mb-3 mb-lg-0">
                                                    <div class="card-header">
                                                        <h5 class="mb-0">Adresse de facturation</h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <address>{{ $user->address }}</address>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="card">
                                                    <div class="card-header">
                                                        <h5 class="mb-0">Adresse de livraison</h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <address>{{ $user->address }}</address>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- ACCOUNT DETAILS -->
                                    <div class="tab-pane fade" id="account-detail">
                                        <div class="card">
                                            <div class="card-header">
                                                <h5>Détails du compte</h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="form-group col-md-12">
                                                        <label>Nom <span class="required">*</span></label>
                                                        <input class="form-control square" value="{{ $user->name }}" type="text">
                                                    </div>

                                                    <div class="form-group col-md-12">
                                                        <label>Adresse e-mail <span class="required">*</span></label>
                                                        <input class="form-control square" value="{{ $user->email }}" type="email">
                                                    </div>

                                                    <div class="form-group col-md-12">
                                                        <label>Adresse <span class="required">*</span></label>
                                                        <input class="form-control square" value="{{ $user->address }}" type="text">
                                                    </div>

                                                    <div class="col-md-12">
                                                        <a class="btn btn-fill-out submit" href="{{ url('/user/profile') }}">
                                                            Mettre à jour
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <!-- /CONTENT -->

                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('user.footer')    

  

    <!-- Vendor JS-->
    <script src="/user/assets/js/vendor/modernizr-3.6.0.min.js"></script>
    <script src="/user/assets/js/vendor/jquery-3.6.0.min.js"></script>
    <script src="/user/assets/js/vendor/jquery-migrate-3.3.0.min.js"></script>
    <script src="/user/assets/js/vendor/bootstrap.bundle.min.js"></script>
    <script src="/user/assets/js/plugins/slick.js"></script>
    <script src="/user/assets/js/plugins/jquery.syotimer.min.js"></script>
    <script src="/user/assets/js/plugins/wow.js"></script>
    <script src="/user/assets/js/plugins/jquery-ui.js"></script>
    <script src="/user/assets/js/plugins/perfect-scrollbar.js"></script>
    <script src="/user/assets/js/plugins/magnific-popup.js"></script>
    <script src="/user/assets/js/plugins/select2.min.js"></script>
    <script src="/user/assets/js/plugins/waypoints.js"></script>
    <script src="/user/assets/js/plugins/counterup.js"></script>
    <script src="/user/assets/js/plugins/jquery.countdown.min.js"></script>
    <script src="/user/assets/js/plugins/images-loaded.js"></script>
    <script src="/user/assets/js/plugins/isotope.js"></script>
    <script src="/user/assets/js/plugins/scrollup.js"></script>
    <script src="/user/assets/js/plugins/jquery.vticker-min.js"></script>
    <script src="/user/assets/js/plugins/jquery.theia.sticky.js"></script>
    <script src="/user/assets/js/plugins/jquery.elevatezoom.js"></script>
    <!-- Template  JS -->
    <script src="/user/assets/js/main.js?v=3.3"></script>
    <script src="/user/assets/js/shop.js?v=3.3"></script></body>

</html>