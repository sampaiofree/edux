@extends('study.layout')

@section('screen_title', 'Apostilas')

@section('content')
    @php($overall = $total ? (int) floor($done / $total * 100) : 0)

    <section class="flex items-center gap-3 rounded-2xl bg-gradient-to-r from-[#edf8e8] to-[#e3f6df] px-4 py-3 sm:gap-5 sm:px-5 sm:py-4">
        <x-study.icon name="book" class="h-10 w-10 text-green-700 sm:h-12 sm:w-12" />
        <div>
            <h1 class="text-2xl leading-tight text-[#0b2252] sm:text-3xl">Minhas apostilas</h1>
            <p class="text-sm leading-snug sm:text-base">Escolha uma apostila para continuar seus estudos.</p>
        </div>
    </section>

    <section class="flex items-center gap-3 rounded-2xl border border-[#d1dced] bg-[#f8fafd] px-3 py-3 sm:gap-5 sm:px-5" aria-label="Progresso geral">
        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#e1eefc] sm:h-12 sm:w-12">
            <x-study.icon name="chart" class="h-6 w-6" />
        </span>
        <div class="shrink-0 border-r border-[#c2cee3] pr-3 sm:pr-5">
            <p class="text-xs font-medium sm:text-sm">Progresso geral</p>
            <p class="text-2xl font-extrabold leading-none sm:text-3xl">{{ $overall }}%</p>
        </div>
        <div class="min-w-0 flex-1 rounded-full bg-[#d5ddea] h-3 sm:h-4" role="progressbar" aria-label="Progresso geral de leitura" aria-valuenow="{{ $overall }}" aria-valuemin="0" aria-valuemax="100">
            <div class="h-full rounded-full bg-[#168700]" style="width: {{ $overall }}%"></div>
        </div>
    </section>

    <div class="space-y-4">
        @forelse ($sections as $section)
            <details open class="group space-y-2">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-2 rounded-xl bg-gradient-to-r from-[#e3f7dc] to-[#eff9ea] px-3 py-2 text-base font-extrabold leading-tight [&::-webkit-details-marker]:hidden sm:px-4 sm:text-xl">
                    <span class="break-words">{{ $section->title }}</span>
                    <x-study.icon name="up" class="h-5 w-5 rotate-180 transition-transform group-open:rotate-0" />
                </summary>
                @foreach ($section->materials as $material)
                    @php
                        $maxPage = $progress[$material->id]['max_page'];
                        $complete = $maxPage >= $material->pages;
                        $percent = (int) floor($maxPage / max(1, $material->pages) * 100);
                    @endphp
                    <a href="{{ route('study.reader', [$course, $material]) }}"
                        @class(['flex min-h-16 items-center gap-2 rounded-xl border px-2.5 py-2.5 shadow-sm hover:border-blue-500 sm:gap-4 sm:px-4', 'border-blue-500 bg-[#e9f4ff]' => $recent === $material->id, 'border-[#d5deec] bg-white' => $recent !== $material->id])>
                        <span class="shrink-0 border-r border-[#b7c7dd] pr-2 sm:pr-3"><x-study.pdf-icon /></span>
                        <span class="min-w-0 flex-1 break-words text-sm font-semibold leading-snug sm:text-base">{{ $material->title }}</span>
                        @if ($complete)
                            <span class="flex shrink-0 items-center gap-1 text-xs font-bold text-green-800 sm:text-sm"><x-study.icon name="check" class="h-4 w-4 sm:h-5 sm:w-5" /> Concluída</span>
                        @elseif ($maxPage > 0)
                            <span class="w-12 shrink-0 text-xs font-bold sm:w-24 sm:text-sm">
                                {{ $percent }}%
                                <span class="mt-1 block h-2 overflow-hidden rounded-full bg-[#d5ddea]" aria-hidden="true"><span class="block h-full rounded-full bg-[#168700]" style="width: {{ $percent }}%"></span></span>
                            </span>
                        @else
                            <span class="shrink-0 rounded-full bg-[#e2f6db] px-2 py-1 text-xs font-bold text-green-800 sm:px-3 sm:text-sm">Ler agora</span>
                        @endif
                        <x-study.icon name="right" class="h-4 w-4 sm:h-5 sm:w-5" />
                    </a>
                @endforeach
            </details>
        @empty
            <p class="rounded-xl border border-blue-100 px-4 py-5 text-center text-sm">Nenhuma apostila disponível.</p>
        @endforelse
    </div>

    <aside class="flex items-center gap-3 rounded-2xl bg-gradient-to-r from-[#edf6ff] to-[#e2f1fb] p-3.5 text-sm font-semibold sm:gap-4 sm:px-5 sm:text-base">
        <x-study.icon name="info" class="h-7 w-7 sm:h-8 sm:w-8" />
        <p class="border-l-2 border-[#168700] pl-3 sm:pl-4">Sua página de leitura é salva automaticamente.</p>
    </aside>
@endsection
