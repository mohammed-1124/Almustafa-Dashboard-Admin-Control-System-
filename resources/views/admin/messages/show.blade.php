<x-app-layout>
    <div class="p-6 max-w-3xl mx-auto" dir="rtl">
        <div class="flex justify-between items-center mb-6">
            <a href="{{ route('messages.index') }}" class="flex items-center text-gray-500 hover:text-blue-600 transition font-bold font-tajawal">
                <i class="fas fa-arrow-right ml-2"></i> العودة لبريد الزوار
            </a>
            
            <form action="{{ route('messages.destroy', $message->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذه الرسالة؟')">
                @csrf @method('DELETE')
                <button type="submit" class="bg-red-50 text-red-600 px-4 py-2 rounded-lg font-bold hover:bg-red-100 transition">
                    <i class="fas fa-trash-alt ml-2"></i> حذف الرسالة
                </button>
            </form>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-50 bg-gray-50/50">
                <div class="flex justify-between items-start">
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 font-tajawal">{{ $message->subject }}</h2>
                        <p class="text-sm text-gray-500 mt-1">من: <span class="font-bold text-gray-700">{{ $message->name }}</span> ({{ $message->email }})</p>
                    </div>
                    <span class="text-xs text-gray-400 italic">
                        {{ $message->created_at->format('Y-m-d - h:i A') }}
                    </span>
                </div>
            </div>

            <div class="p-8">
                <div class="text-gray-600 leading-relaxed font-tajawal text-lg whitespace-pre-line">
                    {{ $message->message }}
                </div>
            </div>

            <div class="p-6 bg-gray-50 border-t border-gray-100 flex justify-end">
                <a href="mailto:{{ $message->email }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-blue-700 transition shadow-md">
                    <i class="fas fa-reply ml-2"></i> الرد عبر البريد
                </a>
            </div>
        </div>
    </div>
</x-app-layout>