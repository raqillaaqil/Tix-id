<?php

namespace App\Http\Controllers;

use App\Exports\MovieExport;
use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class MovieController extends Controller
{

    public function home(){
        //format pencarian where(column, operator, value)
        //jila operator ==/= operator bisa TIDAK DIGUNAKAN
        //operator yang digunakan : < | > | <>
        // where('actived', <> , 1) tidak sama dengan satu contoh
        // format mengurutkan data orderBy('column', 'DESC/ASC')
        // get() mengambil seluruh data filterisasi
        // first() mengambil satu data saja
        // limit() mengambil data dengan jumlah tertentu
        $movies = Movie::where('actived', 1)->orderBy('created_at', 'DESC')->limit(4)->get();

        return view('home', compact('movies'));
    }

    public function homeAllMovie(){
         $movies = Movie::where('actived', 1)->orderBy('created_at', 'DESC')->get();
        return view('movies', compact('movies'));
    }

    public function movieSchedule($movie_id){
        // mengambil realsi didalam relasi
        $movie = Movie::where('id', $movie_id)->with(['schedules', 'schedules.cinema'])->first();
        return view('schedule.detail-film', compact('movie'));
    }

    public function index()
    {
        $movies = Movie::all();
        return view('admin.movies.index', compact('movies'));
    }

    public function create()
    {
        return view('admin.movies.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required',
            'director' => 'required',
            'age_rating' => 'required|numeric',
            'poster' => 'required|mimes:jpeg,jpg,png,svg,webp',
            'description' => 'required|min:15'
        ], [
            'title.required' => 'Judul film wajib diisi!',
            'genre.required' => 'Genre film wajib diisi!',
            'director.required' => 'Director film wajib diisi!',
            'age_rating.required' => 'Minimal usia wajib diisi!',
            'age_rating.numeric' => 'Minimal usia wajib diisi dengan angka',
            'poster.required' => 'Poster film wajib diisi!',
            'poster.mimes' => 'File hanya boleh bertipe JPG/JPEG/PNG/SVG/WEBP',
            'description.required' => 'Sinopsis film wajib diisi'
        ]);

        $poster = $request->file('poster');
        $namaPoster = Str::random(5) . "-poster." . $poster->getClientOriginalExtension();
        $path = $poster->storeAs('movies', $namaPoster, 'public');

        $createMovies = Movie::create([
            'title' => $request->title,
            'genre' => $request->genre,
            'duration' => $request->duration,
            'description' => $request->description,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            'poster' => $path,
            'actived' => 1,
        ]);

        if ($createMovies) {
            return redirect()->route('admin.movies.index')->with('success', 'Data film berhasil ditambahkan');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }

    public function show(Movie $movie)
    {
        //
    }

    public function edit($id)
    {
        $movie = Movie::findOrFail($id);
        return view('admin.movies.edit', compact('movie'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required',
            'director' => 'required',
            'age_rating' => 'required|numeric',
            'poster' => 'mimes:jpeg,jpg,png,svg,webp',
            'description' => 'required|min:15'
        ], [
            'title.required' => 'Judul film wajib diisi!',
            'genre.required' => 'Genre film wajib diisi!',
            'director.required' => 'Director film wajib diisi!',
            'age_rating.required' => 'Minimal usia wajib diisi!',
            'age_rating.numeric' => 'Minimal usia wajib diisi dengan angka',
            'poster.mimes' => 'File hanya boleh bertipe JPG/JPEG/PNG/SVG/WEBP',
            'description.required' => 'Sinopsis film wajib diisi'
        ]);

        $movie = Movie::findOrFail($id);

        if ($request->hasFile('poster')) {
            if ($movie->poster && Storage::disk('public')->exists($movie->poster)) {
                Storage::disk('public')->delete($movie->poster);
            }
            $poster = $request->file('poster');
            $namaPoster = Str::random(5) . "-poster." . $poster->getClientOriginalExtension();
            $path = $poster->storeAs('movies', $namaPoster, 'public');
            $movie->poster = $path;
        }

        $movie->title = $request->title;
        $movie->genre = $request->genre;
        $movie->duration = $request->duration;
        $movie->description = $request->description;
        $movie->director = $request->director;
        $movie->age_rating = $request->age_rating;
        $movie->actived = 1;

        if ($movie->save()) {
            return redirect()->route('admin.movies.index')->with('success', 'Data film berhasil diubah');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }

    public function patch($id)
    {
        $movies = Movie::findOrFail($id);
        if($movies->actived == 1){
            $movies->actived = 0;
            $movie = $movies->save();

            if($movie){
                return redirect()->route('admin.movies.index')->with('success', 'Film berhasil dinonaktifkan');
            }else{
                return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
            }
        }else{
            $movies->actived = 1;
            $movie = $movies->save();

            if($movie){
                return redirect()->route('admin.movies.index')->with('success', 'Film berhasil diaktifkan');
            }else{
                return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
            }
        }
    }


    public function destroy($id)
    {
        $movie = Movie::findOrFail($id);

        if ($movie->poster && Storage::disk('public')->exists($movie->poster)) {
            Storage::disk('public')->delete($movie->poster);
        }

        if ($movie->delete()) {
            return redirect()->route('admin.movies.index')->with('success', 'Data film berhasil dihapus');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }
    public function exportExcel()
    {
        $file_name = 'Movie_list'.'.xlsx';
        return Excel::download(new MovieExport, $file_name);
    }

    public function deletePermanent($id)
    {
        $deleteMovie = Movie::where('id', $id)->forceDelete();
        if ($deleteMovie) {
            return redirect()->route('admin.movies.trash')->with('success', 'Data berhasil dihapus!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }

    public function restore($id)
    {
        $movie = Movie::withTrashed()->where('id', $id)->restore();
        if ($movie) {
            return redirect()->route('admin.movies.index')->with('success', 'Data berhasil dipulihkan!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi');
        }
    }
    public function trash()
    {
        // onlyTrashed() mengambil data yang sudah dihapus dengan fungsi soft delete/ destroy
        $movies = Movie::onlyTrashed()->get();
        return view('admin.movies.trash', compact('movies'));
    }
}
