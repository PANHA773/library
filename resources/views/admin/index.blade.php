<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Admin Dashboard | PBSU Digital Library</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(circle at top left, rgba(33, 194, 167, 0.12), transparent 30%),
                linear-gradient(180deg, #f4f8fc 0%, #e7eef8 100%);
            color: #1f2937;
        }

        .sidebar-scroll::-webkit-scrollbar { width: 6px; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.18); border-radius: 9999px; }
        .card-shadow { box-shadow: 0 16px 40px rgba(15, 23, 42, 0.08); }
    </style>
</head>

<body class="min-h-screen">
    <div class="flex min-h-screen">
        <aside class="hidden lg:flex w-[270px] bg-[#243647] text-white flex-col">
            <div class="h-20 px-6 flex items-center border-b border-white/10">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-full bg-white/10 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[22px]">admin_panel_settings</span>
                    </div>
                    <div>
                        <div class="font-semibold text-lg leading-tight">PBSU Admin</div>
                        <div class="text-xs text-white/60">Control Panel</div>
                    </div>
                </div>
            </div>

            <div class="px-4 py-5 border-b border-white/10">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-full overflow-hidden bg-white/10 flex items-center justify-center">
                        @if(session('admin_avatar'))
                            <img src="{{ asset('storage/' . session('admin_avatar')) }}" alt="Admin avatar" class="w-full h-full object-cover">
                        @else
                            <span class="material-symbols-outlined text-[20px]">person</span>
                        @endif
                    </div>
                    <div>
                        <div class="font-semibold text-lg leading-tight">{{ session('admin_name', 'Panha') }}</div>
                        <div class="text-xs text-white/60">{{ session('admin_email', 'panha@gmail.com') }}</div>
                    </div>
                </div>
            </div>

            <div class="sidebar-scroll flex-1 overflow-y-auto px-4 py-5">
                <div class="text-xs uppercase tracking-[0.35em] text-white/35 mb-4">Navigation</div>
                <nav class="space-y-3">
                    <a class="flex items-center gap-3 rounded-xl bg-[#22c7c9] px-4 py-3.5 text-white font-semibold shadow-sm" href="{{ route('admin.index') }}">
                        <span class="material-symbols-outlined text-[18px]">dashboard</span>
                        Dashboard
                    </a>
                    <a class="flex items-center gap-3 rounded-xl px-4 py-3.5 text-white/90 hover:bg-white/10 transition-colors" href="{{ route('admin.books.create') }}">
                        <span class="material-symbols-outlined text-[18px]">book</span>
                        Books
                    </a>
                    <a class="flex items-center gap-3 rounded-xl px-4 py-3.5 text-white/90 hover:bg-white/10 transition-colors" href="{{ route('admin.posts.create') }}">
                        <span class="material-symbols-outlined text-[18px]">article</span>
                        Blog Posts
                    </a>
                    <a class="flex items-center gap-3 rounded-xl px-4 py-3.5 text-white/90 hover:bg-white/10 transition-colors" href="{{ route('admin.categories.create') }}">
                        <span class="material-symbols-outlined text-[18px]">category</span>
                        Categories
                    </a>
                    <a class="flex items-center gap-3 rounded-xl px-4 py-3.5 text-white/90 hover:bg-white/10 transition-colors" href="{{ route('admin.messages.create') }}">
                        <span class="material-symbols-outlined text-[18px]">mail</span>
                        Contact Messages
                    </a>
                    <a class="flex items-center gap-3 rounded-xl px-4 py-3.5 text-white/90 hover:bg-white/10 transition-colors" href="{{ route('admin.team-members.create') }}">
                        <span class="material-symbols-outlined text-[18px]">groups</span>
                        Team Members
                    </a>
                </nav>

                <div class="mt-8 pt-5 border-t border-white/10 space-y-2">
                    <a href="{{ route('admin.profile') }}" class="flex items-center gap-3 rounded-xl px-4 py-3.5 text-white/90 hover:bg-white/10 transition-colors">
                        <span class="material-symbols-outlined text-[18px]">person</span>
                        Profile
                    </a>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 rounded-xl px-4 py-3.5 text-white/90 hover:bg-white/10 transition-colors">
                            <span class="material-symbols-outlined text-[18px]">logout</span>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="flex-1 min-w-0">
            <header class="h-20 bg-white/90 backdrop-blur border-b border-slate-200 shadow-sm">
                <div class="h-full px-4 sm:px-6 lg:px-8 flex items-center justify-between">
                    <div>
                        <h1 class="text-lg sm:text-xl font-semibold text-slate-800">Dashboard Analytics</h1>
                        <div class="text-xs sm:text-sm text-slate-500 mt-1">Home / Dashboard Analytics</div>
                    </div>

                    <div class="flex items-center gap-4">
                        <a href="{{ route('admin.profile') }}" class="hidden sm:inline-flex items-center gap-2 rounded-full bg-slate-100 px-4 py-2 text-slate-700 hover:bg-slate-200 transition-colors">
                            <span class="material-symbols-outlined text-[18px]">person</span>
                            Profile
                        </a>
                        <form action="{{ route('admin.logout') }}" method="POST" class="hidden sm:block">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-red-500 px-4 py-2 text-white hover:bg-red-600 transition-colors">
                                <span class="material-symbols-outlined text-[18px]">logout</span>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="p-4 sm:p-6 lg:p-8">
                <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
                    @php
                        $metricCards = [
                            ['label' => 'Books', 'value' => $stats[0]['value'] ?? 0, 'icon' => 'menu_book'],
                            ['label' => 'Posts', 'value' => $stats[1]['value'] ?? 0, 'icon' => 'article'],
                            ['label' => 'Categories', 'value' => $stats[2]['value'] ?? 0, 'icon' => 'category'],
                            ['label' => 'Messages', 'value' => $stats[3]['value'] ?? 0, 'icon' => 'mail'],
                            ['label' => 'Team Members', 'value' => $stats[4]['value'] ?? 0, 'icon' => 'groups'],
                        ];
                    @endphp
                    @foreach($metricCards as $card)
                        <div class="bg-white rounded-[22px] card-shadow border border-slate-200 p-5">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <div class="text-3xl font-semibold text-slate-800">{{ $card['value'] }}</div>
                                    <div class="text-sm text-slate-500 mt-1">{{ $card['label'] }}</div>
                                </div>
                                <div class="w-12 h-12 rounded-full bg-[#f4fbfb] text-[#22c7c9] flex items-center justify-center">
                                    <span class="material-symbols-outlined">{{ $card['icon'] }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </section>

                <section class="grid grid-cols-1 xl:grid-cols-12 gap-6">
                    <div class="xl:col-span-8 bg-white rounded-[28px] card-shadow border border-slate-200">
                        <div class="p-5 border-b border-slate-200 flex items-center justify-between">
                            <div>
                                <h2 class="font-semibold text-slate-800">Books</h2>
                                <p class="text-sm text-slate-500">Manage your library collection</p>
                            </div>
                            <a href="{{ route('admin.books.create') }}" class="inline-flex items-center gap-2 rounded-full bg-[#22c7c9] px-4 py-2 text-white font-medium hover:opacity-90 transition-all">
                                <span class="material-symbols-outlined text-[18px]">add</span>
                                Create New
                            </a>
                        </div>
                        <div class="p-5">
                            <div class="overflow-hidden">
                                <div class="grid grid-cols-12 text-xs font-semibold uppercase text-slate-400 border-b border-slate-200 pb-3 mb-3">
                                    <div class="col-span-1"></div>
                                    <div class="col-span-5">Title</div>
                                    <div class="col-span-2">Type</div>
                                    <div class="col-span-4 text-right">Actions</div>
                                </div>

                                <div class="space-y-3">
                                    @forelse($recentBooks as $book)
                                        <div class="grid grid-cols-12 items-center bg-slate-50 rounded-2xl px-4 py-4 gap-2">
                                            <div class="col-span-1">
                                                <input type="checkbox" class="rounded border-slate-300">
                                            </div>
                                            <div class="col-span-5">
                                                <div class="font-medium text-slate-800">{{ $book->title }}</div>
                                                <div class="text-xs text-slate-500">{{ $book->author_name }}</div>
                                            </div>
                                            <div class="col-span-2 text-sm text-slate-500">Book</div>
                                            <div class="col-span-4 flex items-center justify-end gap-2">
                                                <a href="{{ route('admin.books.edit', $book) }}" class="inline-flex items-center gap-1 px-3 py-2 rounded-xl bg-slate-200 text-slate-700 text-sm hover:bg-slate-300 transition-colors">
                                                    <span class="material-symbols-outlined text-[16px]">edit</span>
                                                    Edit
                                                </a>
                                                <form action="{{ route('admin.books.destroy', $book) }}" method="POST" onsubmit="return confirm('Delete this book?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="inline-flex items-center gap-1 px-3 py-2 rounded-xl bg-red-500 text-white text-sm hover:bg-red-600 transition-colors">
                                                        <span class="material-symbols-outlined text-[16px]">delete</span>
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-slate-500">No books available.</div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="xl:col-span-4 space-y-6">
                        <div class="bg-white rounded-[28px] card-shadow border border-slate-200">
                            <div class="p-5 border-b border-slate-200 flex items-center justify-between">
                                <div>
                                    <h2 class="font-semibold text-slate-800">Latest Posts</h2>
                                    <p class="text-sm text-slate-500">Recent blog updates</p>
                                </div>
                                <a href="{{ route('admin.posts.create') }}" class="text-sm text-[#22c7c9] font-medium hover:underline">Create New</a>
                            </div>
                            <div class="p-5 space-y-5">
                                @forelse($recentPosts as $post)
                                    <div class="flex items-start gap-3 justify-between">
                                        <div class="flex gap-3">
                                            <div class="w-10 h-10 rounded-full bg-[#eaf6ff] text-[#1e5aa8] flex items-center justify-center shrink-0">
                                                <span class="material-symbols-outlined text-[18px]">article</span>
                                            </div>
                                            <div>
                                                <div class="font-medium text-slate-800">{{ $post->title }}</div>
                                                <div class="text-sm text-slate-500">{{ optional($post->published_at)->diffForHumans() ?? 'Recently' }}</div>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('admin.posts.edit', $post) }}" class="inline-flex items-center gap-1 px-3 py-2 rounded-xl bg-slate-200 text-slate-700 text-sm hover:bg-slate-300 transition-colors">
                                                <span class="material-symbols-outlined text-[16px]">edit</span>
                                                Edit
                                            </a>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-slate-500">No recent posts yet.</div>
                                @endforelse
                            </div>
                        </div>

                        <div class="bg-white rounded-[28px] card-shadow border border-slate-200">
                            <div class="p-5 border-b border-slate-200 flex items-center justify-between">
                                <div>
                                    <h2 class="font-semibold text-slate-800">Categories</h2>
                                    <p class="text-sm text-slate-500">Organize library content</p>
                                </div>
                                <a href="{{ route('admin.categories.create') }}" class="text-sm text-[#22c7c9] font-medium hover:underline">Create New</a>
                            </div>
                            <div class="p-5 space-y-3">
                                @forelse($recentCategories as $category)
                                    <div class="flex items-center justify-between rounded-2xl bg-slate-50 px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <span class="material-symbols-outlined text-[18px] text-slate-500">category</span>
                                            <span class="text-slate-800">{{ $category->name }}</span>
                                        </div>
                                        <a href="{{ route('admin.categories.edit', $category) }}" class="text-sm text-primary hover:underline">Edit</a>
                                    </div>
                                @empty
                                    <p class="text-slate-500">No categories yet.</p>
                                @endforelse
                            </div>
                        </div>

                        <div class="bg-white rounded-[28px] card-shadow border border-slate-200">
                            <div class="p-5 border-b border-slate-200 flex items-center justify-between">
                                <div>
                                    <h2 class="font-semibold text-slate-800">Contact Messages</h2>
                                    <p class="text-sm text-slate-500">Latest inquiries</p>
                                </div>
                                <a href="{{ route('admin.messages.create') }}" class="text-sm text-[#22c7c9] font-medium hover:underline">Create New</a>
                            </div>
                            <div class="p-5 space-y-3">
                                @forelse($recentMessages as $message)
                                    <div class="rounded-2xl bg-slate-50 px-4 py-3">
                                        <div class="font-medium text-slate-800">{{ $message->subject }}</div>
                                        <div class="text-sm text-slate-500 mb-2">{{ $message->name }} | {{ $message->email }}</div>
                                        <div class="flex items-center gap-3">
                                            <a href="{{ route('admin.messages.edit', $message) }}" class="text-sm text-primary hover:underline">Edit</a>
                                            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Delete this message?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-sm text-red-500 hover:underline">Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-slate-500">No messages yet.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </section>

                <section class="mt-6 bg-white rounded-[28px] card-shadow border border-slate-200">
                    <div class="p-5 border-b border-slate-200 flex items-center justify-between">
                        <div>
                            <h2 class="font-semibold text-slate-800">Team Members</h2>
                            <p class="text-sm text-slate-500">Manage leadership contacts and social links</p>
                        </div>
                        <a href="{{ route('admin.team-members.create') }}" class="inline-flex items-center gap-2 rounded-full bg-[#22c7c9] px-4 py-2 text-white font-medium hover:opacity-90 transition-all">
                            <span class="material-symbols-outlined text-[18px]">add</span>
                            Create New
                        </a>
                    </div>
                    <div class="p-5">
                        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
                            @forelse($recentTeamMembers as $member)
                                <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4">
                                    <div class="flex items-center gap-3 mb-3">
                                        <div class="w-12 h-12 rounded-full overflow-hidden bg-slate-200 shrink-0">
                                            @if($member->image_url)
                                                <img src="{{ $member->image_url }}" alt="{{ $member->name }}" class="w-full h-full object-cover">
                                            @endif
                                        </div>
                                        <div>
                                            <div class="font-medium text-slate-800">{{ $member->name }}</div>
                                            <div class="text-sm text-slate-500">{{ $member->role }}</div>
                                        </div>
                                    </div>
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('admin.team-members.edit', $member) }}" class="inline-flex items-center gap-1 px-3 py-2 rounded-xl bg-slate-200 text-slate-700 text-sm hover:bg-slate-300 transition-colors">
                                            <span class="material-symbols-outlined text-[16px]">edit</span>
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.team-members.destroy', $member) }}" method="POST" onsubmit="return confirm('Delete this team member?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center gap-1 px-3 py-2 rounded-xl bg-red-500 text-white text-sm hover:bg-red-600 transition-colors">
                                                <span class="material-symbols-outlined text-[16px]">delete</span>
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <div class="text-slate-500">No team members yet.</div>
                            @endforelse
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>
</body>
</html>
