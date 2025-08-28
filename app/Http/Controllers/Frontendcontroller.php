<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Video;
use App\Models\Following;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class Frontendcontroller extends Controller
{
    public function index()
    {
        return view('pages.index');
    }
    public function explore()
    {
        return view('pages.explore');
    }
    public function following()
    {
        return view('pages.following');
    }    public function search()
    {
        return view('pages.search');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        if (!Auth::attempt($credentials)) {
            return response()->json(['message' => 'Invalid login details'], 401);
        }

        $user = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken;
        // Create API token


        return response()->json([
            'message' => 'Login successful',
            'token' => $token,
            'user'    => $user
        ], 200);
    }

    // 📝 Register
    public function register(Request $request)
    {
        $data = $request->validate([
            'email'    => 'required|email|unique:users,email',
            'username'    => 'required|unique:users,username',
            'name'    => 'required',
            'password' => 'required|min:6|confirmed', // needs password_confirmation
        ]);

        $user = User::create([
            'name'    => $data['name'],
            'email'    => $data['email'],
            'username'    => $data['username'],
            'password' => Hash::make($data['password']),


        ]);
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'message' => 'User registered successfully',
            'user'    => $user,
            'token' => $token
        ], 201);
    }

    // 🚪 Logout
   public function logout(Request $request)
{
    $user = $request->user();

    if ($user) {
        // Revoke current token
        $user->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully.'
        ]);
    }

    return response()->json([
        'success' => false,
        'message' => 'User not logged in.'
    ], 401);
}


public function user_profile($id)
{
    $user = User::where('id', $id)->firstOrFail(); // safer with firstOrFail

    // Get the authenticated user
    $authUser = auth('sanctum')->user();

    // Check if logged-in user is following this creator
    $is_following = $authUser
        ? Following::where('user_id', $authUser->id)
                   ->where('follow_id', $user->id)
                   ->exists()
        : false;

    // Optionally, you can also get follower/following counts
    $followers_count = $user->followers()->count();
    $following_count = $user->following()->count();
$videos=Video::where('user_id',$id)->get();
    return view('pages.profile', compact('user', 'is_following', 'followers_count', 'following_count','videos'));
}

public function searchFeedPage(Request $request) {
    $query = $request->query('query');
    // Pass the query to blade, feed will be loaded via JS API
    return view('pages.search', compact('query'));
}

}
