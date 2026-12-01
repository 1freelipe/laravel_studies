@extends('layouts.main_layout')
@section('content')

<div class="text-center">
    @foreach ($people_languages as $person => $languages)

    {{-- Component --}}
    <x-card-pessoa :peopleName="$person" :peopleLanguages="$languages" />

    @endforeach

</div>

@endsection
