@extends('layouts.main_layout')
@section('content')
{{--
<div class="text-center">
    @foreach ($people_languages as $person => $languages) --}}

    {{-- Component --}}
    {{-- <x-card-pessoa :$person :$languages />

    @endforeach

</div> --}}

{{-- Components and Slots --}}
{{-- <div>
    <h3 class="text-info">Como funciona um slot?</h3>
    <x-othercard>
        <h1 class="text-danger">Este é o conteudo do slot!!</h1>
    </x-othercard>
</div> --}}
{{--
<x-multi-slot>
    <x-slot:title>Este é o titulo do slot</x-slot>
    <x-slot:content>Este é o conteudo do slot</x-slot>
    <x-slot:footer>Este é o rodape do slot</x-slot>
</x-multi-slot> --}}

<h4>Componente anonimo</h4>
<x-alert-card>Primeira mensagem!!!</x-alert-card>
<x-alert-card>Segunda mensagem!!!</x-alert-card>
<x-alert-card>Terceira mensagem!!!</x-alert-card>


@endsection
