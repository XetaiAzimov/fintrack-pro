<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FinTrack Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-900 overflow-hidden">

    <div class="absolute top-[-10%] left-[-10%] w-[400px] h-[400px] bg-indigo-100 rounded-full blur-3xl opacity-50"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-[400px] h-[400px] bg-violet-100 rounded-full blur-3xl opacity-50"></div>

    <div class="relative min-h-screen flex flex-col">
        <nav class="p-8 flex justify-between items-center max-w-6xl mx-auto w-full">
            <div class="text-xl font-extrabold tracking-tight text-slate-900">
                FinTrack<span class="text-indigo-600">.</span>
            </div>
            <div class="space-x-6 text-sm font-semibold">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="bg-slate-900 text-white px-6 py-2.5 rounded-full hover:bg-slate-800 transition shadow-lg">Panelə keç</a>
                    @else
                        <a href="{{ route('login') }}" class="text-slate-600 hover:text-indigo-600">Daxil ol</a>
                        <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-6 py-2.5 rounded-full hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">Başla</a>
                    @endauth
                @endif
            </div>
        </nav>

        <main class="flex-grow flex items-center justify-center px-6">
            <div class="glass border border-white/50 p-12 md:p-16 rounded-[40px] shadow-2xl max-w-2xl w-full text-center transform transition-all hover:scale-[1.01]">
                
                <span class="inline-block py-1 px-3 rounded-full bg-indigo-50 text-indigo-600 text-[11px] font-bold uppercase tracking-widest mb-6">
                    Maliyyə Nəzarəti Platforması
                </span>

                <h1 class="text-4xl md:text-5xl font-extrabold mb-5 tracking-tight text-slate-900">
                    Biznesinizi <br/> <span class="text-indigo-600">Rəqəmlərlə</span> İdarə Edin
                </h1>

                <p class="text-slate-500 text-base md:text-lg mb-10 leading-relaxed max-w-md mx-auto">
                    Reklam xərcləri və gəlirlərinizi sadə interfeyslə izləyin. Strategiyanızı anlıq hesabatlarla qurun.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="w-full sm:w-auto bg-slate-900 text-white text-sm font-bold px-10 py-4 rounded-2xl hover:bg-slate-800 transition shadow-xl">
                            İdarə Panelinə keç
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="w-full sm:w-auto bg-indigo-600 text-white text-sm font-bold px-10 py-4 rounded-2xl hover:bg-indigo-700 transition shadow-xl shadow-indigo-100">
                            Sistemə daxil ol
                        </a>
                        <p class="text-[12px] text-slate-400 mt-2 sm:mt-0 sm:ml-4">Cəmi 10 saniyəyə qeydiyyat</p>
                    @endauth
                </div>
            </div>
        </main>

        <footer class="p-8 text-center text-[12px] text-slate-400 tracking-wide font-medium">
            &copy; 2026 FinTrack Pro. Bütün hüquqlar qorunur.
        </footer>
    </div>

</body>
</html>