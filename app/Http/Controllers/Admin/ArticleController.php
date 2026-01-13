<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
       
    $articles = Article::with('user')->latest()->paginate(10);

   
    return view('admin.articles.index', compact('articles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin.articles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $data = $request->validate([
        'title' => 'required|string|max:255',
        'content' => 'required',
        'image' => 'nullable|image',
    ]);

    if($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('articles', 'public');
    }

    $data['user_id'] = auth()->id(); // ربط المقال بالمدير الحالي

    Article::create($data);

    return redirect()->route('articles.index')->with('success', 'تم نشر المقال بنجاح');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
       
    // جلب المقال مع بيانات الكاتب (المستخدم الذي أنشأه)
    $article = Article::with('user')->findOrFail($id);
    return view('admin.articles.show', compact('article'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $article = Article::findOrFail($id);
        return view('admin.articles.edit',compact('article'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
       $article = Article::findOrFail($id);

    // التحقق...
    $data = $request->validate([
        'title'   => 'required|string|max:255',
        'content' => 'required',
        'image'   => 'nullable|image|max:2048',
    ]);

    // معالجة الصورة...
    if ($request->hasFile('image')) {
        if ($article->image) \Storage::disk('public')->delete($article->image);
        $data['image'] = $request->file('image')->store('articles', 'public');
    }

    // التحديث باستخدام المصفوفة المباشرة (هذا سيحل مشكلة الـ Protected)
    $article->update($data);

    return redirect()->route('articles.index')->with('success', 'تم التحديث بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $article = Article::findOrFail($id);

    // حذف ملف الصورة من السيرفر قبل حذف السجل
    if ($article->image && \Storage::disk('public')->exists($article->image)) {
        \Storage::disk('public')->delete($article->image);
    }

    $article->delete();

    return redirect()->route('articles.index')->with('success', 'تم حذف المقال وملف الصورة التابع له');
    }
}
