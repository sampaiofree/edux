@extends('layouts.admin')
@section('title', 'Gerenciar apostilas')
@section('content')
<div class="space-y-6 max-w-5xl mx-auto">
 <h1 class="text-3xl font-bold">Apostilas — {{ $course->title }}</h1>
 <a href="{{ route('courses.edit',$course) }}" class="text-blue-700">← Voltar ao curso</a>
 @if ($errors->any()) <div class="p-4 bg-red-100">{{ $errors->first() }}</div> @endif
 @if (session('status')) <div class="p-4 bg-green-100">{{ session('status') }}</div> @endif
 <section class="bg-white rounded-xl p-5 space-y-3"><form method="post" action="{{ route('courses.materials.settings',$course) }}">@csrf<label><input type="checkbox" name="materials_public" value="1" @checked($course->materials_public)> Apostilas públicas (sem login)</label> <button class="edux-btn">Salvar</button></form><p>Link das apostilas: <input id="public-url" readonly value="{{ $url }}" class="w-full rounded border-gray-300"><button type="button" onclick="navigator.clipboard.writeText(document.getElementById('public-url').value)" class="text-blue-700">Copiar link</button></p><p>{{ $course->materials_public ? 'Acesso público ativo para cursos publicados.' : 'Acesso público desativado.' }}</p></section>
 <section class="bg-white rounded-xl p-5 space-y-4"><h2 class="text-xl font-bold">Seções</h2><p class="text-sm text-slate-600">Arquivos PDF de até 20 MB.</p>
 @foreach($sections as $section)
 <div class="border rounded p-3"><form method="post" action="{{ route('courses.materials.section',$course) }}" class="flex gap-2 flex-wrap">@csrf<input type="hidden" name="id" value="{{ $section->id }}"><input name="title" value="{{ $section->title }}" required><input type="number" min="0" name="position" value="{{ $section->position }}" class="w-20"><button class="edux-btn">Salvar seção</button></form>
 <form method="post" action="{{ route('courses.materials.section.delete',[$course,$section]) }}">@csrf @method('DELETE') <button class="text-red-700">Excluir seção</button></form>
 @foreach($section->materials as $m)
 <form method="post" enctype="multipart/form-data" action="{{ route('courses.materials.save',$course) }}" class="p-3 my-3 bg-slate-50 space-y-2">@csrf<input type="hidden" name="id" value="{{ $m->id }}"><input name="title" value="{{ $m->title }}" required><select name="section_id">@foreach($sections as $target)<option value="{{ $target->id }}" @selected($target->id===$section->id)>{{ $target->title }}</option>@endforeach</select><input type="number" name="position" min="0" value="{{ $m->position }}" class="w-20"><input type="file" name="pdf" accept="application/pdf"><label><input type="checkbox" name="published" value="1" @checked($m->published)> Publicada</label><button class="edux-btn">Salvar</button></form>
 <a class="text-blue-700" target="_blank" href="{{ route('courses.materials.preview',[$course,$m]) }}">Prévia do PDF</a><form method="post" action="{{ route('courses.materials.delete',[$course,$m]) }}">@csrf @method('DELETE')<button class="text-red-700">Excluir apostila</button></form>
 @endforeach</div>
 @endforeach
 <form method="post" action="{{ route('courses.materials.section',$course) }}" class="flex gap-2">@csrf<input name="title" placeholder="Nova seção" required><input type="number" name="position" min="0" value="0" class="w-20"><button class="edux-btn">Criar seção</button></form></section>
 @if($sections->isNotEmpty())<section class="bg-white rounded-xl p-5"><h2 class="font-bold text-xl">Nova apostila</h2><form method="post" enctype="multipart/form-data" action="{{ route('courses.materials.save',$course) }}" class="space-y-3 mt-3">@csrf<input name="title" placeholder="Título" required><select name="section_id">@foreach($sections as $section)<option value="{{ $section->id }}">{{ $section->title }}</option>@endforeach</select><input type="number" min="0" name="position" value="0" class="w-20"><input type="file" name="pdf" accept="application/pdf" required><label><input type="checkbox" name="published" value="1"> Publicada</label><button class="edux-btn">Adicionar</button></form></section>@endif
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('input[type="file"][name="pdf"]').forEach((input) => {
        input.addEventListener('change', () => {
            input.setCustomValidity(input.files[0]?.size > 20 * 1024 * 1024
                ? 'Escolha um PDF de até 20 MB.' : '');
            input.reportValidity();
        });
    });
</script>
@endpush
