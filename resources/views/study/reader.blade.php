@extends('study.layout')

@section('screen_title', 'Apostila')

@section('content')
    @php
        $page = $progress['last_page'];
        $percent = (int) floor(($page / max(1, $material->pages)) * 100);
        $tool = 'grid h-10 w-8 shrink-0 place-items-center rounded-lg hover:bg-white/15 disabled:opacity-40 sm:h-11 sm:w-11';
    @endphp

    <section class="overflow-hidden rounded-2xl border border-[#e0eaf4] shadow-sm" aria-labelledby="reader-title">
        <div class="flex items-center gap-3 bg-gradient-to-r from-[#edf8e8] to-[#e3f6df] px-4 py-3 sm:gap-5 sm:px-5 sm:py-4">
            <x-study.icon name="book" class="h-10 w-10 text-green-700 sm:h-12 sm:w-12" />
            <div class="min-w-0">
                <h1 id="reader-title" class="text-xl leading-tight text-[#0b2252] sm:text-3xl">Leitura da apostila</h1>
                <p class="break-words text-sm font-medium sm:text-base">{{ $material->title }}</p>
            </div>
        </div>

        <div id="pdf-reader" data-url="{{ route('study.file', [$course, $material]) }}" data-save="{{ route('study.progress', [$course, $material]) }}" data-page="{{ $page }}"
            class="group/reader space-y-3 bg-white p-2.5 data-[expanded=true]:fixed data-[expanded=true]:inset-0 data-[expanded=true]:z-[60] data-[expanded=true]:flex data-[expanded=true]:flex-col sm:p-4">
            <div class="flex min-h-0 flex-col overflow-hidden rounded-2xl bg-[#344555] group-data-[expanded=true]/reader:flex-1">
                <div class="flex shrink-0 flex-wrap items-center justify-between gap-y-1 bg-[#293b4b] px-1.5 py-1 text-white sm:gap-x-4 sm:px-4" aria-label="Controles da apostila" role="group">
                    <a class="{{ $tool }}" href="{{ route('study.materials', $course) }}" aria-label="Todas as apostilas" title="Todas as apostilas"><x-study.icon name="menu" class="h-5 w-5 sm:h-6 sm:w-6" /></a>
                    <div class="flex flex-1 items-center justify-center gap-0.5 border-x border-white/25 sm:gap-3">
                        <button type="button" class="{{ $tool }}" data-prev aria-label="Página anterior" title="Página anterior" disabled><x-study.icon name="left" class="h-5 w-5 sm:h-6 sm:w-6" /></button>
                        <label class="inline-flex shrink-0 items-center whitespace-nowrap rounded-lg border border-white/50 bg-white/10 px-1 text-[11px] leading-none min-[360px]:px-2 min-[360px]:text-xs sm:gap-1 sm:text-sm">
                            <span class="sr-only min-[360px]:not-sr-only">Página</span>
                            <input data-page-input type="number" min="1" max="{{ $material->pages }}" value="{{ $page }}" disabled aria-label="Selecionar página" class="w-[3.6ch] rounded border-0 bg-transparent px-0 py-1 text-center text-[inherit] tabular-nums text-white [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none sm:w-[4ch]">
                            <span>de {{ $material->pages }}</span>
                        </label>
                        <button type="button" class="{{ $tool }}" data-next aria-label="Próxima página" title="Próxima página" disabled><x-study.icon name="right" class="h-5 w-5 sm:h-6 sm:w-6" /></button>
                    </div>
                    <div class="flex items-center sm:gap-1">
                        <button type="button" class="{{ $tool }}" data-out aria-label="Diminuir zoom" title="Diminuir zoom" disabled><x-study.icon name="zoom-out" class="h-5 w-5 sm:h-6 sm:w-6" /></button>
                        <button type="button" class="{{ $tool }}" data-in aria-label="Aumentar zoom" title="Aumentar zoom" disabled><x-study.icon name="zoom-in" class="h-5 w-5 sm:h-6 sm:w-6" /></button>
                    </div>
                </div>
                <div data-canvas-wrap class="min-h-0 max-h-[clamp(17rem,54dvh,42rem)] overflow-auto px-2 group-data-[expanded=true]/reader:max-h-none group-data-[expanded=true]/reader:flex-1 sm:px-3">
                    <canvas data-canvas class="mx-auto block max-w-none rounded-t-md bg-white" aria-label="Página da apostila"></canvas>
                </div>
            </div>
            <div class="flex shrink-0 items-center gap-2 px-1 text-xs font-semibold sm:gap-4 sm:text-sm">
                <span data-page-label class="shrink-0 tabular-nums">Página {{ $page }} de {{ $material->pages }}</span>
                <div data-progress-track role="progressbar" aria-label="Posição de leitura" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $percent }}" class="relative h-2.5 min-w-0 flex-1 rounded-full bg-[#d5ddea]">
                    <div data-progress-fill class="h-full rounded-full bg-[#168700]" style="width: {{ $percent }}%"></div>
                </div>
                <strong data-progress-value class="w-9 shrink-0 text-right tabular-nums">{{ $percent }}%</strong>
            </div>
            <div class="grid shrink-0 gap-2 {{ $enrolled ? 'grid-cols-2' : 'grid-cols-1' }}">
                @if ($enrolled)
                    <a href="{{ route('study.download', [$course, $material]) }}" class="flex min-h-11 items-center justify-center gap-2 rounded-xl border border-green-700 bg-[#edf8e8] px-2 text-sm font-bold text-green-800 hover:bg-green-100 sm:text-base">
                        <x-study.icon name="download" class="h-5 w-5 sm:h-6 sm:w-6" /> Baixar PDF
                    </a>
                @endif
                <button type="button" data-full aria-pressed="false" class="flex min-h-11 items-center justify-center gap-2 rounded-xl border border-[#214d89] bg-[#f7faff] px-2 text-sm font-bold hover:bg-blue-50 sm:text-base">
                    <x-study.icon name="fullscreen" class="h-5 w-5 sm:h-6 sm:w-6" /> <span data-full-label>Tela cheia</span>
                </button>
            </div>
            <div class="flex shrink-0 flex-wrap items-center justify-center gap-x-2 gap-y-1 rounded-xl bg-[#edf8e8] px-3 py-2 text-center text-xs sm:text-sm">
                <x-study.icon name="reset" class="h-5 w-5 text-green-700" />
                <span class="font-medium italic">Continue de onde parou.</span>
                <span data-status role="status" class="font-semibold">Carregando apostila…</span>
            </div>
        </div>
    </section>

    <aside class="flex items-center gap-3 rounded-2xl border border-[#dde6f3] bg-white px-4 py-4 shadow-sm sm:gap-4 sm:px-5">
        <x-study.pdf-icon tone="green" class="h-12 w-10" />
        <div class="border-l-2 border-[#168700] pl-3 sm:pl-4">
            <h2 class="text-base font-extrabold leading-tight text-[#0b2252] sm:text-xl">Material didático disponível</h2>
            <p class="mt-1 text-sm sm:text-base">{{ $enrolled ? 'Você também pode baixar o PDF.' : 'Leia a apostila aqui. Alunos matriculados também podem baixar o PDF.' }}</p>
        </div>
    </aside>
@endsection
