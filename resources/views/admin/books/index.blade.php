<x-app-layout>
    <div class="p-6" dir="rtl">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">إدارة الكتب</h1>
            <a href="{{ route('books.create') }}" class="bg-[#ddb033] hover:bg-[#c49a2d] text-white px-5 py-2 rounded-lg font-bold transition">
                <i class="fas fa-plus ml-2"></i> إضافة كتاب جديد
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <table class="w-full text-right">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="p-4 font-bold text-gray-600">الغلاف</th>
                        <th class="p-4 font-bold text-gray-600">العنوان</th>
                        <th class="p-4 font-bold text-gray-600">الكاتب</th>
                        <th class="p-4 font-bold text-gray-600">الفئة</th>
                        <th class="p-4 font-bold text-gray-600">العمليات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($books as $book)
                    <tr class="hover:bg-gray-50 transition group">
                        <td class="p-4">
                            <a href="{{ route('books.show', $book->id) }}" class="block w-12 h-16 overflow-hidden rounded shadow-sm hover:ring-2 hover:ring-[#ddb033] transition">
                                <img src="{{ Storage::url($book->cover_image) }}" class="w-full h-full object-cover">
                            </a>
                        </td>
                        <td class="p-4">
                            <a href="{{ route('books.show', $book->id) }}" class="font-bold text-gray-700 hover:text-[#ddb033] transition">
                                {{ $book->title }}
                            </a>
                        </td>
                        <td class="p-4">
                            {{ $book->author }}
                        </td>
                        <td class="p-4">
                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $book->category == 'children' ? 'bg-yellow-100 text-yellow-700' : 'bg-blue-100 text-blue-700' }}">
                                {{ $book->category == 'children' ? 'أطفال' : 'شباب' }}
                            </span>
                        </td>
                        <td class="p-4">
                            <div class="flex space-x-reverse space-x-2">
                                <a href="{{ route('books.show', $book->id) }}" class="p-2 text-green-600 hover:bg-green-50 rounded-lg" title="عرض التفاصيل">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <a href="{{ route('books.edit', $book->id) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg" title="تعديل">
                                    <i class="fas fa-edit">تعديل</i>
                                </a>

                                <form action="{{ route('books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد؟')">
                                    @csrf @method('DELETE')
                                    <button class="p-2 text-red-600 hover:bg-red-50 rounded-lg" title="حذف">
                                        <i class="fas fa-trash">حذف</i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>