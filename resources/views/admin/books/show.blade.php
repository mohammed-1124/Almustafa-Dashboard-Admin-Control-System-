<x-app-layout>
    <div class="p-6 max-w-5xl mx-auto" dir="rtl">
        <div class="flex justify-between items-center mb-6">
            <a href="{{ route('books.index') }}" class="flex items-center text-gray-600 hover:text-gray-900 transition">
                <i class="fas fa-arrow-right ml-2"></i>
                <span>العودة للمكتبة</span>
            </a>
            <div class="flex space-x-reverse space-x-3">
                <a href="{{ route('books.edit', $book->id) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-blue-700 transition">
                    <i class="fas fa-edit ml-2"></i> تعديل الكتاب
                </a>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="md:flex">
                <div class="md:w-1/3 bg-gray-50 p-8 flex justify-center items-center border-l">
                    <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="w-64 shadow-2xl rounded-lg object-cover transform hover:scale-105 transition duration-300">
                </div>

                <div class="md:w-2/3 p-8 text-right">
                    <div class="mb-4">
                        <span class="bg-[#ddb033]/10 text-[#ddb033] px-3 py-1 rounded-full text-xs font-bold uppercase">
                            {{ $book->category == 'children' ? 'فئة الأطفال' : 'فئة الشباب' }}
                        </span>
                    </div>
                    
                    <h1 class="text-3xl font-bold text-gray-800 mb-4">{{ $book->title }}</h1>
                    
                    <div class="flex items-center text-gray-500 mb-6">
                        <i class="fas fa-user-edit ml-2"></i>
                        <span>المؤلف: {{ $book->author }}</span>
                    </div>

                    <div class="space-y-4">
                        <h3 class="text-lg font-bold text-gray-700 border-b pb-2">عن الكتاب:</h3>
                        <p class="text-gray-600 leading-relaxed">
                            {{ $book->description ?: 'لا يوجد وصف متاح لهذا الكتاب حالياً.' }}
                        </p>
                    </div>

                    <div class="mt-10 p-4 bg-yellow-50 rounded-xl border border-yellow-100">
                        <p class="text-sm text-yellow-800">
                            <i class="fas fa-info-circle ml-2"></i>
                            هذه المعاينة توضح كيف يظهر الكتاب في لوحة التحكم. تأكد من صحة البيانات قبل النشر النهائي على الموقع الرئيسي.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>