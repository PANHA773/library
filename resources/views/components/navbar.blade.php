<nav class="fixed top-0 left-0 w-full z-50 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="h-[68px] flex items-center justify-between gap-8">

            {{-- Brand --}}
            <a href="/" class="flex items-center gap-2.5 shrink-0">
                <span class="w-9 h-9 rounded-lg bg-primary flex items-center justify-center">
                    <span class="material-symbols-outlined text-[18px] text-white">book_4</span>
                </span>
                <span class="flex flex-col leading-none gap-0.5">
                    <span class="font-khmer-headline text-[15px] font-medium text-primary tracking-wide">PBSU Library</span>
                    
            </a>

            {{-- Nav links --}}
            <div class="hidden md:flex items-center gap-0.5 flex-1 justify-center">
                @php
                    $navLinks = [
                        'Home'    => ['/', ['/']],
                        'Books'   => ['/books', ['books*', 'book_details*']],
                        'About'   => ['/about', ['about']],
                        'Blog'    => ['/blog', ['blog*']],
                        'Contact' => ['/contact', ['contact']],
                    ];
                @endphp
                @foreach($navLinks as $label => [$href, $patterns])
                    @php $active = collect($patterns)->contains(fn($p) => request()->is($p)); @endphp
                    <a href="{{ $href }}"
                       class="font-khmer-body text-[14px] px-3.5 py-1.5 rounded-md transition-colors
                              {{ $active
                                  ? 'text-primary font-medium bg-primary/[0.07]'
                                  : 'text-slate-500 hover:text-primary hover:bg-slate-50' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            {{-- Right side --}}
            <div class="flex items-center gap-2.5 shrink-0">

                {{-- Language switcher --}}
                <div class="hidden sm:inline-flex items-center bg-slate-100 rounded-[8px] p-[3px] gap-0.5">
                    <a href="{{ route('lang.switch', 'km') }}"
                       title="ភាសាខ្មែរ"
                       class="flex items-center gap-1.5 text-[13px] font-medium px-3 py-[5px] rounded-[6px] transition-all
                              {{ session('locale', 'en') === 'km'
                                  ? 'bg-white text-primary shadow-sm'
                                  : 'text-slate-500 hover:text-primary' }}">
                        <span class="text-[16px] leading-none">🇰🇭</span>
                        Khmer
                    </a>
                    <div class="w-px h-4 bg-slate-300"></div>
                    <a href="{{ route('lang.switch', 'en') }}"
                       title="English"
                       class="flex items-center gap-1.5 text-[13px] font-medium px-3 py-[5px] rounded-[6px] transition-all
                              {{ session('locale', 'en') === 'en'
                                  ? 'bg-white text-primary shadow-sm'
                                  : 'text-slate-500 hover:text-primary' }}">
                        <span class="text-[16px] leading-none">🇬🇧</span>
                        English
                    </a>
                </div>

                {{-- Admin button --}}
                @if(session('admin_authenticated'))
                    <div class="w-px h-[18px] bg-slate-200"></div>
                    <a href="{{ route('admin.profile') }}"
                       class="text-[13px] font-medium bg-primary text-white px-4 py-[7px] rounded-[7px]
                              hover:opacity-85 active:scale-[0.98] transition-all">
                        Admin
                    </a>
                @endif

            </div>
        </div>
    </div>
</nav>