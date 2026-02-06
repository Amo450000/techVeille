@extends('base')

@section('title', 'Progression du traitement')

@section('content')

    <div class="container">
        <div>
            <h3>Analyse en cours</h3>

            <div style="width:400px;border:1px solid black">
                <div id="bar" style="height:30px;width:0%;background:green"></div>
            </div>

            <p id="percent">0%</p>
        </div>

    </div>

    <script>
        const batchId = "{{ $batch_id }}";

        function checkProgress() {

            fetch(`/batch/${batchId}`)
                .then(res => res.json())
                .then(data => {

                    document.getElementById('bar').style.width = data.progress + '%';
                    document.getElementById('percent').innerText = data.progress + '%';

                    if (!data.finished) {
                        setTimeout(checkProgress, 2000);
                    }

                });
        }

        checkProgress();
    </script>

@endsection