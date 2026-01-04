<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use App\Models\Product;
use App\Models\Category;
use App\Models\Cart;
use App\Models\Order;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Http;
use Stripe;
use RealRashid\SweetAlert\Facades\Alert;

class HomeController extends Controller
{
    public function index()
    {
        // Get only categories that have approved products
        $categories = Category::whereHas('products', function($query) {
            $query->where('status', 'approved');
        })->get();
        
        $products = Product::where('status', 'approved')->get();

        if (Auth::id()) {
            $user_id = Auth::user()->id;
            $cartData = Cart::where('user_id', $user_id)->get();
            return view('user.index', compact('products', 'categories', 'cartData'));
        }

        return view('user.index', compact('products', 'categories'));
    }

    public function Home()
    {
        if (!Auth::check()) {
            return redirect('login');
        }

        $userType = Auth::user()->usertype;

        // Super Admin (usertype = 2)
        if ($userType == 2) {
            return redirect()->route('superadmin.dashboard');
        }
        
        // Seller (usertype = 1)
        if ($userType == 1) {
            return redirect()->route('seller.dashboard');
        }

        // Buyer (usertype = 0)
        // Get only categories that have approved products
        $categories = Category::whereHas('products', function($query) {
            $query->where('status', 'approved');
        })->get();
        
        $products = Product::where('status', 'approved')->get();
        $user_id = Auth::user()->id;
        $cartData = Cart::where('user_id', $user_id)->get();
        return view('user.index', compact('products', 'categories', 'cartData'));
    }

    public function ShopPage()
    {
        // Get only categories that have approved products
        $categories = Category::whereHas('products', function($query) {
            $query->where('status', 'approved');
        })->get();
        
        $products = Product::where('status', 'approved')->get();

        if (Auth::check()) {
            $user_id = Auth::user()->id;
            $cartData = Cart::where('user_id', $user_id)->get();
            return view('user.shop', compact('products', 'categories', 'cartData'));
        }

        return view('user.shop', compact('products', 'categories'));
    }

    public function ProductDetails($id)
    {
        $product = Product::with('seller')->where('status', 'approved')->findOrFail($id);

        if (Auth::check()) {
            $user_id = Auth::user()->id;
            $cartData = Cart::where('user_id', $user_id)->get();
            return view('user.product_details', compact('product', 'cartData'));
        }

        return view('user.product_details', compact('product'));
    }

    public function ContactPage()
    {
        if (Auth::check()) {
            $user_id = Auth::user()->id;
            $cartData = Cart::where('user_id', $user_id)->get();
            return view('user.contact', compact('cartData'));
        }

        return view('user.contact');
    }

    public function UserAccount()
    {
        if (Auth::check()) {
            $userType = Auth::user()->usertype;
            if ($userType == 0) {
                $user = Auth::user();
                $cartData = Cart::where('user_id', $user->id)->get();
                return view('user.my-account', compact('user', 'cartData'));
            } else {
                return redirect('login');
            }
        } else {
            return redirect('login');
        }
    }

