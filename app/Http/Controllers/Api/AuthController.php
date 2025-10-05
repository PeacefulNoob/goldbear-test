<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;
use App\Traits\ApiResponser;
use App\Http\Requests\StoreUser;
use App\Models\User;

class AuthController extends Controller
{
    use ApiResponser;

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => "required|email",
            'password' => "required",
        ]);
        
        if ($validator->fails()) {
            return $this->errorResponse($validator->errors()->all(), 422);
        }
        
        if(Auth::attempt(['email' => $request->email, 'password' => $request->password])){ 
            $user = Auth::user(); 
            $token =  $user->createToken('GoldBearToken')->plainTextToken; 
            $userPublic = [
                "id" => $user->id,
                "name" => $user->name,
                "email" => $user->email,
            ];
            return $this->successResponse(
                ['token' => $token, 'user' => $userPublic],
                'Login successful',
                200
            );
        }else{ 
            return $this->errorResponse('Invalid email or password', 401);
        } 
    }

    public function register(StoreUser $request)
    {
        $data = $request->validated();
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
        ]);

        $token =  $user->createToken('GoldBearToken')->plainTextToken; 

        Auth::login($user);

        $userPublic = [
            "id" => $user->id,
            "name" => $user->name,
            "email" => $user->email,
        ];

        return $this->successResponse(
            ['token' => $token, 'user' => $userPublic],
            'Login successful',
            200
        );
    }

    public function logout(Request $request)
    {
        $user = $request->user();

        if ($user) {
            $token = $user->currentAccessToken();

            if ($token instanceof PersonalAccessToken) {
                $token->delete();
            }
        }     
        return $this->successResponse(null, 'Logged out successfully', 200);
    }
}
