<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>{{ $post->title }} | PBSU Digital Library</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Kantumruy+Pro:wght@400;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <style>
        body { background: #f8fafc; font-family: 'Inter', sans-serif; color: #0f172a; }
        .serif { font-family: 'Kantumruy Pro', sans-serif; }
        .article-divider { width: 40px; height: 3px; background: #f4b400; border-radius: 9999px; }
    </style>
</head>

<body class="min-h-screen flex flex-col">
    @include('components.navbar')

    <main class="flex-1 pt-[68px] pb-16">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_320px] gap-6 items-start py-10">

                {{-- Article --}}
                <article>
                    <div class="rounded-2xl overflow-hidden border border-slate-200">
                        <img
                            src="{{ $post->image_url }}"
                            alt="{{ $post->title }}"
                            class="w-full h-[380px] md:h-[460px] object-cover"
                        />
                    </div>

                    <div class="mt-6">
                        {{-- Meta row --}}
                        <div class="flex flex-wrap items-center gap-3 mb-3">
                            <span class="inline-flex items-center bg-[#eff4fb] text-[#062b57] text-[11.5px] font-medium px-3 py-1 rounded-full">
                                {{ $post->tags[0] ?? 'Blog' }}
                            </span>
                            <span class="text-[12.5px] text-slate-400">
                                {{ optional($post->published_at)->format('d M Y') }}
                            </span>
                        </div>

                        {{-- Title --}}
                        <h1 class="serif text-[28px] md:text-[36px] font-bold text-[#062b57] leading-tight mb-5">
                            {{ $post->title }}
                        </h1>

                        {{-- Actions --}}
                        <div class="flex items-center gap-2 mb-6">
                            <button class="inline-flex items-center gap-1.5 text-[13px] font-medium text-slate-500 px-3.5 py-2 rounded-lg border border-slate-200 bg-white hover:bg-[#eff4fb] hover:text-[#062b57] hover:border-[#b5d4f4] transition-all" type="button">
                                <span class="material-symbols-outlined text-[16px]">thumb_up</span>
                                Like post
                            </button>
                            <button class="inline-flex items-center gap-1.5 text-[13px] font-medium text-slate-500 px-3.5 py-2 rounded-lg border border-slate-200 bg-white hover:bg-[#eff4fb] hover:text-[#062b57] hover:border-[#b5d4f4] transition-all" type="button">
                                <span class="material-symbols-outlined text-[16px]">share</span>
                                Share
                            </button>
                        </div>

                        <div class="article-divider mb-6"></div>

                        {{-- Content --}}
                        <p class="text-[17px] leading-[1.85] text-slate-600 mb-5">
                            {{ $post->abstract }}
                        </p>
                        <div class="text-[15.5px] leading-[1.9] text-slate-500">
                            @if($post->content)
                                {!! $post->content !!}
                            @else
                                <p class="whitespace-pre-line">{{ $post->abstract }}</p>
                            @endif
                        </div>
                    </div>
                </article>

                {{-- Sidebar --}}
                <aside class="space-y-4 lg:sticky lg:top-[80px]">

                    {{-- Recent posts --}}
                    <div class="bg-white rounded-2xl border border-slate-200 p-6">
                        <h2 class="serif text-[15px] font-bold text-[#062b57] mb-1.5">Recent posts</h2>
                        <div class="article-divider mb-4"></div>
                        <ul class="space-y-0">
                            @foreach(($recentPosts ?? collect()) as $recentPost)
                                <li class="border-b border-slate-100 last:border-b-0">
                                    <a href="{{ route('blog.show', $recentPost) }}"
                                       class="block py-2.5 text-[13.5px] text-slate-600 hover:text-[#062b57] transition-colors leading-snug">
                                        {{ $recentPost->title }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- Categories --}}
                    <div class="bg-white rounded-2xl border border-slate-200 p-6">
                        <h2 class="serif text-[15px] font-bold text-[#062b57] mb-1.5">Categories</h2>
                        <div class="article-divider mb-4"></div>
                        <ul class="space-y-0">
                            @foreach(['Library news','Research updates','Student activities','Academic events','Programs & services'] as $cat)
                                <li class="border-b border-slate-100 last:border-b-0">
                                    <a href="#" class="flex items-center justify-between py-2.5 text-[13px] text-slate-600 hover:text-[#062b57] transition-colors">
                                        {{ $cat }}
                                        <span class="material-symbols-outlined text-[15px] text-slate-300">chevron_right</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- Post info --}}
                    <div class="bg-white rounded-2xl border border-slate-200 p-6">
                        <h2 class="serif text-[15px] font-bold text-[#062b57] mb-1.5">Post info</h2>
                        <div class="article-divider mb-4"></div>
                        <div class="space-y-0">
                            <div class="py-2.5 border-b border-slate-100">
                                <p class="text-[11px] font-medium uppercase tracking-widest text-slate-400 mb-0.5">Author</p>
                                <p class="text-[13.5px] font-medium text-slate-700">{{ $post->author_name }}</p>
                            </div>
                            <div class="py-2.5 border-b border-slate-100">
                                <p class="text-[11px] font-medium uppercase tracking-widest text-slate-400 mb-0.5">Published</p>
                                <p class="text-[13.5px] font-medium text-slate-700">{{ optional($post->published_at)->format('d M Y') }}</p>
                            </div>
                            <div class="pt-2.5">
                                <p class="text-[11px] font-medium uppercase tracking-widest text-slate-400 mb-2">Tags</p>
                                <div class="flex flex-wrap gap-1.5">
                                    @forelse($post->tags ?? [] as $tag)
                                        <span class="text-[11.5px] bg-slate-100 text-slate-500 px-2.5 py-1 rounded-full">{{ $tag }}</span>
                                    @empty
                                        <span class="text-[13px] text-slate-400">No tags</span>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>

                </aside>
            </div>
        </div>
    </main>

    @include('components.footer')
</body>
</html>