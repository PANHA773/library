<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Admin Profile | PBSU Digital Library</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Kantumruy+Pro:wght@400;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    @php
        use Illuminate\Support\Facades\Storage;
        $adminAvatarUrl = session('admin_avatar') ? Storage::url(session('admin_avatar')) : null;
    @endphp
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(circle at top left, rgba(33, 194, 167, 0.12), transparent 34%),
                linear-gradient(180deg, #f2f6fb 0%, #e6eef9 100%);
            color: #0f172a;
        }

        .headline-font {
            font-family: 'Kantumruy Pro', sans-serif;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.82);
            backdrop-filter: blur(20px);
            box-shadow: 0 20px 60px rgba(15, 23, 42, 0.10);
        }
    </style>
</head>

<body class="min-h-screen">
    @include('components.navbar')

    <main class="pt-24 pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-8 items-stretch">
                <section class="lg:w-[380px] glass-card rounded-[32px] overflow-hidden border border-white/70">
                    <div class="bg-primary px-8 py-10 text-white relative overflow-hidden">
                        <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(circle at 20px 20px, rgba(255,255,255,0.35) 1px, transparent 0); background-size: 24px 24px;"></div>
                        <div class="relative z-10 flex flex-col items-center text-center">
                            <div class="w-28 h-28 rounded-full bg-white/10 ring-4 ring-white/20 overflow-hidden shadow-xl">
                                @if($adminAvatarUrl)
                                    <img src="{{ $adminAvatarUrl }}" alt="Admin avatar" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <span class="material-symbols-outlined text-[54px]">person</span>
                                    </div>
                                @endif
                            </div>

                            <h1 class="headline-font text-3xl font-bold mt-6">{{ session('admin_name', 'Panha') }}</h1>
                            <p class="text-white/80 mt-1">{{ session('admin_email', 'panha@gmail.com') }}</p>

                            <div class="mt-6 inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-sm">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                                Online Admin
                            </div>
                        </div>
                    </div>

                    <div class="p-6 space-y-4">
                        <div class="rounded-2xl bg-slate-50 p-5 border border-slate-100">
                            <div class="text-sm text-slate-500 mb-1">Role</div>
                            <div class="font-semibold text-slate-900">Administrator</div>
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-5 border border-slate-100">
                            <div class="text-sm text-slate-500 mb-1">Status</div>
                            <div class="font-semibold text-emerald-600">Logged In</div>
                        </div>

                        <div class="grid grid-cols-2 gap-3 pt-2">
                            <a href="{{ route('admin.index') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-primary px-4 py-3 text-white font-semibold hover:opacity-90 transition-all">
                                <span class="material-symbols-outlined text-[18px]">dashboard</span>
                                Dashboard
                            </a>
                            <form action="{{ route('admin.logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-full bg-slate-200 px-4 py-3 text-slate-800 font-semibold hover:bg-slate-300 transition-all">
                                    <span class="material-symbols-outlined text-[18px]">logout</span>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </section>

                <section class="flex-1 glass-card rounded-[32px] border border-white/70 p-7 md:p-10">
                    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-8">
                        <div>
                            <p class="text-sm uppercase tracking-[0.25em] text-slate-500 mb-2">Account Settings</p>
                            <h2 class="headline-font text-4xl md:text-5xl font-bold text-slate-900">Profile Settings</h2>
                            <p class="text-slate-500 mt-3 max-w-2xl">Update your admin name, email, and profile image. The photo will appear across your dashboard and profile panel.</p>
                        </div>

                        @if(session('status'))
                            <div class="rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 text-sm shadow-sm">
                                {{ session('status') }}
                            </div>
                        @endif
                    </div>

                    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-slate-600 mb-2" for="name">Full Name</label>
                                <input id="name" name="name" type="text" value="{{ old('name', session('admin_name', 'Panha')) }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-600 mb-2" for="email">Email Address</label>
                                <input id="email" name="email" type="email" value="{{ old('email', session('admin_email', 'panha@gmail.com')) }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10" required>
                            </div>
                        </div>

                        <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-6">
                            <div class="flex flex-col md:flex-row md:items-center gap-6">
                                <div class="w-24 h-24 rounded-3xl overflow-hidden bg-white border border-slate-200 shadow-sm shrink-0">
                                    @if($adminAvatarUrl)
                                        <img src="{{ $adminAvatarUrl }}" alt="Admin avatar preview" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-slate-400">
                                            <span class="material-symbols-outlined text-[36px]">image</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="flex-1">
                                    <label class="block text-sm font-medium text-slate-600 mb-2" for="avatar">Profile Image</label>
                                    <input id="avatar" name="avatar" type="file" accept="image/*" class="block w-full text-sm text-slate-600 file:mr-4 file:rounded-full file:border-0 file:bg-primary file:px-5 file:py-2.5 file:text-white file:font-semibold hover:file:opacity-90">
                                    <p class="text-xs text-slate-500 mt-2">Choose a JPG or PNG image up to 2MB.</p>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm">
                                <div class="text-sm text-slate-500 mb-1">Account</div>
                                <div class="font-semibold text-slate-900">{{ session('admin_email', 'panha@gmail.com') }}</div>
                            </div>
                            <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm">
                                <div class="text-sm text-slate-500 mb-1">Security</div>
                                <div class="font-semibold text-slate-900">Session Login</div>
                            </div>
                            <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm">
                                <div class="text-sm text-slate-500 mb-1">Avatar</div>
                                <div class="font-semibold text-slate-900">{{ session('admin_avatar') ? 'Uploaded' : 'Default' }}</div>
                            </div>
                        </div>

                        <div class="pt-2 flex items-center gap-3">
                            <button type="submit" class="bg-primary text-black px-7 py-3.5 rounded-full font-semibold hover:opacity-90 transition-all">
                                Save Profile
                            </button>
                            <a href="{{ route('admin.index') }}" class="text-slate-600 hover:text-slate-900 font-medium">Cancel</a>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </main>
</body>
</html>
