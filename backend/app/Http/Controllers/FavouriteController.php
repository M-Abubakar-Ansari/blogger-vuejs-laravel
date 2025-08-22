<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FavouriteModel;
use App\Models\AccountModel;
use App\Models\blogsModel;

class FavouriteController extends Controller
{
    public function index()
    {
        return response()->json(FavouriteModel::all());
    }
    public function addFav(Request $request)
    {
        try {
            $uid = AccountModel::where('name', $request->name)->value('id');
            $bid = blogsModel::where('title', $request->title)->value('id');

            if (!$uid) {
                return response()->json(['message' => 'User not found'], 404);
            }

            if (!$bid) {
                return response()->json(['message' => 'Blog not found'], 404);
            }

            $exists = FavouriteModel::where('user_id', $uid)
                ->where('blog_id', $bid)
                ->exists();

            if (!$exists) {
                FavouriteModel::create([
                    'user_id' => $uid,
                    'blog_id' => $bid
                ]);
            }

            $allFavBlogs = blogsModel::whereIn(
                'id',
                FavouriteModel::where('user_id', $uid)->pluck('blog_id')
            )->get();

            return response()->json([
                'message' => $exists ? 'Already in favourites' : 'Added to favourites!',
                'favs' => $allFavBlogs
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Something went wrong',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    public function getfavsofuser($user)
    {
        $uid = AccountModel::where('name', $user)->value('id');
        $allFavBlogs = blogsModel::whereIn(
            'id',
            FavouriteModel::where('user_id', $uid)->pluck('blog_id')
        )->get();
        return response()->json(
            [
                'favs' => $allFavBlogs
            ]
        );
    }
}
