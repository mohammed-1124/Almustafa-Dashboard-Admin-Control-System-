<x-app-layout>
    <div class="p-6 font-tajawal" dir="rtl">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">إحصائيات المنصة العامة</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-2xl shadow-sm border-r-4 border-blue-500 transition-transform hover:scale-105">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">إجمالي الكتب</p>
                        <h3 class="text-3xl font-bold text-gray-800">{{ $stats['books_count'] }}</h3>
                    </div>
                    <div class="bg-blue-50 p-3 rounded-full text-blue-500">
                        <i class="fas fa-book-open text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border-r-4 border-emerald-500 transition-transform hover:scale-105">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">المقالات والدروس</p>
                        <h3 class="text-3xl font-bold text-gray-800">{{ $stats['articles_count'] }}</h3>
                    </div>
                    <div class="bg-emerald-50 p-3 rounded-full text-emerald-500">
                        <i class="fas fa-newspaper text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border-r-4 border-amber-500 transition-transform hover:scale-105">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">رسائل الجدارية</p>
                        <h3 class="text-3xl font-bold text-gray-800">{{ $stats['quotes_count'] }}</h3>
                    </div>
                    <div class="bg-amber-50 p-3 rounded-full text-amber-500">
                        <i class="fas fa-heart text-2xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border-r-4 border-purple-500 transition-transform hover:scale-105">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">رسائل التواصل</p>
                        <h3 class="text-3xl font-bold text-gray-800">{{ $stats['messages_count'] }}</h3>
                    </div>
                    <div class="bg-purple-50 p-3 rounded-full text-purple-500">
                        <i class="fas fa-envelope-open-text text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-lg font-bold text-gray-800">أحدث المشاركات في الجدارية</h2>
                    <a href="{{ route('gallery.index') }}" class="text-sm text-amber-600 hover:underline">عرض الكل</a>
                </div>
                <div class="overflow-x-auto text-right">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-gray-400 border-b border-gray-50">
                                <th class="pb-3 pr-2 font-medium">الزائر</th>
                                <th class="pb-3 font-medium">الرسالة</th>
                                <th class="pb-3 font-medium text-left pl-2">الحالة</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($latest_quotes as $quote)
                            <tr>
                                <td class="py-4 pr-2 font-bold">{{ $quote->visitor_name }}</td>
                                <td class="py-4 text-gray-500 truncate max-w-[200px]">{{ $quote->text }}</td>
                                <td class="py-4 text-left pl-2">
                                    <span class="px-2 py-1 rounded-full text-[10px] {{ $quote->is_approved ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                                        {{ $quote->is_approved ? 'منشور' : 'بانتظار المراجعة' }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
                <h2 class="text-lg font-bold text-gray-800 mb-6">روابط سريعة</h2>
                <div class="space-y-4">
                    <a href="{{ route('books.create') }}" class="flex items-center gap-4 p-4 rounded-xl hover:bg-gray-50 transition border border-transparent hover:border-gray-200">
                        <div class="bg-blue-100 text-blue-600 p-2 rounded-lg"><i class="fas fa-plus"></i></div>
                        <span class="text-sm font-medium">إضافة كتاب جديد</span>
                    </a>
                    <a href="{{ route('articles.create') }}" class="flex items-center gap-4 p-4 rounded-xl hover:bg-gray-50 transition border border-transparent hover:border-gray-200">
                        <div class="bg-emerald-100 text-emerald-600 p-2 rounded-lg"><i class="fas fa-pen"></i></div>
                        <span class="text-sm font-medium">كتابة مقال جديد</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>