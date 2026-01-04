<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Vendeur | Commandes</title>
    <link rel="stylesheet" href="/admin/assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="/admin/assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="/admin/assets/css/style.css">
</head>
<body>
    <div class="container-scroller">
        @include('seller.sidebar')
        <div class="container-fluid page-body-wrapper">
            @include('seller.navbar')
            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="row">
                        <div class="col-12 grid-margin">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Commandes de mes produits</h4>
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>ID de suivi</th>
                                                    <th>Produit</th>
                                                    <th>Acheteur</th>
                                                    <th>Téléphone</th>
                                                    <th>Quantité</th>
                                                    <th>Prix</th>
                                                    <th>Statut</th>
                                                    <th>Paiement</th>
                                                    <th>Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($orders as $order)
                                                <tr>
                                                    <td>{{$order->tracking_id}}</td>
                                                    <td>
                                                        <img src="/products_images/{{$order->image}}" alt="image" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px; margin-right: 8px;" />
                                                        {{$order->product_title}}
                                                    </td>
                                                    <td>{{$order->buyer->name}}</td>
                                                    <td>{{$order->phone}}</td>
                                                    <td>{{$order->quantity}}</td>
                                                    <td class="text-success">${{$order->price}}</td>
                                                    <td>
                                                        @if($order->delivery_status == 'pending')
                                                            <span class="badge badge-warning">En attente</span>
                                                        @elseif($order->delivery_status == 'ongoing')
                                                            <span class="badge badge-info">En cours</span>
                                                        @elseif($order->delivery_status == 'completed')
                                                            <span class="badge badge-success">Terminée</span>
                                                        @else
                                                            <span class="badge badge-danger">Annulée</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-{{$order->payment_status == 'paid' ? 'success' : 'secondary'}}">
                                                            {{ucfirst(str_replace('_', ' ', $order->payment_status))}}
                                                        </span>
                                                    </td>
                                                    <td>{{$order->created_at->format('M d, Y')}}</td>
                                                </tr>
                                                @empty
                                                <tr>
                                                    <td colspan="9" class="text-center">
                                                        <div class="py-5">
                                                            <i class="mdi mdi-basket-off" style="font-size: 48px; color: #ccc;"></i>
                                                            <h4 class="mt-3">Aucune commande pour le moment !</h4>
                                                            <p class="text-muted">Les commandes de vos produits apparaîtront ici</p>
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
