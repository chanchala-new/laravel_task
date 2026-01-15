<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Seller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Exception;

class SellerController extends Controller
{
    public function register(Request $request)
    {
        try {

            //  Validation
            $validator = Validator::make($request->all(), [
                'name'     => 'required|string|max:100',
                'email'    => 'required|email|unique:sellers,email',
                'mobile_no'   => 'required|digits_between:10,15',
                'country'  => 'required|string',
                'state'    => 'required|string',
                'skills'   => 'required|array|min:1',
                'skills.*' => 'string',
                'password' => 'required|min:6'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            //  Create Seller
            $seller = Seller::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'mobile_no'   => $request->mobile_no,
                'country'  => $request->country,
                'state'    => $request->state,
                'skills'   => $request->skills,
                'password' => Hash::make($request->password),
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Seller registered successfully',
                'data'    => $seller
            ], 201);

        } catch (Exception $e) {

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function ShowList(){
        {
        
        $sellers = Seller::orderBy('id', 'desc')->paginate(3);

        return view('seller_list', compact('sellers'));
    }
    }
}
