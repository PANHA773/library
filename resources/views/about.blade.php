<!DOCTYPE html>

<html class="scroll-smooth" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>About Us | PBSU Digital Library</title>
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
                        "accent-gold": "#D9A441"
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
                        "khmer-body": ["Noto Serif Khmer"],
                        "label-sm": ["Inter"],
                        "display-lg-mobile": ["Inter"],
                        "headline-md": ["Inter"],
                        "khmer-headline": ["Noto Serif Khmer"]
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
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', 'Noto Serif Khmer', serif;
        }

        .glass-nav {
            background: rgba(250, 249, 254, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }

        .lotus-pattern {
            mask-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M50 10C50 10 35 35 35 50C35 65 50 90 50 90C50 90 65 65 65 50C65 35 50 10 50 10Z' stroke='black'/%3E%3C/svg%3E");
            mask-size: 40px;
            opacity: 0.05;
        }

        .card-shadow {
            shadow: 0 10px 30px -10px rgba(11, 44, 95, 0.1);
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>

<body class="bg-background text-on-background font-body-md">
    <!-- TopNavBar -->
    @include('components.navbar')
    <main class="pt-32">
        <!-- Hero Section -->
        <section class="max-w-container-max mx-auto px-margin-desktop mb-stack-lg relative">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter items-center">
                <div class="space-y-stack-md">
                    <div class="flex items-center gap-2 text-accent-gold">
                        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">spa</span>
                        <span class="font-label-sm uppercase tracking-[0.2em]">Excellence in Knowledge</span>
                    </div>
                    <h2 class="font-display-lg text-display-lg text-primary">Empowering Minds Through Digital Access
                    </h2>
                    <p class="font-body-lg text-body-lg text-on-surface-variant max-w-xl">
                        PBSU Digital Library stands at the intersection of Cambodian academic tradition and global
                        technological innovation, providing students and researchers with world-class digital resources.
                    </p>
                </div>
                <div class="relative h-[480px] rounded-3xl overflow-hidden shadow-2xl">
                    <img alt="Library Interior" class="w-full h-full object-cover"
                        data-alt="A grand, high-end university library interior featuring tall, minimalist white bookshelves filled with organized leather-bound volumes. The architecture is modern and airy, with vast glass windows allowing soft natural sunlight to illuminate the clean marble floors. Elegant navy blue armchairs are arranged in focused study clusters, creating a serene and authoritative academic atmosphere with subtle golden light accents."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuDGLRyv260dtzQ5hScyWlZPGFx86JkRG-wBcWcHYV2kzd6il1X7Zt_udc4KHyVYLsI0XDYuIgmLgCHfxkqjiVsgq2DIdC8n2WbqU1J8QMWzjzbGi5RggddD5wfujdV0NwJSjyMdVxlc8pF5Z81HJW3OYHwV5D76qJb9Jlr7tKgAiLcdqZj96LsXeMAvkdvBzOkZQQGBsPlEnMHkMzbcYCqH2VQ-x3j3zdMX0I-OqKEBfpBFEMpA2_yogg0ZZq63n5kWT-7DaGgFzhyF" />
                    <div class="absolute inset-0 bg-gradient-to-t from-primary/40 to-transparent"></div>
                </div>
            </div>
        </section>
        <!-- Stats Section (Bento Grid) -->
        <section class="bg-surface-container-low py-stack-lg border-y border-outline-variant/10">
            <div class="max-w-container-max mx-auto px-margin-desktop">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
                    @foreach($stats as $stat)
                    <div
                        class="bg-white p-10 rounded-3xl shadow-sm border-t-2 border-accent-gold text-center hover:scale-[1.02] transition-transform">
                        <span class="material-symbols-outlined text-accent-gold text-4xl mb-4">{{ $stat->icon }}</span>
                        <div class="text-4xl font-bold text-primary mb-1">{{ $stat->value }}</div>
                        <div class="text-on-surface-variant font-label-sm uppercase">{{ $stat->label }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!-- History, Vision, Mission -->
        <section class="py-stack-lg max-w-container-max mx-auto px-margin-desktop">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center mb-stack-lg">
                <div class="order-2 md:order-1 relative">
                    <div class="aspect-square bg-surface-container rounded-[40px] overflow-hidden">
                        <img alt="Academic History" class="w-full h-full object-cover"
                            data-alt="A high-contrast, black and white fine-art photograph of a classic academic courtyard with arched stone corridors. The image is framed with a modern, minimalist border and features soft, glowing particles of light dancing in the foreground. The overall mood is timeless and historical, suggesting a long legacy of academic excellence and preservation of knowledge within a Cambodian-inspired architectural context."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuCsmjanaughMRB4ZfD2ccw7Jc82nCoTfZhzmXuVodA8PCHGJ7sCndAFPcIwXEb00hyk4ftQnNDaCZ9AEQCvaOIArfwJOOzQqhUzXaEWk1XDnqt-Ihg6U46NYz3JNoobWGymTMMwwesk9Yivitw9-zese4mfAjQBB8nQHhh70WJyaTzSE9j2XUg3DPpj6_z811W188U6PJ3gSwYRlU4nGxvGvCVMVDNo9ekoi-B5bX-4qLJ4n09N0DfAnOHgyY-7EESjjmoDMNZBn7nz" />
                    </div>
                    <div
                        class="absolute -bottom-8 -right-8 w-48 h-48 bg-primary p-8 rounded-3xl shadow-2xl hidden md:block">
                        <span class="text-on-primary font-display-lg text-4xl block">20</span>
                        <span class="text-on-primary/60 font-label-sm uppercase tracking-widest">Years of History</span>
                    </div>
                </div>
                <div class="order-1 md:order-2 space-y-stack-md">
                    <h3 class="font-headline-md text-headline-md text-primary flex items-center gap-3">
                        <span class="w-8 h-px bg-accent-gold"></span> History of PBSU Library
                    </h3>
                    <p class="font-body-md text-on-surface-variant leading-relaxed">
                        Founded in 2004, the PBSU Library began as a small collection of physical manuscripts. Over two
                        decades, we have evolved into Cambodia's leading digital repository, preserving our rich
                        cultural heritage while embracing the future of information science.
                    </p>
                    <div class="grid grid-cols-1 gap-stack-sm pt-4">
                        <div class="flex gap-4 p-4 rounded-xl hover:bg-surface-container transition-colors">
                            <span class="material-symbols-outlined text-primary"
                                style="font-variation-settings: 'FILL' 1;">visibility</span>
                            <div>
                                <h4 class="font-bold text-primary">Vision</h4>
                                <p class="text-on-surface-variant text-sm">To be the global benchmark for digital
                                    academic libraries in Southeast Asia.</p>
                            </div>
                        </div>
                        <div class="flex gap-4 p-4 rounded-xl hover:bg-surface-container transition-colors">
                            <span class="material-symbols-outlined text-primary"
                                style="font-variation-settings: 'FILL' 1;">target</span>
                            <div>
                                <h4 class="font-bold text-primary">Mission</h4>
                                <p class="text-on-surface-variant text-sm">To curate, preserve, and provide frictionless
                                    access to scholarly knowledge for all.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Core Values Section -->
        <section class="bg-primary py-stack-lg relative overflow-hidden">
            <div class="absolute top-0 right-0 w-1/3 h-full lotus-pattern"></div>
            <div class="max-w-container-max mx-auto px-margin-desktop relative z-10">
                <div class="text-center mb-16">
                    <h2 class="font-display-lg text-display-lg text-on-primary mb-4">Our Core Values</h2>
                    <div class="w-24 h-1 bg-accent-gold mx-auto"></div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter">
                    <div class="group p-8 border border-on-primary/10 rounded-2xl hover:bg-white/5 transition-all">
                        <div
                            class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center mb-6 text-on-primary group-hover:scale-110 transition-transform">
                            <span class="material-symbols-outlined">verified</span>
                        </div>
                        <h4 class="text-on-primary font-bold text-xl mb-2">Integrity</h4>
                        <p class="text-on-primary/60 text-sm">Upholding the highest standards of academic honesty and
                            ethical research practices.</p>
                    </div>
                    <div class="group p-8 border border-on-primary/10 rounded-2xl hover:bg-white/5 transition-all">
                        <div
                            class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center mb-6 text-on-primary group-hover:scale-110 transition-transform">
                            <span class="material-symbols-outlined">public</span>
                        </div>
                        <h4 class="text-on-primary font-bold text-xl mb-2">Inclusivity</h4>
                        <p class="text-on-primary/60 text-sm">Ensuring knowledge is accessible to everyone, regardless
                            of background or status.</p>
                    </div>
                    <div class="group p-8 border border-on-primary/10 rounded-2xl hover:bg-white/5 transition-all">
                        <div
                            class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center mb-6 text-on-primary group-hover:scale-110 transition-transform">
                            <span class="material-symbols-outlined">auto_awesome</span>
                        </div>
                        <h4 class="text-on-primary font-bold text-xl mb-2">Innovation</h4>
                        <p class="text-on-primary/60 text-sm">Continuously evolving our digital tools to meet the needs
                            of modern scholarship.</p>
                    </div>
                    <div class="group p-8 border border-on-primary/10 rounded-2xl hover:bg-white/5 transition-all">
                        <div
                            class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center mb-6 text-on-primary group-hover:scale-110 transition-transform">
                            <span class="material-symbols-outlined">history_edu</span>
                        </div>
                        <h4 class="text-on-primary font-bold text-xl mb-2">Heritage</h4>
                        <p class="text-on-primary/60 text-sm">Dedicated to the digital preservation of Cambodian
                            literature and historic texts.</p>
                    </div>
                </div>
            </div>
        </section>
        <!-- Team Section -->
        <section class="py-32 max-w-container-max mx-auto px-margin-desktop">
            <div class="text-center mb-16 space-y-4">
                <span class="text-accent-gold font-label-sm uppercase tracking-[0.2em]">Leadership</span>
                <h2 class="font-display-lg text-display-lg text-primary">The Minds Behind the Library</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter">
                @foreach($members as $member)
                <div class="group">
                    <div class="aspect-[3/4] rounded-3xl overflow-hidden mb-5 relative bg-surface-container-low">
                        <img alt="{{ $member->role }}"
                            class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500"
                            src="{{ $member->image_path ? \Illuminate\Support\Facades\Storage::url($member->image_path) : $member->image_url }}" />
                        <div class="absolute inset-0 bg-gradient-to-t from-primary/75 via-primary/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        <div class="absolute inset-x-0 bottom-0 p-4 translate-y-4 opacity-0 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ $member->telegram_url ?: 'https://t.me/' }}" target="_blank" rel="noopener"
                                    class="w-11 h-11 rounded-full bg-white text-[#229ED9] shadow-lg flex items-center justify-center hover:scale-110 transition-transform">
                                    <span class="material-symbols-outlined text-[20px]">send</span>
                                </a>
                                <a href="{{ $member->facebook_url ?: 'https://facebook.com/' }}" target="_blank" rel="noopener"
                                    class="w-11 h-11 rounded-full bg-white text-[#1877F2] shadow-lg flex items-center justify-center hover:scale-110 transition-transform">
                                    <span class="material-symbols-outlined text-[20px]">public</span>
                                </a>
                                <a href="mailto:{{ $member->email ?? 'info@pbsu.edu.kh' }}"
                                    class="w-11 h-11 rounded-full bg-white text-primary shadow-lg flex items-center justify-center hover:scale-110 transition-transform">
                                    <span class="material-symbols-outlined text-[20px]">mail</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <h4 class="font-bold text-primary text-xl">{{ $member->name }}</h4>
                    <p class="text-on-surface-variant font-label-sm uppercase tracking-wider">{{ $member->role }}</p>
                </div>
                @endforeach
            </div>
        </section>
        <!-- CTA Section -->
        <section class="max-w-container-max mx-auto px-margin-desktop mb-32">
            <div class="bg-surface-container rounded-[40px] p-16 relative overflow-hidden text-center">
                <div class="absolute top-0 left-0 w-full h-full opacity-[0.03] pointer-events-none"
                    style="background-image: radial-gradient(circle, #00183e 1px, transparent 1px); background-size: 30px 30px;">
                </div>
                <h2 class="font-display-lg text-display-lg text-primary mb-6">Join our academic community</h2>
                <p class="font-body-lg text-on-surface-variant max-w-2xl mx-auto mb-10">
                    Access over 250,000 digital resources, specialized research databases, and our exclusive historical
                    archive from anywhere in the world.
                </p>
                <div class="flex flex-col sm:flex-row gap-gutter justify-center">
                    <button
                        class="bg-primary text-on-primary px-10 py-4 rounded-full font-bold hover:shadow-xl transition-all active:scale-95">Explore
                        Collection</button>
                    <button
                        class="bg-white border-2 border-primary text-primary px-10 py-4 rounded-full font-bold hover:bg-primary hover:text-on-primary transition-all active:scale-95">Register
                        Now</button>
                </div>
            </div>
        </section>
    </main>
    @include('components.footer')
    <script>
        // Simple micro-interaction for scrolling
        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            if (window.scrollY > 20) {
                header.classList.add('shadow-md');
            } else {
                header.classList.remove('shadow-md');
            }
        });
    </script>
</body>

</html>
