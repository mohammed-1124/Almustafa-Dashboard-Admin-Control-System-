<x-app-layout>
    <div class="p-6 max-w-5xl mx-auto" dir="rtl">
        <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-200">
            <h2 class="text-2xl font-bold mb-6 border-r-4 border-blue-600 pr-3 text-right text-gray-800">تعديل المقال</h2>
            
            <form action="{{ route('articles.update', $article->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6 text-right">
                @csrf
                @method('PUT')
                
                <div>
                    <label class="block font-bold text-gray-700 mb-2">عنوان المقال</label>
                    <input type="text" name="title" value="{{ old('title', $article->title) }}" class="w-full rounded-lg border-gray-300 focus:ring-blue-500" required>
                </div>

                <div>
                    <label class="block font-bold text-gray-700 mb-2">محتوى المقال</label>
                    <textarea name="content" rows="10" class="w-full rounded-lg border-gray-300 focus:ring-blue-500">{{ old('content', $article->content) }}</textarea>
                </div>

                <div class="flex items-center gap-6 p-4 bg-gray-50 rounded-lg">
                    @if($article->image)
                    <img src="{{ asset('storage/' . $article->image) }}" class="w-24 h-24 object-cover rounded-lg shadow">
                    @endif
                    <div class="flex-1">
                        <label class="block font-bold text-gray-700 mb-2">تغيير الصورة (اختياري)</label>
                        <input type="file" name="image" class="w-full p-2 border border-dashed border-gray-300 rounded-lg">
                    </div>
                </div>

                <div class="flex justify-end gap-4">
                    <button type="submit" class="bg-[#ddb033] text-white px-8 py-2 rounded-lg font-bold hover:bg-blue-700 transition">تحديث المقال</button>
                    <a href="{{ route('articles.index') }}" class="bg-gray-100 text-gray-700 px-8 py-2 rounded-lg font-bold">إلغاء</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>