<?php

namespace App\Http\Controllers;

use App\Models\Petani;
use Illuminate\Http\Request;

class PetaniController extends Controller
{
    public function index(Request $request)
    {
        if($request->search){
            $petani=Petani::where('nama_petani','like','%'.$request->search.'%')->get();
        }else{
            $petani=Petani::all();
        }

        return view('admin.petani.index',compact('petani'));
    }

    public function create()
    {
        return view('admin.petani.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_petani'=>'required',
            'jenis_kelamin'=>'required',
            'notelp'=>'required',
            'alamat'=>'required',
            'lokasi_sawah'=>'required',
            'luas_lahan'=>'required|numeric'
        ]);

        Petani::create([
            'nama_petani'=>$request->nama_petani,
            'jenis_kelamin'=>$request->jenis_kelamin,
            'notelp'=>$request->notelp,
            'alamat'=>$request->alamat,
            'lokasi_sawah'=>$request->lokasi_sawah,
            'luas_lahan'=>$request->luas_lahan
        ]);

        return redirect()->route('petani.index')->with('success','Data petani berhasil ditambahkan.');
    }

    public function show($id)
    {
        $petani=Petani::findOrFail($id);
        return view('admin.petani.show',compact('petani'));
    }

    public function edit($id)
    {
        $petani=Petani::findOrFail($id);
        return view('admin.petani.edit',compact('petani'));
    }

    public function update(Request $request,$id)
    {
        $request->validate([
            'nama_petani'=>'required',
            'jenis_kelamin'=>'required',
            'notelp'=>'required',
            'alamat'=>'required',
            'lokasi_sawah'=>'required',
            'luas_lahan'=>'required|numeric'
        ]);

        $petani=Petani::findOrFail($id);

        $petani->update([
            'nama_petani'=>$request->nama_petani,
            'jenis_kelamin'=>$request->jenis_kelamin,
            'notelp'=>$request->notelp,
            'alamat'=>$request->alamat,
            'lokasi_sawah'=>$request->lokasi_sawah,
            'luas_lahan'=>$request->luas_lahan
        ]);

        return redirect()->route('petani.index')->with('success','Data petani berhasil diupdate.');
    }

    public function destroy($id)
    {
        $petani=Petani::findOrFail($id);
        $petani->delete();

        return redirect()->route('petani.index')->with('success','Data petani berhasil dihapus.');
    }
}