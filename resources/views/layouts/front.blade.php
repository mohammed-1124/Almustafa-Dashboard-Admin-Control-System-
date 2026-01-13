<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مكتبة النور الرقمية</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Tajawal', sans-serif; bg-gray-50; }
        .gold-gradient { background: linear-gradient(135deg, #ddb033 0%, #c49a2d 100%); }
    </style>
</head>
<body class="bg-[#fafafa] text-gray-800">

    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex items-center gap-8">
                    <a href="/" class="text-2xl font-black text-[#ddb033]">النور<span class="text-gray-700">.</span></a>
                    <div class="hidden md:flex gap-6 font-bold text-sm">
                        <a href="/" class="hover:text-[#ddb033] transition">الرئيسية</a>
                        <a href="#books" class="hover:text-[#ddb033] transition">المكتبة</a>
                        <a href="#articles" class="hover:text-[#ddb033] transition">المقالات</a>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <button class="bg-gray-100 p-2 rounded-full hover:bg-gray-200 transition"><i class="fas fa-search"></i></button>
                    <a href="/login" class="text-sm font-bold border-2 border-[#ddb033] text-[#ddb033] px-5 py-2 rounded-xl hover:bg-[#ddb033] hover:text-white transition">دخول الإدارة</a>
                </div>
            </div>
        </div>
    </nav>

    <main>
        {{ $slot }}
    </main>

    <footer class="bg-white border-t border-gray-100 py-12 mt-20">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h2 class="text-xl font-bold text-[#ddb033] mb-4">مكتبة النور الرقمية</h2>
            <p class="text-gray-500 text-sm max-w-md mx-auto leading-relaxed">منصة ثقافية تهدف لنشر الوعي والمعرفة من خلال الكتب والمقالات الهادفة للأطفال والشباب.</p>
            <div class="flex justify-center gap-6 mt-8 text-gray-400">
                <a href="#" class="hover:text-[#ddb033]"><i class="fab fa-twitter"></i></a>
                <a href="#" class="hover:text-[#ddb033]"><i class="fab fa-instagram"></i></a>
                <a href="#" class="hover:text-[#ddb033]"><i class="fab fa-facebook"></i></a>
            </div>
            <p class="text-[10px] text-gray-300 mt-10 uppercase tracking-widest">© 2024 جميع الحقوق محفوظة</p>
        </div>
    </footer>

</body>
</html>