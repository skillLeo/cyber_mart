<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Vendeur | Mes Produits</title>
    <link rel="stylesheet" href="/admin/assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="/admin/assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="/admin/assets/css/style.css">
</head>
<body>
    @include('sweetalert::alert')
    <div class="container-scroller">
        @include('seller.sidebar')
        <div class="container-fluid page-body-wrapper">
            @include('seller.navbar')
            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="col-lg-12 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h4 class="card-title mb-0">Mes Produits</h4>
                                    <a href="{{route('seller.add_product_view')}}" class="btn btn-primary btn-sm">
                                        <i class="mdi mdi-plus"></i> Ajouter un nouveau produit
                                    </a>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Image</th>
                                                <th>Titre</th>
                                                <th>Catégorie</th>
                                                <th>Prix</th>
                                                <th>Stock</th>
                                                <th>Statut</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($products as $product)
                                            <tr>
                                                <td>
                                                    <img src="/products_images/{{$product->image}}" alt="image" style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;" />
                                                </td>
                                                <td>{{$product->title}}</td>
                                                <td>{{$product->category}}</td>
                                                <td class="text-success">${{$product->discount_price}}</td>
                                                <td>
                                                    <span class="badge badge-{{$product->quantity > 0 ? 'success' : 'danger'}}">
                                                        {{$product->quantity}}
                                                    </span>
                                                </td>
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
                                                    <a href="{{route('seller.edit_product', $product->id)}}" class="btn btn-sm btn-info">
                                                        <i class="mdi mdi-pencil"></i>
                                                    </a>
                                                    <a href="{{route('seller.delete_product', $product->id)}}" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ce produit ?')">
                                                        <i class="mdi mdi-delete"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="7" class="text-center">
                                                    <div class="py-5">
                                                        <i class="mdi mdi-cart-off" style="font-size: 48px; color: #ccc;"></i>
                                                        <h4 class="mt-3">Aucun produit pour le moment !</h4>
                                                        <a href="{{route('seller.add_product_view')}}" class="btn btn-primary mt-2">Ajouter votre premier produit</a>
                                                    </div>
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
