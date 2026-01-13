<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quote;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $quotes = Quote::latest()->paginate(12);
        return view('admin.gallery.index', compact('quotes'));
    }

    /**
     * Show the form for creating a new resource.
     */

    public function approve($id)
    {
        $quote = Quote::findOrFail($id);
        $quote->update(['is_approved' => true]);

        return back()->with('success', 'تمت الموافقة على الرسالة ونشرها في الجدارية.');
    }

    // دالة التمييز ليظهر في "featured-slider"
    public function feature($id)
    {
        $quote = Quote::findOrFail($id);
        // تبديل الحالة: إذا كانت مميزة يلغيها والعكس
        $quote->update(['is_featured' => !$quote->is_featured]);

        return back()->with('success', 'تم تحديث حالة تمييز الرسالة.');
    }
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $quote = Quote::findOrFail($id);
        $quote->delete();

        return back()->with('success', 'تم حذف الرسالة نهائياً.');
    }
}
