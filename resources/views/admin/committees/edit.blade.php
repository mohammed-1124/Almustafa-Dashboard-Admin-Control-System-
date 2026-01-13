<x-app-layout>
    <div class="p-6 font-tajawal" dir="rtl">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-2xl font-bold text-gray-800 mb-6 border-r-4 border-amber-500 pr-3">تعديل بيانات العضو</h1>

            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-50 border-r-4 border-red-500 text-red-700 rounded-xl">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <form action="{{ route('committees.update', $member->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">اسم العضو *</label>
                            <input type="text" name="name" value="{{ old('name', $member->name) }}" class="w-full rounded-xl border-gray-200 focus:ring-amber-500 shadow-sm" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">الدور *</label>
                            <select name="role" class="w-full rounded-xl border-gray-200 focus:ring-amber-500 shadow-sm">
                                <option value="رئيس اللجنة" {{ $member->role == 'رئيس اللجنة' ? 'selected' : '' }}>رئيس اللجنة</option>
                                <option value="عضو اللجنة" {{ $member->role == 'عضو اللجنة' ? 'selected' : '' }}>عضو اللجنة</option>
                                <option value="المشرف العام" {{ $member->role == 'المشرف العام' ? 'selected' : '' }}>المشرف العام</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">المنصب الأكاديمي *</label>
                            <input type="text" name="position" value="{{ old('position', $member->position) }}" class="w-full rounded-xl border-gray-200 focus:ring-amber-500 shadow-sm" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">الدرجة العلمية</label>
                            <input type="text" name="degree" value="{{ old('degree', $member->degree) }}" class="w-full rounded-xl border-gray-200 focus:ring-amber-500 shadow-sm" placeholder="مثال: دكتوراه">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">النبذة العلمية (Achievements)</label>
                        <textarea name="achievements" rows="4" class="w-full rounded-xl border-gray-200 focus:ring-amber-500 shadow-sm">{{ old('achievements', $member->bio) }}</textarea>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-xl">
                        <label class="block text-sm font-medium text-gray-700 mb-2">الصورة الشخصية</label>
                        <div class="flex items-center gap-4">
                            <img src="{{ $member->image ? asset('storage/' . $member->image) : asset('assets/default-avatar.png') }}" class="w-24 h-24 object-cover rounded-xl border-2 border-white shadow-sm">
                            <div class="flex-grow">
                                <input type="file" name="image" class="block w-full text-sm text-gray-500 file:ml-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100">
                                <p class="text-xs text-gray-400 mt-2">اتركها فارغة إذا كنت لا تريد تغيير الصورة</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t">
                        <a href="{{ route('committees.index') }}" class="px-6 py-2 border border-gray-200 text-gray-600 rounded-xl hover:bg-gray-50 transition">إلغاء</a>
                        <button type="submit" class="px-6 py-2 bg-amber-600 text-white rounded-xl shadow-lg shadow-amber-100 hover:bg-amber-700 transition font-bold">حفظ التغييرات</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>