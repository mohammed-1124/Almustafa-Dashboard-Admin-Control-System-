<x-app-layout>
    <div class="p-6 font-tajawal" dir="rtl">
        <div class="max-w-4xl mx-auto">
            <div class="flex items-center gap-2 mb-6 text-gray-600">
                <a href="{{ route('committees.index') }}" class="hover:text-amber-600">إدارة اللجنة</a>
                <i class="fas fa-chevron-left text-xs"></i>
                <span class="font-bold text-gray-800">إضافة عضو جديد</span>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-50 bg-gray-50/50">
                    <h2 class="text-xl font-bold text-gray-800">بيانات عضو اللجنة العلمية</h2>
                    <p class="text-sm text-gray-500">أدخل البيانات كما تظهر في صفحة "الإشراف واللجنة العلمية"</p>
                </div>

                <form action="{{ route('committees.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">اسم العضو *</label>
                            <input type="text" name="name" class="w-full rounded-xl border-gray-200 focus:border-amber-500 focus:ring-amber-500" placeholder="مثال: د. محمد أحمد العبيدي" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">الدور في اللجنة *</label>
                            <select name="role" class="w-full rounded-xl border-gray-200 focus:border-amber-500 focus:ring-amber-500">
                                <option value="رئيس اللجنة">رئيس اللجنة</option>
                                <option value="عضو اللجنة">عضو اللجنة</option>
                                <option value="المشرف العام">المشرف العام</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">المنصب الأكاديمي *</label>
                            <input type="text" name="position" class="w-full rounded-xl border-gray-200 focus:border-amber-500 focus:ring-amber-500" placeholder="مثال: أستاذ السيرة النبوية - جامعة الملك سعود" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">الدرجة العلمية</label>
                            <input type="text" name="degree" class="w-full rounded-xl border-gray-200 focus:border-amber-500 focus:ring-amber-500" placeholder="مثال: دكتوراه في السيرة النبوية">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">نبذة أو إنجازات (تظهر تحت الاسم)</label>
                        <textarea name="achievements" rows="3" class="w-full rounded-xl border-gray-200 focus:border-amber-500 focus:ring-amber-500" placeholder="مثال: مؤلف 7 كتب في السيرة"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">الصورة الشخصية</label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl">
                            <div class="space-y-1 text-center">
                                <i class="fas fa-image text-gray-400 text-3xl mb-3"></i>
                                <div class="flex text-sm text-gray-600">
                                    <label for="file-upload" class="relative cursor-pointer bg-white rounded-md font-medium text-amber-600 hover:text-amber-500 focus-within:outline-none">
                                        <span>ارفع صورة العضو</span>
                                        <input id="file-upload" name="image" type="file" class="sr-only">
                                    </label>
                                </div>
                                <p class="text-xs text-gray-500">PNG, JPG حتى 2MB</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-50">
                        <a href="{{ route('committees.index') }}" class="px-6 py-2 rounded-xl border border-gray-200 text-gray-600 hover:bg-gray-50 transition">إلغاء</a>
                        <button type="submit" class="px-6 py-2 rounded-xl bg-amber-600 text-white hover:bg-amber-700 shadow-lg shadow-amber-200 transition">حفظ العضو</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>