    public function UserLogout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        Cookie::queue(Cookie::forget('XSRF-TOKEN'));
        Cookie::queue(Cookie::forget('laravel_session'));
        return redirect('/');
    }

    public function AddToCart(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect('login');
        }

        $user = Auth::user();
        $product = Product::findOrFail($id);

        if ($request->quantity > $product->quantity) {
            Alert::warning('Stock indisponible', 'Il ne reste que ' . $product->quantity . ' articles disponibles');
            return redirect()->back();
        }

        $cart = Cart::where('product_id', $product->id)
                   ->where('user_id', $user->id)
                   ->first();

        if ($cart) {
            $cart->quantity += $request->quantity;
            $cart->price += $product->discount_price * $request->quantity;
            $cart->save();
        } else {
            $cart = new Cart();
            $cart->user_id = $user->id;
            $cart->name = $user->name;
            $cart->email = $user->email;
            $cart->phone = $user->phone;
            $cart->address = $user->address;
            $cart->product_title = $product->title;
            $cart->product_id = $product->id;
            $cart->quantity = $request->quantity;
            $cart->price = $product->discount_price * $request->quantity;
            $cart->image = $product->image;
            $cart->save();
        }

        $product->quantity -= $request->quantity;
        $product->save();

        Alert::success('Ajouté au panier', 'Produit ajouté avec succès');
        return redirect()->back();
    }

    public function CartPage()
    {
        if (Auth::check()) {
            $user_id = Auth::user()->id;
            $cartData = Cart::where('user_id', $user_id)->get();
            return view('user.cart', compact('cartData'));
        }

        return redirect('login');
    }

    public function RemoveProductFromCart($id)
    {
        if (Auth::check()) {
            $removing_product = Cart::find($id);
            if ($removing_product) {
                $product = Product::find($removing_product->product_id);
                if ($product) {
                    $product->quantity += $removing_product->quantity;
                    $product->save();

                    $removing_product->delete();

                    return redirect()->route('user.cart')->with('success', 'Produit retiré du panier !');
                } else {
                    return redirect()->back()->with('error', 'Produit introuvable !');
                }
            } else {
                return redirect()->back()->with('error', 'Produit introuvable dans le panier !');
            }
        } else {
            return redirect()->route('login');
        }
    }

    public function ClearCart()
    {
        if (Auth::check()) {
            Cart::where('user_id', Auth::id())->delete();
            return redirect()->back()->with('success', 'Panier vidé avec succès !');
        }

        return redirect('login');
    }

    public function Checkout()
    {
        if (Auth::check()) {
            $user_id = Auth::user()->id;
            $cartData = Cart::where('user_id', $user_id)->get();
            return view('user.checkout', compact('cartData'));
        }

        return redirect('login');
    }

    public function CashOrder()
    {
        if (!Auth::check()) {
            return redirect('login');
        }

        $user = Auth::user();
        $cartData = Cart::where('user_id', $user->id)->get();

        foreach ($cartData as $data) {
            $product = Product::find($data->product_id);
            
            $order = new Order();
            $order->user_id = $user->id;
            $order->seller_id = $product->seller_id;
            $order->product_id = $data->product_id;
            $order->name = $data->name;
            $order->email = $data->email;
            $order->phone = $data->phone;
            $order->address = $data->address;
            $order->product_title = $data->product_title;
            $order->quantity = $data->quantity;
            $order->price = $data->price;
            $order->image = $data->image;
            $order->tracking_id = 'TRK' . strtoupper(Str::random(10));
            $order->delivery_status = 'pending';
            $order->payment_status = 'cash_on_delivery';
            $order->save();

            $data->delete();
        }

        Alert::success('Commande passée', 'Votre commande a bien été reçue');
        return redirect()->route('user.orders');
    }

    public function UserOrders()
    {
        if (Auth::check()) {
            $user_id = Auth::user()->id;
            $cartData = Cart::where('user_id', $user_id)->get();
            $orderData = Order::where('user_id', $user_id)
                             ->where('delivery_status', '<>', 'passive_order')
                             ->get();
            $past_orders = Order::where('user_id', $user_id)
                               ->where('delivery_status', '=', 'passive_order')
                               ->get();
            return view('user.orders', compact('orderData', 'cartData', 'past_orders'));
        }

        return redirect('login');
    }

    public function OrderReceived($id)
    {
        if (Auth::check()) {
            $user_id = Auth::user()->id;
            $order = Order::where('id', $id)->where('user_id', $user_id)->first();

            if ($order) {
                $order->delivery_status = 'passive_order';
                $order->save();
                return redirect()->back();
            } else {
                return redirect()->back()->with('error', 'Commande introuvable.');
            }
        }

        return redirect('login');
    }

    public function CancelOrder($id)
    {
        if (Auth::check()) {
            $user = Auth::user();
            $order = Order::find($id);

            $cartItem = new Cart();
            $cartItem->user_id = $user->id;
            $cartItem->product_id = $order->product_id;
            $cartItem->quantity = $order->quantity;
            $cartItem->price = $order->price;
            $cartItem->name = $user->name;
            $cartItem->email = $user->email;
            $cartItem->phone = $user->phone;
            $cartItem->address = $user->address;
            $cartItem->product_title = $order->product_title;
            $cartItem->image = $order->image;
            $cartItem->save();

            $order->delete();
            Alert::success('Commande annulée !', 'La commande a été annulée avec succès');
            return redirect()->back();
        }

        return redirect('login');
    }

    public function Stripe($totalPrice)
    {
        if (Auth::check()) {
            return view('user.stripe', compact('totalPrice'));
        }

        return redirect('login');
    }

    public function StripePost(Request $request, $totalPrice)
    {
        if (Auth::check()) {
            Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

            Stripe\Charge::create([
                "amount" => $totalPrice * 100,
                "currency" => "usd",
                "source" => $request->stripeToken,
                "description" => "Merci pour votre paiement !"
            ]);

            $user = Auth::user();
            $user_id = $user->id;
            $cartData = Cart::where('user_id', $user_id)->get();

            foreach ($cartData as $data) {
                $product = Product::find($data->product_id);
                
                $order = new Order();
                $order->user_id = $data->user_id;
                $order->seller_id = $product->seller_id;
                $order->product_id = $data->product_id;
                $order->name = $data->name;
                $order->email = $data->email;
                $order->phone = $data->phone;
                $order->address = $data->address;
                $order->product_title = $data->product_title;
                $order->quantity = $data->quantity;
                $order->price = $data->price;
                $order->image = $data->image;
                $order->tracking_id = 'TRK' . strtoupper(Str::random(10));
                $order->delivery_status = 'pending';
                $order->payment_status = 'paid';
                $order->save();

                $cart_id = $data->id;
                $cart = Cart::find($cart_id);
                $cart->delete();
            }

            Session::flash('success', 'Paiement réussi !');
            Alert::success('Paiement effectué avec succès !', 'Votre commande a bien été reçue');

            return redirect()->route('user.orders');
        }

        return redirect('login');
    }

    public function SearchProduct(Request $request)
    {
        $searchText = $request->search;
        $products = Product::where('title', 'LIKE', "%$searchText%")
                          ->orWhere('category', 'LIKE', "%$searchText%")
                          ->orWhere('tags', 'LIKE', "%$searchText%")
                          ->where('status', 'approved')
                          ->get();
        
        // Get only categories that have approved products
        $categories = Category::whereHas('products', function($query) {
            $query->where('status', 'approved');
        })->get();

        if (Auth::check()) {
            $user_id = Auth::user()->id;
            $cartData = Cart::where('user_id', $user_id)->get();
            return view('user.shop', compact('products', 'categories', 'cartData'));
        }

        return view('user.shop', compact('products', 'categories'));
    }

    public function UpdatePassword()
    {
        if (Auth::check()) {
            return view('profile.update-profile-information-form');
        }

        return redirect('login');
    }

    public function GetTechnologyNews()
    {
        $apiKey = env('NEWS_API_KEY');
        $response = Http::get("https://newsapi.org/v2/top-headlines?category=technology&language=en&pageSize=4&apiKey={$apiKey}");
        $data = $response->json();
        $articles = $data['articles'] ?? [];

        if (Auth::check()) {
            $user_id = Auth::user()->id;
            $cartData = Cart::where('user_id', $user_id)->get();
            return view('user.news', compact('articles', 'cartData'));
        }

        return view('user.news', compact('articles'));
    }
}
