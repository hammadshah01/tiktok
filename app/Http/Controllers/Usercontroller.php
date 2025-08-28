<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Following;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Usercontroller extends Controller
{
public function followToggle(Request $request, $pubid)
{
    $user = $request->user();

    $following = Following::where('user_id', $user->id)
                          ->where('follow_id', $pubid)
                          ->first();

    if ($following) {
        // Unfollow
        $following->delete();
        return response()->json([
            'success' => true,
            'following' => false,
            'message' => 'Unfollowed successfully'
        ]);
    } else {
        // Follow
        Following::create([
            'user_id' => $user->id,
            'follow_id' => $pubid
        ]);
        return response()->json([
            'success' => true,
            'following' => true,
            'message' => 'Followed successfully'
        ]);
    }
}


public function followingList(Request $request)
{
    $user = Auth::guard('sanctum')->user();
    $following = $user->following()->with('follower')
        ->get()
        ->map(function ($follow) {
            return [
                'id' => $follow->follower->id,
                'username' => '@' . $follow->follower->username,
                'profile' => $follow->follower->profile
                    ? asset('images/' . $follow->follower->profile)
                    : asset('images/default.png'),
                'is_following' => true,
            ];
        });

    return response()->json($following);
}


}
