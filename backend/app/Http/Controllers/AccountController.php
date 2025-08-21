<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AccountModel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AccountController extends Controller
{
    public function index()
    {
        return response()->json(AccountModel::all());
    }
    public function get_account($user)
    {
        $account = AccountModel::where('name', $user)->first();

        if (!$account) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        return response()->json($account, 200);
    }
    public function signup(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255|unique:accounts,name',
                'pname' => 'required|string|max:255|unique:accounts,pname',
                'mail' => 'required|email|unique:accounts,mail',
                'password' => 'required|string|min:6',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => $validator->errors(),
                ], 422);
            }

            $account = AccountModel::create([
                'name' => $request->name,
                'pname' => $request->pname,
                'mail' => $request->mail,
                'password' => Hash::make($request->password),
            ]);

            return response()->json([
                'message' => 'Account created successfully',
                'account' => $account,
            ], 201);

        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 500);
        }
    }
    public function login(Request $request)
    {   
        try{
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'password' => 'required|string|min:6'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => $validator->errors()
                ], 422);
            }

            $account = AccountModel::where('name', $request->name)->first();
            if (!$account) {
                return response()->json([
                    'message' => 'Incorrect username'
                ], 404);
            }
            if (!Hash::check($request->password, $account->password)) {
                return response()->json([
                    'message' => 'Incorrect password for this username'
                ], 401);
            }
            return response()->json([
                'message' => 'Login successful',
                'account' => $account
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'errors' => $e->get_errors(),
            ], 500);
        }
    }
}
