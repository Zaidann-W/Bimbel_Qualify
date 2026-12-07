<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title', config('app.name', 'Bimbel QUALIFY') . ' — Lembaga Bimbingan Belajar')</title>
        <meta
            name="description"
            content="@yield('meta_description', 'Bimbel QUALIFY — bimbingan belajar personal untuk siswa SD, SMP, & SMA dengan tentor ahli, QualiFix, dan pemantauan belajar transparan.')"
        >

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="bg-cream text-ink">
        @hasSection('hide_header')
            {{-- Navbar utama sengaja tidak ditampilkan pada halaman ini. --}}
        @else
            @include('partials.header')
            {{-- Spacer: header fixed tidak ikut alur dokumen, beri ruang setinggi header. --}}
            <div class="h-[92px]" aria-hidden="true"></div>
        @endif

        <main>
            @include('partials.flash')
            @yield('content')
        </main>

        @include('partials.footer')

        <script>
            (function () {
                var toggle = document.getElementById('menu-toggle');
                var menu = document.getElementById('mobile-menu');

                if (!toggle || !menu) {
                    return;
                }

                toggle.addEventListener('click', function () {
                    var isOpen = !menu.classList.contains('hidden');
                    menu.classList.toggle('hidden', isOpen);
                    toggle.setAttribute('aria-expanded', String(!isOpen));
                    toggle.setAttribute('aria-label', isOpen ? 'Buka menu navigasi' : 'Tutup menu navigasi');
                });

                menu.querySelectorAll('a').forEach(function (link) {
                    link.addEventListener('click', function () {
                        menu.classList.add('hidden');
                        toggle.setAttribute('aria-expanded', 'false');
                    });
                });
            })();

            (function () {
                var navLinks = document.querySelectorAll('a[data-nav-section]');
                if (!navLinks.length) {
                    return;
                }

                var sectionIds = ['beranda', 'tentang-kami', 'keunggulan', 'testimoni', 'informasi-kelulusan'];
                var sections = sectionIds
                    .map(function (id) { return document.getElementById(id); })
                    .filter(Boolean)
                    .sort(function (a, b) {
                        return a.getBoundingClientRect().top - b.getBoundingClientRect().top;
                    });

                if (!sections.length) {
                    return;
                }

                var desktopActive = ['font-semibold', 'bg-paper', 'text-ink', 'shadow-[0_1px_3px_rgba(42,26,14,0.10)]'];
                var desktopInactive = ['font-medium', 'text-ink/75', 'hover:text-ink'];
                var scrollLockUntil = 0;

                var setActive = function (activeId) {
                    navLinks.forEach(function (link) {
                        var isMatch = link.dataset.navSection === activeId;
                        var isDesktop = Boolean(link.closest('nav[aria-label="Navigasi utama"]'));

                        if (isDesktop) {
                            desktopActive.forEach(function (cls) { link.classList.toggle(cls, isMatch); });
                            desktopInactive.forEach(function (cls) { link.classList.toggle(cls, !isMatch); });
                        } else {
                            link.classList.toggle('font-semibold', isMatch);
                            link.classList.toggle('text-ink', isMatch);
                            link.classList.toggle('text-muted', !isMatch);
                            link.classList.toggle('hover:text-ink', !isMatch);
                        }

                        if (isMatch) {
                            link.setAttribute('aria-current', 'page');
                        } else {
                            link.removeAttribute('aria-current');
                        }
                    });
                };

                var syncFromHash = function () {
                    var hashId = window.location.hash.replace('#', '');
                    if (hashId && document.getElementById(hashId)) {
                        scrollLockUntil = Date.now() + 1000;
                        setActive(hashId);
                        return true;
                    }
                    return false;
                };

                var syncFromScroll = function () {
                    if (Date.now() < scrollLockUntil) {
                        return;
                    }

                    var currentId = sections[0].id;
                    for (var i = 0; i < sections.length; i++) {
                        if (sections[i].getBoundingClientRect().top <= 180) {
                            currentId = sections[i].id;
                        }
                    }
                    setActive(currentId);
                };

                navLinks.forEach(function (link) {
                    link.addEventListener('click', function () {
                        scrollLockUntil = Date.now() + 1000;
                        setActive(link.dataset.navSection);
                    });
                });

                window.addEventListener('hashchange', syncFromHash);

                var ticking = false;
                window.addEventListener('scroll', function () {
                    if (ticking) {
                        return;
                    }
                    ticking = true;
                    window.requestAnimationFrame(function () {
                        syncFromScroll();
                        ticking = false;
                    });
                }, { passive: true });

                if (!syncFromHash()) {
                    syncFromScroll();
                }
            })();
        </script>

        @stack('scripts')
    </body>
</html>
