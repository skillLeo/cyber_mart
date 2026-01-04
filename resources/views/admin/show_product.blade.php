<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin | Produits</title>
    <link rel="stylesheet" href="/admin/assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="/admin/assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="/admin/assets/css/style.css">
    <link rel="shortcut icon" href="/admin/assets/images/favicon.png" />
</head>
<body>
    @include('sweetalert::alert')
    <div class="container-scroller">
        @include('admin.sidebar')
        <div class="container-fluid page-body-wrapper">
            @include('admin.navbar')
            <div class="main-panel">
                <div class="content-wrapper">
                    <form action="{{route('admin.search_product')}}" class="nav-link mt-2 mt-md-0 d-none d-lg-flex search" method="GET">
                        @csrf
                        <input type="text" name="search" class="form-control" placeholder="Rechercher des produits" style="color: #fff">
                    </form>
                    
                    <div class="col-lg-12 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Tous les produits</h4>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Image</th>
                                                <th>Titre</th>
                                                <th>Vendeur</th>
                                                <th>Catégorie</th>
                                                <th>Prix</th>
                                                <th>Quantité</th>
                                                <th>Statut</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($products as $product)
                                            <tr>
                                                <td><img src="/products_images/{{$product->image}}" alt="image" /></td>
                                                <td>{{$product->title}}</td>
                                                <td>{{$product->seller->name}}</td>
                                                <td>{{$product->category}}</td>
                                                <td class="text-success">€{{$product->discount_price}}</td>
                                                <td>{{$product->quantity}}</td>
                                                <td>
                                                    @if($product->status == 'approved')
                                                        <label class="badge badge-success">Approuvé</label>
                                                    @elseif($product->status == 'pending')
                                                        <label class="badge badge-warning">En attente</label>
                                                    @else
                                                        <label class="badge badge-danger">Rejeté</label>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($product->status == 'pending')
                                                        <a href="{{route('admin.approve_product', $product->id)}}" class="btn btn-sm btn-success">Approuver</a>
                                                        <a href="{{route('admin.reject_product', $product->id)}}" class="btn btn-sm btn-warning">Rejeter</a>
                                                    @endif
                                                    <a href="{{route('admin.delete_product', $product->id)}}" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ce produit ?')">Supprimer</a>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="8" class="text-center">
                                                    <h4>Aucun produit trouvé !</h4>
                                                </td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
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
