<x-app-layout>
    <div class="p-6" dir="rtl">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 border-r-4 border-[#ddb033] pr-3 font-tajawal">إدارة المقالات والعبر</h1>
                <p class="text-sm text-gray-500 mt-1 font-tajawal">يمكنك إضافة، تعديل أو حذف المقالات المنشورة على الموقع.</p>
            </div>
            <a href="{{ route('articles.create') }}" class="bg-[#ddb033] hover:bg-[#c49a2d] text-white px-6 py-2 rounded-lg font-bold shadow-md transition-all flex items-center">
                <i class="fas fa-plus ml-2"></i> إضافة مقال جديد
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-right border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="p-4 font-bold text-gray-600 text-sm">الصورة</th>
                        <th class="p-4 font-bold text-gray-600 text-sm">عنوان المقال</th>
                        <th class="p-4 font-bold text-gray-600 text-sm">الكاتب</th>
                        <th class="p-4 font-bold text-gray-600 text-sm">تاريخ النشر</th>
                        <th class="p-4 font-bold text-gray-600 text-sm text-center">العمليات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($articles as $article)
                    <tr class="hover:bg-gray-50/50 transition-colors group">
                        <td class="p-4">
                            <a href="{{ route('articles.show', $article->id) }}" class="block w-16 h-12 overflow-hidden rounded-lg shadow-sm transform group-hover:scale-105 transition duration-300">
                                @if($article->image)
                                    <img src="{{ asset('storage/' . $article->image) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-gray-100 flex items-center justify-center text-gray-400">
                                        <i class="fas fa-newspaper"></i>
                                    </div>
                                @endif
                            </a>
                        </td>
                        <td class="p-4">
                            <a href="{{ route('articles.show', $article->id) }}" class="font-bold text-gray-700 hover:text-[#ddb033] transition-colors block font-tajawal">
                                {{ $article->title }}
                            </a>
                        </td>
                        <td class="p-4 text-gray-600">
                            <span class="flex items-center text-sm">
                                <i class="fas fa-user-circle ml-2 text-gray-300"></i>
                                {{ $article->user->name ?? 'غير معروف' }}
                            </span>
                        </td>
                        <td class="p-4 text-sm text-gray-400">
                            {{ $article->created_at->format('Y/m/d') }}
                        </td>
                        <td class="p-4">
                            <div class="flex justify-center items-center space-x-reverse space-x-2">
                                <a href="{{ route('articles.show', $article->id) }}" class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition" title="عرض المقال">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <a href="{{ route('articles.edit', $article->id) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="تعديل">
                                    <i class="fas fa-edit">تعديل</i>
                                </a>
                                
                                <form action="{{ route('articles.destroy', $article->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا المقال نهائياً؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition" title="حذف">
                                        <i class="fas fa-trash">حذف</i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-12 text-center text-gray-400 font-tajawal">
                            <i class="fas fa-newspaper text-5xl mb-4 block opacity-20"></i>
                            لا توجد مقالات منشورة حالياً.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6 shadow-sm">
            {{ $articles->links() }}
        </div>
    </div>
</x-app-layout>