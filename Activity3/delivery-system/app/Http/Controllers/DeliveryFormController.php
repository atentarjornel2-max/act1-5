<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DeliveryFormController extends Controller
{
    // SHOW FORM
    public function create()
    {
        return view('delivery-form');
    }

    // HANDLE FORM SUBMISSION
    public function store(Request $request)
    {
       $request->validate([
    'sender_name' => 'required|min:3|max:50',
    'receiver_email' => 'required|email',
    'pickup_location' => 'required|min:5',
    'delivery_date' => 'required|date',
    'package_value' => 'required|numeric|min:100',
    'delivery_type' => 'required',
    'is_fragile' => 'required',
    'notes' => 'required|min:10|max:200',
]);

        return back()->with('success', 'Delivery request submitted successfully!');
    }
}
