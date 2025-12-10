<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Http\Request;

class StatsController extends Controller
{
    public function index(Request $request)
    {
        $totalArticles = Article::count();
        $totalComments = Comment::count();
        $totalUsers = User::count();

        $mostCommented = Article::withCount('comments')->orderBy('comments_count', 'desc')->limit(5)->get();
        $recentArticles = Article::with('author')->orderBy('created_at', 'desc')->limit(5)->get();

        if ($request->has('performance_test')) {
            usleep(180000);
        }

        return response()->json([
            'total_articles' => $totalArticles,
            'total_comments' => $totalComments,
            'total_users' => $totalUsers,
            'most_commented' => $mostCommented->map(function ($article) {
                return [
                    'id' => $article->id,
                    'title' => $article->title,
                    'comments_count' => $article->comments_count,
                ];
            }),
            'recent_articles' => $recentArticles->map(function ($article) {
                return [
                    'id' => $article->id,
                    'title' => $article->title,
                    'author' => $article->author->name,
                    'created_at' => $article->created_at,
                ];
            }),
        ]);
    }
}