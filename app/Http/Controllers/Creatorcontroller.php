<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Share;
use App\Models\Video;
use App\Models\Comment;
use App\Models\Following;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Creatorcontroller extends Controller
{

    public function randomVideos(Request $request)
    {
        $limit = $request->query('limit', 12);
        $videos = Video::inRandomOrder()->take($limit)->get();

        // Format response (adjust fields as needed)
        $data = $videos->map(function ($video) {
            $user = Auth::guard('sanctum')->user(); // returns user object or null
            $userId = $user ? $user->id : null;
            return [
                'id' => $video->id,
                'title' => $video->title,
                'publisher' => $video->publisher,
                'url' => asset('storage/' . $video->video),
                'profile' => asset('images/' . $video->user->profile),
                'likes_count' => $video->likes()->count(),
                'shares_count' => $video->share()->count(),
                'comments_count' => $video->comment()->count(),
                'books_count' => $video->bookmark()->count(),
                'username' => '@' . $video->user->username,
                'tags' => $video->tags,
                'genre' => $video->genre,
                'pg' => $video->pg,
                'id' => $video->id,
                'pubid' => $video->user_id,
                'is_following' => $userId
                    ? Following::where('user_id', $userId)
                    ->where('follow_id', $video->user_id)
                    ->exists()
                    : false,
            ];
        });

        return response()->json($data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'tags'        => 'nullable|string',
            'description' => 'nullable|string',
            'publisher'   => 'nullable|string|max:400',
            'producer'    => 'nullable|string|max:400',
            'genre'       => 'nullable|string|max:400',
            'pg'          => 'nullable|string|max:400',
            'video'       => 'required|file|mimes:mp4,mov,avi,mkv|max:200000',
        ]);
        $user = auth('sanctum')->user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        // Save video file
        $path = $request->file('video')->store('videos', 'public');

        // Save record
        $video = Video::create([
            'user_id'     => $user->id,
            'title'       => $request->title,
            'tags'        => $request->tags,
            'description' => $request->description,
            'publisher'   => $request->publisher,
            'producer'    => $request->producer,
            'genre'       => $request->genre,
            'pg'          => $request->pg,
            'video'       => $path,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Video uploaded successfully',
            'data'    => $video
        ], 201);
    }

    public function toggleLike(Request $request, Video $video)
    {
        $user = $request->user();

        // Check if the user already liked this video
        $existingLike = Like::where('video_id', $video->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existingLike) {
            // User already liked → remove like
            $existingLike->delete();
            $liked = false;
        } else {
            // User has not liked → create like
            Like::create([
                'video_id' => $video->id,
                'user_id' => $user->id,
            ]);
            $liked = true;
        }

        // Return updated like count
        $likeCount = $video->likes()->count();

        return response()->json([
            'success' => true,
            'liked' => $liked,
            'likes_count' => $likeCount,
        ]);
    }

    public function toggleBookmark($id)
    {
        $user = auth('sanctum')->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $video = Video::findOrFail($id);

        $bookmark = $video->bookmark()->where('user_id', $user->id)->first();

        if ($bookmark) {
            // Remove bookmark
            $bookmark->delete();
            $bookmarked = false;
        } else {
            // Add bookmark
            $video->bookmark()->create(['user_id' => $user->id]);
            $bookmarked = true;
        }

        return response()->json([
            'success' => true,
            'bookmarked' => $bookmarked,
            'bookmarks_count' => $video->bookmark()->count()
        ]);
    }
    public function allComment(Video $video)
    {
        $comments = Comment::with('user')
            ->where('video_id', $video->id)
            ->orderBy('created_at', 'desc')
            ->get();
        return response()->json($comments);
    }

    public function toggleLikeComment(Comment $comment)
    { {
            $user = Auth::user();

            // For simplicity, we can store likes in a pivot table or json column
            // Here we just increment/decrement for demo
            $comment->likes = $comment->likes + 1; // toggle logic can be improved
            $comment->save();

            return response()->json([
                'success' => true,
                'likes_count' => $comment->likes,
            ]);
        }
    }
    public function storeComment(Request $request, Video $video)
    {
        $request->validate(['comment' => 'required|string|max:500']);
        $user = Auth::user();

        $comment = Comment::create([
            'user_id' => $user->id,
            'video_id' => $video->id,
            'comment' => $request->comment,
            'likes' => 0,
        ]);

        // Update video comment count (optional)
        $video->comment()->count();

        return response()->json([
            'success' => true,
            'comment' => $comment,
            'comments_count' => $video->comment()->count(),
        ]);
    }
    public function share(Request $request, Video $video)
    {
        $user = Auth::user();

        // Check if user already shared
        $existingShare = Share::where('video_id', $video->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existingShare) {
            return response()->json([
                'success' => false,
                'message' => 'Already shared',
                'shares_count' => $video->share()->count()
            ]);
        }

        // Create new share
        Share::create([
            'video_id' => $video->id,
            'user_id' => $user->id
        ]);

        return response()->json([
            'success' => true,
            'shares_count' => $video->share()->count()
        ]);
    }
  // Creatorcontroller.php
public function searchVideos(Request $request) {
    $query = $request->query('q');
    $user = Auth::guard('sanctum')->user();
    $userId = $user ? $user->id : null;

    $videos = Video::where('title','like',"%{$query}%")
                   ->orWhere('tags','like',"%{$query}%")
                   ->get();

    $data = $videos->map(function($video) use ($userId) {
        return [
            'id' => $video->id,
            'title' => $video->title,
            'publisher' => $video->publisher,
            'url' => asset('storage/'.$video->video),
            'profile' => asset('images/'.$video->user->profile),
            'likes_count' => $video->likes()->count(),
            'shares_count' => $video->share()->count(),
            'comments_count' => $video->comment()->count(),
            'books_count' => $video->bookmark()->count(),
            'username' => '@'.$video->user->username,
            'tags' => $video->tags,
            'genre' => $video->genre,
            'pg' => $video->pg,
            'pubid' => $video->user_id,
            'is_following' => $userId
                ? Following::where('user_id', $userId)
                    ->where('follow_id', $video->user_id)
                    ->exists()
                : false,
        ];
    });

    return response()->json($data);
}

}


