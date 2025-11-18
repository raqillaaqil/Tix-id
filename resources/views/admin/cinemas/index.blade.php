@extends('templates.app')

@section('content')
    <div class="container mt-5">
        @if (Session::get('failed'))
            <div class="alert alert-success">{{ Session::get('failed') }}</div>
        @endif
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <div class="d-flex justify-content-end mt-3 gap-3">
            <a href="{{ route('admin.cinemas.export') }}" class="btn btn-secondary">Export (.xlsx)</a>
            <a href="{{ route('admin.cinemas.create') }}" class="btn btn-success">Tambah Data</a>
            <a href="{{ route('admin.cinemas.trash') }}" class="btn btn-warning">Lihat Data Sampah</a>
        </div>
        <table class="table table-responsive table-bordered mt-3">
            <tr>
                <th>#</th>
                <th>Nama Bioskop</th>
                <th>Lokasi</th>
                <th>Aksi</th>
            </tr>
            @forelse ($cinemas as $key => $item)
                <tr>
                    <td>{{ $key + 1}}</td>
                    <td>{{ $item['name'] }}</td>
                    <td>{{ $item['location'] }}</td>
                    <td class="d-flex justify-content-center">
                        <a href="{{ route('admin.cinemas.edit', $item['id']) }}" class="btn btn-primary">Edit</a>
                        {{-- @method('DELETE') --}}
                        <form action="{{ route('admin.cinemas.delete', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger ms-2">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
            <tr>
                Data Masih Kosong
            </tr>
            @endforelse
        </table>
    </div>
@endsection
