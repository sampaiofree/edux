@props(['course', 'hasPlans' => null])

@php
    $hasPlans ??= $course->studyCheckoutPrices()->isNotEmpty();
    $active = match (true) {
        request()->routeIs('study.materials', 'study.reader') => 'Apostilas',
        request()->routeIs('learning.courses.lessons.*', 'study.lessons') => 'Aulas',
        request()->routeIs('learning.courses.certificate.*', 'learning.courses.final-test.*', 'study.certificate') => 'Certificado',
        default => null,
    };
    $links = [
        'Apostilas' => ['book', route('study.materials', $course)],
        'Aulas' => ['play', route('study.lessons', $course)],
        'Certificado' => ['award', route('study.certificate', $course)],
    ];
    if ($hasPlans) {
        $links['Planos'] = ['layers', route('courses.public.show', $course).'#matricula'];
    }
@endphp

<nav aria-label="Menu do curso" class="fixed inset-x-0 bottom-0 z-50 mx-auto w-full max-w-4xl rounded-t-[1.65rem] border border-blue-100 bg-white px-2 pt-2 text-[#0b2252] shadow-[0_-5px_20px_#0b225214] pb-[max(.4rem,env(safe-area-inset-bottom))] sm:px-5">
    <div class="grid gap-1 {{ $hasPlans ? 'grid-cols-4' : 'grid-cols-3' }}">
        @foreach ($links as $label => [$icon, $href])
            <a href="{{ $href }}" @if ($active === $label) aria-current="page" @endif
                @class(['relative flex min-h-14 flex-col items-center justify-center gap-1 rounded-2xl px-1 py-2 text-xs font-semibold sm:text-sm', 'bg-[#e8f8e2] text-green-800' => $active === $label, 'hover:bg-blue-50' => $active !== $label])>
                <x-study.icon :name="$icon" class="h-6 w-6" />
                <span>{{ $label }}</span>
                @if ($active === $label)<span aria-hidden="true" class="absolute bottom-0 h-0.5 w-4/5 max-w-24 rounded bg-green-700"></span>@endif
            </a>
        @endforeach
    </div>
</nav>
