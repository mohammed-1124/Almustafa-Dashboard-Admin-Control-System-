<x-app-layout>
    <div class="p-6 max-w-5xl mx-auto" dir="rtl">
        <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-200">
            <h2 class="text-2xl font-bold mb-6 border-r-4 border-[#ddb033] pr-3 text-right text-gray-800">نشر مقال جديد</h2>
            
            <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6 text-right">
                @csrf
                <div>
                    <label class="block font-bold text-gray-700 mb-2">عنوان المقال</label>
                    <input type="text" name="title" value="{{ old('title') }}" class="w-full rounded-lg border-gray-300 focus:ring-[#ddb033]" required>
                </div>

                <div>
                    <label class="block font-bold text-gray-700 mb-2">محتوى المقال</label>
                    <textarea name="content" rows="10" class="w-full rounded-lg border-gray-300 focus:ring-[#ddb033]">{{ old('content') }}</textarea>
                </div>

                <div>
                    <label class="block font-bold text-gray-700 mb-2">صورة المقال</label>
                    <input type="file" name="image" class="w-full p-2 border border-dashed border-gray-300 rounded-lg">
                </div>

                <div class="flex justify-end gap-4">
                    <button type="submit" class="bg-[#ddb033] text-white px-8 py-2 rounded-lg font-bold hover:bg-[#c49a2d] transition">نشر الآن</button>
                    <a href="{{ route('articles.index') }}" class="bg-gray-100 text-gray-700 px-8 py-2 rounded-lg font-bold">إلغاء</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>