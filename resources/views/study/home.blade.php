@extends('study.layout')
@section('content')
@if(session('status'))<p class="p-3 bg-blue-100 rounded">{{ session('status') }}</p>@endif
<h1 class="text-3xl font-bold text-blue-900">Bem-vindo ao curso</h1><p>Escolha por onde deseja continuar seus estudos.</p>
<div class="grid gap-4 sm:grid-cols-3"><a class="bg-white p-6 rounded-xl border shadow-sm" href="{{ route('study.materials',$course) }}"><strong class="text-xl">📖 Apostilas</strong><p>Leia os materiais do curso.</p></a><a class="bg-white p-6 rounded-xl border shadow-sm" href="{{ route('study.lessons',$course) }}"><strong class="text-xl">▶ Aulas</strong><p>Continue suas aulas.</p></a><a class="bg-white p-6 rounded-xl border shadow-sm" href="{{ route('study.certificate',$course) }}"><strong class="text-xl">🏅 Certificado</strong><p>Acompanhe seu certificado.</p></a></div>
@endsection
