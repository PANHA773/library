<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>{{ __('contact.title') }}</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Serif+Khmer:wght@400;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <style>
        body { background: #f8fafc; font-family: 'Inter', sans-serif; color: #1a1b1f; }
        .serif { font-family: 'Noto Serif Khmer', serif; }
        .focus-ring:focus {
            outline: none;
            border-color: #062b57;
            box-shadow: 0 0 0 3px rgba(6, 43, 87, 0.07);
        }
    </style>
</head>

<body class="min-h-screen flex flex-col">
    @include('components.navbar')

    <main class="flex-1 pt-[68px]">

        {{-- Hero --}}
        <section class="bg-white border-b border-slate-200/70">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-14 md:py-20">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

                    <div>
                        <p class="text-[11px] font-medium tracking-[0.14em] uppercase text-slate-500 mb-3">
                            {{ __('contact.hero_subtitle') }}
                        </p>
                        <h1 class="serif text-4xl md:text-5xl font-bold text-[#062b57] leading-tight mb-4">
                            {{ __('contact.hero_title') }}
                        </h1>
                        <p class="text-[15px] text-slate-500 leading-7 max-w-md mb-7">
                            {{ __('contact.hero_desc') }}
                        </p>
                        <div class="flex flex-wrap gap-3">
                            <a href="#contact-form"
                               class="inline-flex items-center gap-2 bg-[#062b57] text-white text-[13.5px] font-medium px-5 py-2.5 rounded-lg hover:opacity-85 transition-all">
                                <span class="material-symbols-outlined text-[17px]">mail</span>
                                {{ __('contact.btn_send_message') }}
                            </a>
                            <a href="#contact-info"
                               class="inline-flex items-center gap-2 bg-white text-[#062b57] text-[13.5px] font-medium px-5 py-2.5 rounded-lg border border-slate-200 hover:bg-slate-50 transition-all">
                                <span class="material-symbols-outlined text-[17px]">info</span>
                                {{ __('contact.btn_contact_info') }}
                            </a>
                        </div>
                    </div>

                    <div class="rounded-2xl overflow-hidden border border-slate-200 bg-slate-100">
                        <img
                            src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1200&q=80"
                            alt="Students studying in a library"
                            class="w-full h-[300px] md:h-[380px] object-cover"
                        />
                    </div>
                </div>
            </div>
        </section>

        {{-- Stats bar --}}
        <div class="bg-[#062b57]">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 md:grid-cols-4">
                    @php
                        $displayStats = !empty($stats) ? $stats : [
                            ['250,000+', __('contact.stat_total_books')],
                            ['15,000+', __('contact.stat_students')],
                            ['1,200+', __('contact.stat_researchers')],
                            ['50,000+', __('contact.stat_resources')],
                        ];
                    @endphp
                    @foreach($displayStats as $stat)
                    <div class="py-7 px-6 text-center border-r border-white/10 last:border-r-0">
                        <div class="text-[22px] font-semibold text-white">{{ $stat[0] }}</div>
                        <div class="text-[12px] text-white/55 mt-1 tracking-wide">{{ $stat[1] }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Form + Info --}}
        <section id="contact-form" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 lg:grid-cols-[1fr_380px] gap-6 items-start">

                {{-- Form card --}}
                <div class="bg-white rounded-2xl border border-slate-200 p-8 md:p-10">
                    <h2 class="serif text-xl font-bold text-[#062b57] mb-7 flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[20px]">send</span>
                        {{ __('contact.form_heading') }}
                    </h2>

                    <!-- Alert Banner -->
                    <div id="formAlert" class="hidden p-4 mb-6 rounded-lg text-sm border flex items-center gap-2.5 transition-all duration-300" role="alert"></div>

                    <form id="contactForm" action="{{ route('contact.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="flex flex-col gap-1.5">
                                <label class="text-[12.5px] font-medium text-slate-500" for="name">{{ __('contact.label_name') }}</label>
                                <input class="w-full px-3.5 py-2.5 rounded-lg border border-slate-200 bg-slate-50 text-[13.5px] focus-ring transition-all"
                                    id="name" name="name" type="text" placeholder="{{ __('contact.placeholder_name') }}" />
                                <span class="text-[11.5px] text-red-600 hidden mt-1 flex items-center gap-1" id="error-name"></span>
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <label class="text-[12.5px] font-medium text-slate-500" for="email">{{ __('contact.label_email') }}</label>
                                <input class="w-full px-3.5 py-2.5 rounded-lg border border-slate-200 bg-slate-50 text-[13.5px] focus-ring transition-all"
                                    id="email" name="email" type="email" placeholder="{{ __('contact.placeholder_email') }}" />
                                <span class="text-[11.5px] text-red-600 hidden mt-1 flex items-center gap-1" id="error-email"></span>
                            </div>
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label class="text-[12.5px] font-medium text-slate-500" for="subject">{{ __('contact.label_subject') }}</label>
                            <input class="w-full px-3.5 py-2.5 rounded-lg border border-slate-200 bg-slate-50 text-[13.5px] focus-ring transition-all"
                                id="subject" name="subject" type="text" placeholder="{{ __('contact.placeholder_subject') }}" />
                            <span class="text-[11.5px] text-red-600 hidden mt-1 flex items-center gap-1" id="error-subject"></span>
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label class="text-[12.5px] font-medium text-slate-500" for="message">{{ __('contact.label_message') }}</label>
                            <textarea class="w-full px-3.5 py-2.5 rounded-lg border border-slate-200 bg-slate-50 text-[13.5px] focus-ring transition-all min-h-[140px] resize-y"
                                id="message" name="message" rows="5" placeholder="{{ __('contact.placeholder_message') }}"></textarea>
                            <span class="text-[11.5px] text-red-600 hidden mt-1 flex items-center gap-1" id="error-message"></span>
                        </div>

                        <div class="pt-2">
                            <button class="inline-flex items-center gap-2 bg-[#062b57] text-white text-[13.5px] font-medium px-6 py-2.5 rounded-lg hover:opacity-85 active:scale-[0.98] transition-all" type="submit">
                                <span class="material-symbols-outlined text-[17px]">send</span>
                                {{ __('contact.btn_send_message') }}
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Right column --}}
                <div id="contact-info" class="space-y-4">

                    {{-- Contact details --}}
                    <div class="bg-[#062b57] rounded-2xl p-8">
                        <h2 class="serif text-xl font-bold text-white mb-6 pb-4 border-b border-white/10">
                            {{ __('contact.details_heading') }}
                        </h2>
                        <div class="space-y-5">
                            @foreach([
                                ['location_on', __('contact.details_address'), __('contact.details_address_val')],
                                ['call', __('contact.details_phone'), __('contact.details_phone_val')],
                                ['mail', __('contact.details_email'), __('contact.details_email_val')],
                                ['schedule', __('contact.details_hours'), __('contact.details_hours_val')],
                            ] as [$icon, $label, $value])
                            <div class="flex gap-3.5 items-start">
                                <span class="material-symbols-outlined bg-white/10 p-2 rounded-lg text-[18px] text-white/80 flex-shrink-0">{{ $icon }}</span>
                                <div>
                                    <p class="text-[11px] font-medium uppercase tracking-widest text-white/45 mb-1">{{ $label }}</p>
                                    <p class="text-[13.5px] text-white/85 leading-6 whitespace-pre-line">{{ $value }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Social --}}
                    <div class="bg-white rounded-2xl border border-slate-200 p-6">
                        <p class="text-[11px] font-medium uppercase tracking-widest text-slate-400 mb-4">{{ __('contact.follow_us') }}</p>
                        <div class="flex flex-wrap gap-2.5">
                            <a class="inline-flex items-center gap-2 text-[13px] font-medium px-3.5 py-2 rounded-lg border border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100 transition-all" href="#">
                                <span class="material-symbols-outlined text-[16px] text-[#1877F2]">public</span>
                                {{ __('contact.facebook') }}
                            </a>
                            <a class="inline-flex items-center gap-2 text-[13px] font-medium px-3.5 py-2 rounded-lg border border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100 transition-all" href="#">
                                <span class="material-symbols-outlined text-[16px] text-[#229ED9]">send</span>
                                {{ __('contact.telegram') }}
                            </a>
                            <a class="inline-flex items-center gap-2 text-[13px] font-medium px-3.5 py-2 rounded-lg border border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100 transition-all" href="mailto:info@pbsu-library.edu.kh">
                                <span class="material-symbols-outlined text-[16px] text-[#062b57]">mail</span>
                                {{ __('contact.email_link') }}
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </main>

    @include('components.footer')

    <script>
        document.getElementById('contactForm').addEventListener('submit', function (e) {
            e.preventDefault();
            const form = e.target;
            const btn = form.querySelector('button[type="submit"]');
            const originalBtnHtml = btn.innerHTML;
            const alertBanner = document.getElementById('formAlert');

            // Hide previous alerts
            alertBanner.classList.add('hidden');
            alertBanner.className = 'hidden p-4 mb-6 rounded-lg text-sm border flex items-center gap-2.5 transition-all duration-300';
            alertBanner.innerHTML = '';

            // Reset inline errors
            form.querySelectorAll('input, textarea').forEach(el => {
                el.classList.remove('border-red-500', 'focus:border-red-500', 'focus:ring-red-500/20');
                el.classList.add('border-slate-200', 'focus-ring');
            });
            form.querySelectorAll('[id^="error-"]').forEach(el => {
                el.classList.add('hidden');
                el.innerHTML = '';
            });

            // Set loading state
            btn.innerHTML = `<span class="material-symbols-outlined text-[17px] animate-spin">sync</span> {{ __('contact.msg_sending') }}`;
            btn.disabled = true;

            const formData = {
                _token: form.querySelector('input[name="_token"]').value,
                name: document.getElementById('name').value,
                email: document.getElementById('email').value,
                subject: document.getElementById('subject').value,
                message: document.getElementById('message').value
            };

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(formData)
            })
            .then(async response => {
                const data = await response.json();
                if (response.ok) {
                    // Success
                    btn.innerHTML = `<span class="material-symbols-outlined text-[17px]">check_circle</span> {{ __('contact.msg_sent') }}`;
                    btn.classList.replace('bg-[#062b57]', 'bg-emerald-600');
                    
                    // Show success banner
                    alertBanner.classList.remove('hidden');
                    alertBanner.classList.add('bg-emerald-50', 'border-emerald-200', 'text-emerald-800');
                    alertBanner.innerHTML = `
                        <span class="material-symbols-outlined text-[18px] text-emerald-600">check_circle</span>
                        <span>${data.message || '{{ __('contact.msg_success') }}'}</span>
                    `;

                    form.reset();

                    setTimeout(() => {
                        btn.innerHTML = originalBtnHtml;
                        btn.classList.replace('bg-emerald-600', 'bg-[#062b57]');
                        btn.disabled = false;
                    }, 3000);
                } else if (response.status === 422) {
                    // Validation Errors
                    btn.innerHTML = originalBtnHtml;
                    btn.disabled = false;

                    // Show error banner
                    alertBanner.classList.remove('hidden');
                    alertBanner.classList.add('bg-red-50', 'border-red-200', 'text-red-800');
                    alertBanner.innerHTML = `
                        <span class="material-symbols-outlined text-[18px] text-red-600">error</span>
                        <span>${data.message || 'Please check your inputs and try again.'}</span>
                    `;

                    // Highlight individual errors
                    if (data.errors) {
                        Object.keys(data.errors).forEach(field => {
                            const inputEl = document.getElementById(field);
                            const errorEl = document.getElementById('error-' + field);
                            if (inputEl && errorEl) {
                                inputEl.classList.remove('border-slate-200', 'focus-ring');
                                inputEl.classList.add('border-red-500', 'focus:border-red-500', 'focus:ring-red-500/20');
                                
                                errorEl.classList.remove('hidden');
                                errorEl.innerHTML = `<span class="material-symbols-outlined text-[14px]">warning</span> ${data.errors[field][0]}`;
                            }
                        });
                    }
                } else {
                    throw new Error('Server error');
                }
            })
            .catch(error => {
                // General error
                btn.innerHTML = originalBtnHtml;
                btn.disabled = false;

                alertBanner.classList.remove('hidden');
                alertBanner.classList.add('bg-red-50', 'border-red-200', 'text-red-800');
                alertBanner.innerHTML = `
                    <span class="material-symbols-outlined text-[18px] text-red-600">error</span>
                    <span>{{ __('contact.msg_error') }}</span>
                `;
            });
        });

        // Add auto-clear error listeners
        ['name', 'email', 'subject', 'message'].forEach(field => {
            const inputEl = document.getElementById(field);
            if (inputEl) {
                inputEl.addEventListener('input', function() {
                    this.classList.remove('border-red-500', 'focus:border-red-500', 'focus:ring-red-500/20');
                    this.classList.add('border-slate-200', 'focus-ring');
                    const errorEl = document.getElementById('error-' + field);
                    if (errorEl) {
                        errorEl.classList.add('hidden');
                        errorEl.innerHTML = '';
                    }
                });
            }
        });
    </script>
</body>
</html>