<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Reservation;
use App\Models\Food;
use App\Models\Foodchef;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;



class AdminController extends Controller
{

    public function user()
    {
        $data = user::paginate(5);
        return view('admin.users', compact('data'));
    }

    //delete user
    public function delete($id)
    {
        $data = user::find($id);
        $data->delete();
        return redirect()->back();
    }

    //delete food
    public function deletemenu($id)
    {
        $data = food::find($id);
        $data->delete();
        return redirect()->back();
    }

    //return food
    public function foodmenu()
    {
        $data = food::all();
        return view('admin.foodmenu', compact('data'));
    }

    //view of edite food
    public function editemenu($id)
    {
        $data = food::find($id);
        return view('admin.editemenu', compact('data'));
    }

    //edite food
    public function update(Request $request, $id)
    {
        $data = food::find($id);
        $image = $request->image;

        $imagename = time() . '.' . $image->getClientOriginalExtension();

        $request->image->move('foodimage', $imagename);

        $data->image = $imagename;

        $data->title = $request->input('title'); // Use input() method to get the input value
        $data->price = $request->input('price');
        $data->description = $request->input('description');
        $data->save();

        return redirect()->back();
    }

    //add food and image
    public function uploadfood(Request $request)
    {
        $data = new food;
        $image = $request->image;

        $imagename = time() . '.' . $image->getClientOriginalExtension();

        $request->image->move('foodimage', $imagename);

        $data->image = $imagename;

        $data->title = $request->input('title'); // Use input() method to get the input value
        $data->price = $request->input('price');
        $data->description = $request->input('description');
        $data->save();

        return redirect()->back();
    }

    //add reservation
    public function reservation(Request $request)
    {
        if (Auth::id()) {
            $data = new Reservation;

            $data->name = $request->input('name');
            $data->email = $request->input('email');
            $data->phone = $request->input('phone');
            $data->guest = $request->input('guest');
            $data->date = $request->input('date');
            $data->time = $request->input('time');
            $data->message = $request->input('message');
            $data->save();

            return redirect()->back();
        } else {
            return redirect('/login');
        }
    }


    // show reservation
    public function viewreservation()
    {
        if (Auth::id()) {

            $data = reservation::all();

            return view('admin.adminreservation', compact('data'));
        } else {
            return redirect('login');
        }
    }

    // show chefs
    public function viewchef()
    {
        $data = foodchef::all();

        return view('admin.adminchef', compact('data'));
    }

    //add chefs
    public function uploadchef(Request $request)
    {
        $data = new foodchef;

        $image = $request->image;

        $imagename = time() . '.' . $image->getClientOriginalExtension();

        $request->image->move('chefimage', $imagename);

        $data->image = $imagename;


        $data->name = $request->input('name');
        $data->speciality = $request->input('speciality');

        $data->save();

        return redirect()->back();
    }

    //view of edite food
    public function editechef($id)
    {
        $data = foodchef::find($id);
        return view('admin.editechef', compact('data'));
    }

    //edite chefs
    public function updatechef(Request $request, $id)
    {
        $data = foodchef::find($id);
        $image = $request->image;

        if ($image) {
            $imagename = time() . '.' . $image->getClientOriginalExtension();

            $request->image->move('chefimage', $imagename);

            $data->image = $imagename;
        }


        $data->name = $request->input('name'); // Use input() method to get the input value
        $data->speciality = $request->input('speciality');
        $data->save();

        return redirect()->back();
    }

    //delete chef
    public function deletechef($id)
    {
        $data = foodchef::find($id);
        $data->delete();
        return redirect()->back();
    }
    //show the orders to the admin

    public function orders()
    {
        $data = Order::paginate(10); // Paginate the results with 10 items per page

        return view('admin.adminorders', compact('data'));
    }
    //search
    public function search(Request $request)
    {
        $search = $request->search;

        $data = order::where('name', 'like', '%' . $search . '%')->orWhere('foodname', 'like', '%' . $search . '%')->paginate(10); //search the specifique name in the table orders or the foodname

        return view('admin.adminorders', compact('data')); //data it will send to adminorders
    }
}
