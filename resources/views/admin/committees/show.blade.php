<x-app-layout>
    <div class="p-6 font-tajawal text-right" dir="rtl">
        <div class="max-w-sm mx-auto mb-4">
            <a href="{{ route('committees.index') }}" class="text-xs text-gray-500 hover:text-amber-600 transition flex items-center gap-1">
                <i class="fas fa-arrow-right text-[10px]"></i>
                <span>رجوع للقائمة</span>
            </a>
        </div>

        <div class="max-w-sm mx-auto bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden group">
            <div class="h-24 bg-gradient-to-l from-amber-600 to-amber-500 relative">
                <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/islamic-art.png')]"></div>
            </div>

            <div class="px-6 pb-6">
                <div class="relative -top-12 text-center">
                    <img src="{{ $member->image ? asset('storage/' . $member->image) : asset('assets/default-avatar.png') }}" 
                         class="w-28 h-28 rounded-full border-4 border-white shadow-md object-cover mx-auto mb-4">

                    <h2 class="text-xl font-bold text-gray-800">{{ $member->name }}</h2>
                    <span class="inline-block bg-amber-50 text-amber-600 px-3 py-1 rounded-full text-[11px] font-bold mt-1">
                        {{ $member->role }}
                    </span>
                    
                    <p class="text-sm text-gray-500 mt-2 font-medium leading-relaxed">
                        {{ $member->position }}
                    </p>
                </div>

                <div class="bg-gray-50 p-4 rounded-xl text-xs text-gray-600 leading-loose border-r-2 border-amber-400 -mt-6">
                    <i class="fas fa-quote-right text-amber-300 ml-1"></i>
                    {{ Str::limit($member->bio, 150) ?? 'لا توجد سيرة علمية.' }}
                </div>

                <div class="grid grid-cols-2 gap-2 mt-6">
                    <a href="{{ route('committees.edit', $member->id) }}" class="bg-gray-800 text-white text-xs py-2 rounded-lg text-center hover:bg-gray-700 transition">
                        تعديل
                    </a>
                    <form action="{{ route('committees.destroy', $member->id) }}" method="POST" onsubmit="return confirm('حذف؟')">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full bg-red-50 text-red-600 text-xs py-2 rounded-lg hover:bg-red-100 transition">
                            حذف
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>