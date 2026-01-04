<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use PDF;
use RealRashid\SweetAlert\Facades\Alert;

class AdminController extends Controller
{
    // Dashboard
    public function dashboard()
    {
        $total_sellers = User::where('usertype', 1)->count();
        $total_buyers = User::where('usertype', 0)->count();
        $total_products = Product::count();
        $pending_products = Product::where('status', 'pending')->count();
        $total_orders = Order::count();
        $pending_orders = Order::where('delivery_status', 'pending')->count();
        $completed_orders = Order::where('delivery_status', 'completed')->count();
        $revenue = Order::where('payment_status', 'paid')->sum('price');

        return view('admin.home', compact(
            'total_sellers',
            'total_buyers',
            'total_products',
            'pending_products',
            'total_orders',
            'pending_orders',
            'completed_orders',
            'revenue'
        ));
    }

    // Categories
    public function ViewCategory()
    {
        $categories = Category::all();
        return view('admin.category', compact('categories'));
    }

    public function AddCategory(Request $request)
    {
        $request->validate([
            'category' => 'required|string|max:255'
        ]);

        $data = new Category();
        $data->category_name = $request->category;
        $data->save();
        
        return redirect()->back()->with('message', 'Catégorie ajoutée avec succès');
    }

    public function DeleteCategory($id)
    {
        $category = Category::find($id);
        $category->delete();
        return redirect()->back()->with('message', 'Catégorie supprimée avec succès');
    }

    // Products Management
    public function ShowAllProducts()
    {
        $products = Product::with('seller')->orderBy('id', 'desc')->get();
        return view('admin.show_product', compact('products'));
    }

    public function ApproveProduct($id)
    {
        $product = Product::find($id);
        $product->status = 'approved';
        $product->save();
        
        Alert::success('Produit approuvé', 'Le produit a été approuvé avec succès');
        return redirect()->back();
    }

    public function RejectProduct($id)
    {
        $product = Product::find($id);
        $product->status = 'rejected';
        $product->save();
        
        Alert::warning('Produit rejeté', 'Le produit a été rejeté');
        return redirect()->back();
    }

    public function DeleteProduct($id)
    {
        $product = Product::find($id);
        
        // Delete product image
        if (file_exists(public_path('products_images/' . $product->image))) {
            @unlink(public_path('products_images/' . $product->image));
        }
        
        $product->delete();
        return redirect()->back()->with('message', 'Produit supprimé avec succès');
    }

    // Orders Management
    public function ViewOrders()
    {
        $orders = Order::with(['buyer', 'seller', 'product'])
                       ->orderBy('created_at', 'desc')
                       ->get();
        return view('admin.orders', compact('orders'));
    }

    public function UpdateOrderStatus(Request $request, $id)
    {
        if (!Auth::check() || Auth::user()->usertype != 2) {
            return redirect('login');
        }
    
        $order = Order::find($id);
        
        if (!$order) {
            return redirect()->back()->with('error', 'Commande introuvable');
        }
        
        if ($request->status == 'cancelled') {
            // Return product quantity
            $product = Product::find($order->product_id);
            if ($product) {
                $product->quantity += $order->quantity;
                $product->save();
            }
        }
        
        $order->delivery_status = $request->status;
        $order->save();
        
        return redirect()->back()->with('message', 'Le statut de la commande a été mis à jour avec succès');
    }

    public function PrintBill($id)
    {
        $order = Order::with(['buyer', 'seller'])->find($id);
        
        if (!$order) {
            return redirect()->back()->with('error', 'Commande introuvable');
        }
        
        $pdf = PDF::loadView('admin.user_bill', compact('order'));
        return $pdf->download('order_bill_' . $order->tracking_id . '.pdf');
    }

    // Users Management
    public function ViewSellers()
    {
        $sellers = User::where('usertype', 1)->get();
        return view('admin.sellers', compact('sellers'));
    }

    public function ViewBuyers()
    {
        $buyers = User::where('usertype', 0)->get();
        return view('admin.buyers', compact('buyers'));
    }

    public function DeleteUser($id)
    {
        $user = User::find($id);
        
        // Delete related data
        Cart::where('user_id', $id)->delete();
        Order::where('user_id', $id)->delete();
        
        if ($user->usertype == 1) {
            // Delete seller's products
            $products = Product::where('seller_id', $id)->get();
            foreach ($products as $product) {
                if (file_exists(public_path('products_images/' . $product->image))) {
                    @unlink(public_path('products_images/' . $product->image));
                }
            }
            Product::where('seller_id', $id)->delete();
        }
        
        $user->delete();
        return redirect()->back()->with('message', 'Utilisateur supprimé avec succès');
    }

    // Search Functions
    public function SearchProduct(Request $request)
    {
        $searchText = $request->search;
        $products = Product::with('seller')
                          ->where('title', 'LIKE', "%$searchText%")
                          ->orWhere('category', 'LIKE', "%$searchText%")
                          ->orWhere('tags', 'LIKE', "%$searchText%")
                          ->get();
        return view('admin.show_product', compact('products'));
    }

    public function SearchOrder(Request $request)
    {
        $searchText = $request->search;
        $orders = Order::with(['buyer', 'seller'])
                      ->where('tracking_id', 'LIKE', "%$searchText%")
                      ->get();
        return view('admin.orders', compact('orders'));
    }
}
