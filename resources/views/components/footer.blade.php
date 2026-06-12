<footer class="bg-[#0b2c5f] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
            <div class="md:col-span-2">
                <div class="flex items-center gap-3 mb-5">
                    <span class="w-11 h-11 rounded-full bg-white text-primary flex items-center justify-center shadow-sm">
                        <span class="material-symbols-outlined text-[20px]">book_4</span>
                    </span>
                    <span class="font-khmer-headline text-2xl font-bold">PBSU Digital Library</span>
                </div>
                <p class="text-white/75 max-w-xl leading-7 mb-6">
                    PBSU Digital Library provides access to books, research, and learning resources for students,
                    faculty, and the broader academic community.
                </p>
                <div class="flex gap-3">
                    <a class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-[#229ED9] transition-colors" href="https://t.me/" target="_blank" rel="noopener">
                        <span class="material-symbols-outlined">send</span>
                    </a>
                    <a class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-[#1877F2] transition-colors" href="https://facebook.com/" target="_blank" rel="noopener">
                        <span class="material-symbols-outlined">public</span>
                    </a>
                    <a class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-[#f4b400] transition-colors" href="mailto:info@pbsu.edu.kh">
                        <span class="material-symbols-outlined">mail</span>
                    </a>
                </div>
            </div>

            <div>
                <h4 class="font-khmer-headline text-lg font-semibold mb-5">Quick Links</h4>
                <ul class="space-y-4 text-white/75">
                    <li><a class="hover:text-white transition-colors" href="{{ url('/about') }}">About</a></li>
                    <li><a class="hover:text-white transition-colors" href="{{ url('/books') }}">Books</a></li>
                    <li><a class="hover:text-white transition-colors" href="{{ url('/blog') }}">Blog</a></li>
                    <li><a class="hover:text-white transition-colors" href="{{ url('/contact') }}">Contact</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-khmer-headline text-lg font-semibold mb-5">Contact</h4>
                <ul class="space-y-4 text-white/75">
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-white text-sm mt-1">location_on</span>
                        <span>Phnom Penh, Cambodia</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-white text-sm">call</span>
                        <span>+855 23 456 789</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-white text-sm">mail</span>
                        <span>info@pbsu.edu.kh</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-t border-white/10 mt-14 pt-6 text-center text-white/60 text-sm">
            © 2026 PBSU Digital Library. All rights reserved.
        </div>
    </div>
</footer>
