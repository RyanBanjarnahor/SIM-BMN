<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIM BMN</title>
    
    <link rel="icon" type="image/png" href="{{ asset('img/biro.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        
        /* Animasi Kustom */
        @keyframes fade-in-up {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .animate-fade-in-up { animation: fade-in-up 0.8s ease-out forwards; }
        .animate-float { animation: float 6s ease-in-out infinite; }
    </style>
</head>
<body class="h-screen flex items-center justify-center relative overflow-hidden bg-cover bg-center bg-no-repeat"
      style="background-image: url('{{ asset('img/depan.jpg') }}');"> <div class="absolute inset-0 bg-black/40 -z-10 backdrop-blur-sm"></div>

    <div class="bg-white p-8 rounded-xl shadow-2xl w-full max-w-md border border-slate-200 animate-fade-in-up transform transition-all duration-300 hover:shadow-xl">
        
        <div class="text-center mb-8">
            <div class="animate-float inline-block">
                <img src="{{ asset('img/logo.png') }}" alt="Logo Instansi" class="h-20 mx-auto mb-4 object-contain drop-shadow-md">
            </div>
            
            <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Login SIM BMN</h1>
            <p class="text-slate-500 text-sm mt-1">Masuk untuk mengelola aset negara.</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 text-red-600 p-3 rounded-lg text-sm mb-6 border border-red-200 flex items-center gap-2 animate-pulse">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST" class="space-y-5">
            @csrf
            <div class="group">
                <label class="block text-sm font-medium text-slate-700 mb-1 transition-colors group-focus-within:text-blue-600">Email</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" /></svg>
                    </span>
                    <input type="email" name="email" required 
                        class="w-full pl-10 pr-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:outline-none transition-all duration-300 bg-slate-50 focus:bg-white placeholder-slate-400" 
                        placeholder="admin@kemendagri.go.id">
                </div>
            </div>

            <div class="group">
                <label class="block text-sm font-medium text-slate-700 mb-1 transition-colors group-focus-within:text-blue-600">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                    </span>
                    <input type="password" name="password" required 
                        class="w-full pl-10 pr-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:outline-none transition-all duration-300 bg-slate-50 focus:bg-white placeholder-slate-400" 
                        placeholder="••••••••">
                </div>
            </div>
            
            <button type="submit" 
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-lg transition-all duration-300 transform hover:-translate-y-0.5 hover:shadow-lg focus:ring-4 focus:ring-blue-300 flex justify-center items-center gap-2 group">
                <span>Masuk Website</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </button>
        </form>

        <p class="text-center text-sm text-slate-500 mt-8 transition-opacity duration-500 hover:opacity-80">
            Belum punya akun? 
            <a href="{{ route('register') }}" class="text-blue-600 font-bold hover:text-blue-800 hover:underline transition-colors">
                Daftar disini
            </a>
        </p>
    </div>

</body>
</html>


