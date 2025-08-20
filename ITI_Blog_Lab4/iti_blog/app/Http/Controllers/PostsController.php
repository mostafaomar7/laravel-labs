<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class PostsController extends Controller
{
    public function index()
    {
        $postsFromDB = Post::with('user')->orderBy('created_at')->paginate(10);

        $newPostsCount = 0;
        $timestamps = Cache::get('new_posts', []);

        if (!empty($timestamps)) {
            $timestamps = array_filter($timestamps, fn($time) => Carbon::parse($time)->diffInSeconds(Carbon::now()) <= 60);
            $newPostsCount = count($timestamps);
        }

        return view('test', ['posts' => $postsFromDB, 'newPostsCount' => $newPostsCount]);
    }
}
