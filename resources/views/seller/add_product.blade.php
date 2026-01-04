<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Vendeur | Ajouter un produit</title>
    <link rel="stylesheet" href="/admin/assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="/admin/assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="/admin/assets/css/style.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
</head>
<body>
    @include('sweetalert::alert')
    <div class="container-scroller">
        @include('seller.sidebar')
        <div class="container-fluid page-body-wrapper">
            @include('seller.navbar')
            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="row">
                        <div class="col-12 grid-margin">
                            <div class="card">
                                <form action="{{route('seller.add_product')}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="card-body">
                                        <h4 class="card-title">Ajouter un nouveau produit</h4>
                                        <p class="card-description">Remplissez les détails du produit</p>
                                        
                                        @if ($errors->any())
                                            <div class="alert alert-danger">
                                                <ul class="mb-0">
                                                    @foreach ($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Titre du produit *</label>
                                                    <input name="title" type="text" class="form-control" placeholder="Saisir le titre du produit" required value="{{old('title')}}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Catégorie *</label>
                                                    <select name="category" class="form-control" required>
                                                        <option value="">Sélectionner une catégorie</option>
                                                        @foreach ($categories as $category)
                                                        <option value="{{$category->category_name}}" {{old('category') == $category->category_name ? 'selected' : ''}}>
                                                            {{$category->category_name}}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Description *</label>
                                                    <textarea name="description" class="form-control" rows="4" placeholder="Saisir la description du produit" required>{{old('description')}}</textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Prix *</label>
                                                    <input name="price" type="number" step="0.01" class="form-control" placeholder="0.00" required value="{{old('price')}}">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Prix remisé</label>
                                                    <input name="discount_price" type="number" step="0.01" class="form-control" placeholder="0.00" value="{{old('discount_price')}}">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Quantité *</label>
                                                    <input name="quantity" type="number" class="form-control" placeholder="0" required value="{{old('quantity')}}">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Tags (séparés par des virgules)</label>
                                                    <input name="tags" type="text" class="form-control" placeholder="ex. : électronique, smartphone, neuf" value="{{old('tags')}}">
                                                    <small class="form-text text-muted">Ajoutez des tags pour aider les acheteurs à trouver votre produit</small>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Image du produit *</label>
                                                    <input id="image" type="file" name="image" class="file-upload-default" required accept="image/*">
                                                    <div class="input-group">
                                                        <input type="text" class="form-control file-upload-info" disabled placeholder="Téléverser une image">
                                                        <span class="input-group-append">
                                                            <button class="file-upload-browse btn btn-primary" type="button">Téléverser</button>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Aperçu de l’image</label>
                                                    <div>
                                                        <img id="showImage" style="width: 200px; height: 200px; object-fit: cover; border-radius: 8px;" src="/admin/assets/images/no_image.jpg" alt="preview">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-12">
                                                <button type="submit" class="btn btn-primary mr-2">
                                                    <i class="mdi mdi-check mr-2"></i>Ajouter le produit
                                                </button>
                                                <a href="{{route('seller.products')}}" class="btn btn-light">Annuler</a>
                                            </div>
                                        </div>
                                    </div>
                                </form>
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
    <script src="/admin/assets/js/file-upload.js"></script>
    
    <script type="text/javascript">
        $(document).ready(function() {
            $('#image').change(function(e) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#showImage').attr('src', e.target.result);
                };
                reader.readAsDataURL(e.target.files['0']);
            });
        });
    </script>
</body>
</html>
