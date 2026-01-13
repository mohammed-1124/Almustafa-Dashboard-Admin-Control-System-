<nav class="w-[260px] bg-white h-screen border-l border-gray-200 flex flex-col shadow-sm" dir="rtl">
    <div class="flex items-center px-6 border-b border-gray-100 h-20 shrink-0">
        <a href="{{ route('dashboard') }}" class="flex items-center space-x-reverse space-x-3">
            <div class="w-8 h-8 bg-[#ddb033] rounded-lg flex items-center justify-center text-white shadow-sm">
                <i class="fas fa-mosque"></i>
            </div>
            <span class="text-xl font-bold text-gray-800">{{ __('مع المصطفى ﷺ') }}</span>
        </a>
    </div>

    <div class="flex-1 overflow-y-auto px-4 py-6">
        <ul class="space-y-1">
            <li>
                <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    <i class="fas fa-home ml-3 w-5"></i> {{ __('الرئيسية') }}
                </x-nav-link>
            </li>

            <li>
                <x-nav-link :href="route('books.index')" :active="request()->routeIs('books.*')">
                    <i class="fas fa-book-open ml-3 w-5"></i> {{ __('إدارة الكتب') }}
                </x-nav-link>
            </li>

            <li>
                <x-nav-link :href="route('articles.index')" :active="request()->routeIs('articles.*')">
                    <i class="fas fa-newspaper ml-3 w-5"></i> {{ __('المقالات والعبر') }}
                </x-nav-link>
            </li>

            <li>
                <x-nav-link :href="route('gallery.index')" :active="request()->routeIs('gallery.*')">
                    <i class="fas fa-images ml-3 w-5"></i> {{ __('الجدارية والمعرض') }}
                </x-nav-link>
            </li>

            <hr class="my-4 border-gray-100">

            <li>
                <x-nav-link :href="route('messages.index')" :active="request()->routeIs('messages.*')">
                    <i class="fas fa-envelope ml-3 w-5"></i> {{ __('صندوق الوارد') }}
                </x-nav-link>
            </li>

            <li>
                <x-nav-link :href="route('committees.index')" :active="request()->routeIs('settings.*')">
                    <i class="fas fa-cog ml-3 w-5"></i> {{ __('الاشراف واللجنة العلمية') }}
                </x-nav-link>
            </li>
        </ul>
    </div>

    <div class="p-4 border-t border-gray-100">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex w-full items-center px-4 py-2 text-sm font-bold text-red-600 hover:bg-red-50 rounded-lg transition">
                <i class="fas fa-sign-out-alt ml-3"></i> {{ __('تسجيل الخروج') }}
            </button>
        </form>
    </div>
</nav>