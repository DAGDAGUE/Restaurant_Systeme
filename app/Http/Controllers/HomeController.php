<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Food;
use App\Models\Cart;
use App\Models\Foodchef;
use App\Models\Order;

use function Laravel\Prompts\select;

class HomeController extends Controller
{
    public function index()
    {
        $data = food::all();
        $data2 = foodchef::all();


        return view('home', compact('data', 'data2'));
    }

    public function redirects()
    {
        $data = food::all();
        $data2 = foodchef::all();

        $usertype = Auth::user()->usertype;

        if ($usertype == '1') {
            return to_route('users');
        } else {
            $count = cart::where('user_id', Auth::id())->count(); //check how meany time add prodoct to the cart

            return view('home', compact('data', 'data2', 'count'));
        }
    }
    //if he is login let heme add carte if not return heme back to do login
    public function addcart(Request $request, $id)
    {
        if (Auth::id()) {
            $user_id = Auth::id();
            $foodid = $id;
            $quantity = $request->input('quantity');

            $cart = new cart;

            $cart->user_id = $user_id;
            $cart->food_id = $foodid;
            $cart->quantity = $quantity;

            $cart->save();

            return redirect()->back();
        } else {
            return redirect('/login');
        }
    }

    public function showcart(Request $request, $id)
    {

        $count = cart::where('user_id', $id)->count(); // to see the numbr you add in the page ofadd cart

        if (Auth::id() == $id) // getting the id of the user that his login than compain with the id  if = show hem if not return heme back
        {

            //$info = cart::select('*')->where('user_id', '=', $id)->get(); //we send the specifique card data

            $data = cart::where('user_id', $id)->join('food', 'carts.food_id', '=', 'food.id')
            ->selectRaw('carts.quantity , food.title , food.price , carts.id')->get(); // we getinig the specifiacle user and we geting th food id from the table carts and join it with the food table
            return view('showcart', compact('count', 'data'));
        }
         else
        {
            return redirect()->back();
        }
    }
//remove orders from the cart
    public function remove($id)
    {
        $data = cart::find($id);
        $data->delete();

        return redirect()->back();
    }

    public function orderconfirm(Request $request)
    {

        foreach ($request->foodname as $key => $foodname) {
            $data = new order;
            $data->foodname = $foodname;
            $data->price = $request->price[$key];
            $data->quantity = $request->quantity[$key];

            $data->name = $request->name;
            $data->phone = $request->phone;
            $data->address = $request->address;

            $data->save();
        }

        return redirect()->back();
    }
}
