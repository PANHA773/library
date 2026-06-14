<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>{{ ucfirst($mode) }} Post | PBSU Admin</title>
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
                <p class="text-sm uppercase tracking-[0.25em] text-slate-500 mb-2">Admin Control</p>
                <h1 class="headline-font text-3xl md:text-4xl text-slate-900 font-bold">
                    {{ ucfirst($mode) }} Blog Post
                </h1>
                <p class="text-slate-500 mt-2">Create and manage blog posts in both Khmer and English</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('admin.index') }}" class="inline-flex items-center gap-2 text-primary hover:underline">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                    Back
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
                            Bilingual Editor
                        </div>
                        <div class="text-white/80 text-sm">
                            Write content in English and Khmer simultaneously
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-6 md:p-8">
                <form action="{{ $action }}" method="POST" class="space-y-8" enctype="multipart/form-data">
                    @csrf
                    @method($method)

                    <!-- Language Tabs -->
                    <div class="flex gap-8 border-b-2 border-slate-200 mb-8">
                        <button type="button" class="lang-tab active py-4 px-2 text-lg font-semibold" onclick="switchTab('en')">
                            🇬🇧 English
                        </button>
                        <button type="button" class="lang-tab inactive py-4 px-2 text-lg font-semibold" onclick="switchTab('km')">
                            🇰🇭 ខ្មែរ
                        </button>
                    </div>

                    <!-- English Content -->
                    <div id="en-content" class="lang-content active space-y-6">
                        <div class="flex items-center gap-3 mb-4 pb-4 border-b-2 border-blue-100">
                            <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center">
                                <span class="material-symbols-outlined">language</span>
                            </div>
                            <div>
                                <div class="font-semibold text-slate-800">English Content</div>
                                <div class="text-sm text-slate-500">Post title, author, abstract, and content in English</div>
                            </div>
                        </div>

                        <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-5">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-sm font-medium text-slate-600 mb-2">Title</label>
                                    <input type="text" name="en_title" value="{{ old('en_title', $item->getTranslation('en')->title ?? '') }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10" placeholder="Enter post title in English" required>
                                    @error('en_title')<span class="text-red-500 text-sm mt-1">{{ $message }}</span>@enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-600 mb-2">Author Name</label>
                                    <input type="text" name="en_author_name" value="{{ old('en_author_name', $item->getTranslation('en')->author_name ?? '') }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10" placeholder="Author name in English">
                                    @error('en_author_name')<span class="text-red-500 text-sm mt-1">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>

                        <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-5">
                            <label class="block text-sm font-medium text-slate-600 mb-2">Abstract</label>
                            <textarea name="en_abstract" rows="4" class="w-full rounded-3xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10" placeholder="Brief summary of your post">{{ old('en_abstract', $item->getTranslation('en')->abstract ?? '') }}</textarea>
                            @error('en_abstract')<span class="text-red-500 text-sm mt-1">{{ $message }}</span>@enderror
                        </div>

                        <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-5">
                            <label class="block text-sm font-medium text-slate-600 mb-2">Content</label>
                            <textarea name="en_content" rows="12" class="w-full rounded-3xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10 font-mono text-sm" placeholder="Full content of your post in English">{{ old('en_content', $item->getTranslation('en')->content ?? '') }}</textarea>
                            @error('en_content')<span class="text-red-500 text-sm mt-1">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <!-- Khmer Content -->
                    <div id="km-content" class="lang-content space-y-6">
                        <div class="flex items-center gap-3 mb-4 pb-4 border-b-2 border-red-100">
                            <div class="w-10 h-10 rounded-full bg-red-100 text-red-600 flex items-center justify-center">
                                <span class="material-symbols-outlined">language</span>
                            </div>
                            <div>
                                <div class="font-semibold text-slate-800">Khmer Content</div>
                                <div class="text-sm text-slate-500">ឯកសារផ្សាយក្នុងភាសាខ្មែរ (ចំណងជើង អ្នកនិពន្ធ សង្ខេប និងខ្លឹមសារ)</div>
                            </div>
                        </div>

                        <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-5">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-sm font-medium text-slate-600 mb-2">ចំណងជើង / Title</label>
                                    <input type="text" name="km_title" value="{{ old('km_title', $item->getTranslation('km')->title ?? '') }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10 headline-font" placeholder="ចំណងជើងនៃឯកសារក្នុងខ្មែរ" required>
                                    @error('km_title')<span class="text-red-500 text-sm mt-1">{{ $message }}</span>@enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-600 mb-2">ឈ្មោះអ្នកនិពន្ធ / Author</label>
                                    <input type="text" name="km_author_name" value="{{ old('km_author_name', $item->getTranslation('km')->author_name ?? '') }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10 headline-font" placeholder="ឈ្មោះអ្នកនិពន្ធក្នុងខ្មែរ">
                                    @error('km_author_name')<span class="text-red-500 text-sm mt-1">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>

                        <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-5">
                            <label class="block text-sm font-medium text-slate-600 mb-2">សង្ខេប / Abstract</label>
                            <textarea name="km_abstract" rows="4" class="w-full rounded-3xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10 headline-font" placeholder="សង្ខេបនៃឯកសាររបស់អ្នក">{{ old('km_abstract', $item->getTranslation('km')->abstract ?? '') }}</textarea>
                            @error('km_abstract')<span class="text-red-500 text-sm mt-1">{{ $message }}</span>@enderror
                        </div>

                        <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-5">
                            <label class="block text-sm font-medium text-slate-600 mb-2">ខ្លឹមសារ / Content</label>
                            <textarea name="km_content" rows="12" class="w-full rounded-3xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10 headline-font text-sm" placeholder="ខ្លឹមសារពេញលេញរបស់ឯកសារក្នុងខ្មែរ">{{ old('km_content', $item->getTranslation('km')->content ?? '') }}</textarea>
                            @error('km_content')<span class="text-red-500 text-sm mt-1">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <!-- Shared Fields -->
                    <div class="border-t-2 border-slate-200 pt-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center">
                                <span class="material-symbols-outlined">image</span>
                            </div>
                            <div>
                                <div class="font-semibold text-slate-800">Featured Image</div>
                                <div class="text-sm text-slate-500">Upload an image for the post thumbnail</div>
                            </div>
                        </div>

                        <div class="rounded-[28px] border border-slate-200 bg-slate-50 p-5">
                            <label class="block text-sm font-medium text-slate-600 mb-2">Image URL</label>
                            <input type="text" name="image_url" value="{{ old('image_url', $item->image_url) }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-4 focus:outline-none focus:ring-4 focus:ring-primary/10" placeholder="https://example.com/image.jpg">
                            @error('image_url')<span class="text-red-500 text-sm mt-1">{{ $message }}</span>@enderror

                            @if(!empty($item->image_url))
                                <div class="mt-4 rounded-2xl overflow-hidden border border-slate-200 bg-white">
                                    <img src="{{ $item->image_url }}" alt="Post image" class="w-full h-48 object-cover">
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Tips Section -->
                    <div class="bg-blue-50 border border-blue-200 rounded-[28px] p-5">
                        <h3 class="headline-font text-lg text-slate-900 font-semibold mb-3 flex items-center gap-2">
                            <span class="material-symbols-outlined text-blue-600">lightbulb</span>
                            Tips for Bilingual Content
                        </h3>
                        <ul class="space-y-2 text-sm text-slate-700 leading-6">
                            <li><strong>Switch tabs</strong> between English and Khmer to edit content in each language</li>
                            <li><strong>Both languages required</strong> - Fill in English and Khmer titles to publish</li>
                            <li><strong>Use the same image</strong> for both language versions</li>
                            <li><strong>Formatting</strong> - You can use Markdown or plain text in content fields</li>
                        </ul>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-3 pt-6 border-t-2 border-slate-200">
                        <button type="submit" class="flex-1 bg-gradient-to-r from-primary to-primary/80 text-white font-semibold py-3 px-6 rounded-2xl hover:shadow-lg transition-all flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined">{{ $mode === 'create' ? 'add_circle' : 'check_circle' }}</span>
                            {{ $mode === 'create' ? 'Create Post' : 'Update Post' }}
                        </button>
                        <a href="{{ route('admin.index') }}" class="flex-1 bg-slate-200 text-slate-700 font-semibold py-3 px-6 rounded-2xl hover:bg-slate-300 transition-all flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined">close</span>
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function switchTab(lang) {
            // Hide all content
            document.getElementById('en-content').classList.remove('active');
            document.getElementById('km-content').classList.remove('active');

            // Update tabs
            document.querySelectorAll('.lang-tab').forEach(tab => {
                tab.classList.remove('active');
                tab.classList.add('inactive');
            });

            // Show selected content
            document.getElementById(lang + '-content').classList.add('active');

            // Update active tab
            event.target.classList.add('active');
            event.target.classList.remove('inactive');
        }

        if (document.getElementsByName('en_content').length > 0) {
            CKEDITOR.replace('en_content');
        }
        if (document.getElementsByName('km_content').length > 0) {
            CKEDITOR.replace('km_content');
        }
    </script>
</body>

</html>
