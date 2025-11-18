@extends('templates.app')

@section('content')
    <div class="container my-3">
        <div class="mb3">Seluruh Film Sedang Tayang</div>
        <div class="d-flex justify-content-center gap-4 my-3 flex-wrap">
            @foreach ($movies as $item)
                <div class="card" style="width: 13rem; margin : 10px;">
                    <img style="object-fit: cover; height: 300px;" src="{{ asset('storage/' . $item->poster) }}" alt="Sunset"
                        class="card-img-top">
                    <div class="card-body" style="padding: 0 !important; height: 50px">
                        <div class="justify-content-center d-flex text-truncate">
                            {{ $item->title }}
                        </div>
                        <p class="card-text text-center shadow py-2">
                            <a href="{{ route('schedules.detail', $item['id']) }}" class="text-warning btn btn-primary">Beli Tiket</a>
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
