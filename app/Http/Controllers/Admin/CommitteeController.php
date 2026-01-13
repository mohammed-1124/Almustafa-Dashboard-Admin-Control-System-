<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CommitteeMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CommitteeController extends Controller
{
    public function index() {
        $members = CommitteeMember::orderBy('sort_order')->get();
        return view('admin.committees.index', compact('members'));
    }
 // لعرض صفحة التعديل
public function edit($id)
{
    $member = \App\Models\CommitteeMember::findOrFail($id);
    return view('admin.committees.edit', compact('member'));
}

// لتحديث البيانات في قاعدة البيانات
public function update(Request $request, $id)
{
    $member = CommitteeMember::findOrFail($id);

    // التحقق من البيانات
    $validatedData = $request->validate([
        'name'         => 'required|string|max:255',
        'position'     => 'required|string|max:255',
        'role'         => 'required|string',
        'degree'       => 'nullable|string', // تأكد أنها nullable
        'achievements' => 'nullable|string',
        'image'        => 'nullable|image|max:2048',
    ]);

    // معالجة الصورة
    if ($request->hasFile('image')) {
        if ($member->image) {
            Storage::disk('public')->delete($member->image);
        }
        $validatedData['image'] = $request->file('image')->store('committee', 'public');
    }

    // التحديث باستخدام ?? لتجنب خطأ Undefined Index
    $member->update([
        'name'       => $validatedData['name'],
        'position'   => $validatedData['position'],
        'role'       => $validatedData['role'],
        'degree'     => $request->degree ?? $member->degree, // حل الأمان هنا
        'bio'        => $request->achievements ?? $member->bio,
        'image'      => $validatedData['image'] ?? $member->image,
    ]);

    return redirect()->route('committees.index')->with('success', 'تم التحديث بنجاح');
}

    public function create()
{
    // عرض صفحة إنشاء عضو جديد
    return view('admin.committees.create');
}
   public function store(Request $request)
{
    // 1. التحقق من صحة البيانات المدخلة
    $validatedData = $request->validate([
        'name'         => 'required|string|max:255',
        'position'     => 'required|string|max:255',
        'role'         => 'required|string',
        'degree'       => 'nullable|string|max:255',
        'achievements' => 'nullable|string',
        'image'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // حد أقصى 2 ميجا
    ], [
        // رسائل خطأ مخصصة بالعربي
        'name.required'     => 'يرجى إدخال اسم العضو',
        'position.required' => 'يرجى إدخال المنصب الأكاديمي',
        'image.image'       => 'الملف المرفوع يجب أن يكون صورة',
        'image.max'         => 'حجم الصورة يجب ألا يتجاوز 2 ميجابايت',
    ]);

    // 2. معالجة رفع الصورة (إذا وجدت)
    if ($request->hasFile('image')) {
        // تخزين الصورة في مجلد public/storage/committee
        $path = $request->file('image')->store('committee', 'public');
        $validatedData['image'] = $path;
    }

    // 3. تخزين البيانات في قاعدة البيانات
    \App\Models\CommitteeMember::create([
        'name'         => $validatedData['name'],
        'position'     => $validatedData['position'],
        'role'         => $validatedData['role'],
        'degree'       => $validatedData['degree'] ?? null,
        'bio'          => $validatedData['achievements'] ?? null, // ربط حقل الإنجازات بـ bio في قاعدة البيانات
        'image'        => $validatedData['image'] ?? null,
        'sort_order'   => \App\Models\CommitteeMember::count() + 1, // ترتيب تلقائي
    ]);

    // 4. إعادة التوجيه مع رسالة نجاح
    return redirect()->route('committees.index')->with('success', 'تم إضافة عضو اللجنة بنجاح');
}

public function show($id)
{
    $member = \App\Models\CommitteeMember::findOrFail($id);
    return view('admin.committees.show', compact('member'));
}

public function destroy($id)
{
    // 1. البحث عن العضو أو إظهار خطأ 404 إذا لم يوجد
    $member = \App\Models\CommitteeMember::findOrFail($id);

    // 2. التحقق من وجود صورة وحذفها من المجلد الفيزيائي
    if ($member->image) {
        // حذف الصورة من مسار storage/app/public/committee
        \Illuminate\Support\Facades\Storage::disk('public')->delete($member->image);
    }

    // 3. حذف سجل العضو من قاعدة البيانات
    $member->delete();

    // 4. العودة لصفحة الجدول مع رسالة تأكيد
    return redirect()->route('committees.index')->with('success', 'تم حذف عضو اللجنة العلمية وكافة بياناته بنجاح');
}
}