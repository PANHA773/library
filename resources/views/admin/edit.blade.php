<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Edit {{ ucfirst($type) }} | PBSU Admin</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Kantumruy+Pro:wght@400;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <script src="https://cdn.ckeditor.com/4.25.1-lts/full/ckeditor.js"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(circle at top left, rgba(33, 194, 167, 0.10), transparent 30%),
                linear-gradient(180deg, #f4f8fc 0%, #e7eef8 100%);
            color: #1f2937;
        }

        .headline-font {
            font-family: 'Kantumruy Pro', sans-serif;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.84);
            backdrop-filter: blur(18px);
            box-shadow: 0 16px 45px rgba(15, 23, 42, 0.08);
        }

        .lang-tab {
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .lang-tab.active {
            border-bottom: 3px solid #00183e;
            color: #00183e;
            font-weight: 600;
        }

        .lang-tab.inactive {
            border-bottom: 3px solid transparent;
            color: #9ca3af;
        }

        .lang-tab.inactive:hover {
            color: #6b7280;
        }

        .lang-content {
            display: none;
        }

        .lang-content.active {
            display: block;
        }
    </style>
</head>

<body class="min-h-screen">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-8">
            <div>
                <p class="text-sm uppercase tracking-[0.25em] text-slate-500 mb-2">{{ __('admin.control') }}</p>
                <h1 class="headline-font text-3xl md:text-4xl text-slate-900 font-bold">
                    Edit {{ ucfirst($type) }}
                </h1>
                <p class="text-slate-500 mt-2">{{ __('admin.fill_subtitle') }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                @if($type === 'book')
                    <a href="{{ route('books.show', $item->id) }}" target="_blank" class="inline-flex items-center gap-2 bg-slate-100 text-slate-800 px-5 py-2.5 rounded-full font-semibold hover:bg-slate-200 transition-all text-sm">
                        <span class="material-symbols-outlined text-[18px]">visibility</span>
                        Live Preview
                    </a>
                @endif
                <a href="{{ route('admin.index') }}" class="inline-flex items-center gap-2 text-primary hover:underline">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                    {{ __('admin.back') }}
                </a>
            </div>
        </div>

        <div class="glass-card rounded-[34px] border border-white/70 overflow-hidden">
            <div class="bg-primary px-6 md:px-8 py-7 text-white relative overflow-hidden">
                <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 20px 20px, rgba(255,255,255,0.45) 1px, transparent 0); background-size: 24px 24px;"></div>
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-white/10 flex items-center justify-center relative z-10">
                        <span class="material-symbols-outlined">edit_note</span>
                    </div>
                    <div class="relative z-10">
                        <div class="headline-font text-2xl md:text-3xl font-bold">
                            @if($type === 'book')
                                Bilingual Book Editor
                            @else
                                Edit {{ ucfirst($type) }}
                            @endif
                        </div>
                        <div class="text-white/80 text-sm">
                            @if($type === 'book')
                                Edit content in English and Khmer simultaneously
                            @else
                                {{ __('admin.fill_subtitle') }}
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-6 md:p-8">
                <form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method($method)

                    @if($type === 'book')
                        {{-- Language Tabs --}}
                        <div class="flex gap-8 border-b-2 border-slate-200 mb-2">
                            <button type="button" id="book-tab-en" class="lang-tab active py-4 px-2 text-lg font-semibold" onclick="switchBookTab('en')">🇬🇧 English</button>
                            <button type="button" id="book-tab-km" class="lang-tab inactive py-4 px-2 text-lg font-semibold headline-font" onclick="switchBookTab('km')">🇰🇭 ខ្មែរ</button>
                        </div>

                        {{-- English Content --}}
                        <div id="book-en-content" class="lang-content active space-y-5">
                            <div class="flex items-center gap-3 mb-4 pb-4 border-b-2 border-blue-100">
                                <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center">
                                    <span class="material-symbols-outlined">language</span>
                                </div>
                                <div>
                                    <div class="font-semibold text-slate-800">English Content</div>
                                    <div class="text-sm text-slate-500">Book title, author, abstract, and description in English</div>
                                </div>
                            </div>

                            <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-5">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div>
                                        <label class="block text-sm font-medium text-slate-600 mb-2">Title (English)</label>
                                        <input type="text" name="en_title" value="{{ old('en_title', $item->getTranslation('en')?->title ?? $item->getRawOriginal('title') ?? '') }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10" placeholder="Book title in English" required>
                                        @error('en_title')<span class="text-red-500 text-sm mt-1">{{ $message }}</span>@enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-slate-600 mb-2">Author Name (English)</label>
                                        <input type="text" name="en_author_name" value="{{ old('en_author_name', $item->getTranslation('en')?->author_name ?? $item->getRawOriginal('author_name') ?? '') }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10" placeholder="Author name in English">
                                        @error('en_author_name')<span class="text-red-500 text-sm mt-1">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-5">
                                <label class="block text-sm font-medium text-slate-600 mb-2">Abstract (English)</label>
                                <textarea name="en_abstract" rows="4" class="w-full rounded-3xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10" placeholder="Brief summary in English">{{ old('en_abstract', $item->getTranslation('en')?->abstract ?? $item->getRawOriginal('abstract') ?? '') }}</textarea>
                                @error('en_abstract')<span class="text-red-500 text-sm mt-1">{{ $message }}</span>@enderror
                            </div>

                            <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-5">
                                <label class="block text-sm font-medium text-slate-600 mb-2">Description (English)</label>
                                <textarea name="en_description" rows="8" class="w-full rounded-3xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10">{{ old('en_description', $item->getTranslation('en')?->description ?? $item->getRawOriginal('description') ?? '') }}</textarea>
                                @error('en_description')<span class="text-red-500 text-sm mt-1">{{ $message }}</span>@enderror
                            </div>
                        </div>

                        {{-- Khmer Content --}}
                        <div id="book-km-content" class="lang-content space-y-5">
                            <div class="flex items-center gap-3 mb-4 pb-4 border-b-2 border-red-100">
                                <div class="w-10 h-10 rounded-full bg-red-100 text-red-600 flex items-center justify-center">
                                    <span class="material-symbols-outlined">language</span>
                                </div>
                                <div>
                                    <div class="font-semibold text-slate-800">ខ្លឹមសារខ្មែរ</div>
                                    <div class="text-sm text-slate-500">ចំណងជើង អ្នកនិពន្ធ សង្ខេប និងពិពណ៌នាក្នុងខ្មែរ</div>
                                </div>
                            </div>

                            <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-5">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div>
                                        <label class="block text-sm font-medium text-slate-600 mb-2">ចំណងជើង / Title (Khmer)</label>
                                        <input type="text" name="km_title" value="{{ old('km_title', $item->getTranslation('km')?->title ?? '') }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10 headline-font" placeholder="ចំណងជើងសៀវភៅក្នុងខ្មែរ" required>
                                        @error('km_title')<span class="text-red-500 text-sm mt-1">{{ $message }}</span>@enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-slate-600 mb-2">ឈ្មោះអ្នកនិពន្ធ / Author (Khmer)</label>
                                        <input type="text" name="km_author_name" value="{{ old('km_author_name', $item->getTranslation('km')?->author_name ?? '') }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10 headline-font" placeholder="ឈ្មោះអ្នកនិពន្ធក្នុងខ្មែរ">
                                        @error('km_author_name')<span class="text-red-500 text-sm mt-1">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-5">
                                <label class="block text-sm font-medium text-slate-600 mb-2">សេចក្តីសង្ខេប / Abstract (Khmer)</label>
                                <textarea name="km_abstract" rows="4" class="w-full rounded-3xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10 headline-font" placeholder="សេចក្តីសង្ខេបក្នុងខ្មែរ">{{ old('km_abstract', $item->getTranslation('km')?->abstract ?? '') }}</textarea>
                                @error('km_abstract')<span class="text-red-500 text-sm mt-1">{{ $message }}</span>@enderror
                            </div>

                            <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-5">
                                <label class="block text-sm font-medium text-slate-600 mb-2">ពិពណ៌នា / Description (Khmer)</label>
                                <textarea name="km_description" rows="8" class="w-full rounded-3xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10 headline-font">{{ old('km_description', $item->getTranslation('km')?->description ?? '') }}</textarea>
                                @error('km_description')<span class="text-red-500 text-sm mt-1">{{ $message }}</span>@enderror
                            </div>
                        </div>

                        {{-- Shared Fields --}}
                        <div class="border-t-2 border-slate-200 pt-6 space-y-5">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="w-10 h-10 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center">
                                    <span class="material-symbols-outlined">tune</span>
                                </div>
                                <div>
                                    <div class="font-semibold text-slate-800">Shared Details</div>
                                    <div class="text-sm text-slate-500">These fields apply to both language versions</div>
                                </div>
                            </div>

                            <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-5">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div>
                                        <label class="block text-sm font-medium text-slate-600 mb-2">{{ __('admin.publisher') }}</label>
                                        <input type="text" name="publisher" value="{{ old('publisher', $item->publisher) }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-slate-600 mb-2">{{ __('admin.format') }}</label>
                                        <input type="text" name="format" value="{{ old('format', $item->format) }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10">
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-5">
                                <label class="block text-sm font-medium text-slate-600 mb-2">{{ __('admin.image_url') }}</label>
                                <input type="text" name="image_url" value="{{ old('image_url', $item->image_url) }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10" placeholder="https://...">
                                @if(!empty($item->image_url))
                                    <div class="mt-4 rounded-2xl overflow-hidden border border-slate-200 bg-white">
                                        <img src="{{ $item->image_url }}" alt="Book cover" class="w-full h-48 object-cover">
                                    </div>
                                @endif
                            </div>

                            <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-5">
                                <label class="block text-sm font-medium text-slate-600 mb-2">PDF File / ឯកសារ PDF</label>
                                <input type="file" name="pdf_file" accept="application/pdf" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10 file:mr-4 file:rounded-full file:border-0 file:bg-primary file:px-5 file:py-2.5 file:text-white file:font-semibold">
                                @if(!empty($item->pdf_path) || !empty($item->pdf_url))
                                    <p class="text-xs text-slate-500 mt-2">
                                        Current PDF:
                                        <a href="{{ $item->pdf_url ?: \Illuminate\Support\Facades\Storage::url($item->pdf_path) }}" target="_blank" class="text-primary hover:underline">Open PDF</a>
                                    </p>
                                @endif
                            </div>
                        </div>

                    @elseif($type === 'post')
                        <div>
                            <label class="block text-sm font-medium text-slate-600 mb-2">{{ __('admin.title') }}</label>
                            <input type="text" name="title" value="{{ old('title', $item->title) }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-600 mb-2">{{ __('admin.author_name') }}</label>
                            <input type="text" name="author_name" value="{{ old('author_name', $item->author_name) }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-600 mb-2">{{ __('admin.abstract') }}</label>
                            <textarea name="abstract" rows="4" class="w-full rounded-3xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10">{{ old('abstract', $item->abstract) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-600 mb-2">{{ __('admin.content') }}</label>
                            <textarea name="content" rows="10" class="w-full rounded-3xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10">{{ old('content', $item->content) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-600 mb-2">{{ __('admin.image_url') }}</label>
                            <input type="text" name="image_url" value="{{ old('image_url', $item->image_url) }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10">
                        </div>
                    @else
                        <div>
                            <label class="block text-sm font-medium text-slate-600 mb-2">{{ __('admin.title') }}</label>
                            <input type="text" name="title" value="{{ old('title', $item->title) }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-600 mb-2">{{ __('admin.image_url') }}</label>
                            <input type="text" name="image_url" value="{{ old('image_url', $item->image_url) }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10">
                        </div>
                    @endif

                    <div class="flex flex-wrap items-center gap-3 pt-4 border-t border-slate-200">
                        <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-primary px-6 py-3 text-black font-semibold hover:opacity-90 transition-all">
                            <span class="material-symbols-outlined text-[18px]">save</span>
                            {{ __('admin.save') }}
                        </button>
                        <a href="{{ route('admin.index') }}" class="text-slate-600 hover:text-slate-900 font-medium">{{ __('admin.cancel') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function switchBookTab(lang) {
            ['en', 'km'].forEach(function(l) {
                document.getElementById('book-' + l + '-content').classList.remove('active');
                document.getElementById('book-tab-' + l).classList.remove('active');
                document.getElementById('book-tab-' + l).classList.add('inactive');
            });
            document.getElementById('book-' + lang + '-content').classList.add('active');
            document.getElementById('book-tab-' + lang).classList.add('active');
            document.getElementById('book-tab-' + lang).classList.remove('inactive');
        }

        if (document.getElementsByName('en_description').length > 0) {
            CKEDITOR.replace('en_description');
        }
        if (document.getElementsByName('km_description').length > 0) {
            CKEDITOR.replace('km_description');
        }
        if (document.getElementsByName('content').length > 0) {
            CKEDITOR.replace('content');
        }
    </script>
</body>

</html>
