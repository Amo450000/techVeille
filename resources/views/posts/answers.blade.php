@extends('base')

@section('title', 'Résultat')

@section('content')

    @if(session('total_number'))
        <h1>Nombre d'article scanné : {{ session('total_number') - 1 }}</h1>
    @endif


@endsection