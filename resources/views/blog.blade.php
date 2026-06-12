<!DOCTYPE html>

<html lang="km">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Blog | PBSU Digital Library</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&amp;family=Noto+Serif+Khmer:wght@400;700&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "inverse-on-surface": "#f1f0f5",
                        "on-primary": "#ffffff",
                        "on-secondary-fixed": "#0a1c35",
                        "tertiary-fixed": "#ffdbca",
                        "surface-variant": "#e3e2e7",
                        "background": "#faf9fe",
                        "surface-dim": "#dad9de",
                        "tertiary-container": "#501f00",
                        "on-surface": "#1a1b1f",
                        "surface": "#faf9fe",
                        "primary-fixed": "#d8e2ff",
                        "primary-fixed-dim": "#aec6ff",
                        "secondary-container": "#cdddff",
                        "on-primary-fixed": "#001a42",
                        "on-secondary": "#ffffff",
                        "error-container": "#ffdad6",
                        "on-surface-variant": "#44474f",
                        "surface-tint": "#435e93",
                        "surface-container-highest": "#e3e2e7",
                        "outline-variant": "#c4c6d1",
                        "on-primary-fixed-variant": "#2a467a",
                        "inverse-surface": "#2f3034",
                        "primary-container": "#0b2c5f",
                        "on-primary-container": "#7b95ce",
                        "secondary-fixed-dim": "#b7c7e8",
                        "on-tertiary-fixed": "#331100",
                        "on-secondary-container": "#52617e",
                        "on-tertiary-fixed-variant": "#703715",
                        "on-background": "#1a1b1f",
                        "surface-container-high": "#e9e7ec",
                        "primary": "#00183e",
                        "surface-bright": "#faf9fe",
                        "surface-container-low": "#f4f3f8",
                        "outline": "#747780",
                        "secondary-fixed": "#d6e3ff",
                        "surface-container-lowest": "#ffffff",
                        "on-tertiary-container": "#ce835a",
                        "error": "#ba1a1a",
                        "secondary": "#4f5f7b",
                        "on-tertiary": "#ffffff",
                        "inverse-primary": "#aec6ff",
                        "tertiary": "#2f0f00",
                        "on-error": "#ffffff",
                        "surface-container": "#eeedf2",
                        "on-secondary-fixed-variant": "#374762",
                        "on-error-container": "#93000a",
                        "tertiary-fixed-dim": "#ffb690"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "unit": "8px",
                        "container-max": "1280px",
                        "stack-lg": "48px",
                        "margin-desktop": "64px",
                        "gutter": "24px",
                        "margin-mobile": "20px",
                        "stack-md": "24px",
                        "stack-sm": "12px"
                    },
                    "fontFamily": {
                        "body-lg": ["Inter"],
                        "body-md": ["Inter"],
                        "display-lg": ["Inter"],
                        "khmer-body": ["Kantumruy Pro"],
                        "label-sm": ["Inter"],
                        "display-lg-mobile": ["Inter"],
                        "headline-md": ["Inter"],
                        "khmer-headline": ["Kantumruy Pro"]
                    },
                    "fontSize": {
                        "body-lg": ["18px", { "lineHeight": "1.6", "fontWeight": "400" }],
                        "body-md": ["16px", { "lineHeight": "1.6", "fontWeight": "400" }],
                        "display-lg": ["48px", { "lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                        "khmer-body": ["16px", { "lineHeight": "1.8", "fontWeight": "400" }],
                        "label-sm": ["13px", { "lineHeight": "1", "letterSpacing": "0.05em", "fontWeight": "600" }],
                        "display-lg-mobile": ["32px", { "lineHeight": "1.2", "fontWeight": "700" }],
                        "headline-md": ["24px", { "lineHeight": "1.3", "fontWeight": "600" }],
                        "khmer-headline": ["24px", { "lineHeight": "1.5", "fontWeight": "600" }]
                    }
                },
            },
        }
    </script>
    <style>
        body {
            background-color: #F8FAFC;
            font-family: 'Inter', 'Kantumruy Pro', sans-serif;
            color: #1a1b1f;
        }

        .glass-nav {
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }

        .lotus-pattern {
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M30 5C35 15 45 15 45 30C45 45 35 45 30 55C25 45 15 45 15 30C15 15 25 15 30 5Z' fill='%230B2C5F' fill-opacity='0.03'/%3E%3C/svg%3E");
        }

        .article-card-shadow {
            box-shadow: 0 10px 30px -10px rgba(11, 44, 95, 0.1);
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>

<body class="bg-background">
    @include('components.navbar')
    <main class="pt-28 pb-stack-lg relative overflow-hidden">
        <!-- Background Lotus Pattern -->
        <div class="absolute inset-0 lotus-pattern opacity-40 pointer-events-none"></div>
        <div class="max-w-container-max mx-auto px-margin-desktop relative z-10">
            <!-- Hero Featured Article -->
            <section class="mb-16">
                @if($featuredPost)
                <div
                    class="relative group cursor-pointer overflow-hidden rounded-[32px] article-card-shadow bg-surface-container-lowest flex flex-col md:flex-row h-[560px] border border-white/40">
                    <div class="w-full md:w-3/5 h-64 md:h-full overflow-hidden">
                        <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                            src="{{ $featuredPost->image_url }}" />
                    </div>
                    <div class="w-full md:w-2/5 p-10 flex flex-col justify-center bg-white/60 backdrop-blur-md">
                        <div class="flex items-center gap-2 mb-4">
                            <span
                                class="bg-primary-container/10 text-on-primary-container px-3 py-1 rounded-full font-label-sm text-label-sm">{{ $featuredPost->tags[0] ?? 'អត្ថបទពិសេស' }}</span>
                            <span class="text-outline text-label-sm">{{ \Carbon\Carbon::parse($featuredPost->published_at)->format('d M Y') }}</span>
                        </div>
                        <h1 class="font-khmer-headline text-khmer-headline text-primary mb-6 leading-tight">
                            {{ $featuredPost->title }}</h1>
                        <p class="font-khmer-body text-khmer-body text-on-surface-variant mb-8 line-clamp-3">
                            {{ $featuredPost->abstract }}</p>
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-full bg-secondary-container flex items-center justify-center text-primary font-bold">
                                {{ mb_substr($featuredPost->author_name ?? '', 0, 1) }}</div>
                            <div class="flex flex-col">
                                <span class="font-body-md text-body-md font-bold text-primary">{{ $featuredPost->author_name }}</span>
                            </div>
                        </div>
                    </div>
                    <div
                        class="absolute top-4 right-4 bg-primary text-white w-12 h-12 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <span class="material-symbols-outlined">arrow_outward</span>
                    </div>
                </div>
                @endif
            </section>
            <!-- Filters & Tags -->
            <section class="flex flex-wrap items-center justify-between gap-gutter mb-10">
                <div class="flex flex-wrap gap-stack-sm">
                    <button
                        class="bg-primary text-on-primary px-6 py-2 rounded-full font-khmer-body text-[14px]">ទាំងអស់</button>
                    <button
                        class="bg-surface-container-high text-on-surface-variant px-6 py-2 rounded-full font-khmer-body text-[14px] hover:bg-primary/5 transition-colors">បច្ចេកវិទ្យា</button>
                    <button
                        class="bg-surface-container-high text-on-surface-variant px-6 py-2 rounded-full font-khmer-body text-[14px] hover:bg-primary/5 transition-colors">ការសិក្សា</button>
                    <button
                        class="bg-surface-container-high text-on-surface-variant px-6 py-2 rounded-full font-khmer-body text-[14px] hover:bg-primary/5 transition-colors">ប្រវត្តិសាស្ត្រ</button>
                    <button
                        class="bg-surface-container-high text-on-surface-variant px-6 py-2 rounded-full font-khmer-body text-[14px] hover:bg-primary/5 transition-colors">សេចក្តីជូនដំណឹង</button>
                </div>
                <div class="relative w-full md:w-80">
                    <span
                        class="absolute left-4 top-1/2 -translate-y-1/2 material-symbols-outlined text-outline">search</span>
                    <input
                        class="w-full pl-12 pr-6 py-3 bg-white border border-outline-variant rounded-full font-khmer-body focus:outline-none focus:border-primary transition-colors"
                        placeholder="ស្វែងរកអត្ថបទ..." type="text" />
                </div>
            </section>
            <!-- Latest Articles Grid -->
            <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter">
                @foreach($posts->where('id', '!=', optional($featuredPost)->id) as $post)
                    @if($post->is_featured)
                        <div class="group flex flex-col bg-primary-container text-on-primary-container rounded-3xl overflow-hidden article-card-shadow transition-transform hover:-translate-y-2 duration-300 lg:col-span-2">
                            <div class="flex flex-col md:flex-row h-full">
                                <div class="w-full md:w-1/2 h-full overflow-hidden">
                                    <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" src="{{ $post->image_url }}" />
                                </div>
                                <div class="w-full md:w-1/2 p-10 flex flex-col">
                                    <div class="flex items-center gap-2 mb-4">
                                        <span class="bg-white/10 px-3 py-1 rounded-full font-label-sm text-label-sm text-on-primary-container">{{ $post->tags[0] ?? '' }}</span>
                                        <span class="text-white/60 text-label-sm">{{ \Carbon\Carbon::parse($post->published_at)->format('d M Y') }}</span>
                                    </div>
                                    <h3 class="font-khmer-headline text-headline-md text-white mb-6 leading-tight">{{ $post->title }}</h3>
                                    <p class="font-khmer-body text-khmer-body text-on-primary-container/80 mb-8">{{ Str::limit($post->abstract, 150) }}</p>
                                    <div class="mt-auto">
                                        <a href="{{ route('blog.show', $post) }}"
                                            class="bg-white text-primary px-8 py-3 rounded-full font-label-sm text-label-sm hover:bg-opacity-90 transition-all shadow-lg flex items-center gap-2 w-fit">
                                            អានបន្ត <span class="material-symbols-outlined text-[18px]">east</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="group flex flex-col bg-white rounded-3xl overflow-hidden border border-outline-variant/30 article-card-shadow transition-transform hover:-translate-y-2 duration-300">
                            <div class="relative h-60 overflow-hidden">
                                <img class="w-full h-full object-cover rounded-t-3xl transition-transform duration-500 group-hover:scale-110" src="{{ $post->image_url }}" />
                                <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-primary font-label-sm text-[11px] uppercase tracking-wider font-bold">{{ $post->tags[0] ?? '' }}</div>
                            </div>
                            <div class="p-8 flex flex-col h-full">
                                <span class="text-outline font-label-sm mb-3">{{ \Carbon\Carbon::parse($post->published_at)->format('d M Y') }}</span>
                                <h3 class="font-khmer-headline text-[20px] text-primary mb-4 leading-snug">{{ $post->title }}</h3>
                                <p class="font-khmer-body text-[15px] text-on-surface-variant mb-6 line-clamp-3">{{ $post->abstract }}</p>
                                <div class="mt-auto flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="w-8 h-8 rounded-full bg-primary-container/20 text-primary flex items-center justify-center font-bold text-xs">{{ mb_substr($post->author_name ?? '', 0, 1) }}</span>
                                        <span class="font-body-md text-[14px] font-medium text-on-surface">{{ $post->author_name }}</span>
                                    </div>
                                    <a href="{{ route('blog.show', $post) }}"
                                        class="material-symbols-outlined text-primary opacity-0 group-hover:opacity-100 transition-all transform translate-x-2 group-hover:translate-x-0">arrow_forward</a>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </section>
            <!-- Newsletter Section -->
            <section
                class="mt-24 bg-white/40 backdrop-blur-xl border border-white/60 p-12 rounded-[40px] text-center relative overflow-hidden article-card-shadow">
                <div class="absolute -bottom-10 -right-10 w-48 h-48 lotus-pattern opacity-20 transform rotate-12"></div>
                <div class="relative z-10 max-w-2xl mx-auto">
                    <h2 class="font-khmer-headline text-headline-md text-primary mb-4">ទទួលបានព័ត៌មានថ្មីៗមុនគេ</h2>
                    <p class="font-khmer-body text-on-surface-variant mb-8">
                        ចុះឈ្មោះតាមរយៈអ៊ីមែលដើម្បីទទួលបានអត្ថបទស្រាវជ្រាវ និងព្រឹត្តិការណ៍ថ្មីៗពីបណ្ណាល័យរបស់យើង។</p>
                    <form class="flex flex-col md:flex-row gap-4">
                        <input
                            class="flex-grow px-8 py-4 bg-white border border-outline-variant rounded-full font-body-md focus:outline-none focus:border-primary transition-colors shadow-inner"
                            placeholder="អាសយដ្ឋានអ៊ីមែលរបស់អ្នក" type="email" />
                        <button
                            class="bg-primary text-on-primary px-10 py-4 rounded-full font-khmer-body text-[16px] font-bold hover:shadow-xl transition-all scale-100 active:scale-95">ចុះឈ្មោះឥឡូវនេះ</button>
                    </form>
                </div>
            </section>
        </div>
    </main>
    @include('components.footer')
    <script>
        // Simple scroll effect for navigation
        window.addEventListener('scroll', () => {
            const nav = document.querySelector('nav');
            if (window.scrollY > 20) {
                nav.classList.add('shadow-md');
                nav.classList.remove('shadow-sm');
                nav.classList.add('bg-surface/90');
            } else {
                nav.classList.remove('shadow-md');
                nav.classList.add('shadow-sm');
                nav.classList.remove('bg-surface/90');
            }
        });

        // Hover animation for cards using JS for additional micro-interactions
        const cards = document.querySelectorAll('.group');
        cards.forEach(card => {
            card.addEventListener('mouseenter', () => {
                // Subtle scale effect on interactive elements handled by CSS
            });
        });
    </script>
</body>

</html>
