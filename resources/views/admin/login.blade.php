<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Admin Login | PBSU Digital Library</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Kantumruy+Pro:wght@400;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <style>
        body { font-family: 'Inter', sans-serif; background: linear-gradient(180deg, #eef2f7 0%, #dfe8f4 100%); }
        .headline-font { font-family: 'Kantumruy Pro', sans-serif; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-md bg-white rounded-[28px] shadow-2xl border border-slate-200 p-8 md:p-10">
        <div class="text-center mb-8">
            <div class="w-14 h-14 mx-auto rounded-full bg-primary text-white flex items-center justify-center mb-4">
                <span class="material-symbols-outlined">admin_panel_settings</span>
            </div>
            <h1 class="headline-font text-3xl text-slate-900 font-bold">Admin Login</h1>
            <p class="text-slate-500 mt-2">Sign in to manage books, posts, categories, and messages.</p>
        </div>

        @if($errors->any())
            <div class="mb-4 rounded-xl bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-2" for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:outline-none focus:ring-4 focus:ring-primary/10" placeholder="panha@gmail.com" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-2" for="password">Password</label>
                <input id="password" name="password" type="password" class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:outline-none focus:ring-4 focus:ring-primary/10" placeholder="••••••••" required>
            </div>
            <button type="submit" class="w-full bg-primary text-black rounded-full py-3 font-semibold hover:opacity-90 transition-all">
                Login
            </button>
        </form>

        <!-- <div class="mt-6 text-xs text-slate-500 text-center">
            Demo credentials: <span class="font-semibold">panha@gmail.com</span> / <span class="font-semibold">12345678</span>
        </div> -->
    </div>
</body>
</html>
