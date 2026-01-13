<x-app-layout>
    <div class="p-6" dir="rtl">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-800 border-r-4 border-[#ddb033] pr-3 font-tajawal">بريد الزوار</h1>
            <p class="text-sm text-gray-500 mt-1 font-tajawal">استقبل وراجع الرسائل الواردة من مستخدمي الموقع.</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-right border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="p-4 font-bold text-gray-600 text-sm">الحالة</th>
                        <th class="p-4 font-bold text-gray-600 text-sm">المرسل</th>
                        <th class="p-4 font-bold text-gray-600 text-sm">الموضوع</th>
                        <th class="p-4 font-bold text-gray-600 text-sm">التاريخ</th>
                        <th class="p-4 font-bold text-gray-600 text-sm text-center">العمليات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($messages as $msg)
                    <tr class="hover:bg-gray-50/50 transition-colors {{ !$msg->is_read ? 'bg-blue-50/30' : '' }}">
                        <td class="p-4">
                            @if(!$msg->is_read)
                                <span class="bg-red-100 text-red-600 text-[10px] px-2 py-1 rounded-full font-bold">جديدة</span>
                            @else
                                <span class="bg-gray-100 text-gray-400 text-[10px] px-2 py-1 rounded-full font-bold">مقروءة</span>
                            @endif
                        </td>
                        <td class="p-4">
                            <div class="font-bold text-gray-700">{{ $msg->name }}</div>
                            <div class="text-xs text-gray-400">{{ $msg->email }}</div>
                        </td>
                        <td class="p-4">
                            <a href="{{ route('messages.show', $msg->id) }}" class="text-gray-600 hover:text-blue-600 transition font-tajawal">
                                {{ Str::limit($msg->subject, 40) }}
                            </a>
                        </td>
                        <td class="p-4 text-sm text-gray-400">
                            {{ $msg->created_at->diffForHumans() }}
                        </td>
                        <td class="p-4">
                            <div class="flex justify-center space-x-reverse space-x-2">
                                <a href="{{ route('messages.show', $msg->id) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition">
                                    <i class="fas fa-envelope-open">حذف</i>
                                </a>
                                <form action="{{ route('messages.destroy', $msg->id) }}" method="POST" onsubmit="return confirm('حذف الرسالة؟')">
                                    @csrf @method('DELETE')
                                    <button class="p-2 text-red-400 hover:text-red-600 transition">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-12 text-center text-gray-400">لا توجد رسائل واردة حالياً.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $messages->links() }}</div>
    </div>
</x-app-layout>