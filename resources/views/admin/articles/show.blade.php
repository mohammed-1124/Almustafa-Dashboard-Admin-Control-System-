<x-app-layout>
    <div class="p-6 max-w-4xl mx-auto" dir="rtl">
        <div class="flex justify-between items-center mb-6">
            <a href="{{ route('articles.index') }}" class="flex items-center text-gray-500 hover:text-blue-600 transition font-bold">
                <i class="fas fa-arrow-right ml-2"></i>
                <span>العودة للمقالات</span>
            </a>
            <div class="flex space-x-reverse space-x-3">
                <a href="{{ route('articles.edit', $article->id) }}" class="bg-blue-600 text-white px-5 py-2 rounded-lg font-bold hover:bg-blue-700 transition shadow-sm">
                    <i class="fas fa-edit ml-2"></i> تعديل المقال
                </a>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            @if($article->image)
            <div class="w-full h-80 overflow-hidden">
                <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
            </div>
            @endif

            <div class="p-8">
                <div class="flex items-center text-sm text-gray-400 mb-4 space-x-reverse space-x-4">
                    <span class="flex items-center">
                        <i class="fas fa-user ml-1 text-blue-200"></i>
                        {{ $article->user->name ?? 'المدير العام' }}
                    </span>
                    <span class="flex items-center">
                        <i class="fas fa-calendar-alt ml-1 text-blue-200"></i>
                        {{ $article->created_at->format('Y/m/d') }}
                    </span>
                </div>

                <h1 class="text-3xl font-bold text-gray-800 mb-8 leading-tight font-tajawal">
                    {{ $article->title }}
                </h1>

                <div class="prose prose-lg max-w-none text-gray-600 leading-relaxed font-tajawal text-justify">
                    {!! nl2br(e($article->content)) !!}
                </div>

                <hr class="my-10 border-gray-50">

                <div class="bg-blue-50 border-r-4 border-blue-500 p-4 rounded-l-lg">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-info-circle text-blue-500"></i>
                        </div>
                        <div class="mr-3">
                            <p class="text-sm text-blue-700">
                                هذا المقال متاح حالياً للقراء على الموقع الرسمي. يمكنك إجراء التعديلات أو أرشفته في أي وقت من لوحة التحكم.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>