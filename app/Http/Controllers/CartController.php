<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Coupon;
use Carbon\Carbon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Address;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Surfsidemedia\Shoppingcart\Facades\Cart;

class CartController extends Controller
{
    public function index()
    {
        $items =Cart::instance('cart')->content();
        return view('cart',compact('items'));
    }
    public function add_to_cart(Request $request)
    {
        Cart::instance('cart')->add($request->id,$request->name,$request->quantity,$request->price)->associate('App\Models\Product');
        return redirect()->back();
    }
    public function increase_cart_quantity($rowId)
    {
        $product=Cart::instance('cart')->get($rowId);
        $qty=$product->qty+1;
        Cart::instance('cart')->update($rowId,$qty);
        return redirect()->back();
    }
    public function decreace_cart_quantity($rowId)
    {
        $product=Cart::instance('cart')->get($rowId);
        $qty=$product->qty-1;
        Cart::instance('cart')->update($rowId,$qty);
        return redirect()->back();
    }
    public function remove_item($rowId)
    {
        Cart::instance('cart')->remove($rowId);
        return redirect()->back();
    }
    public function empty_cart()
    {
        Cart::instance('cart')->destroy();
        return redirect()->back();
    }

    public function apply_coupon_code(Request $request)
     {
        $coupon_code = $request->coupon_code;
        if(isset($coupon_code))
        {
            $coupon = Coupon::where('code',$coupon_code)->where('expiry_date','>=',Carbon::today())
            ->where('cart_value','<=',Cart::instance('cart')->subtotal())->first();
            if(!$coupon)
            {
                return redirect()->back()->with('error','Invalid coupon code!');
            }
            else{
                Session::put('coupon',[
                    'code' =>$coupon->code,
                    'type' =>$coupon->type,
                    'value' =>$coupon->value,
                    'cart_value' =>$coupon->cart_value
                ]);
                $this->calculateDiscount();
                return redirect()->back()->with('status','Coupon has been applied!');
            }
        }
        else{
            return redirect()->back()->with('error','Invaild coupon code!');
        }
     }



     public function calculateDiscount()
     {
        $discount=0;
        if(Session::has('coupon'))
        {
            if(Session::get('coupon')['type']=='fixed')
            {
                $discount = Session::get('coupon')['value'];
            }

            else{
                $discount =(Cart::instance('cart')->subtotal() * Session::get('coupon')['value'])/100;
            }
            $subtotalAfterDiscount =Cart::instance('cart')->subtotal() - $discount;
            $taxAfterDiscount=($subtotalAfterDiscount*config('cart.tax'))/100;
            $totalAfterDiscount = $subtotalAfterDiscount+$taxAfterDiscount;

            Session::put('discounts',[
                'discount' => number_format(floatval($discount),2,'.',''),
                'subtotal' => number_format(floatval($subtotalAfterDiscount),2,'.',''),
                'tax' => number_format(floatval($taxAfterDiscount),2,'.',''),
                'total' => number_format(floatval($totalAfterDiscount),2,'.','')
            ]);
        }
     }



     public function remove_coupon_code()
     {
        Session::forget('coupon');
        Session::forget('discounts');
        return back()->with('success','Coupon has been removed');
     }


   public function checkout()
     {
        if(!Auth::check())
        {
            return redirect()->route('login');
        }
        $address = Address::where('user_id', Auth::user()->id)->where('isdefault', 1)->first();
        $item = Cart::instance('cart')->content();

        // Check if Paytm credentials are available
        $isPaytmAvailable = !empty(config('paytm.merchant_key')) && !empty(config('paytm.merchant_id'));

        return view('checkout', compact('address', 'item', 'isPaytmAvailable'));
     }

     public function setAmountforCheckout()
{
    if(Cart::instance('cart')->content()->count() == 0)
    {
        Session::forget('checkout');
        return;
    }
    if(Session::has('coupon'))
    {
        Session::put('checkout',[
            'discount' => Session::get('discounts')['discount'],
            'subtotal' => Session::get('discounts')['subtotal'],
            'tax' => Session::get('discounts')['tax'],
            'total' => Session::get('discounts')['total'],
        ]);
    }
    else
    {
        Session::put('checkout',[
            'discount' => 0,
            'subtotal' => Cart::instance('cart')->subtotal(),
            'tax' => Cart::instance('cart')->tax(),
            'total' => Cart::instance('cart')->total(),
        ]);
    }
}





      public function order_confirmation()
      {
        if(Session::has('order_id'))
        {
            $order=Order::find(Session::get('order_id'));
            return view('order-confirmation',compact('order'));
        }
        return redirect()->route('cart.index');
      }

