<?php

namespace App\Http\Controllers;

use App\Models\Panen;
use App\Models\Petani;
use Illuminate\Http\Request;

class PanenController extends Controller
{
    public function index(Request $request)
    {
        if($request->search){
            $panen=Panen::with('petani')
                ->whereHas('petani',function($q)use($request){
                    $q->where('nama_petani','like','%'.$request->search.'%');
                })->get();
        }else{
            $panen=Panen::with('petani')->get();
        }

        return view('admin.panen.index',compact('panen'));
    }

    public function create()
    {
        $petani=Petani::all();
        return view('admin.panen.create',compact('petani'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_petani'=>'required',
            'periode_panen'=>'required',
            'varietas_padi'=>'required',
            'tgl_tanam'=>'required',
            'estimasi_panen'=>'required',
            'tgl_panen'=>'required',
            'hasil_panen'=>'required|numeric',
            'status_panen'=>'required',
            'harga_gabah'=>'required|numeric'
        ]);

        Panen::create([
            'id_petani'=>$request->id_petani,
            'periode_panen'=>$request->periode_panen,
            'varietas_padi'=>$request->varietas_padi,
            'tgl_tanam'=>$request->tgl_tanam,
            'estimasi_panen'=>$request->estimasi_panen,
            'tgl_panen'=>$request->tgl_panen,
            'hasil_panen'=>$request->hasil_panen,
            'status_panen'=>$request->status_panen,
            'harga_gabah'=>$request->harga_gabah
        ]);

        return redirect()->route('panen.index')->with('success','Data panen berhasil ditambahkan.');
    }

    public function show($id)
    {
        $panen=Panen::with('petani')->findOrFail($id);
        return view('admin.panen.show',compact('panen'));
    }

    public function edit($id)
    {
        $panen=Panen::findOrFail($id);
        $petani=Petani::all();

        return view('admin.panen.edit',compact('panen','petani'));
    }

    public function update(Request $request,$id)
    {
        $request->validate([
            'id_petani'=>'required',
            'periode_panen'=>'required',
            'varietas_padi'=>'required',
            'tgl_tanam'=>'required',
            'estimasi_panen'=>'required',
            'tgl_panen'=>'required',
            'hasil_panen'=>'required|numeric',
            'status_panen'=>'required',
            'harga_gabah'=>'required|numeric'
        ]);

        $panen=Panen::findOrFail($id);

        $panen->update([
            'id_petani'=>$request->id_petani,
            'periode_panen'=>$request->periode_panen,
            'varietas_padi'=>$request->varietas_padi,
            'tgl_tanam'=>$request->tgl_tanam,
            'estimasi_panen'=>$request->estimasi_panen,
            'tgl_panen'=>$request->tgl_panen,
            'hasil_panen'=>$request->hasil_panen,
            'status_panen'=>$request->status_panen,
            'harga_gabah'=>$request->harga_gabah
        ]);

        return redirect()->route('panen.index')->with('success','Data panen berhasil diupdate.');
    }

    public function destroy($id)
    {
        $panen=Panen::findOrFail($id);
        $panen->delete();

        return redirect()->route('panen.index')->with('success','Data panen berhasil dihapus.');
    }
}