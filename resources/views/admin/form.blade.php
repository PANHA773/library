<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>{{ ucfirst($mode) }} {{ ucfirst($type) }} | PBSU Admin</title>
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
                    {{ ucfirst($mode) }} {{ ucfirst($type) }}
                </h1>
                <p class="text-slate-500 mt-2">{{ __('admin.subtitle') }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('lang.switch', 'en') }}" class="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm font-semibold {{ app()->getLocale() === 'en' ? 'bg-primary text-white border-primary' : 'bg-white text-slate-700 border-slate-200' }}">
                    {{ __('admin.lang_en') }}
                </a>
                <a href="{{ route('lang.switch', 'km') }}" class="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm font-semibold {{ app()->getLocale() === 'km' ? 'bg-primary text-white border-primary' : 'bg-white text-slate-700 border-slate-200' }}">
                    {{ __('admin.lang_km') }}
                </a>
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
                            {{ $type === 'post' ? __('admin.editor') : ucfirst($mode) . ' ' . ucfirst($type) }}
                        </div>
                        <div class="text-white/80 text-sm">
                            {{ $type === 'post' ? __('admin.editor_subtitle') : __('admin.fill_subtitle') }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-6 md:p-8">
                <form action="{{ $action }}" method="POST" class="space-y-6" enctype="multipart/form-data">
                    @csrf
                    @method($method)

                    @if($type === 'message')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-slate-600 mb-2">{{ __('admin.name') }}</label>
                                <input type="text" name="name" value="{{ old('name', $item->name) }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-600 mb-2">{{ __('admin.email') }}</label>
                                <input type="email" name="email" value="{{ old('email', $item->email) }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10" required>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-600 mb-2">{{ __('admin.subject') }}</label>
                            <input type="text" name="subject" value="{{ old('subject', $item->subject) }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-600 mb-2">{{ __('admin.message') }}</label>
                            <textarea name="message" rows="8" class="w-full rounded-3xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10" required>{{ old('message', $item->message) }}</textarea>
                        </div>
                    @elseif($type === 'team-member')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-slate-600 mb-2">Name / ឈ្មោះ</label>
                                <input type="text" name="name" value="{{ old('name', $item->name) }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-600 mb-2">Role / តួនាទី</label>
                                <input type="text" name="role" value="{{ old('role', $item->role) }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10" required>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-slate-600 mb-2">Upload Image / ផ្ទុករូបភាព</label>
                                <input type="file" name="image_file" accept="image/*" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10 file:mr-4 file:rounded-full file:border-0 file:bg-primary file:px-5 file:py-2.5 file:text-white file:font-semibold">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-600 mb-2">Image URL / តំណរូបភាព</label>
                                <input type="text" name="image_url" value="{{ old('image_url', $item->image_url) }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10" placeholder="https://...">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-slate-600 mb-2">Email / អ៊ីមែល</label>
                                <input type="email" name="email" value="{{ old('email', $item->email) }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-600 mb-2">Telegram URL</label>
                                <input type="url" name="telegram_url" value="{{ old('telegram_url', $item->telegram_url) }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10" placeholder="https://t.me/...">
                            </div>
                        </div>

                        @if(!empty($item->image_path) || !empty($item->image_url))
                            <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-5">
                                <div class="flex items-center gap-4">
                                    <div class="w-20 h-20 rounded-2xl overflow-hidden bg-white border border-slate-200 shrink-0">
                                        <img src="{{ $item->image_path ? \Illuminate\Support\Facades\Storage::url($item->image_path) : $item->image_url }}" alt="Current team member image" class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <div class="font-semibold text-slate-800">Current Image</div>
                                        <div class="text-sm text-slate-500">Uploaded photo will be shown on About page</div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div>
                            <label class="block text-sm font-medium text-slate-600 mb-2">Facebook URL</label>
                            <input type="url" name="facebook_url" value="{{ old('facebook_url', $item->facebook_url) }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10" placeholder="https://facebook.com/...">
                        </div>
                    @elseif($type === 'category')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-slate-600 mb-2">{{ __('admin.category_name_en') }}</label>
                                <input type="text" name="en_name" value="{{ old('en_name', $item->translations()->where('locale','en')->first()?->name ?? $item->name) }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10" required placeholder="e.g. Technology">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-600 mb-2">{{ __('admin.category_name_km') }}</label>
                                <input type="text" name="km_name" value="{{ old('km_name', $item->translations()->where('locale','km')->first()?->name ?? '') }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10 headline-font" required placeholder="ឧទាហរណ៍ ​បច្ចេកវិទ្យា">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-600 mb-2">{{ __('admin.icon') }}</label>
                            <input type="text" name="icon" value="{{ old('icon', $item->icon) }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10" placeholder="category">
                        </div>
                    @else
                        @if($type === 'post')
                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                                <div class="lg:col-span-8 space-y-6">
                                    <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-5">
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                            <div>
                                                <label class="block text-sm font-medium text-slate-600 mb-2">{{ __('admin.title') }}</label>
                                                <input type="text" name="title" value="{{ old('title', $item->title) }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10" required>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-slate-600 mb-2">{{ __('admin.author_name') }}</label>
                                                <input type="text" name="author_name" value="{{ old('author_name', $item->author_name) }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-5">
                                        <label class="block text-sm font-medium text-slate-600 mb-2">{{ __('admin.abstract') }}</label>
                                        <textarea name="abstract" rows="5" class="w-full rounded-3xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10">{{ old('abstract', $item->abstract) }}</textarea>
                                    </div>

                                    <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-5">
                                        <label class="block text-sm font-medium text-slate-600 mb-2">{{ __('admin.content') }}</label>
                                        <textarea name="content" rows="14" class="w-full rounded-3xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10">{{ old('content', $item->content) }}</textarea>
                                    </div>
                                </div>

                                <div class="lg:col-span-4 space-y-6">
                                    <div class="rounded-[28px] border border-slate-200 bg-white p-5 shadow-sm">
                                        <div class="flex items-center gap-3 mb-4">
                                            <div class="w-10 h-10 rounded-full bg-[#eaf6ff] text-[#1e5aa8] flex items-center justify-center">
                                                <span class="material-symbols-outlined text-[18px]">image</span>
                                            </div>
                                            <div>
                                                <div class="font-semibold text-slate-800">Featured Image</div>
                                                <div class="text-xs text-slate-500">{{ __('admin.featured_image_hint') }}</div>
                                            </div>
                                        </div>
                                        <label class="block text-sm font-medium text-slate-600 mb-2">{{ __('admin.image_url') }}</label>
                                        <input type="text" name="image_url" value="{{ old('image_url', $item->image_url) }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10" placeholder="https://...">
                                    </div>

                                    <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-5">
                                        <h3 class="headline-font text-xl text-slate-900 font-semibold mb-3">{{ __('admin.tips') }}</h3>
                                        <ul class="space-y-3 text-sm text-slate-600 leading-6">
                                            <li>{{ __('admin.tip_1') }}</li>
                                            <li>{{ __('admin.tip_2') }}</li>
                                            <li>{{ __('admin.tip_3') }}</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @elseif($type === 'book')
                            {{-- Language Tabs --}}
                            <div class="flex gap-8 border-b-2 border-slate-200 mb-2">
                                <button type="button" id="book-tab-en" class="lang-tab active py-4 px-2 text-lg font-semibold" onclick="switchBookTab('en')">{{ __('admin.tab_en') }}</button>
                                <button type="button" id="book-tab-km" class="lang-tab inactive py-4 px-2 text-lg font-semibold headline-font" onclick="switchBookTab('km')">{{ __('admin.tab_km') }}</button>
                            </div>

                            {{-- English Content --}}
                            <div id="book-en-content" class="lang-content active space-y-5">
                                <div class="flex items-center gap-3 mb-4 pb-4 border-b-2 border-blue-100">
                                    <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center">
                                        <span class="material-symbols-outlined">language</span>
                                    </div>
                                    <div>
                                        <div class="font-semibold text-slate-800">{{ __('admin.en_content_label') }}</div>
                                        <div class="text-sm text-slate-500">{{ __('admin.en_content_hint') }}</div>
                                    </div>
                                </div>

                                <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-5">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                        <div>
                                            <label class="block text-sm font-medium text-slate-600 mb-2">{{ __('admin.book_title_en') }}</label>
                                            <input type="text" name="en_title" value="{{ old('en_title', $item->getTranslation('en')?->title ?? '') }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10" placeholder="Book title in English" required>
                                            @error('en_title')<span class="text-red-500 text-sm mt-1">{{ $message }}</span>@enderror
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-slate-600 mb-2">{{ __('admin.author_name_en') }}</label>
                                            <input type="text" name="en_author_name" value="{{ old('en_author_name', $item->getTranslation('en')?->author_name ?? '') }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10" placeholder="Author name in English">
                                            @error('en_author_name')<span class="text-red-500 text-sm mt-1">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-5">
                                    <label class="block text-sm font-medium text-slate-600 mb-2">{{ __('admin.abstract_en') }}</label>
                                    <textarea name="en_abstract" rows="4" class="w-full rounded-3xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10" placeholder="Brief summary in English">{{ old('en_abstract', $item->getTranslation('en')?->abstract ?? '') }}</textarea>
                                    @error('en_abstract')<span class="text-red-500 text-sm mt-1">{{ $message }}</span>@enderror
                                </div>

                                <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-5">
                                    <label class="block text-sm font-medium text-slate-600 mb-2">{{ __('admin.description_en') }}</label>
                                    <textarea name="en_description" rows="8" class="w-full rounded-3xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10">{{ old('en_description', $item->getTranslation('en')?->description ?? '') }}</textarea>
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
                                        <div class="font-semibold text-slate-800">{{ __('admin.km_content_label') }}</div>
                                        <div class="text-sm text-slate-500">{{ __('admin.km_content_hint') }}</div>
                                    </div>
                                </div>

                                <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-5">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                        <div>
                                            <label class="block text-sm font-medium text-slate-600 mb-2">{{ __('admin.book_title_km') }}</label>
                                            <input type="text" name="km_title" value="{{ old('km_title', $item->getTranslation('km')?->title ?? '') }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10 headline-font" placeholder="ចំណងជើងសៀវភៅក្នុងខ្មែរ" required>
                                            @error('km_title')<span class="text-red-500 text-sm mt-1">{{ $message }}</span>@enderror
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-slate-600 mb-2">{{ __('admin.author_name_km') }}</label>
                                            <input type="text" name="km_author_name" value="{{ old('km_author_name', $item->getTranslation('km')?->author_name ?? '') }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10 headline-font" placeholder="ឈ្មោះអ្នកនិពន្ធក្នុងខ្មែរ">
                                            @error('km_author_name')<span class="text-red-500 text-sm mt-1">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-5">
                                    <label class="block text-sm font-medium text-slate-600 mb-2">{{ __('admin.abstract_km') }}</label>
                                    <textarea name="km_abstract" rows="4" class="w-full rounded-3xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10 headline-font" placeholder="សេចក្តីសង្ខេបក្នុងខ្មែរ">{{ old('km_abstract', $item->getTranslation('km')?->abstract ?? '') }}</textarea>
                                    @error('km_abstract')<span class="text-red-500 text-sm mt-1">{{ $message }}</span>@enderror
                                </div>

                                <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-5">
                                    <label class="block text-sm font-medium text-slate-600 mb-2">{{ __('admin.description_km') }}</label>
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
                                        <div class="font-semibold text-slate-800">{{ __('admin.shared_fields') }}</div>
                                        <div class="text-sm text-slate-500">{{ __('admin.shared_fields_hint') }}</div>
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
                                            <a href="{{ $item->pdf_url ?: \Illuminate\Support\Facades\Storage::url($item->pdf_path) }}" target="_blank" class="text-primary hover:underline">Open file</a>
                                        </p>
                                    @endif
                                </div>

                                <div class="bg-blue-50 border border-blue-200 rounded-[28px] p-5">
                                    <h3 class="headline-font text-lg text-slate-900 font-semibold mb-3 flex items-center gap-2">
                                        <span class="material-symbols-outlined text-blue-600">lightbulb</span>
                                        {{ __('admin.bilingual_tips_title') }}
                                    </h3>
                                    <ul class="space-y-2 text-sm text-slate-700 leading-6">
                                        <li>{{ __('admin.bilingual_tip_1') }}</li>
                                        <li>{{ __('admin.bilingual_tip_2') }}</li>
                                        <li>{{ __('admin.bilingual_tip_3') }}</li>
                                    </ul>
                                </div>
                            </div>
                        @endif
                    @endif

                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <button type="submit" class="inline-flex items-center gap-2 rounded-full bg-primary px-6 py-3 text-black font-semibold hover:opacity-90 transition-all">
                            <span class="material-symbols-outlined text-[18px]">save</span>
                            {{ $mode === 'create' ? __('admin.create') : __('admin.save') }}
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
