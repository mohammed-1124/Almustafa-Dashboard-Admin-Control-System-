<x-app-layout>
    <div class="p-6 font-tajawal" dir="rtl">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">إدارة اللجنة العلمية والإشراف</h1>
            <a href="{{ route('committees.create') }}" class="bg-amber-600 text-white px-4 py-2 rounded-lg hover:bg-amber-700 transition flex items-center shadow-lg shadow-amber-100">
                <i class="fas fa-plus ml-2"></i> إضافة عضو جديد
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-xl border border-green-200 text-sm flex items-center gap-3">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($members as $member)
                <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100 group hover:shadow-md transition duration-300 relative flex flex-col">
                    
                    <div class="relative h-56 overflow-hidden">
                        <img src="{{ $member->image ? asset('storage/' . $member->image) : asset('assets/default-avatar.png') }}" 
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" 
                             alt="{{ $member->name }}">
                        
                        <div class="absolute top-3 right-3 z-20 bg-amber-500 text-white text-[11px] px-3 py-1 rounded-full font-bold shadow-sm">
                            {{ $member->role }}
                        </div>

                        <a href="{{ route('committees.show', $member->id) }}" class="absolute inset-0 z-10 bg-black/0 hover:bg-black/10 transition-colors"></a>
                    </div>

                    <div class="p-5 text-right flex-grow">
                        <a href="{{ route('committees.show', $member->id) }}" class="block font-bold text-lg text-gray-800 mb-1 hover:text-amber-600 transition-colors">
                            {{ $member->name }}
                        </a>
                        <p class="text-sm text-gray-500 mb-4 leading-relaxed h-10 overflow-hidden">
                            {{ $member->position }}
                        </p>
                    </div>

                    <div class="px-5 pb-5 mt-auto">
                        <div class="flex gap-3 pt-4 border-t border-gray-50">
                            <a href="{{ route('committees.edit', $member->id) }}" 
                               class="flex-1 bg-gray-50 text-gray-600 py-2 rounded-xl hover:bg-amber-50 hover:text-amber-600 text-center transition flex items-center justify-center gap-2 text-sm font-medium border border-transparent hover:border-amber-100">
                                <i class="fas fa-edit"></i> تعديل
                            </a>
                            
                            <form action="{{ route('committees.destroy', $member->id) }}" method="POST" class="flex-1" 
                                  onsubmit="return confirm('هل أنت متأكد من حذف هذا العضو نهائياً؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full bg-red-50 text-red-600 py-2 rounded-xl hover:bg-red-100 transition flex items-center justify-center gap-2 text-sm font-medium">
                                    <i class="fas fa-trash"></i> حذف
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-20 text-center bg-white rounded-3xl border-2 border-dashed border-gray-100">
                    <div class="bg-gray-50 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-300">
                        <i class="fas fa-users-slash text-3xl"></i>
                    </div>
                    <h3 class="text-gray-800 font-bold text-lg">لا يوجد أعضاء مضافون</h3>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>