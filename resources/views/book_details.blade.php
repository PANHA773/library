<!DOCTYPE html>

<html class="light" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>{{ $book->title }} | {{ __('home.title' ?? 'PBSU Digital Library') }}</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&amp;family=Kantumruy+Pro:wght@400;600&amp;display=swap"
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
        .glass-nav {
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }

        .book-shadow {
            box-shadow: 0 10px 30px -5px rgba(11, 44, 95, 0.15);
        }

        .custom-scrollbar::-webkit-scrollbar {
            height: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #0B2C5F;
            border-radius: 10px;
        }

        .lotus-pattern {
            background-image: radial-gradient(circle at 2px 2px, rgba(11, 44, 95, 0.05) 1px, transparent 0);
            background-size: 24px 24px;
        }
    </style>
</head>

<body
    class="bg-surface font-body-md text-on-surface selection:bg-primary-fixed selection:text-primary overflow-x-hidden">
    @include('components.navbar')
    <!-- Main Content Canvas -->
    <main class="pt-20">
        <!-- Hero Section -->
        <section class="relative w-full h-[600px] flex items-center overflow-hidden">
            <!-- Background Image with Blur -->
            <div class="absolute inset-0 z-0">
                <img class="w-full h-full object-cover filter blur-3xl opacity-20 scale-110"
                    alt="{{ $book->title }}"
                    src="{{ $book->image_url }}" />
                <div class="absolute inset-0 bg-gradient-to-b from-surface via-transparent to-surface"></div>
            </div>
            <div
                class="max-w-container-max mx-auto px-margin-desktop grid grid-cols-1 md:grid-cols-12 gap-gutter relative z-10">
                <!-- Book Cover -->
                <div class="md:col-span-4 flex justify-center md:justify-start">
                    <div class="relative group">
                        <div
                            class="absolute -inset-4 bg-primary/5 rounded-3xl blur-2xl group-hover:bg-primary/10 transition-all duration-500">
                        </div>
                        <img class="w-[320px] aspect-[2/3] object-cover rounded-lg book-shadow relative z-10 transition-transform duration-500 group-hover:-translate-y-2"
                            alt="{{ $book->title }}"
                            src="{{ $book->image_url }}" />
                        @if($book->rating)
                        <div
                            class="absolute top-4 right-4 z-20 bg-white/90 backdrop-blur px-3 py-1 rounded-full border border-white/20 shadow-sm flex items-center gap-1">
                            <span class="material-symbols-outlined text-[18px] text-tertiary-container"
                                style="font-variation-settings: 'FILL' 1;">star</span>
                            <span class="font-label-sm text-label-sm text-primary">{{ number_format($book->rating, 1) }}</span>
                        </div>
                        @endif
                    </div>
                </div>
                <!-- Title & Actions -->
                <div class="md:col-span-8 flex flex-col justify-center mt-8 md:mt-0">
                    <a href="{{ route('books.index') }}" class="text-on-surface-variant hover:text-primary mb-4 inline-flex items-center gap-2"><span class="material-symbols-outlined">arrow_back</span> {{ __('books.back_to_books') }}</a>
                    <nav
                        class="flex items-center gap-2 mb-6 text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider">
                        <a class="hover:text-primary" href="{{ route('books.index') }}">{{ __('books.book_details') }}</a>
                        @if($book->category)
                            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                            <a class="hover:text-primary" href="{{ route('books.index', ['category' => $book->category_id]) }}">{{ $book->category->name }}</a>
                        @endif
                    </nav>
                    <h1 class="font-display-lg text-display-lg text-primary mb-4 leading-tight">{{ $book->title }}</h1>
                    <p class="font-headline-md text-headline-md text-on-surface-variant mb-8 font-light">
                        {{ __('books.by_author', ['author' => $book->author_name]) }}
                        @if($book->publication_year)
                            • {{ $book->publication_year }}
                        @endif
                    </p>
                    <div class="flex flex-wrap gap-4 items-center">
                        @php
                            $pdfUrl = $book->pdf_url ?? $book->pdf_path ?? null;
                            if ($pdfUrl && !preg_match('/^https?:\/\//', $pdfUrl) && !str_starts_with($pdfUrl, '/')) {
                                $pdfUrl = \Illuminate\Support\Facades\Storage::url($pdfUrl);
                            }
                        @endphp
                        @if($pdfUrl)
                            <a
                                href="{{ $pdfUrl }}"
                                download
                                class="bg-primary text-on-primary px-8 py-4 rounded-full font-body-lg text-body-lg flex items-center gap-3 hover:shadow-lg transition-all scale-100 active:scale-95">
                                <span class="material-symbols-outlined">download</span>
                                {{ __('books.download_pdf') }}
                            </a>
                        @else
                            <button
                                class="bg-slate-300 text-slate-500 px-8 py-4 rounded-full font-body-lg text-body-lg flex items-center gap-3 cursor-not-allowed"
                                type="button"
                                disabled>
                                <span class="material-symbols-outlined">download</span>
                                {{ __('books.pdf_not_available') }}
                            </button>
                        @endif
                        @if($pdfUrl)
                            <a
                                href="#preview-section"
                                class="bg-white/50 backdrop-blur border border-primary/20 text-primary px-8 py-4 rounded-full font-body-lg text-body-lg flex items-center gap-3 hover:bg-white/80 transition-all">
                                <span class="material-symbols-outlined">auto_stories</span>
                                {{ __('books.preview_online') }}
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </section>
        <!-- Metadata & Abstract Grid -->
        <section class="max-w-container-max mx-auto px-margin-desktop py-stack-lg lotus-pattern">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                <!-- Left Sidebar: Metadata -->
                <div class="lg:col-span-4 space-y-8">
                    <div class="bg-white p-8 rounded-3xl book-shadow border border-white/20">
                        <h3
                            class="font-headline-md text-headline-md text-primary mb-6 border-b border-surface-container-high pb-4">
                            {{ __('books.book_details') }}</h3>
                        <div class="space-y-6">
                            @if($book->isbn)
                            <div class="flex justify-between items-center gap-4">
                                <span class="text-on-surface-variant font-label-sm text-label-sm uppercase">{{ __('books.isbn') }}</span>
                                <span class="text-primary font-bold text-right">{{ $book->isbn }}</span>
                            </div>
                            @endif
                            @if($book->language)
                            <div class="flex justify-between items-center gap-4">
                                <span class="text-on-surface-variant font-label-sm text-label-sm uppercase">{{ __('books.language') }}</span>
                                <span class="text-primary font-bold text-right">{{ $book->language }}</span>
                            </div>
                            @endif
                            @if($book->pages)
                            <div class="flex justify-between items-center gap-4">
                                <span class="text-on-surface-variant font-label-sm text-label-sm uppercase">{{ __('books.pages') }}</span>
                                <span class="text-primary font-bold text-right">{{ $book->pages }}</span>
                            </div>
                            @endif
                            @if($book->publisher)
                            <div class="flex justify-between items-center gap-4">
                                <span class="text-on-surface-variant font-label-sm text-label-sm uppercase">{{ __('books.publisher') }}</span>
                                <span class="text-primary font-bold text-right">{{ $book->publisher }}</span>
                            </div>
                            @endif
                            @if($book->format)
                            <div class="flex justify-between items-center gap-4">
                                <span class="text-on-surface-variant font-label-sm text-label-sm uppercase">{{ __('books.format') }}</span>
                                <span class="text-primary font-bold text-right">{{ $book->format }}</span>
                            </div>
                            @endif
                        </div>
                        @if(!empty($book->tags) && is_array($book->tags))
                            <div class="mt-8 pt-6 border-t border-surface-container-high flex flex-wrap gap-3">
                                @foreach($book->tags as $tag)
                                    <span class="bg-primary/5 text-primary px-3 py-1 rounded-full text-label-sm font-label-sm">
                                        {{ $tag }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <div
                        class="bg-primary-container p-8 rounded-3xl text-on-primary-container relative overflow-hidden group">
                        <div class="relative z-10">
                            <h4 class="font-headline-md text-headline-md mb-2">{{ __('books.access_library') }}</h4>
                            <p class="font-body-md text-body-md opacity-80 mb-6">{{ __('books.access_library_desc') }}</p>
                            <button
                                class="bg-on-primary-container text-primary-container w-full py-3 rounded-xl font-bold hover:bg-white transition-colors">{{ __('books.become_member') }}</button>
                        </div>
                        <span
                            class="material-symbols-outlined absolute -bottom-4 -right-4 text-[120px] opacity-10 group-hover:scale-110 transition-transform duration-700">menu_book</span>
                    </div>
                </div>
                <!-- Right Canvas: Abstract & Preview -->
                <div class="lg:col-span-8 space-y-12">
                    <!-- Abstract / Description -->
                    @if($book->abstract || $book->description)
                    <div class="bg-white p-10 rounded-3xl book-shadow border border-white/20">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center">
                                <span class="material-symbols-outlined text-primary">subject</span>
                            </div>
                            <h2 class="font-headline-md text-headline-md text-primary">{{ __('books.abstract') }}</h2>
                        </div>
                        <div class="font-body-lg text-body-lg text-on-surface-variant space-y-6 leading-relaxed">
                            @if($book->abstract)
                                <p>{!! nl2br(e($book->abstract)) !!}</p>
                            @endif
                            @if($book->description)
                                <div>{!! $book->description !!}</div>
                            @endif
                        </div>
                        @if($book->author_name)
                        <div class="mt-10 flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full overflow-hidden bg-surface-container flex-shrink-0">
                                @if($book->author_image)
                                    <img class="w-full h-full object-cover"
                                        alt="{{ $book->author_name }}"
                                        src="{{ $book->author_image }}" />
                                @else
                                    <div class="w-full h-full bg-primary/10 flex items-center justify-center">
                                        <span class="material-symbols-outlined text-primary">person</span>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <p class="text-primary font-bold font-body-md">{{ $book->author_name }}</p>
                                @if($book->author_title)
                                    <p class="text-on-surface-variant text-label-sm font-label-sm">{{ $book->author_title }}</p>
                                @endif
                            </div>
                        </div>
                        @endif
                    </div>
                    @endif
                    <!-- PDF Preview Component -->
                    <div id="preview-section" class="bg-white rounded-[32px] overflow-hidden border border-slate-200 shadow-[0_18px_60px_rgba(15,23,42,0.10)] group">
                        <div class="p-6 md:px-8 bg-white border-b border-slate-200 flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <span class="material-symbols-outlined text-primary">visibility</span>
                                <span class="font-bold text-primary">{{ __('books.live_preview') }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <button class="p-2 hover:bg-slate-100 rounded-lg transition-colors"><span
                                        class="material-symbols-outlined">zoom_in</span></button>
                                <button class="p-2 hover:bg-slate-100 rounded-lg transition-colors"><span
                                        class="material-symbols-outlined">fullscreen</span></button>
                            </div>
                        </div>
                        <div class="relative min-h-[900px] bg-slate-100/80 flex items-stretch justify-center p-4 md:p-8">
                            @if($pdfUrl)
                                <div class="w-full max-w-[1100px] min-h-[840px] bg-white rounded-[28px] overflow-hidden border border-slate-200 relative transition-transform duration-700 group-hover:scale-[1.005]">
                                    <iframe
                                        src="{{ $pdfUrl }}#page=1&view=FitH"
                                        class="w-full h-full min-h-[840px]"
                                        title="{{ $book->title }} live preview">
                                    </iframe>
                                    @if($book->pages)
                                    <div class="absolute bottom-5 right-5 bg-white/95 backdrop-blur px-4 py-2.5 rounded-full border border-slate-200 text-sm font-semibold text-slate-700 shadow-sm">
                                        {{ __('books.page_x_of_y', ['total' => $book->pages]) }}
                                    </div>
                                    @endif
                                </div>
                            @else
                                <div class="w-full max-w-[720px] min-h-[840px] bg-white shadow-2xl relative transition-transform duration-700 group-hover:scale-[1.01] rounded-[28px] overflow-hidden border border-slate-200">
                                    <div class="p-14 md:p-16 space-y-6">
                                        <div class="h-8 w-3/4 bg-surface-container-highest rounded"></div>
                                        <div class="space-y-3">
                                            <div class="h-3 w-full bg-surface-container-high rounded"></div>
                                            <div class="h-3 w-full bg-surface-container-high rounded"></div>
                                            <div class="h-3 w-full bg-surface-container-high rounded"></div>
                                            <div class="h-3 w-4/5 bg-surface-container-high rounded"></div>
                                        </div>
                                        <div class="h-40 w-full bg-surface-container rounded border-2 border-dashed border-outline-variant flex items-center justify-center">
                                            <span class="material-symbols-outlined text-outline-variant text-[48px]">image</span>
                                        </div>
                                        <div class="space-y-3">
                                            <div class="h-3 w-full bg-surface-container-high rounded"></div>
                                            <div class="h-3 w-2/3 bg-surface-container-high rounded"></div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Related Books Section -->
        @if($relatedBooks->isNotEmpty())
        <section class="bg-surface-container-low py-stack-lg">
            <div class="max-w-container-max mx-auto px-margin-desktop">
                <div class="flex justify-between items-end mb-10">
                    <div>
                        <span
                            class="text-on-surface-variant font-label-sm text-label-sm uppercase tracking-widest mb-2 block">{{ __('books.curated_selection') }}</span>
                        <h2 class="font-headline-md text-headline-md text-primary">{{ __('books.related_publications') }}</h2>
                    </div>
                    <div class="flex gap-2">
                        <button
                            class="w-12 h-12 rounded-full border border-outline-variant flex items-center justify-center hover:bg-white transition-all"
                            id="prevBtn"><span class="material-symbols-outlined">arrow_back</span></button>
                        <button
                            class="w-12 h-12 rounded-full border border-outline-variant flex items-center justify-center hover:bg-white transition-all"
                            id="nextBtn"><span class="material-symbols-outlined">arrow_forward</span></button>
                    </div>
                </div>
                <div class="flex gap-gutter overflow-x-auto pb-8 custom-scrollbar scroll-smooth snap-x"
                    id="scrollContainer">
                    @foreach($relatedBooks as $relatedBook)
                    <div class="min-w-[280px] max-w-[280px] snap-start group cursor-pointer" onclick="window.location.href='{{ route('books.show', $relatedBook->id) }}'">
                        <div class="relative mb-4 overflow-hidden rounded-xl book-shadow">
                            <img class="w-full aspect-[3/4] object-cover transition-transform duration-700 group-hover:scale-110"
                                alt="{{ $relatedBook->title }}"
                                src="{{ $relatedBook->image_url }}" />
                            <div
                                class="absolute inset-0 bg-primary/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <span class="bg-white text-primary px-4 py-2 rounded-full font-bold">{{ __('books.btn_view_details') }}</span>
                            </div>
                        </div>
                        <h4 class="text-primary font-bold font-body-md truncate">{{ $relatedBook->title }}</h4>
                        <p class="text-on-surface-variant text-label-sm">{{ $relatedBook->author_name }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif
    </main>
    @include('components.footer')
    <script>
        // Micro-interactions for horizontal scroll
        const container = document.getElementById('scrollContainer');
        const nextBtn = document.getElementById('nextBtn');
        const prevBtn = document.getElementById('prevBtn');

        if (container && nextBtn && prevBtn) {
            nextBtn.addEventListener('click', () => {
                container.scrollLeft += 300;
            });

            prevBtn.addEventListener('click', () => {
                container.scrollLeft -= 300;
            });
        }

        // Navigation transparency on scroll
        window.addEventListener('scroll', () => {
            const nav = document.querySelector('nav');
            if (window.scrollY > 20) {
                nav.classList.add('shadow-md');
                nav.classList.remove('shadow-sm');
            } else {
                nav.classList.remove('shadow-md');
                nav.classList.add('shadow-sm');
            }
        });
    </script>
</body>

</html>
