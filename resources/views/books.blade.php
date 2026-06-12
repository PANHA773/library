<!DOCTYPE html>

<html class="light" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>{{ __('books.title') }}</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Noto+Serif+Khmer:wght@400;700&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet" />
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
        .glass-nav {
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }

        .lotus-pattern {
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M30 5 L35 20 L50 20 L38 30 L45 45 L30 35 L15 45 L22 30 L10 20 L25 20 Z' fill='%230B2C5F' fill-opacity='0.03' fill-rule='evenodd'/%3E%3C/svg%3E");
        }

        .book-card-shadow {
            box-shadow: 0 10px 30px -5px rgba(11, 44, 95, 0.1);
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #0b2c5f20;
            border-radius: 10px;
        }
    </style>
</head>

<body
    class="bg-background text-on-surface font-body-md lotus-pattern min-h-screen selection:bg-primary-fixed selection:text-primary">
    @include('components.navbar')
    <main class="pt-32 pb-stack-lg max-w-container-max mx-auto px-margin-desktop">
        <!-- Hero Header -->
        <section class="mb-16">
            <h1 class="font-khmer-headline text-display-lg text-primary mb-4">{{ __('books.hero_title') }}</h1>
            <!-- Search Bar -->
            <form method="GET" action="{{ route('books.index') }}" class="relative w-full max-w-3xl">
                <input
                    name="q"
                    value="{{ $search ?? '' }}"
                    class="w-full h-16 pl-14 pr-6 rounded-full border-2 border-outline-variant/30 focus:border-primary focus:ring-0 bg-white/50 backdrop-blur-sm transition-all font-khmer-body placeholder:text-outline"
                    placeholder="{{ __('books.search_placeholder') }}"
                    type="text" />
                <button type="submit" class="absolute left-5 top-1/2 -translate-y-1/2 text-primary text-2xl hover:text-primary/80 transition-colors">
                    <span class="material-symbols-outlined">search</span>
                </button>
            </form>
        </section>
        <div class="flex flex-col lg:flex-row gap-gutter">
            <!-- Sidebar Filters -->
            <aside class="w-full lg:w-72 shrink-0 space-y-8">
                <form id="filterForm" method="GET" action="{{ route('books.index') }}" class="bg-white p-6 rounded-xl book-card-shadow border-t-2 border-primary-container">
                    <h3 class="font-khmer-headline text-primary mb-6 flex items-center gap-2">
                        <span class="material-symbols-outlined text-xl">filter_list</span>
                        {{ __('books.filter_heading') }}
                    </h3>
                    <div class="space-y-6">
                        <!-- Preserve Search Query -->
                        @if($search)
                            <input type="hidden" name="q" value="{{ $search }}">
                        @endif
                        
                        <!-- Category -->
                        <div>
                            <label class="block font-khmer-body text-sm font-bold text-on-surface-variant mb-3">{{ __('books.filter_category') }}</label>
                            <div class="flex flex-wrap gap-2">
                                <button type="button" onclick="document.getElementById('filterForm').category.value = ''; document.getElementById('filterForm').submit();"
                                    class="px-3 py-1.5 rounded-full {{ $category === '' ? 'bg-primary/5 text-primary border border-primary/10' : 'bg-surface-container hover:bg-primary/5 border border-surface-container text-on-surface-variant' }} text-xs font-semibold cursor-pointer transition-colors">{{ __('books.filter_all') }}</button>
                                @foreach($categories as $cat)
                                <button type="button" onclick="document.getElementById('filterForm').category.value = '{{ $cat->id }}'; document.getElementById('filterForm').submit();"
                                    class="px-3 py-1.5 rounded-full {{ $category == $cat->id ? 'bg-primary/5 text-primary border border-primary/10' : 'bg-surface-container hover:bg-primary/5 border border-surface-container text-on-surface-variant' }} text-xs font-semibold cursor-pointer transition-colors">{{ $cat->name }}</button>
                                @endforeach
                            </div>
                            <input type="hidden" id="categoryInput" name="category" value="{{ $category }}">
                        </div>
                        <!-- Year Range -->
                        <div>
                            <label class="block font-khmer-body text-sm font-bold text-on-surface-variant mb-3">{{ __('books.filter_year') }}</label>
                            <select name="year" onchange="document.getElementById('filterForm').submit();"
                                class="w-full bg-surface-container-low border-none rounded-lg font-body-md text-sm p-2.5 cursor-pointer">
                                <option value="">{{ __('books.filter_year_all') }}</option>
                                <option value="2024" {{ $year === '2024' ? 'selected' : '' }}>2024</option>
                                <option value="2023" {{ $year === '2023' ? 'selected' : '' }}>2023</option>
                                <option value="2020-2022" {{ $year === '2020-2022' ? 'selected' : '' }}>2020-2022</option>
                                <option value="before-2020" {{ $year === 'before-2020' ? 'selected' : '' }}>{{ __('books.filter_year_before_2020') }}</option>
                            </select>
                        </div>
                        <!-- Sort By -->
                        <div>
                            <label class="block font-khmer-body text-sm font-bold text-on-surface-variant mb-3">{{ __('books.filter_sort') }}</label>
                            <div class="space-y-2">
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input value="newest" {{ $sort === 'newest' ? 'checked' : '' }} onchange="document.getElementById('filterForm').submit();" class="text-primary focus:ring-0" name="sort" type="radio" />
                                    <span class="text-sm font-body-md group-hover:text-primary transition-colors">{{ __('books.filter_sort_newest') }}</span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input value="popularity" {{ $sort === 'popularity' ? 'checked' : '' }} onchange="document.getElementById('filterForm').submit();" class="text-primary focus:ring-0" name="sort" type="radio" />
                                    <span class="text-sm font-body-md group-hover:text-primary transition-colors">{{ __('books.filter_sort_popularity') }}</span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input value="title-az" {{ $sort === 'title-az' ? 'checked' : '' }} onchange="document.getElementById('filterForm').submit();" class="text-primary focus:ring-0" name="sort" type="radio" />
                                    <span class="text-sm font-body-md group-hover:text-primary transition-colors">{{ __('books.filter_sort_title_az') }}</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    <button type="button" onclick="document.location.href='{{ route('books.index') }}'; return false;"
                        class="w-full mt-8 py-3 bg-primary/10 text-primary rounded-full font-khmer-body text-sm hover:bg-primary/20 transition-all">
                        {{ __('books.filter_clear') }}
                    </button>
                </form>
                <!-- Subtle Lotus Watermark in Sidebar -->
                <div class="flex justify-center opacity-10 py-8">
                    <span class="material-symbols-outlined text-8xl"
                        style="font-variation-settings: 'FILL' 0;">eco</span>
                </div>
            </aside>
            <!-- Book Grid -->
            <div class="flex-1">
                @if($search || $category || $year || $sort !== 'newest')
                <div class="mb-8 p-4 bg-primary/5 rounded-lg border border-primary/10">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3 flex-1">
                            <span class="material-symbols-outlined text-primary flex-shrink-0 mt-0.5">info</span>
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-primary mb-2">
                                    @if($books->count() > 0)
                                        {!! trans_choice('books.results_found', $books->count(), ['count' => '<strong>' . $books->count() . '</strong>']) !!}
                                    @else
                                        {{ __('books.results_none') }}
                                    @endif
                                </p>
                                <div class="flex flex-wrap gap-2">
                                    @if($search)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-white rounded-full text-xs text-primary border border-primary/20">
                                            <span>{{ __('books.filter_label_search') }}: "{{ $search }}"</span>
                                            <a href="{{ route('books.index', ['category' => $category, 'year' => $year, 'sort' => $sort]) }}" class="hover:opacity-70 font-bold">×</a>
                                        </span>
                                    @endif
                                    @if($category)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-white rounded-full text-xs text-primary border border-primary/20">
                                            <span>{{ __('books.filter_label_category') }}: {{ \App\Models\Category::find($category)?->name ?? 'Unknown' }}</span>
                                            <a href="{{ route('books.index', ['q' => $search, 'year' => $year, 'sort' => $sort]) }}" class="hover:opacity-70 font-bold">×</a>
                                        </span>
                                    @endif
                                    @if($year)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-white rounded-full text-xs text-primary border border-primary/20">
                                            <span>{{ __('books.filter_label_year') }}: {{ $year }}</span>
                                            <a href="{{ route('books.index', ['q' => $search, 'category' => $category, 'sort' => $sort]) }}" class="hover:opacity-70 font-bold">×</a>
                                        </span>
                                    @endif
                                    @if($sort !== 'newest')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-white rounded-full text-xs text-primary border border-primary/20">
                                            <span>{{ __('books.filter_label_sort') }}: {{ ucfirst(str_replace('-', ' ', $sort)) }}</span>
                                            <a href="{{ route('books.index', ['q' => $search, 'category' => $category, 'year' => $year]) }}" class="hover:opacity-70 font-bold">×</a>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('books.index') }}" class="text-xs text-primary/70 hover:text-primary underline flex-shrink-0 whitespace-nowrap">{{ __('books.filter_clear_all') }}</a>
                    </div>
                </div>
                @endif
                
                @if($books->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-gutter">
                    @foreach($books as $book)
                    <div
                        class="bg-white rounded-[24px] p-5 book-card-shadow hover:-translate-y-1 transition-transform group border border-outline-variant/10">
                        <div class="relative mb-6 overflow-hidden rounded-[16px] aspect-[3/4]">
                            <img alt="Book Cover"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                src="{{ $book->image_url }}" />
                            @if($loop->first)
                            <div
                                class="absolute top-4 left-4 bg-primary text-on-primary px-3 py-1 rounded-full text-[10px] font-bold tracking-widest uppercase">
                                {{ __('books.badge_new') }}</div>
                            @endif
                        </div>
                        <div class="px-2">
                            <span
                                class="text-xs font-bold text-primary-container/60 tracking-wider uppercase mb-2 block">{{ $book->category->name ?? 'Category' }}</span>
                            <h3 class="font-khmer-headline text-lg text-primary mb-1 line-clamp-1">{{ $book->title }}</h3>
                            <p class="font-body-md text-sm text-on-surface-variant font-semibold mb-3">ISBN: {{ $book->isbn }}</p>
                            <div class="flex items-center gap-2 mb-4 text-outline">
                                <span class="material-symbols-outlined text-sm">person</span>
                                <span class="text-xs font-body-md">{{ __('books.by_author', ['author' => $book->author_name ?? 'Unknown']) }}</span>
                            </div>
                            <p
                                class="text-sm text-on-surface-variant line-clamp-2 font-khmer-body mb-6 leading-relaxed">
                                {{ $book->description }}</p>
                            <a href="{{ route('books.show', $book->id) }}"
                                class="w-full inline-flex items-center justify-center gap-2 py-3 border border-primary/20 text-primary rounded-full font-label-sm hover:bg-primary hover:text-on-primary transition-all">
                                {{ __('books.btn_view_details') }}
                                <span class="material-symbols-outlined text-lg">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <!-- Empty State -->
                <div class="bg-primary/5 rounded-[24px] border-2 border-dashed border-primary/20 flex flex-col items-center justify-center p-12 text-center min-h-[500px]">
                    <span class="material-symbols-outlined text-6xl text-primary/40 mb-4" style="font-variation-settings: 'FILL' 0;">auto_stories</span>
                    <h4 class="font-khmer-headline text-xl text-primary/60 mb-2">
                        @if($search)
                            {{ __('books.empty_search_title') }}
                        @else
                            {{ __('books.empty_default_title') }}
                        @endif
                    </h4>
                    <p class="text-sm text-on-surface-variant/70 mb-6 font-body-md max-w-md">
                        @if($search)
                            {{ __('books.empty_search_desc') }}
                        @else
                            {{ __('books.empty_default_desc') }}
                        @endif
                    </p>
                    @if($search)
                    <a href="{{ route('books.index') }}" class="bg-primary text-on-primary px-8 py-3 rounded-full font-label-sm shadow-sm hover:shadow-md active:scale-95 transition-all">
                        {{ __('books.btn_browse_all') }}
                    </a>
                    @endif
                </div>
                @endif
                <!-- Pagination -->
                @if($books->count() > 0)
                <div class="mt-16 flex items-center justify-center gap-2">
                    <button
                        class="w-10 h-10 rounded-full border border-outline-variant flex items-center justify-center hover:bg-primary hover:text-on-primary transition-colors">
                        <span class="material-symbols-outlined">chevron_left</span>
                    </button>
                    <button class="w-10 h-10 rounded-full bg-primary text-on-primary font-bold">1</button>
                    <button
                        class="w-10 h-10 rounded-full border border-outline-variant flex items-center justify-center hover:bg-primary/10 transition-colors">2</button>
                    <button
                        class="w-10 h-10 rounded-full border border-outline-variant flex items-center justify-center hover:bg-primary/10 transition-colors">3</button>
                    <span class="px-2">...</span>
                    <button
                        class="w-10 h-10 rounded-full border border-outline-variant flex items-center justify-center hover:bg-primary/10 transition-colors">12</button>
                    <button
                        class="w-10 h-10 rounded-full border border-outline-variant flex items-center justify-center hover:bg-primary hover:text-on-primary transition-colors">
                        <span class="material-symbols-outlined">chevron_right</span>
                    </button>
                </div>
                @endif
            </div>
        </div>
    </main>
    @include('components.footer')
    <script>
        // Micro-interaction for scroll effects on header
        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            if (window.scrollY > 20) {
                header.classList.add('shadow-md');
                header.classList.remove('shadow-sm');
            } else {
                header.classList.add('shadow-sm');
                header.classList.remove('shadow-md');
            }
        });

        // Toggle Active States on categories
        document.querySelectorAll('.cursor-pointer').forEach(chip => {
            chip.addEventListener('click', function () {
                if (this.parentElement.querySelector('.bg-primary')) {
                    this.parentElement.querySelector('.bg-primary').classList.remove('bg-primary', 'text-on-primary', 'border-primary/10');
                    this.parentElement.querySelector('.bg-primary')?.classList.add('bg-surface-container', 'text-on-surface-variant');
                }
                this.classList.remove('bg-surface-container', 'text-on-surface-variant');
                this.classList.add('bg-primary', 'text-on-primary', 'border-primary/10');
            });
        });
    </script>
</body>

</html>
