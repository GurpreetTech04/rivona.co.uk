<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\wishlist;
use Illuminate\Http\Request;
use Surfsidemedia\Shoppingcart\Facades\Cart;
use Illuminate\Support\Facades\Auth;


class WishlistController extends Controller
{
    public function add_to_wishlist(request $request)
    {
        Cart::instance('wishlist')->add($request->id,$request->name,$request->quantity,$request->price)->associate('App\Models\Product');
        return redirect()->back();

    }
    public function index()
    {
        $items = Cart::instance('wishlist')->content();

        // total quantity (sum of all item quantities)
        $totalQty = Cart::instance('wishlist')->count();

        // number of distinct rows/items
        $rowCount = $items->count();

        // get wishlist entries for the authenticated user
        $test = wishlist::where('user_id', Auth::id())->get();

        return view('wishlist', compact('items', 'test', 'totalQty', 'rowCount'));
    }
    public function remove_item($rowId)
    {
        Cart::instance('wishlist')->remove($rowId);
        return redirect()->back();
    }
    public function empty_wishlist()
    {
        Cart::instance('wishlist')->destroy();
        return redirect()->back();
    }
    public function move_to_cart($rowId)
    {
        $item=Cart::instance('wishlist')->get($rowId);
        Cart::instance('wishlist')->remove($rowId);
        Cart::instance('cart')->add($item->id,$item->name,$item->qty,$item->price)->associate('App\Models\Product');
        return redirect()->back();
    }
}
