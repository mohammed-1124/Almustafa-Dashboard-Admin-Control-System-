<x-app-layout>
    <div class="p-6" dir="rtl">
        <div class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow-lg border border-gray-100">
            <h2 class="text-2xl font-bold mb-6 text-gray-800 border-r-4 border-[#ddb033] pr-3">إضافة كتاب جديد</h2>
            
            <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6 text-right">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block font-bold text-gray-700 mb-2">عنوان الكتاب</label>
                        <input type="text" name="title" class="w-full rounded-lg border-gray-300 focus:ring-[#ddb033]" required>
                    </div>
                    <div>
                        <label class="block font-bold text-gray-700 mb-2">الفئة المستهدفة</label>
                        <select name="category" class="w-full rounded-lg border-gray-300">
                            <option value="children">الأطفال</option>
                            <option value="youth">الشباب</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-2">وصف الكتاب</label>
                    <textarea name="description" rows="4" class="w-full rounded-lg border-gray-300"></textarea>
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-2">صورة الغلاف</label>
                    <input type="file" name="cover_image" class="w-full p-2 border border-dashed border-gray-300 rounded-lg">
                </div>
                <div class="flex justify-end gap-4">
                    <button type="submit" class="bg-[#ddb033] text-white px-8 py-2 rounded-lg font-bold hover:bg-[#c49a2d]">حفظ البيانات</button>
                    <a href="{{ route('books.index') }}" class="bg-gray-100 text-gray-700 px-8 py-2 rounded-lg font-bold">إلغاء</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>