<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin | Commandes</title>
    <link rel="stylesheet" href="/admin/assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="/admin/assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="/admin/assets/css/style.css">
</head>
<body>
    <div class="container-scroller">
        @include('admin.sidebar')
        <div class="container-fluid page-body-wrapper">
            @include('admin.navbar')
            <div class="main-panel">
                <div class="content-wrapper">
                    <form action="{{route('admin.search_order')}}" class="nav-link mt-2 mt-md-0 d-none d-lg-flex search" method="GET">
                        @csrf
                        <input type="text" name="search" class="form-control" placeholder="Rechercher par ID de suivi" style="color: #fff">
                    </form>
                    
                    <div class="row">
                        <div class="col-12 grid-margin">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Toutes les commandes</h4>
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>ID de suivi</th>
                                                    <th>Acheteur</th>
                                                    <th>Vendeur</th>
                                                    <th>Produit</th>
                                                    <th>Prix</th>
                                                    <th>Statut</th>
                                                    <th>Paiement</th>
                                                    <th>Date</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($orders as $order)
                                                <tr>
                                                    <td>{{$order->tracking_id}}</td>
                                                    <td>{{$order->buyer->name}}</td>
                                                    <td>{{$order->seller->name}}</td>
                                                    <td>{{$order->product_title}} ({{$order->quantity}})</td>
                                                    <td>€{{$order->price}}</td>
                                                    <td>
                                                        <form action="{{route('admin.update_order', $order->id)}}" method="POST" style="display: inline-block;">
                                                            @csrf
                                                            <select name="status" class="form-control form-control-sm" onchange="this.form.submit()">
                                                                <option value="pending" {{$order->delivery_status == 'pending' ? 'selected' : ''}}>En attente</option>
                                                                <option value="ongoing" {{$order->delivery_status == 'ongoing' ? 'selected' : ''}}>En cours</option>
                                                                <option value="completed" {{$order->delivery_status == 'completed' ? 'selected' : ''}}>Terminé</option>
                                                                <option value="cancelled" {{$order->delivery_status == 'cancelled' ? 'selected' : ''}}>Annulé</option>
                                                            </select>
                                                        </form>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-{{$order->payment_status == 'paid' ? 'success' : 'warning'}}">
                                                            {{ucfirst(str_replace('_', ' ', $order->payment_status))}}
                                                        </span>
                                                    </td>
                                                    <td>{{$order->created_at->format('M d, Y')}}</td>
                                                    <td>
                                                        <a href="{{route('admin.print_bill', $order->id)}}" class="btn btn-sm btn-info">Imprimer</a>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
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
</body>
</html>
