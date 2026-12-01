@extends('layouts.main_layout')
@section('content')

<div class="text-center">
    @foreach ($people_languages as $person => $languages)

    {{-- Component --}}
    <x-card-pessoa :$person :$languages />

    @endforeach

</div>

{{-- Components and Slots --}}
<div>
    <h3 class="text-info">Como funciona um slot?</h3>
    <x-othercard>
        <h1 class="text-danger">Este é o conteudo do slot!!</h1>
    </x-othercard>
</div>

@endsection
