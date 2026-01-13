<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Article;
use App\Models\Quote;
use App\Models\ContactMessage;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'books_count' => Book::count(),
            'articles_count' => Article::count(),
            'quotes_count' => Quote::count(),
            'messages_count' => ContactMessage::count(),
        ];

        $latest_quotes = Quote::latest()->take(5)->get();
        
        return view('admin.dashboard', compact('stats', 'latest_quotes'));
    }
}