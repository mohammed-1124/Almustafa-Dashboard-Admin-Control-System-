<x-front-layout>
    <header class="py-20 px-6 text-center bg-white">
        <h1 class="text-6xl font-black mb-6 leading-tight">موقع المصطفى <br><span class="text-[#ddb033]">عالم من المعرفة</span></h1>
        <p class="text-gray-500 text-xl max-w-2xl mx-auto">تصفح المكتبة، اقرأ المقالات، وشاهد إبداعات الجدارية في منصة واحدة متكاملة.</p>
    </header>

    <section id="books" class="max-w-7xl mx-auto py-20 px-6">
        <h2 class="text-3xl font-black mb-10 border-r-8 border-[#ddb033] pr-4">مكتبة المصطفى</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-8">
            @foreach($books as $book)
            <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition p-3 group">
                <div class="aspect-[3/4] rounded-xl overflow-hidden mb-4 shadow-inner bg-gray-100">
                    <img src="{{ asset('storage/'.$book->cover_image) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                </div>
                <h3 class="font-bold text-gray-800 line-clamp-1">{{ $book->title }}</h3>
                <a href="{{ route('front.books.show', $book->id) }}" class="text-[#ddb033] text-sm font-bold mt-2 block italic">قراءة الكتاب ←</a>
            </div>
            @endforeach
        </div>
    </section>

    <section id="gallery" class="bg-black py-20 px-6 text-white">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-3xl font-black mb-10 border-r-8 border-[#ddb033] pr-4 italic text-white">جدارية المصطفى</h2>
            <div class="columns-2 md:columns-3 lg:columns-4 gap-4 space-y-4">
                @foreach($gallery as $item)
                <div class="relative group rounded-xl overflow-hidden break-inside-avoid shadow-2xl">
                    <img src="{{ asset('storage/'.$item->image_path) }}" class="w-full h-auto">
                    <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition p-4 flex flex-col justify-end">
                        <p class="font-bold text-[#ddb033]">{{ $item->title }}</p>
                        <p class="text-xs">{{ $item->visitor_name }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="articles" class="max-w-7xl mx-auto py-20 px-6">
        <h2 class="text-3xl font-black mb-10 border-r-8 border-[#ddb033] pr-4">آخر المقالات والعبر</h2>
        <div class="grid md:grid-cols-3 gap-8">
            @foreach($articles as $article)
            <article class="bg-white rounded-[2rem] overflow-hidden shadow-sm hover:shadow-md transition border border-gray-100">
                <img src="{{ asset('storage/'.$article->image) }}" class="w-full h-52 object-cover">
                <div class="p-6">
                    <h3 class="font-bold text-xl mb-3">{{ $article->title }}</h3>
                    <p class="text-gray-500 text-sm line-clamp-3 mb-4">{{ $article->content }}</p>
                    <a href="{{ route('front.articles.show', $article->id) }}" class="text-black font-black text-sm hover:text-[#ddb033]">اقرأ المقال ككتاب..</a>
                </div>
            </article>
            @endforeach
        </div>
    </section>

    <section id="committees" class="max-w-7xl mx-auto py-20 px-6 bg-amber-50 rounded-[3rem] mb-20">
        <h2 class="text-3xl font-black mb-10 text-center">لجان المصطفى</h2>
        <div class="flex flex-wrap justify-center gap-6">
            @foreach($committees as $committee)
            <div class="bg-white px-8 py-4 rounded-2xl shadow-sm font-bold text-gray-700 border-b-4 border-[#ddb033]">
                {{ $committee->name }}
            </div>
            @endforeach
        </div>
    </section>
</x-front-layout>