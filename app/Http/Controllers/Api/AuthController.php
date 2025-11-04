<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Traits\GeneralTrait;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Auth;
use Exception;
use Illuminate\Http\Request;
use Validator;

class AuthController extends Controller
{
    use GeneralTrait;
    public function login(Request $request)
    {
        //validation
        try {
            $rules = [
                'email' => 'required|exists:admins,email',
                'password' => 'required',
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                $code = $this->returnCodeAccordingToInput($validator);
                return $this->returnValidationError($code, $validator);
            }
        } catch (Exception $ex) {
            return $this->returnError($ex->getCode(), $ex->getMessage());
        }

        //login
        // $email= $request -> email;
        // $pasword = $request -> password;
        $credentials = $request->only(["email", "password"]);

        $token = Auth::guard('admin-api')->attempt($credentials);
        if (!$token)
            return $this->returnError('E001', 'بيانات الدخول غير صحيحة');

        $admin = Auth::guard('admin-api')->user();
        $admin->api_token = $token;
        //return token
        // return $this -> returnData('token',$token);
        return $this->returnData('admin', $admin);

    }

    public function logout(Request $request)
    {
        $token = $request->header('auth-token');
        if ($token) {
            try {

                JWTAuth::setToken($token)->invalidate(); //logout

            } catch (\Tymon\JWTAuth\Exceptions\TokenInvalidException $e) {
                return $this->returnError('', 'something went wrong');
            }
            return $this->returnSuccessMessage('Logged out successfully');
        } else {
            return $this->returnError('', 'something went wrong');
        }

    }

    public function userLogin(Request $request)
    {
        //validation
        try {
            $rules = [
                'email' => 'required',
                'password' => 'required',
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                $code = $this->returnCodeAccordingToInput($validator);
                return $this->returnValidationError($code, $validator);
            }
        } catch (Exception $ex) {
            return $this->returnError($ex->getCode(), $ex->getMessage());
        }

        //login
        // $email= $request -> email;
        // $pasword = $request -> password;
        $credentials = $request->only(["email", "password"]);

        $token = Auth::guard('user-api')->attempt($credentials);
        if (!$token)
            return $this->returnError('E001', 'بيانات الدخول غير صحيحة');

        $user = Auth::guard('user-api')->user();
        $user->api_token = $token;
        //return token
        // return $this -> returnData('token',$token);
        return $this->returnData('user', $user);

    }
}
