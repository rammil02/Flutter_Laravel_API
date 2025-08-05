<?php

// namespace App\Http\Controllers;

// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;
// // use Illuminate\Foundation\Auth\User;
// use App\Models\User;

// class AuthController extends Controller
// {
//     //Register user
//     public function register(Request $request)
//     {
//         $attr = $request->validate([
//             'name' => 'required|string',
//             'email'=> 'required|email|unique:users,email',
//             'password' =>  'required|min:6|comfirmed'
//         ]);

//         $user = User::create([
//               'name' => $attr['name'],
//               'email'=> $attr['email'],
//               'passowrd' => bcrypt($attr['password'])
//         ]);

//         return response([
//             'user' => $user,
//             'token' => $user -> createTokentoToken('secret')->plainTextToken
//         ]);
//     }

//     //Login user
//       public function login(Request $request)
//     {
//         $attr = $request->validate([
//             'email'=> 'required|email',
//             'password' =>  'required|min:6'
//         ]);

//         // attempt login
//         if(!Auth::attempt($attr)) 
//         {
//              return response([
//                 'message' => 'Invalid credentials'
//              ], 403);
//         }

//         return response([
//             'user' => auth()->user(),
//             'token' => auth()-> createTokentoToken('secret')->plainTextToken
//         ],200);
//     }


//     //logout user
//     public function logout()
//     {
//         auth()->user()->delete();
//     }

// }


// namespace App\Http\Controllers;

// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;
// use App\Models\User;

// class AuthController extends Controller
// {
//     // Register user
//     public function register(Request $request):\Illuminate\Http\Response|\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory
//     {
//         $attr = $request->validate([
//             'name' => 'required|string',
//             'email' => 'required|email|unique:users,email',
//             'password' => 'required|min:6|confirmed', // fixed typo "comfirmed" to "confirmed"
//         ]);

//         $user = User::create([
//             'name' => $attr['name'],
//             'email' => $attr['email'],
//             'password' => bcrypt($attr['password']) // fixed typo "passowrd" to "password"
//         ]);

//         return response([
//             'user' => $user,
//             'token' => $user->createToken('secret')->plainTextToken // fixed typo "createTokentoToken"
//         ]);
//     }

//     // Login user
//     public function login(Request $request):\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory|\Illuminate\Http\Response
//     {
//         $attr = $request->validate([
//             'email' => 'required|email',
//             'password' => 'required|min:6'
//         ]);

//         if (!Auth::attempt($attr)) {
//             return response([
//                 'message' => 'Invalid credentials'
//             ], 403);
//         }

//          $user = auth()->user();
//         // $user = Auth::user();

//         if (!$user) {
//              return response([
//                 'message' => 'Unauthenticated'
//             ], 401);
//         }
        
//          return response([
//         'user' => $user,
//         'token' => $user->createToken('auth_token')->plainTextToken
//          ], 200);

//         // return response([
//         //     'user' => auth()->user(),
//         //     'token' => auth()->user()->createToken('secret')->plainTextToken
//         // ], 200);
//     }

//     // Logout user
//     public function logout():\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory|\Illuminate\Http\Response
//     {
//         auth()->user()->tokens()->delete(); // better to revoke tokens, not delete user
//         return response(['message' => 'Logged out successfully']);
//     }

//     //put user detail
//     public function user()
//     {
//         return response([
//             'user' => auth()->user(),
//         ]);
//     }

//     // update user
//     public function update(Request $request, $id):\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory|\Illuminate\Http\Response
//     {
//         $attr = $request->validate([
//             'name' => 'required|string'
//         ]);

//         // $image = $this->saveImage($request->$image, 'profiles');
//         $image = $this->saveImage($request->image, 'posts');

//         auth()->user()->update([
//             'name' => $attr['name'],
//             'image'=> $image
//         ]);

//             return response([
//                 'message' => 'User updated',
//                 'user' => auth()->user(),
//         ]);
//     }
// }


namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request): \Illuminate\Http\Response|\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory
    {
        $request->validate([
            'name' => ['required', 'string'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'max:12', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

//        event(new Registered($user));
//
//        Auth::login($user);
//
//        return redirect(RouteServiceProvider::HOME);
        return response([
            'user' => $user,
            'token' => $user->createToken('secret')->plainTextToken
        ], 200);
    }

    /**
     * @throws ValidationException
     */
    public function login(Request $request): \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory|\Illuminate\Http\Response
    {
        $attrs = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'min:6'],
        ]);
//        attempt
        if (!Auth::attempt($attrs)){

            return response([
                'message' => 'Invalid credentials.'
            ], 403);
        }

        return response([
            'user' => auth()->user(),
            'token' => auth()->user()->createToken('secret')->plainTextToken
        ], 200);
    }

    public function logout(Request $request): \Illuminate\Http\Response|\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory
    {
        Auth::guard('web')->logout();

        return response([
            'message' => 'Logout success.'
        ], 200);
    }

    public function user() {
        return response([
            'user' => auth()->user()
        ], 200);
    }

    // update user
    public function update(Request $request): \Illuminate\Http\Response|\Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\Routing\ResponseFactory
    {
        $attrs = $request->validate([
            'name' => 'required|string'
        ]);

        $image = $this->saveImage($request->image, 'profiles');

        auth()->user()->update([
            'name' => $attrs['name'],
            'image' => $image
        ]);

        return response([
            'message' => 'User updated.',
            'user' => auth()->user()
        ], 200);
    }
}

