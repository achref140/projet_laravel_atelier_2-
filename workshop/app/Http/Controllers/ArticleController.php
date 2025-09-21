<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = [
            [
                'title' => 'Introduction to Laravel',
                'author' => 'John Doe',
                'content' => 'This is an introductory article about Laravel framework.'
            ],
            [
                'title' => 'Building APIs with Laravel',
                'author' => 'Jane Smith',
                'content' => 'Learn how to create robust APIs using Laravel.'
            ],
            [
                'title' => 'Laravel Best Practices',
                'author' => 'Alex Johnson',
                'content' => 'Discover the best practices for Laravel development.'
            ],
        ];

        return view('articles', compact('articles'));
    }
}