<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Http\Requests\AuthSignUpRequest;
use App\Http\Requests\AuthLoginRequest;
use App\Http\Requests\AccountUpdateRequest;


class AccountController extends Controller
{
    //
    public function me(Request $request)
    {
        $user = $request->user();
        return response()->json([
            'success' => true,  
            'user' => $user
        ]);
    }

    public function register(AuthSignUpRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'icon' => 'storage/default_icons/default'.rand(1,9).'.png'
        ]);
        return response()->json([
            'success' => true,
            'user' => $user,
            'token' => $user->createToken('authToken')->plainTextToken
        ]);
    }

    public function login(AuthLoginRequest $request)
    {
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            return response()->json([
                'success' => true,
                'user' => Auth::user(),
                'token' => Auth::user()->createToken('authToken')->plainTextToken
            ]);
        }
        return response()->json([
            'success' => false,
            'messages' => ['メールアドレスまたはパスワードが正しくありません。'],
        ], 401);
    }

    public function update(AccountUpdateRequest $request)
    {
        $user = $request->user();
        $user->name = $request->name;
        
        if (isset($_FILES['icon']) && $_FILES['icon']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['icon'];
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = 'user_icon_' . $user->id . '.' . $extension;
            $path = $file['tmp_name'];
            
            $destinationDir = public_path('storage/user_icons/');
            if (!file_exists($destinationDir)) {
                mkdir($destinationDir, 0777, true);
            }
            
            if (move_uploaded_file($path, $destinationDir . $filename)) {
                $user->icon = 'storage/user_icons/' . $filename;
            }
        }
        $user->save();
        return response()->json([
            'success' => true,
            'user' => $user
        ]);
    }
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'success' => true,
            'message' => 'ログアウトしました'
        ]);
    }
}
