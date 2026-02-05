<?php

namespace App\Http\Controllers;

use App\Mail\Contact;
use App\Models\Contract;
use App\Helpers\Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ContractController extends Controller
{
    public function contract(Request $request)
    {
        // Validate input data
        $validator = Validator::make($request->all(), [
            'message' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            // Create new contract
            $contract = new Contract();
            $contract->message = $request->input('message');
            $contract->email = $request->input('email');
            $contract->phone = $request->input('phone');
            $contract->save();

            // Send email
            $email = 'admin@mail.com';
            Mail::to($email)->send(new Contact($contract));

            return redirect()->route('home')->with('success', 'Contract created successfully');
        } catch (\Exception $e) {
            // Handle exceptions
            return redirect()->back()->with('error', 'Failed to create contract: ' . $e->getMessage())->withInput();
        }
    }
}
