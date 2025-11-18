@extends('templates.app')

@section('content')
    <div class="container my-5">
        {{-- @if (Session::get('login'))
            <div class="alert alert-success w-100">{{ Session::get('login') }} <b>Selamat Datang,
                    {{ Auth::user()->name }}</b>
            </div>
        @endif --}}
        @if (Session::get('success'))
            <div class="alert alert-success w-100">{{ Session::get('success') }}
            </div>
        @endif
        @if (Session::get('error'))
            <div class="alert alert-danger w-100">{{ Session::get('error') }}
            </div>
        @endif
        <div class="d-flex justify-content-end gap-3">
            <a href="{{ route('staff.schedules.export') }}" class="btn btn-secondary me-2">Export (.xlsx)</a>
            <button data-bs-toggle="modal" data-bs-target="#modalAdd" class="btn btn-success">Tambah Data</button>
            <a href="{{ route('staff.schedules.trash') }}" class="btn btn-secondary">Lihat data sampah</a>
        </div>
        <h5>Data Jadwal Tayang</h5>
        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>Nama Bioskop</th>
                <th>Judul Film</th>
                <th>Harga</th>
                <th>Jam Tayang</th>
                <th>Aksi</th>
            </tr>
            @forelse ($schedules as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    {{-- <td>{{ $item['cinema_id'] }}</td> --}}
                    {{-- @foreach ($cinemas as $cinema)
                    @if ($item['cinema_id'] == $cinema['id'])
                    <td>{{ $cinema['name'] }}</td>
                    @endif
                    @endforeach --}}
                    <td>{{ $item['cinema']['name'] }}</td>
                    {{-- <td>{{ $item['movie_id'] }}</td> --}}
                    <td>{{ $item['movie']['title'] }}</td>
                    <td>
                        Rp {{ number_format($item['price'], 0, ',', '.') }}
                    </td>
                    <td>
                        {{-- {{ implode(' | ', $item['hours']) }} --}}
                        <ul>
                            @foreach ($item['hours'] as $hours)
                                <li>{{ $hours }}</li>
                            @endforeach
                        </ul>
                    </td>
                    <td class="d-flex justify-content-center gap-2">
                        <a href="{{ route('staff.schedules.edit', $item['id']) }}" class="btn btn-primary">Edit</a>
                        <form action="{{ route('staff.schedules.delete', $item['id']) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">
                        Data Masih Kosong
                    </td>
                </tr>
            @endforelse
        </table>

        <div class="modal fade" id="modalAdd" tabindex="-1" aria-labelledby="ModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="ModalLabel">Tambah Data Jadwal</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('staff.schedules.store') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="cinema_id" class="col-form-label">Bioskop</label>
                                <select name="cinema_id" id="cinema_id"
                                    class="form-select @error('cinema_id') is-invalid @enderror"
                                    value="{{ old('cinema_id') }}">

                                    <option value="">Pilih tempat bioskop</option>
                                    @foreach ($cinemas as $cinema)
                                        <option value="{{ $cinema['id'] }}">{{ $cinema['name'] }}</option>
                                    @endforeach
                                </select>
                                @error('cinema_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="movie_id" class="col-form-label">Film</label>
                                <select name="movie_id" id="movie_id"
                                    class="form-select @error('movie_id') is-invalid @enderror"
                                    value="{{ old('movie_id') }}">

                                    <option value="">Pilih film</option>
                                    @foreach ($movies as $movie)
                                        <option value="{{ $movie['id'] }}">{{ $movie['title'] }}</option>
                                    @endforeach
                                </select>
                                @error('movie_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="price" class="col-form-label">Harga</label>
                                <input type="number" name="price" id="price"
                                    class="form-control @error('price') is-invalid @enderror" value="{{ old('price') }}">
                                @error('price')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="col-form-label">Jam Tayang</label>
                                {{-- penulisan error selain @error --}}
                                @if ($errors->has('hours.*'))
                                    <small class="text-danger">{{ $errors->first('hours.*') }}</small>
                                @endif
                                {{-- kenapa pake [] ? untuk mengambil semua data input --}}
                                <input type="time" name="hours[]"
                                    class="form-control @if ($errors->has('hours.*')) is-invalid @endif"
                                    value="{{ old('hours[]') }}">
                                <div id="additionalInput"></div>
                                <span onclick="addInput()" id="additionalInput" class="text-primary"
                                    style="cursor: pointer;">+
                                    Tambah Jam Tayang</span>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Kirim</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        // document.getElementById('add-time').addEventListener('click', function() {
        //     const container = document.getElementById('show-times-container');
        //     const timeInput = document.createElement('div');
        //     timeInput.className = 'input-group mb-2';
        //     timeInput.innerHTML = `
    //         <input type="time" class="form-control">
    //     `;
        //     container.appendChild(timeInput);
        // });
        function addInput() {
            let content =
                '<input type="time" class="form-control my-2" name="hours[]" id="hours" value="{{ old('hours[]') }}">'
            let wrap = document.getElementById('additionalInput')
            wrap.innerHTML += content
        }
        // function showEditModal(item){
        //     let cinema = item.cinema.name
        //     let movie = item.movie.title
        //     let price = item.schedule.price
        // }
    </script>
    @if ($errors->any())
        <script>
            let modalAdd = document.getElementById('modalAdd')
            new bootstrap.Modal(modalAdd).show()
        </script>
    @endif
    @if ($errors->any())
        <script>
            let modalEdit = document.getElementById('modalEdit')
            new bootstrap.Modal(modalEdit).show()
        </script>
    @endif
@endpush
