
<!DOCTYPE html>
<html class="no-js" lang="fr">
<head>
    <meta charset="utf-8">
    <title>TetAnnonces | Inscription</title>
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('user/assets/imgs/theme/favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('user/assets/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('user/assets/css/custom.css') }}">
    <style>
        .role-selection {
            margin-bottom: 25px;
        }
        .role-option {
            display: flex;
            align-items: center;
            padding: 15px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            margin-bottom: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #fff;
        }
        .role-option:hover {
            border-color: #3BB77E;
            background-color: #f8fff9;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 183, 126, 0.1);
        }
        .role-option input[type="radio"] {
            margin-right: 15px;
            width: 22px;
            height: 22px;
            cursor: pointer;
            accent-color: #3BB77E;
        }
        .role-option.selected {
            border-color: #3BB77E;
            background-color: #f0fff4;
            box-shadow: 0 4px 12px rgba(59, 183, 126, 0.15);
        }
        .role-info {
            flex: 1;
        }
        .role-title {
            font-weight: 700;
            color: #253D4E;
            margin-bottom: 5px;
            font-size: 15px;
        }
        .role-description {
            font-size: 13px;
            color: #7E7E7E;
            line-height: 1.4;
        }
        .role-icon {
            font-size: 24px;
            margin-left: 10px;
            color: #3BB77E;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .role-option.selected .role-icon {
            opacity: 1;
        }
        .form-label {
            font-weight: 600;
            color: #253D4E;
            margin-bottom: 10px;
            display: block;
        }
    </style>
</head>

<body>
    @include('user.header')
    @include('user.mobile_header')    
    <main class="main">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="/" rel="nofollow">Accueil</a>                    
                    <span></span> Inscription
                </div>
            </div>
        </div>
        <section class="pt-100 pb-100">
            <div class="container">
                <div class="row">
                    <div class="col-lg-10 m-auto">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="login_wrap widget-taber-content p-30 background-white border-radius-10">
                                    <div class="padding_eight_all bg-white">
                                        <div class="heading_s1 mb-20">
                                            <h3 class="mb-10">Créer un compte</h3>
                                            <p class="text-muted">Rejoignez notre marketplace en tant qu’acheteur ou vendeur</p>
                                        </div> 
                                        
                                        @if ($errors->any())
                                            <div class="alert alert-danger">
                                                <ul class="mb-0">
                                                    @foreach ($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        <form method="post" action="{{ route('register') }}" id="registerForm">
                                            @csrf
                                            
                                            <!-- Role Selection -->
                                            <div class="role-selection">
                                                <label class="form-label">Je veux :</label>
                                                
                                                <label class="role-option buyer-option">
                                                    <input type="radio" name="usertype" value="0" {{ old('usertype', '0') == '0' ? 'checked' : '' }} required>
                                                    <div class="role-info">
                                                        <div class="role-title">Acheter des produits</div>
                                                        <div class="role-description">Parcourir et acheter des produits auprès des vendeurs</div>
                                                    </div>
                                                    <i class="fi-rs-check role-icon"></i>
                                                </label>
                                                
                                                <label class="role-option seller-option">
                                                    <input type="radio" name="usertype" value="1" {{ old('usertype') == '1' ? 'checked' : '' }} required>
                                                    <div class="role-info">
                                                        <div class="role-title">Vendre des produits</div>
                                                        <div class="role-description">Lister vos produits et commencer à vendre</div>
                                                    </div>
                                                    <i class="fi-rs-check role-icon"></i>
                                                </label>
                                            </div>

                                            <div class="form-group">
                                                <input type="text" required name="name" placeholder="Nom complet" value="{{ old('name') }}" class="form-control">
                                            </div>
                                            
                                            <div class="form-group">
                                                <input type="email" required name="email" placeholder="Adresse e-mail" value="{{ old('email') }}" class="form-control">
                                            </div>
                                            
                                            <div class="form-group">
                                                <input type="text" required name="phone" placeholder="Numéro de téléphone" value="{{ old('phone') }}" class="form-control">
                                            </div>
                                            
                                            <div class="form-group">
                                                <textarea name="address" placeholder="Adresse complète" rows="3" required class="form-control">{{ old('address') }}</textarea>
                                            </div>
                                            
                                            <div class="form-group">
                                                <input required type="password" name="password" placeholder="Mot de passe (min. 8 caractères)" class="form-control">
                                            </div>
                                            
                                            <div class="form-group">
                                                <input required type="password" name="password_confirmation" placeholder="Confirmer le mot de passe" class="form-control">
                                            </div>
                                            
                                            <div class="form-group mb-30">
                                                <button type="submit" class="btn btn-fill-out btn-block hover-up">
                                                    <i class="fi-rs-user mr-10"></i>Créer un compte
                                                </button>
                                            </div>
                                        </form>                                        
                                        
                                        <div class="text-muted text-center">
                                            Vous avez déjà un compte ? <a href="{{route('login')}}" class="text-brand">Se connecter maintenant</a>
                                        </div>
                                    </div>
                                </div>
                            </div>                            
                            <div class="col-lg-6">
                               <img src="{{ asset('user/assets/imgs/login.png') }}" alt="Register" class="img-fluid">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('user.footer')    
    
    <script src="{{ asset('user/assets/js/vendor/modernizr-3.6.0.min.js') }}"></script>
    <script src="{{ asset('user/assets/js/vendor/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('user/assets/js/vendor/jquery-migrate-3.3.0.min.js') }}"></script>
    <script src="{{ asset('user/assets/js/vendor/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('user/assets/js/main.js?v=3.3') }}"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Handle role selection styling
            const roleOptions = document.querySelectorAll('.role-option');
            
            roleOptions.forEach(option => {
                option.addEventListener('click', function() {
                    // Remove selected class from all options
                    roleOptions.forEach(opt => {
                        opt.classList.remove('selected');
                    });
                    
                    // Add selected class to clicked option
                    this.classList.add('selected');
                    
                    // Check the radio button
                    const radio = this.querySelector('input[type="radio"]');
                    if (radio) {
                        radio.checked = true;
                    }
                });
            });

            // Set initial selected state based on checked radio
            const checkedRadio = document.querySelector('input[name="usertype"]:checked');
            if (checkedRadio) {
                checkedRadio.closest('.role-option').classList.add('selected');
            }

            // Debug: Log form submission
            document.getElementById('registerForm').addEventListener('submit', function(e) {
                const selectedUsertype = document.querySelector('input[name="usertype"]:checked');
                console.log('Selected usertype:', selectedUsertype ? selectedUsertype.value : 'none');
            });
        });
    </script>
</body>
</html>


