<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class SellerController extends Controller
{
    // Dashboard
    public function dashboard()
    {
        $seller_id = Auth::id();
        
        $total_products = Product::where('seller_id', $seller_id)->count();
        $approved_products = Product::where('seller_id', $seller_id)
                                   ->where('status', 'approved')
                                   ->count();
        $pending_products = Product::where('seller_id', $seller_id)
                                  ->where('status', 'pending')
                                  ->count();
        $total_orders = Order::where('seller_id', $seller_id)->count();
        $pending_orders = Order::where('seller_id', $seller_id)
                              ->where('delivery_status', 'pending')
                              ->count();
        $revenue = Order::where('seller_id', $seller_id)
                       ->where('payment_status', 'paid')
                       ->sum('price');

        return view('seller.dashboard', compact(
            'total_products',
            'approved_products',
            'pending_products',
            'total_orders',
            'pending_orders',
            'revenue'
        ));
    }

    // Products
    public function addProductView()
    {
        $categories = Category::all();
        return view('seller.add_product', compact('categories'));
    }

    public function addProduct(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tags' => 'nullable|string'
        ]);

        $product = new Product();
        $product->seller_id = Auth::id();
        $product->title = $request->title;
        $product->description = $request->description;
        $product->category = $request->category;
        $product->price = $request->price;
        $product->discount_price = $request->discount_price ?? $request->price;
        $product->quantity = $request->quantity;
        $product->tags = $request->tags;
        $product->status = 'pending';

        // Handle image upload
        $image = $request->image;
        $imageName = time() . '.' . $image->getClientOriginalExtension();
        $request->image->move('products_images', $imageName);
        $product->image = $imageName;

        $product->save();

        Alert::success('Produit ajouté', 'Produit soumis à l’approbation de l’administrateur');
        return redirect()->route('seller.products');
    }

    public function showProducts()
    {
        $seller_id = Auth::id();
        $products = Product::where('seller_id', $seller_id)
                          ->orderBy('id', 'desc')
                          ->get();
        return view('seller.show_products', compact('products'));
    }

    public function editProduct($id)
    {
        $product = Product::where('id', $id)
                         ->where('seller_id', Auth::id())
                         ->firstOrFail();
        $categories = Category::all();
        return view('seller.edit_product', compact('product', 'categories'));
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Product::where('id', $id)
                         ->where('seller_id', Auth::id())
                         ->firstOrFail();

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tags' => 'nullable|string'
        ]);

        $product->title = $request->title;
        $product->description = $request->description;
        $product->category = $request->category;
        $product->price = $request->price;
        $product->discount_price = $request->discount_price ?? $request->price;
        $product->quantity = $request->quantity;
        $product->tags = $request->tags;
        $product->status = 'pending'; // Reset to pending after update

        if ($request->hasFile('image')) {
            // Delete old image
            @unlink(public_path('products_images/' . $product->image));
            
            // Upload new image
            $image = $request->image;
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $request->image->move('products_images', $imageName);
            $product->image = $imageName;
        }

        $product->save();

        Alert::success('Produit mis à jour', 'Produit mis à jour et soumis pour approbation');
        return redirect()->route('seller.products');
    }

    public function deleteProduct($id)
    {
        $product = Product::where('id', $id)
                         ->where('seller_id', Auth::id())
                         ->firstOrFail();

        // Delete image
        @unlink(public_path('products_images/' . $product->image));
        
        $product->delete();

        return redirect()->back()->with('message', 'Produit supprimé avec succès');
    }

    // Orders
    public function viewOrders()
    {
        $seller_id = Auth::id();
        $orders = Order::with(['buyer', 'product'])
                      ->where('seller_id', $seller_id)
                      ->orderBy('created_at', 'desc')
                      ->get();
        return view('seller.orders', compact('orders'));
    }
}