      public function place_an_order(Request $request)
      {
        $user_id = Auth::user()->id;
        $address = Address::where('user_id', $user_id)->where('isdefault', true)->first();

        $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));
        if($request->mode == "paypal"){
            $this->setAmountforCheckout();
            $checkout_session = $stripe->checkout->sessions->create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'GBP',
                        'product_data' => [
                            'name' => 'Order Payment',
                        ],
                        'unit_amount' => Session::get('checkout')['total'] * 100,
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => route('cart.order.stripe.confirmation', [], true) . '?session_id={CHECKOUT_SESSION_ID}&order_id={ORDER_ID}',
                'cancel_url' => route('cart.checkout', [], true),
            ]);
            return redirect($checkout_session->url);

        }



        if(!$address)
        {
            $request->validate([
                'name' => 'required|max:100',
                'phone' => 'required|numeric|digits:10',
                'zip' => 'required|numeric|digits:6',
                'state' => 'required',
                'city' => 'required',
                'address' => 'required',
                'locality' => 'required',
                'landmark' => 'required',
            ]);
            $address = new Address();
            $address->name = $request->name;
            $address->phone = $request->phone;
            $address->zip = $request->zip;
            $address->state = $request->state;
            $address->city = $request->city;
            $address->address = $request->address;
            $address->locality = $request->locality;
            $address->landmark = $request->landmark;
            $address->country = 'India';
            $address->user_id = $user_id;
            $address->isdefault = true;
            $address->save();
        }

        $this->setAmountforCheckout();

        $order = new Order();
        $order->user_id = $user_id;
        $order->subtotal = Session::get('checkout')['subtotal'];
        $order->discount = Session::get('checkout')['discount'];
        $order->tax = Session::get('checkout')['tax'];
        $order->total = Session::get('checkout')['total'];
        $order->name = $address->name;
        $order->phone = $address->phone;
        $order->locality = $address->locality;
        $order->address = $address->address;
        $order->city = $address->city;
        $order->state = $address->state;
        $order->country = $address->country;
        $order->landmark = $address->landmark;
        $order->zip = $address->zip;
        $order->status = 'ordered';
        $order->save();

        foreach(Cart::instance('cart')->content() as $item)
        {
            $orderItem = new OrderItem();
            $orderItem->product_id = $item->id;
            $orderItem->order_id = $order->id;
            $orderItem->price = $item->price;
            $orderItem->quantity = $item->qty;
            $orderItem->save();
        }

        if($request->mode == "card")
        {
            // Handle card payment
            return redirect()->back()->with('error', 'Card payment is not available yet.');
        }
        elseif($request->mode == "paypal")
        {
            // Handle PayPal payment
            return redirect()->back()->with('error', 'PayPal payment is not available yet.');
        }
        elseif($request->mode == "paytm")
        {
            // Check if Paytm credentials are available
            if (empty(config('paytm.merchant_key')) || empty(config('paytm.merchant_id'))) {
                return redirect()->back()->with('error', 'Paytm payment is currently unavailable. Please choose another payment method.');
            }

            // Store order ID in session for confirmation
            Session::put('order_id', $order->id);

            // Redirect to Paytm payment
            return redirect()->route('paytm.payment', ['order_id' => $order->id]);
        }
        elseif($request->mode == "cod")
        {
            // Create transaction record for COD
            $transaction = new Transaction();
            $transaction->user_id = $user_id;
            $transaction->order_id = $order->id;
            $transaction->mode = 'cod';
            $transaction->status = 'approved';
            $transaction->save();

            // Update order status
            $order->status = 'ordered';
            $order->save();

            // Store order ID in session for confirmation
            Session::put('order_id', $order->id);

            // Clear cart and session data
            Cart::instance('cart')->destroy();
            Session::forget('checkout');
            Session::forget('coupon');
            Session::forget('discounts');

            return redirect()->route('cart.order.confirmation');
        }
        else
        {
            return redirect()->back()->with('error', 'Please select a payment method.');
        }
    }




    public function orderSuccess(Request $request)
    {
        //  $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));
        // $session = $stripe->checkout->sessions->retrieve($request->session_id);
        // if($session->status =="complete"){
        //     $order = Order::find($request->order_id);
        //     $order->status = 'ordered';
        //     $order->save();
        //     return redirect()->route('cart.order.confirmation')->with('success', 'Order placed successfully!');

        // }
        // $order = Order::find($request->order_id);
        // $order->status = 'failed';
        // $order->save();
        // return redirect()->route('cart.index')->with('error', 'Payment failed! Please try again.');




        dd($request->all());

    }
}




