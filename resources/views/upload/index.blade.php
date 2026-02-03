@extends('base')

@section('title', 'Tous nos biens')

@section('content')

    <div class="bg-light p-5 mb-5 text-center">
        <form action="{{ route('file.upload') }}" method="POST" enctype="multipart/form-data" class="container d-flex gap-2">
            @csrf

            @include('shared.file', ['class' => 'col', 'label' => 'Fichier', 'name' => 'links_file'])

            <button class="btn btn-primary btn-sm flex-grow-0">
                Rechercher
            </button>
        </form>
    </div>

    <div class="container">
        <div class="row d-flex align-item-center justify-content-center">
            <div class="col-6 mb-4">
                @include('note.card')
            </div>
        </div>
    </div>



@endsection