<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BlogsModel;
use App\Models\AccountModel;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class blogsController extends Controller
{
    public function index()
    {
        return response()->json(BlogsModel::all());
    }
    public function save(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'author'    => 'required|string',
                'title'     => 'required|string',
                'blog_text' => 'required|string|min:255',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => $validator->errors(),
                ], 422);
            }

            $existing = BlogsModel::where('title', $request->title)->first();

            if ($existing) {
                if ($existing->author === $request->author) {
                    $existing->update([
                        'blog_text' => $request->blog_text,
                    ]);

                    return response()->json([
                        'message' => 'Blog post updated successfully',
                        'blog'    => $existing,
                    ], 200);
                } else {
                    return response()->json([
                        'message' => 'Title already taken by another author',
                    ], 409);
                }
            }
            $blog = BlogsModel::create([
                'author'      => $request->author,
                'title'       => $request->title,
                'blog_text'   => $request->blog_text,
                'catagory'    => '',
                'description' => '',
                'readings'    => 0,
                'likes'       => 0,
                'status'      => 'draft',
            ]);

            return response()->json([
                'message' => 'Blog post created successfully',
                'blog'    => $blog,
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Something went wrong',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
    public function publish(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'author'      => 'required|string',
                'title'       => 'required|string',
                'blog_text'   => 'required|string|min:255',
                'description' => 'nullable|string',
                'catagory'    => 'required|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'message' => $validator->errors(),
                ], 422);
            }

            $blog = BlogsModel::where('title', $request->title)
                            ->where('author', $request->author)
                            ->first();

            if (!$blog) {
                return response()->json([
                    'message' => 'Blog not found or not owned by author',
                ], 404);
            }
            $blog->update([
                'blog_text'   => $request->blog_text,
                'catagory'    => $request->catagory,
                'description' => $request->description ?? $blog->description,
                'status'      => 'published',
            ]);

            return response()->json([
                'message' => 'Blog post published successfully',
                'blog'    => $blog,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Something went wrong',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
    public function search($query = '')
    {
        $blogs = BlogsModel::where('status', 'published');

        if ($query) {
            $blogs->where(function ($q) use ($query) {
                $q->where('title', 'ILIKE', "%{$query}%")
                ->orWhere('description', 'ILIKE', "%{$query}%")
                ->orWhere('author', 'ILIKE', "%{$query}%")
                ->orWhere('blog_text', 'ILIKE', "%{$query}%")
                ->orWhere('catagory', 'ILIKE', "%{$query}%");
            });
        }

        $blogs = $blogs->orderBy('likes', 'desc')->orderBy('readings', 'desc')->get();

        return response()->json(['results' => $blogs], 200);
    }
    public function get_blog($title)
    {
        $title = trim($title); 

        $blog = BlogsModel::whereRaw('LOWER(title) = ?', [strtolower($title)])->first();

        if ($blog) {
            return response()->json([
                'blog' => $blog,
                'message' => 'Blog found!'
            ], 200);
        } else {
            return response()->json([
                'blog' => null,
                'message' => 'Blog not found'
            ], 404);
        }
    }
    public function get_author_blogs($author)
    {
        try {
            $author = trim($author);
            $blogs = BlogsModel::where('author', $author)->get();
            if ($blogs->isEmpty()) {
                return response()->json([
                    'blogs' => [],
                    'message' => 'No blogs found for this author'
                ], 404);
            }
            return response()->json([
                'blogs' => $blogs,
                'count' => $blogs->count(),
                'message' => 'Blogs retrieved successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Something went wrong',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
    public function update_views(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'blog' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors(),
            ], 422);
        }

        $uid = AccountModel::where('name', $request->name)->value('id');
        $bid = BlogsModel::where('title', $request->blog)->value('id');

        if (!$uid || !$bid) {
                return response()->json(['message' => 'Guest view ignored'], 200);
        }

        try {
            $alreadyViewed = DB::table('blog_views')
                ->where('user_id', $uid)
                ->where('blog_id', $bid)
                ->exists();

            if (!$alreadyViewed) {
                DB::table('blog_views')->insert([
                    'user_id' => $uid,
                    'blog_id' => $bid,
                ]);

                BlogsModel::where('id', $bid)->increment('readings');
            }

            return response()->json(['message' => 'View recorded successfully'], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Something went wrong',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
    public function update_likes(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'blog' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors(),
            ], 422);
        }

        $uid = AccountModel::where('name', $request->name)->value('id');
        $bid = BlogsModel::where('title', $request->blog)->value('id');

        if (!$uid || !$bid) {
                return response()->json(['message' => 'Guest like ignored'], 200);
        }

        try {
            $alreadyViewed = DB::table('blog_likes')
                ->where('user_id', $uid)
                ->where('blog_id', $bid)
                ->exists();

            if (!$alreadyViewed) {
                DB::table('blog_likes')->insert([
                    'user_id' => $uid,
                    'blog_id' => $bid,
                ]);
                BlogsModel::where('id', $bid)->increment('likes');
            } else {
                DB::table('blog_likes')
                    ->where('user_id', $uid)
                    ->where('blog_id', $bid)
                    ->delete();

                BlogsModel::where('id', $bid)->decrement('likes');
            }
            $newLikes = BlogsModel::where('id', $bid)->value('likes');
            return response()->json(['message' => 'Like recorded successfully',
                                    'likes' => $newLikes], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Something went wrong',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
}
