<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('screen_title', 'Curso') · {{ $course->title }} · EduX</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-[#f6f9fc] text-[#0b2252] pb-[calc(5.5rem+env(safe-area-inset-bottom))]">
    @php
        $prices = $course->studyCheckoutPrices();
        $student = auth()->user()?->isStudent();
        $hasUnread = $student && auth()->user()->unreadNotifications()->exists();
        $headerAction = 'relative grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#e7f0fa] hover:bg-blue-100 sm:h-11 sm:w-11';
    @endphp
    <div class="mx-auto min-h-dvh max-w-4xl bg-white sm:border-x sm:border-blue-100">
        <header class="flex items-center justify-between gap-2 px-4 py-5 sm:gap-4 sm:px-8 sm:py-7">
            <div class="min-w-0 space-y-2">
                <p class="font-display text-2xl font-bold leading-tight sm:text-4xl">@yield('screen_title', 'Curso')</p>
                <p class="inline-flex max-w-full items-start gap-1.5 rounded-full bg-[#def4d7] px-3 py-1.5 text-xs font-semibold leading-snug sm:text-base">
                    <x-study.icon name="briefcase" class="h-4 w-4 sm:h-5 sm:w-5" />
                    <span class="break-words">{{ $course->title }}</span>
                </p>
            </div>
            <div class="flex shrink-0 gap-1.5 sm:gap-2">
                <a class="{{ $headerAction }}" href="{{ auth()->check() ? route('dashboard') : route('home') }}" aria-label="Voltar ao início" title="Voltar ao início">
                    <x-study.icon name="home" class="h-5 w-5" />
                </a>
                @if ($student)
                    <a class="{{ $headerAction }}" href="{{ route('learning.notifications.index') }}" aria-label="{{ $hasUnread ? 'Notificações não lidas' : 'Notificações' }}" title="Notificações">
                        <x-study.icon name="bell" class="h-5 w-5" />
                        @if ($hasUnread)<span class="absolute right-2 top-2 h-2 w-2 rounded-full bg-green-600" aria-hidden="true"></span>@endif
                    </a>
                @endif
                <a class="{{ $headerAction }}" href="{{ auth()->check() ? route('account.edit') : route('login') }}" aria-label="{{ auth()->check() ? 'Meu perfil' : 'Entrar' }}" title="{{ auth()->check() ? 'Meu perfil' : 'Entrar' }}">
                    <x-study.icon name="user" class="h-5 w-5" />
                </a>
            </div>
        </header>

        <main class="space-y-4 px-4 pb-5 sm:space-y-5 sm:px-8">
            @yield('content')
            @if (request()->routeIs('study.materials', 'study.reader') && ! $enrolled && $prices->isNotEmpty())
                <aside class="flex flex-wrap items-center gap-3 rounded-2xl bg-gradient-to-br from-[#006cd2] via-[#0c438c] to-[#061e48] p-3.5 text-white shadow-sm sm:flex-nowrap sm:px-5" aria-label="Oferta do curso">
                    <x-study.icon name="play" class="h-8 w-8 sm:h-11 sm:w-11" />
                    <div class="min-w-0 flex-1 border-l border-white/40 pl-3 sm:pl-4">
                        <p class="text-sm font-bold sm:text-xl">Acesso ao curso</p>
                        <p class="text-sm font-semibold sm:text-lg">{{ $prices->count() > 1 ? 'A partir de ' : '' }}R$ {{ number_format((float) $prices->first(), 2, ',', '.') }}</p>
                    </div>
                    <a class="inline-flex min-h-11 shrink-0 items-center gap-1 rounded-xl border border-[#92ec72] bg-gradient-to-b from-[#259912] to-[#126305] px-3 text-xs font-bold text-white hover:brightness-110 sm:px-4 sm:text-base" href="{{ route('courses.public.show', $course) }}#matricula">
                        Liberar acesso <x-study.icon name="right" class="h-4 w-4" />
                    </a>
                </aside>
            @endif
        </main>
    </div>
    <x-study.navigation :course="$course" :has-plans="$prices->isNotEmpty()" />
    @stack('scripts')
</body>
</html>
