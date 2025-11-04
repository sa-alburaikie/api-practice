<?php

namespace App\Http\Middleware;

use App\Http\Traits\GeneralTrait;
use Closure;
use Exception;
use GuzzleHttp\Psr7\Response;
use Illuminate\Http\RedirectResponse;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Exceptions\JWTException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CheckAdminToken
{
    use GeneralTrait;
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next): Response|RedirectResponse|JsonResponse
    {
        $user = null;
        try {
            // التحقق من صحة التوكن وتسجيل المستخدم الحالي
            $user = JWTAuth::parseToken()->authenticate();

            if (!$user) {
                return $this->returnError('E3001', 'User Not Found');
            }

        } catch (TokenExpiredException $e) {
            return $this->returnError('E3001', 'Token has expired');
        } catch (TokenInvalidException $e) {
            return $this->returnError('E3001', 'Token is invalid');
        } catch (JWTException $e) {
            return $this->returnError('E3001', 'Token not provided');
        } catch (Exception $e) {
            return $this->returnError('E3001', 'Unauthorized');
        }

        return $next($request);
    }
}
