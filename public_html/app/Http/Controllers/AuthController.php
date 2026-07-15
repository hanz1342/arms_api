<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\BaseController;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AuthController extends BaseController
{
    /**
     * Create a new AuthController instance.
     *
     * @return void
     */
    public function __construct()
    {
        # By default we are using here auth:api middleware
        // $this->middleware('auth:api', ['except' => ['login', 'unauthorized', 'change_password']]);
    }

    public function register(Request $request) {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return $user;

        $token = Auth::guard('api')->login($user);
        return response()->json([
            'status' => 'success',
            'message' => 'User created successfully',
            'user' => $user,
            'authorisation' => [
                'token' => $token,
                'type' => 'bearer',
            ]
        ]);
    }

    /**
     * 
     */
    public function changePassword(Request $request) {
        $data = $request->only('password', 'userId');

        User::where(['id' => $data['userId']])->update(['password' => Hash::make($data['password'])]);

        return response()->json(['message' => 'SUCCESS']);
    }

    /**
     * 
     */
    public function resetPassword(Request $request) {
        $data = $request->only('password', 'userId');

        User::where(['id' => $data['userId']])->update(['password' => Hash::make($data['password'])]);

        return response()->json(['message' => 'SUCCESS']);
    }

    /**
     * Get a JWT via given credentials.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function login()
    {
        $credentials = request(['email', 'password']);

        if (! $token = auth()->attempt($credentials)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $profile = DB::table('tbl_user')->where('user_id', auth()->user()->id)->first();

        if (empty($profile)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        if ($profile->Active === 0) {
            return response()->json(['error' => 'Account is deactivated'], 403);
        }

        if ($profile) {
            $roles = DB::table('roles')->whereIn('id', json_decode($profile->roleIds))->get();
            
            if (count($roles) > 0) {
                $profile->redirect_to = $roles[0]->redirect_to;
                $profile->accessable_metadata = $roles[0]->accessable_metadata;
                
                // Combine all scopes from roles
                $combinedScopes = [];
                foreach ($roles as $role) {
                    $roleScopes = json_decode($role->scopes);
                    $combinedScopes = array_merge($combinedScopes, $roleScopes);
                }

                // Remove duplicates (if any)
                $profile->scopes = array_values(array_unique($combinedScopes));
            }
         }

        return $this->respondWithToken($token, $profile);
    }

    /**
     * Get the authenticated User.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function me()
    {
        # Here we just get information about current user
        return response()->json(auth()->user());
    }

    /**
     * Log the user out (Invalidate the token).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout()
    {
        auth()->logout(); # This is just logout function that will destroy access token of current user

        return response()->json(['message' => 'Successfully logged out']);
    }

    /**
     * Refresh a token.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function refresh()
    {
        # When access token will be expired, we are going to generate a new one wit this function 
        # and return it here in response
        return $this->respondWithToken(auth()->refresh());
    }

    /**
     * unauthorized.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function unauthorized()
    {
        return response()->json(['error' => 'Unauthorized'], 401);;
    }

    /**
     * Get the token array structure.
     *
     * @param  string $token
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function respondWithToken($token, $user = null)
    {
        # This function is used to make JSON response with new
        # access token of current user
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'profile' => $user,
            'expires_in' => auth()->factory()->getTTL() * 600
        ]);
    }
    
    public function getScopes()
    {
        $profile = DB::table('tbl_user')->where('user_id', auth()->user()->id)->first();
        $roles = DB::table('roles')->whereIn('id', json_decode($profile->roleIds))->get();
        
        if (count($roles) > 0) {
            $profile->redirect_to = $roles[0]->redirect_to;
            $profile->accessable_metadata = $roles[0]->accessable_metadata;
            
            // Combine all scopes from roles
            $combinedScopes = [];
            foreach ($roles as $role) {
                $roleScopes = json_decode($role->scopes);
                $combinedScopes = array_merge($combinedScopes, $roleScopes);
            }

            // Remove duplicates (if any)
            $profile->scopes = array_values(array_unique($combinedScopes));
        }

        return response()->json($profile);
    }
}