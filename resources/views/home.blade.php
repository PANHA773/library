<!DOCTYPE html>

<html class="light" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>{{ __('home.title') }}</title>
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
                        "tertiary-fixed-dim": "#ffb690",
                        "gold-accent": "#D9A441"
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
                        "body-lg": ["Inter", "sans-serif"],
                        "body-md": ["Inter", "sans-serif"],
                        "display-lg": ["Inter", "sans-serif"],
                        "khmer-body": ["Kantumruy Pro", "sans-serif"],
                        "label-sm": ["Inter", "sans-serif"],
                        "headline-md": ["Inter", "sans-serif"],
                        "khmer-headline": ["Kantumruy Pro", "sans-serif"]
                    }
                },
            },
        }
    </script>
    <style>
        body {
            background-color: #F8FAFC;
            font-family: 'Inter', 'Kantumruy Pro', sans-serif;
        }

        .glass-nav {
            background-color: rgba(250, 249, 254, 0.7);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .glass-card {
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(11, 44, 95, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .glass-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 40px rgba(11, 44, 95, 0.12);
        }

        .gold-border-top {
            border-top: 2px solid #D9A441;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .lotus-pattern {
            background-image: radial-gradient(#D9A441 0.5px, transparent 0.5px);
            background-size: 24px 24px;
            opacity: 0.05;
        }
    </style>
</head>

<body class="text-on-background">
    @include('components.navbar')
    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 overflow-hidden">
        <div class="absolute inset-0 lotus-pattern pointer-events-none"></div>
        <div
            class="max-w-container-max mx-auto px-margin-desktop grid grid-cols-1 lg:grid-cols-2 gap-stack-lg items-center">
            <div class="z-10">
                <h1 class="font-khmer-headline text-display-lg text-primary mb-stack-sm leading-tight">
                    {{ __('home.hero_title') }}</h1>
                <p class="font-khmer-body text-body-lg text-on-surface-variant mb-stack-lg max-w-xl">
                    {{ __('home.hero_desc') }}
                </p>
                <!-- Hero Search Bar -->
                <div class="relative max-w-xl mb-stack-lg group">
                    <input
                        class="w-full h-16 pl-14 pr-6 rounded-full border border-outline-variant/30 bg-white/80 backdrop-blur shadow-sm focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all outline-none font-khmer-body"
                        placeholder="{{ __('home.search_placeholder') }}" type="text" />
                    <span
                        class="material-symbols-outlined absolute left-5 top-1/2 -translate-y-1/2 text-on-surface-variant group-focus-within:text-primary">search</span>
                </div>
                <div class="flex flex-wrap gap-stack-md">
                    <button
                        class="bg-primary text-on-primary px-8 py-4 rounded-full font-khmer-headline font-semibold hover:bg-primary-container transition-all flex items-center gap-2">
                        <span class="material-symbols-outlined">menu_book</span>
                        {{ __('home.btn_search_books') }}
                    </button>
                    <button
                        class="border-2 border-primary text-primary px-8 py-4 rounded-full font-khmer-headline font-semibold hover:bg-primary hover:text-on-primary transition-all">
                        {{ __('home.btn_start_learning') }}
                    </button>
                </div>
            </div>
            <div class="relative">
                <div class="rounded-3xl overflow-hidden shadow-2xl glass-card border-4 border-white">
                    <img alt="Students Studying" class="w-full h-[500px] object-cover"
                        data-alt="A cinematic, high-quality photograph of young Cambodian university students studying together in a modern, brightly lit digital library environment. The scene is filled with natural light, featuring minimalist white furniture, glass partitions, and advanced laptops. The students are engaged and focused, reflecting a mood of academic excellence and modern technological advancement in the heart of Phnom Penh."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuC1gbWsVVCTYAEjpDNASpHkXlAxCuKRJ0mNcyD9MtDoGtaquEmpafkGPTLYNaUfA2KUMpNkk1qExUwjhBAF3ZnKevuaTcA6HS3HBPkuFH-i-OzOss5ZDjgFVJeAnaJUNq0wgYWSt21d-JXbp1UsDzwwMsBDIWR7_OO8Xxi3zQpDVsnt8UDqB_faHig8bnBvaAA5oFGyoubRaQ37_Kac8EB_PFBnOBkcxsiUPerRWnO6rNeO3yOzglIM8tMGprd5B1ox0_9U-b9tzusv" />
                </div>
                <!-- Decorative Elements -->
                <div class="absolute -bottom-6 -left-6 glass-card p-6 rounded-2xl gold-border-top max-w-[200px]">
                    <p class="font-khmer-body text-label-sm text-on-surface-variant italic">
                        {{ __('home.hero_quote') }}</p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Statistics Section -->
    <section class="bg-primary-container py-16">
        <div class="max-w-container-max mx-auto px-margin-desktop">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-gutter text-center">
                @foreach($stats as $index => $stat)
                <div class="p-stack-md {{ $index > 0 ? 'border-l border-white/10' : '' }}">
                    <h3 class="font-display-lg text-on-primary mb-1">{{ $stat['value'] }}</h3>
                    <p class="font-khmer-body text-on-primary-container">
                        {{ Lang::has('home.stat_' . strtolower(str_replace(' ', '_', $stat['label']))) ? __('home.stat_' . strtolower(str_replace(' ', '_', $stat['label']))) : $stat['label'] }}
                    </p>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    
    <!-- Popular Categories -->
    <section class="py-20 bg-surface">
        <div class="max-w-container-max mx-auto px-margin-desktop">
            <div class="flex justify-between items-end mb-12">
                <div>
                    <h2 class="font-khmer-headline text-headline-md text-primary mb-2">{{ __('home.popular_categories') }}</h2>
                    <div class="w-20 h-1 bg-gold-accent rounded-full"></div>
                </div>
                <a class="text-primary font-khmer-body font-bold flex items-center gap-1 hover:underline" href="{{ url('/books') }}">
                    {{ __('home.view_all') }} <span class="material-symbols-outlined">arrow_forward</span>
                </a>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-stack-md">
                <!-- Category Cards -->
                @foreach($categories as $category)
                <div
                    class="glass-card p-6 rounded-2xl flex flex-col items-center gap-4 hover:bg-primary group transition-all cursor-pointer">
                    <div
                        class="w-16 h-16 rounded-full bg-primary/5 flex items-center justify-center group-hover:bg-white/10">
                        <span
                            class="material-symbols-outlined text-primary text-3xl group-hover:text-white">{{ $category['icon'] }}</span>
                    </div>
                    <span class="font-khmer-body font-semibold text-primary group-hover:text-white">{{ $category['name'] }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    
    <!-- Featured Books Grid (Bento Style) -->
    <section class="py-20">
        <div class="max-w-container-max mx-auto px-margin-desktop">
            <h2 class="font-khmer-headline text-headline-md text-primary mb-12 text-center">{{ __('home.featured_books') }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 grid-rows-2 gap-gutter h-auto md:h-[800px]">
                @foreach($featuredBooks as $index => $book)
                    @if($book['type'] === 'main')
                        <!-- Main Featured Item -->
                        <div class="md:col-span-2 md:row-span-2 glass-card rounded-3xl overflow-hidden relative group">
                            <img alt="Featured Book"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                                src="{{ $book['image'] }}" />
                            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/20 to-transparent p-10 flex flex-col justify-end">
                                @if($book['tag'])
                                <div class="bg-gold-accent text-white px-4 py-1 rounded-full text-label-sm w-fit mb-4">
                                    {{ $book['tag'] }}</div>
                                @endif
                                <h3 class="font-khmer-headline text-headline-md text-white mb-2">{{ $book['title'] }}</h3>
                                <p class="font-khmer-body text-on-primary-container mb-6">{{ $book['description'] }}</p>
                                <button class="bg-white text-primary px-6 py-3 rounded-full font-khmer-body font-bold w-fit hover:bg-gold-accent hover:text-white transition-colors">{{ __('home.btn_read_now') }}</button>
                            </div>
                        </div>
                    @elseif($book['type'] === 'secondary')
                        <!-- Secondary Items -->
                        <div class="glass-card rounded-3xl p-6 flex flex-col justify-between {{ $index == 1 ? 'border-t-4 border-gold-accent' : '' }}">
                            <div class="w-full aspect-[3/4] rounded-lg overflow-hidden mb-4 shadow-md">
                                <img alt="Book {{ $index }}" class="w-full h-full object-cover" src="{{ $book['image'] }}" />
                            </div>
                            <div>
                                <h4 class="font-khmer-headline text-body-lg text-primary mb-1">{{ $book['title'] }}</h4>
                                <p class="font-label-sm text-on-surface-variant">{{ $book['author'] }}</p>
                            </div>
                        </div>
                    @elseif($book['type'] === 'arrival')
                        <!-- Arrival Item -->
                        <div class="md:col-span-2 glass-card rounded-3xl p-8 flex items-center gap-stack-lg">
                            <div class="w-1/3 aspect-[3/4] rounded-lg overflow-hidden shadow-lg">
                                <img alt="Book {{ $index }}" class="w-full h-full object-cover" src="{{ $book['image'] }}" />
                            </div>
                            <div>
                                @if($book['tag'])
                                <div class="text-gold-accent font-bold mb-2">{{ $book['tag'] }}</div>
                                @endif
                                <h4 class="font-khmer-headline text-headline-md text-primary mb-2">{{ $book['title'] }}</h4>
                                <p class="font-khmer-body text-on-surface-variant mb-4">{{ $book['description'] }}</p>
                                <button class="text-primary font-bold flex items-center gap-2 hover:translate-x-2 transition-transform">
                                    {{ __('home.btn_explore') }} <span class="material-symbols-outlined">chevron_right</span>
                                </button>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </section>
    <!-- Research Repository -->
    <section class="py-20 bg-background relative overflow-hidden">
        <div class="max-w-container-max mx-auto px-margin-desktop relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-stack-lg items-center">
                <div class="order-2 lg:order-1">
                    <div class="grid grid-cols-2 gap-gutter">
                        <div class="bg-white p-6 rounded-2xl shadow-sm border border-outline-variant/10">
                            <span class="material-symbols-outlined text-primary mb-4 text-4xl">article</span>
                            <h4 class="font-khmer-headline text-body-lg text-primary mb-2">{{ __('home.box_thesis_title') }}</h4>
                            <p class="font-khmer-body text-label-sm text-on-surface-variant">{{ __('home.box_thesis_desc') }}</p>
                        </div>
                        <div class="bg-white p-6 rounded-2xl shadow-sm border border-outline-variant/10">
                            <span class="material-symbols-outlined text-primary mb-4 text-4xl">inventory_2</span>
                            <h4 class="font-khmer-headline text-body-lg text-primary mb-2">{{ __('home.box_archive_title') }}</h4>
                            <p class="font-khmer-body text-label-sm text-on-surface-variant">{{ __('home.box_archive_desc') }}</p>
                        </div>
                        <div class="bg-white p-6 rounded-2xl shadow-sm border border-outline-variant/10">
                            <span class="material-symbols-outlined text-primary mb-4 text-4xl">analytics</span>
                            <h4 class="font-khmer-headline text-body-lg text-primary mb-2">{{ __('home.box_data_title') }}</h4>
                            <p class="font-khmer-body text-label-sm text-on-surface-variant">{{ __('home.box_data_desc') }}</p>
                        </div>
                        <div class="bg-white p-6 rounded-2xl shadow-sm border border-outline-variant/10">
                            <span class="material-symbols-outlined text-primary mb-4 text-4xl">groups</span>
                            <h4 class="font-khmer-headline text-body-lg text-primary mb-2">{{ __('home.box_collab_title') }}</h4>
                            <p class="font-khmer-body text-label-sm text-on-surface-variant">{{ __('home.box_collab_desc') }}</p>
                        </div>
                    </div>
                </div>
                <div class="order-1 lg:order-2">
                    <h2 class="font-khmer-headline text-display-lg text-primary mb-stack-sm">{{ __('home.repo_heading') }}</h2>
                    <p class="font-khmer-body text-body-lg text-on-surface-variant mb-stack-lg">
                        {{ __('home.repo_desc') }}
                    </p>
                    <button
                        class="bg-primary text-on-primary px-8 py-4 rounded-full font-khmer-headline font-semibold hover:bg-gold-accent transition-all">
                        {{ __('home.btn_go_to_repo') }}
                    </button>
                </div>
            </div>
        </div>
        <!-- Decorative subtle lotus watermark -->
        <div class="absolute bottom-0 right-0 p-margin-desktop opacity-10 pointer-events-none">
            <span class="material-symbols-outlined text-[300px] text-gold-accent">filter_vintage</span>
        </div>
    </section>
    <!-- Call to Action -->
    <section class="py-20 px-margin-desktop">
        <div
            class="max-w-container-max mx-auto bg-primary rounded-[40px] p-12 md:p-24 text-center relative overflow-hidden">
            <div class="absolute inset-0 lotus-pattern opacity-10"></div>
            <div class="relative z-10 max-w-3xl mx-auto">
                <h2 class="font-khmer-headline text-display-lg text-white mb-6">{{ __('home.cta_title') }}</h2>
                <p class="font-khmer-body text-body-lg text-on-primary-container mb-10 opacity-90">
                    {{ __('home.cta_desc') }}
                </p>
                <div class="flex flex-col md:flex-row gap-stack-md justify-center">
                    <button
                        class="bg-white text-primary px-10 py-4 rounded-full font-khmer-headline font-bold hover:scale-105 transition-transform">{{ __('home.btn_register_now') }}</button>
                    <button
                        class="bg-transparent border-2 border-white text-white px-10 py-4 rounded-full font-khmer-headline font-bold hover:bg-white hover:text-primary transition-all">{{ __('home.btn_learn_more') }}</button>
                </div> text-white mb-6">ក្លាយជាសមាជិកបណ្ណាល័យ PBSU ថ្ងៃនេះ</h2>
                <p class="font-khmer-body text-body-lg text-on-primary-container mb-10 opacity-90">
                    ទទួលបានការចូលប្រើប្រាស់ធនធានគ្មានដែនកំណត់ និងចូលរួមជាមួយសហគមន៍អ្នកសិក្សាដ៏ធំបំផុតនៅកម្ពុជា។
                </p>
                <div class="flex flex-col md:flex-row gap-stack-md justify-center">
                    <button
                        class="bg-white text-primary px-10 py-4 rounded-full font-khmer-headline font-bold hover:scale-105 transition-transform">ចុះឈ្មោះឥឡូវនេះ</button>
                    <button
                        class="bg-transparent border-2 border-white text-white px-10 py-4 rounded-full font-khmer-headline font-bold hover:bg-white hover:text-primary transition-all">ស្វែងយល់បន្ថែម</button>
                </div>
            </div>
        </div>
    </section>
    @include('components.footer')
    <script>
        // Micro-interaction for the search bar focus effect
        const searchInput = document.querySelector('input[type="text"]');
        searchInput.addEventListener('focus', () => {
            searchInput.parentElement.classList.add('scale-[1.02]');
        });
        searchInput.addEventListener('blur', () => {
            searchInput.parentElement.classList.remove('scale-[1.02]');
        });

        // Simple scroll effect for navbar transparency
        window.addEventListener('scroll', () => {
            const nav = document.querySelector('nav');
            if (window.scrollY > 20) {
                nav.classList.add('shadow-md');
                nav.classList.remove('border-b-white/20');
            } else {
                nav.classList.remove('shadow-md');
                nav.classList.add('border-b-white/20');
            }
        });
    </script>
</body>

</html>
