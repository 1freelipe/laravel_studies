@extends('layouts.main_layout')
@section('content')
    <h1>Texto que faz parte da view e da página</h1>

    {{-- Renderizar o component --}}
    <x-my-component message='Hello World! de dentro do component'/>

    {{-- Renderizar o component admin dentro de uma outra pasta --}}
    <x-admin.admin-card :name='$name' test='Teste'/>
    <h3>Este é o conteúdo da view</h3>

    <p>{{ $name }}</p>
@endsection
