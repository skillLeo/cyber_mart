<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture de commande - {{$order->tracking_id}}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 40px;
            color: #333;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #3BB77E;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #3BB77E;
            margin: 0;
            font-size: 32px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .invoice-info {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }
        .invoice-info .section {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }
        .invoice-info h3 {
            color: #3BB77E;
            border-bottom: 2px solid #3BB77E;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }
        .invoice-info p {
            margin: 5px 0;
            line-height: 1.6;
        }
        .product-section {
            margin: 30px 0;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
        }
        .product-section h3 {
            color: #3BB77E;
            margin-top: 0;
        }
        .product-image {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
            margin: 15px auto;
            display: block;
        }
        .product-details {
            text-align: center;
        }
        .product-details p {
            margin: 8px 0;
            font-size: 14px;
        }
        .total-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
            font-size: 16px;
        }
        .total-row.grand-total {
            font-size: 20px;
            font-weight: bold;
            color: #3BB77E;
            border-top: 2px solid #3BB77E;
            padding-top: 10px;
            margin-top: 10px;
        }
        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #666;
            font-size: 12px;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin: 5px 0;
        }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-ongoing { background: #d1ecf1; color: #0c5460; }
        .status-completed { background: #d4edda; color: #155724; }
        .label {
            font-weight: bold;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>MARKETPLACE</h1>
        <p>Facture de commande</p>
        <p><strong>ID de suivi :</strong> {{$order->tracking_id}}</p>
    </div>

    <div class="invoice-info">
        <div class="section">
            <h3>Informations de l'acheteur</h3>
            <p><span class="label">Nom :</span> {{$order->name}}</p>
            <p><span class="label">Email :</span> {{$order->email}}</p>
            <p><span class="label">Téléphone :</span> {{$order->phone}}</p>
            <p><span class="label">Adresse :</span> {{$order->address}}</p>
        </div>
        <div class="section">
            <h3>Informations du vendeur</h3>
            <p><span class="label">Nom du vendeur :</span> {{$order->seller->name}}</p>
            <p><span class="label">Email du vendeur :</span> {{$order->seller->email}}</p>
            <p><span class="label">Téléphone du vendeur :</span> {{$order->seller->phone}}</p>
            <p><span class="label">Date de commande :</span> {{$order->created_at->format('F d, Y')}}</p>
        </div>
    </div>

    <div class="product-section">
        <h3>Détails du produit</h3>
        <img class="product-image" src="{{public_path('products_images/'.$order->image)}}" alt="product">
        <div class="product-details">
            <p><span class="label">Produit :</span> {{$order->product_title}}</p>
            <p><span class="label">Quantité :</span> {{$order->quantity}}</p>
            <p><span class="label">Prix unitaire :</span> €{{number_format($order->price / $order->quantity, 2)}}</p>
            <p><span class="label">Statut de livraison :</span> 
                <span class="status-badge status-{{$order->delivery_status}}">
                    {{ucfirst($order->delivery_status)}}
                </span>
            </p>
            <p><span class="label">Mode de paiement :</span> 
                {{ucfirst(str_replace('_', ' ', $order->payment_status))}}
            </p>
        </div>
    </div>

    <div class="total-section">
        <div class="total-row">
            <span>Sous-total :</span>
            <span>€{{number_format($order->price, 2)}}</span>
        </div>
        <div class="total-row">
            <span>Taxe (0%) :</span>
            <span>$0.00</span>
        </div>
        <div class="total-row grand-total">
            <span>Montant total :</span>
            <span>€{{number_format($order->price, 2)}}</span>
        </div>
    </div>

    <div class="footer">
        <p>Merci pour votre confiance !</p>
        <p>Ceci est une facture générée par ordinateur. Aucune signature n'est requise.</p>
        <p>&copy; {{date('Y')}} Marketplace. Tous droits réservés.</p>
    </div>
</body>
</html>
