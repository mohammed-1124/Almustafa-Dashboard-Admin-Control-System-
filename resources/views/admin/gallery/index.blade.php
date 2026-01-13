<x-app-layout>
    <div class="p-6" dir="rtl">
        <div class="mb-8 flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 border-r-4 border-amber-500 pr-3 font-tajawal">إدارة جدارية الحب</h1>
                <p class="text-sm text-gray-500 mt-1 font-tajawal">هنا تراجع رسائل الزوار قبل ظهورها في الموقع.</p>
            </div>
            <div class="bg-amber-50 px-4 py-2 rounded-lg border border-amber-100">
                <span class="text-amber-700 font-bold">إجمالي الرسائل: {{ $quotes->total() }}</span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($quotes as $quote)
                <div class="bg-white rounded-2xl shadow-sm border {{ $quote->is_approved ? 'border-gray-100' : 'border-amber-400 bg-amber-50' }} p-6 relative transition-all hover:shadow-md">
                    
                    @if($quote->is_featured)
                        <div class="absolute -top-3 -left-3 bg-amber-500 text-white w-8 h-8 rounded-full flex items-center justify-center shadow-lg animate-bounce">
                            <i class="fas fa-star text-xs"></i>
                        </div>
                    @endif

                    <div class="flex justify-between items-start mb-4">
                        <span class="text-[10px] font-bold px-2 py-1 rounded-full {{ $quote->is_approved ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                            {{ $quote->is_approved ? 'منشورة علناً' : 'بإنتظار المراجعة' }}
                        </span>
                        <span class="text-[10px] text-gray-400 font-tajawal">{{ $quote->created_at->diffForHumans() }}</span>
                    </div>

                    <div class="mb-6">
                        <p class="text-gray-700 font-tajawal leading-relaxed italic text-base">"{{ $quote->text }}"</p>
                    </div>

                    <div class="bg-gray-50 rounded-xl p-3 mb-4">
                        <div class="flex items-center gap-2 mb-1">
                            <i class="fas fa-user text-gray-400 text-xs"></i>
                            <span class="text-xs font-bold text-gray-600">{{ $quote->visitor_name }}</span>
                        </div>
                        <div class="flex items-center gap-2 mb-1">
                            <i class="fas fa-envelope text-gray-400 text-xs"></i>
                            <span class="text-[10px] text-gray-500">{{ $quote->email ?? 'لا يوجد بريد' }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-phone text-gray-400 text-xs"></i>
                            <span class="text-[10px] text-gray-500">{{ $quote->phone ?? 'لا يوجد هاتف' }}</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 border-t pt-4">
                        @if(!$quote->is_approved)
                            <form action="{{ route('gallery.approve', $quote->id) }}" method="POST" class="flex-1">
                                @csrf @method('PATCH')
                                <button class="w-full bg-green-600 hover:bg-green-700 text-white text-xs py-2 rounded-lg transition font-bold">
                                    <i class="fas fa-check ml-1"></i> نشر
                                </button>
                            </form>
                        @endif

                        <form action="{{ route('gallery.feature', $quote->id) }}" method="POST" class="flex-1">
                            @csrf @method('PATCH')
                            <button class="w-full {{ $quote->is_featured ? 'bg-amber-100 text-amber-700 border border-amber-200' : 'bg-gray-100 text-gray-600' }} text-xs py-2 rounded-lg transition font-bold">
                                <i class="fas fa-star ml-1"></i> {{ $quote->is_featured ? 'إلغاء التميز' : 'تمييز' }}
                            </button>
                        </form>

                        <form action="{{ route('gallery.destroy', $quote->id) }}" method="POST" onsubmit="return confirm('حذف نهائي؟')">
                            @csrf @method('DELETE')
                            <button class="p-2 text-red-300 hover:text-red-600 transition">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white p-12 text-center rounded-2xl border border-dashed border-gray-200">
                    <p class="text-gray-400 font-tajawal text-lg">لا توجد رسائل واردة حالياً من الجدارية.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-8 font-tajawal">
            {{ $quotes->links() }}
        </div>
    </div>
</x-app-layout>