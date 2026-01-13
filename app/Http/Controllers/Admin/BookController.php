<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
  public function index()
    {
        $books = Book::latest()->get();
        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        return view('admin.books.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'category'    => 'required',
            'cover_image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'book_file'   => 'required|mimes:pdf|max:20480', // حد أقصى 20 ميجا
        ]);

        // رفع الغلاف
        $coverPath = $request->file('cover_image')->store('books/covers', 'public');
        
        // رفع ملف الـ PDF
        $filePath = $request->file('book_file')->store('books/files', 'public');

        Book::create([
            'title'       => $request->title,
            'author'      => $request->author,
            'category'    => $request->category,
            'description' => $request->description,
            'cover_image' => $coverPath,
            'book_file'   => $filePath,
        ]);

        return redirect()->route('books.index')->with('success', 'تم إضافة الكتاب بنجاح');
    }

    public function show(Book $book)
    {
        return view('admin.books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        return view('admin.books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title'    => 'required|string|max:255',
            'category' => 'required',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'book_file'   => 'nullable|mimes:pdf|max:20480',
        ]);

        $data = $request->only(['title', 'author', 'category', 'description']);

        // تحديث الغلاف إذا تم رفعه
        if ($request->hasFile('cover_image')) {
            Storage::disk('public')->delete($book->cover_image);
            $data['cover_image'] = $request->file('cover_image')->store('books/covers', 'public');
        }

        // تحديث ملف الـ PDF إذا تم رفعه
        if ($request->hasFile('book_file')) {
            Storage::disk('public')->delete($book->book_file);
            $data['book_file'] = $request->file('book_file')->store('books/files', 'public');
        }

        $book->update($data);

        return redirect()->route('books.index')->with('success', 'تم تحديث بيانات الكتاب بنجاح');
    }

    public function destroy(Book $book)
    {
        // حذف الملفات المرتبطة بالكتاب من السيرفر قبل حذف السجل
        Storage::disk('public')->delete([$book->cover_image, $book->book_file]);
        $book->delete();

        return redirect()->route('books.index')->with('success', 'تم حذف الكتاب وملفاته بنجاح');
    }
}
