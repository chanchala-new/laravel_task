<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Database\Console\Migrations\StatusCommand;
use Illuminate\Support\Facades\Auth;
use App\Models\Seller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class SellerAuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'

        ]);
        $seller = Seller::where('email', $request->email)->first();
        if (!$seller || !Hash::check($request->password, $seller->password)) {
            return response()->json(
                [
                    'status' => 'false',
                    'message' => 'invalid credential'

                ],
                401
            );
        }
        //create token
              $token = $seller->createToken('seller-token', ['seller'])->plainTextToken;
              return response()->json([
            'status' => true,
            'message' => 'Login successful',
            'data' => [
                'seller' => $seller,
                'access_token' => $token,
                'role' => 'seller'
            ]
        ]);
    }
}
