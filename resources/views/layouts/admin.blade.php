<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $settings = \App\Models\SystemSetting::current();
        $faviconUrl = $settings->assetUrl('favicon_path');
        $logoUrl = $settings->assetUrl('default_logo_dark_path');
        $footerSchoolName = trim((string) ($settings->escola_nome ?? '')) ?: 'EduX';
    @endphp
    <title>@yield('title', 'EduX')</title>
    @if ($faviconUrl)
        <link rel="icon" href="{{ $faviconUrl }}">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @stack('styles')
    <style>[x-cloak]{display:none!important;}</style>
</head>
<body class="min-h-screen bg-gray-50 text-gray-900" x-data="{ mobileMenu: false }">
    @php
        $user = auth()->user();
        $hasBackofficeAccess = $user && $user->hasBackofficeAccess();
        $hasFullAdminMenu = $user && $user->hasAdminPrivileges();
        $hasTeacherMenu = $user && $user->isTeacher();
    @endphp

    <header class="bg-white text-gray-900 border-b border-gray-200">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-4">
            <div class="flex items-center gap-3">
                <span class="flex items-center rounded-md bg-gray-100 px-4 py-2 text-xl font-semibold tracking-wide">
                    @if ($logoUrl)
                        <img src="{{ $logoUrl }}" alt="EduX" class="h-8 w-auto">
                    @else
                        EduX
                    @endif
                </span>
                @auth
                    <span class="text-sm opacity-80">{{ $user->preferredName() }} — {{ $user->role->label() }}</span>
                @endauth
            </div>
            <div class="flex items-center gap-2">
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-md border border-gray-300 px-3 py-2 text-sm font-medium hover:bg-gray-50">Sair</button>
                    </form>
                @else
                    <!--<a href="{{ route('login') }}" class="edux-btn bg-edux-cta text-edux-text">Entrar</a>-->
                @endauth
                <button class="md:hidden" @click="mobileMenu = !mobileMenu" aria-label="Abrir menu">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
        <div class="md:hidden" x-show="mobileMenu" x-collapse>
            <nav class="space-y-2 border-t border-gray-200 bg-white px-4 pb-4 text-gray-900">
                @if ($hasFullAdminMenu)
                    <a href="{{ route('admin.users.index') }}" class="block rounded-xl border border-gray-200 px-4 py-3 text-center">Usuarios</a>
                    <a href="{{ route('admin.system.edit') }}" class="block rounded-xl border border-gray-200 px-4 py-3 text-center">Sistema</a>
                    <a href="{{ route('certificates.branding.edit') }}" class="block rounded-xl border border-gray-200 px-4 py-3 text-center">Certificados</a>
                    <a href="{{ route('admin.certificates.generated.index') }}" class="block rounded-xl border border-gray-200 px-4 py-3 text-center">Certificados gerados</a>
                    <a href="{{ route('admin.dashboard') }}" class="block rounded-xl border border-gray-200 px-4 py-3 text-center">Cursos cadastrados</a>
                    <a href="{{ route('admin.categories.index') }}" class="block rounded-xl border border-gray-200 px-4 py-3 text-center">Categorias</a>
                    <!--<a href="{{ route('admin.certificates.payments') }}" class="block rounded-xl border border-gray-200 px-4 py-3 text-center">Pagamentos certificados</a>-->
                    <a href="{{ route('admin.notifications.index') }}" class="block rounded-xl border border-gray-200 px-4 py-3 text-center">Notificacoes</a>
                    <a href="{{ route('admin.email.create') }}" class="block rounded-xl border border-gray-200 px-4 py-3 text-center">E-mail para alunos</a>
                    <a href="{{ route('admin.webhooks.index') }}" class="block rounded-xl border border-gray-200 px-4 py-3 text-center">Webhooks pagamentos</a>
                    <a href="{{ route('admin.support-whatsapp.index') }}" class="block rounded-xl border border-gray-200 px-4 py-3 text-center">WhatsApp atendimento</a>
                    <a href="{{ route('admin.enroll.index') }}" class="block rounded-xl border border-gray-200 px-4 py-3 text-center">Matriculas</a>
                    <a href="{{ route('admin.account-deletion-requests.index') }}" class="block rounded-xl border border-gray-200 px-4 py-3 text-center">Exclusao de contas</a>
                    <a href="{{ route('admin.tracking.index') }}" class="block rounded-xl border border-gray-200 px-4 py-3 text-center">Tracking</a>
                @elseif ($hasTeacherMenu)
                    <a href="{{ route('admin.dashboard') }}" class="block rounded-xl border border-gray-200 px-4 py-3 text-center">Cursos cadastrados</a>
                @endif
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-screen-2xl px-4 py-6 sm:px-6">
        <x-toast :status="session('status')" :errors="$errors->all()" />

        <div class="flex gap-6">
            @if ($hasBackofficeAccess)
                <aside class="sticky top-6 hidden h-fit w-56 shrink-0 rounded-lg border border-gray-200 bg-white p-3 md:block">
                    <p class="mb-3 text-xs font-semibold uppercase text-slate-500">{{ $hasTeacherMenu ? 'Menu Professor' : 'Menu Admin' }}</p>
                    <ul class="space-y-2 text-sm font-semibold text-slate-700">
                        @if ($hasFullAdminMenu)
                            <li><a href="{{ route('admin.users.index') }}" class="block rounded-lg px-3 py-2 hover:bg-gray-100">Usuarios</a></li>
                            <li><a href="{{ route('admin.system.edit') }}" class="block rounded-lg px-3 py-2 hover:bg-gray-100">Sistema</a></li>
                            <li><a href="{{ route('certificates.branding.edit') }}" class="block rounded-lg px-3 py-2 hover:bg-gray-100">Certificados</a></li>
                            <li><a href="{{ route('admin.certificates.generated.index') }}" class="block rounded-lg px-3 py-2 hover:bg-gray-100">Certificados gerados</a></li>
                            <li><a href="{{ route('admin.dashboard') }}" class="block rounded-lg px-3 py-2 hover:bg-gray-100">Cursos cadastrados</a></li>
                            <li><a href="{{ route('admin.categories.index') }}" class="block rounded-lg px-3 py-2 hover:bg-gray-100">Categorias</a></li>
                            <!--<li><a href="{{ route('admin.certificates.payments') }}" class="block rounded-lg px-3 py-2 hover:bg-gray-100">Pagamentos certificados</a></li>-->
                            <li><a href="{{ route('admin.notifications.index') }}" class="block rounded-lg px-3 py-2 hover:bg-gray-100">Notificacoes</a></li>
                            <li><a href="{{ route('admin.email.create') }}" class="block rounded-lg px-3 py-2 hover:bg-gray-100">E-mail para alunos</a></li>
                            <li><a href="{{ route('admin.webhooks.index') }}" class="block rounded-lg px-3 py-2 hover:bg-gray-100">Webhooks pagamentos</a></li>
                            <li><a href="{{ route('admin.support-whatsapp.index') }}" class="block rounded-lg px-3 py-2 hover:bg-gray-100">WhatsApp atendimento</a></li>
                            <li><a href="{{ route('admin.enroll.index') }}" class="block rounded-lg px-3 py-2 hover:bg-gray-100">Matriculas</a></li>
                            <li><a href="{{ route('admin.account-deletion-requests.index') }}" class="block rounded-lg px-3 py-2 hover:bg-gray-100">Exclusao de contas</a></li>
                            <li><a href="{{ route('admin.tracking.index') }}" class="block rounded-lg px-3 py-2 hover:bg-gray-100">Tracking</a></li>
                        @elseif ($hasTeacherMenu)
                            <li><a href="{{ route('admin.dashboard') }}" class="block rounded-lg px-3 py-2 hover:bg-gray-100">Cursos cadastrados</a></li>
                        @endif
                    </ul>
                </aside>
            @endif

            <div class="flex-1 space-y-6">
                @yield('content')
            </div>
        </div>
    </main>

    @livewireScripts
    @stack('scripts')
</body>
</html>
