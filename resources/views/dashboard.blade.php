@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="flex flex-col items-center justify-center min-h-[70vh]">
    <img src="{{ asset('images/welcome.svg') }}" alt="Bem-vindo ao Fontecred" class="w-full max-w-md mb-8">
    <p class="text-gray-600 text-lg">Olá, <span class="font-semibold">{{ auth()->user()->name }}</span>!</p>
</div>
@endsection
