@extends('layouts.other_layout')

@section('page_title', 'Other page')

@section('top_bar')
    @parent
    <div>Conteúdo adicional da navbar</div>
@endsection

@section('content')
    <h2>Conteúdo da nova página</h2>
    <p>Este é o conteúdo da nova página<p>
@endsection

@section('bottom_bar')
    <div>Conteúdo adicional do rodapé</div>
@endsection
