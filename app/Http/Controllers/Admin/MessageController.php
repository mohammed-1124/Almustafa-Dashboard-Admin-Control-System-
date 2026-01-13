<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        // عرض الرسائل الأحدث أولاً مع الترقيم
        $messages = ContactMessage::latest()->paginate(10);
        return view('admin.messages.index', compact('messages'));
    }

    /**
   

    
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $message = ContactMessage::findOrFail($id);
        
        // بمجرد فتح الرسالة، نعتبرها "مقروءة"
        $message->update(['is_read' => true]);
        
        return view('admin.messages.show', compact('message'));
    }

    /**
     * Show the form for editing the specified resource.
     */
  
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $message = ContactMessage::findOrFail($id);
        $message->delete();
        return redirect()->route('messages.index')->with('success', 'تم حذف الرسالة بنجاح');
    }
}
