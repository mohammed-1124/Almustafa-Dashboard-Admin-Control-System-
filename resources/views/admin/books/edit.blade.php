<x-app-layout>
    <div class="p-6 max-w-4xl mx-auto" dir="rtl">
        <div class="bg-white p-8 rounded-xl shadow-lg border border-gray-100 text-right">
            <h2 class="text-2xl font-bold mb-6 text-gray-800 border-r-4 border-[#ddb033] pr-3">تعديل بيانات الكتاب: {{ $book->title }}</h2>
            
            <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block font-bold text-gray-700 mb-2">عنوان الكتاب</label>
                        <input type="text" name="title" value="{{ old('title', $book->title) }}" class="w-full rounded-lg border-gray-300 focus:ring-[#ddb033]" required>
                    </div>

                    <div>
                        <label class="block font-bold text-gray-700 mb-2">الفئة المستهدفة</label>
                        <select name="category" class="w-full rounded-lg border-gray-300">
                            <option value="children" {{ $book->category == 'children' ? 'selected' : '' }}>الأطفال</option>
                            <option value="youth" {{ $book->category == 'youth' ? 'selected' : '' }}>الشباب</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-gray-700 mb-2">وصف الكتاب</label>
                    <textarea name="description" rows="4" class="w-full rounded-lg border-gray-300">{{ old('description', $book->description) }}</textarea>
                </div>

                <div class="flex items-center gap-6 p-4 bg-gray-50 rounded-lg">
                    <div class="shrink-0">
                        <p class="text-xs text-gray-400 mb-2">الغلاف الحالي:</p>
                        <img src="{{ asset('storage/' . $book->cover_image) }}" class="w-20 h-28 object-cover rounded shadow">
                    </div>
                    <div class="flex-1">
                        <label class="block font-bold text-gray-700 mb-2">تغيير الغلاف (اختياري)</label>
                        <input type="file" name="cover_image" class="w-full p-2 border border-dashed border-gray-300 rounded-lg">
                    </div>
                </div>

                <div class="flex justify-end gap-4 pt-4">
                    <button type="submit" class="bg-[#ddb033] text-white px-10 py-2 rounded-lg font-bold hover:bg-[#c49a2d]">تحديث البيانات</button>
                    <a href="{{ route('books.index') }}" class="bg-gray-100 text-gray-700 px-8 py-2 rounded-lg font-bold">رجوع</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>