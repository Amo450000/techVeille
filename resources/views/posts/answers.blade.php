@extends('base')

@section('title', 'Résultat')

@section('content')

    <div class="container py-4">
    <div class="row g-4">

    @foreach($posts as $post)

        <!-- CARD -->
        <div class="col-md-6">
            <div class="card h-100 shadow-sm">

                <!-- HEADER -->
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-1">
                        <i class="bi bi-file-earmark-text me-2"></i>
                        {{ $post->title }}
                    </h5>
                    <small>
                        <i class="bi bi-calendar-event me-1"></i>
                        {{ $post->pub_date }}
                    </small>
                </div>

                <!-- BODY -->
                <div class="card-body bg-light">
                    <p class="card-text">
                        {!! $post->summary !!}
                    </p>

                    <hr>

                    @if($post->keyPoints->count())
                        <h6 class="fw-bold">
                            <i class="bi bi-list-check me-2"></i>
                            Points clés
                        </h6>
                        <ul class="mb-0">
                        @foreach($post->keyPoints as $point)
                            <li> {!! $point->point !!} : {!! $point->content !!} </li>
                        @endforeach
                        </ul>
                    @endif
                </div>

                <!-- FOOTER -->
                <div class="card-footer bg-white small">

                    <div class="mb-1">
                        <i class="bi bi-person-fill me-2 text-secondary"></i>
                        {{ $post->autors }}
                    </div>

                    <div class="mb-1">
                        <i class="bi bi-journal-medical me-2 text-secondary"></i>
                        {!! $post->source !!}
                    </div>

                    <div>
                        <i class="bi bi-link-45deg me-2 text-secondary"></i>
                        <a href="{{ $post->url }}" class="text-decoration-none">
                            Voir la source
                        </a>
                    </div>

                </div>

            </div>
        </div>
        <!-- END CARD -->
    @endforeach     


    </div>
</div>


@endsection