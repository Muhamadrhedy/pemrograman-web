<?php
namespace App\Http\Controllers;
use App\Models\Buku;
use App\Http\Requests\SimpanBukuRequest;

class BukuController extends Controller
{
    public function index()
    {
        $buku = Buku::orderBy('judul')->orderBy('id')->paginate(5);
        return view('buku.index', compact('buku'));
    }

    public function create()
    {
        return view('buku.create', ['buku' => new Buku()]);
    }

    public function store(simpanBukuRequest $request)
    {
        Buku::create($request->validated());
        return redirect()->route('buku.index')->with('success', 'Buku Berhasil ditambahkan');
    }


}