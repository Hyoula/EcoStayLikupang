<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class UmkmController extends Controller
{
    public function index(Request $request)
    {
        $data = Umkm::all();;
        if ($request->get('search')) {
            $data = $data->where('name', 'LIKE', '%'.$request->get('search').'%');
        }
        return view('admin.Umkm.index', compact('data','request'));
    }

    public function create()
    {
        $umkm = Umkm::get()->first();
        return view('admin.Umkm.create', ['umkm' => $umkm]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'name' => 'required',
            'alamat' => 'required',
            'desc' => 'required',
            'description' => 'required',
            'image' => 'file|image|mimes:png,jpg,jpeg'
        ]);
        if($validator->fails()){
            return redirect()->back()->withInput()->withErrors($validator);
        }
        $umkm = new Umkm;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $uploadFile = $file->hashName();
            $file->move('upload/umkm/', $uploadFile);
            $umkm->image = $uploadFile;
        }

        $umkm->name = $request->input('name');
        $umkm->slug = Str::slug($request->name, '-');
        $umkm->alamat = $request->input('alamat');
        $umkm->desc = $request->input('desc');
        $umkm->description = $request->input('description');
        $umkm->save();

        // Umkm::create($umkm);

        if ($umkm) {
            return to_route('admin.umkm.index')->with('success', 'Data berhasil disimpan');
        } else {
            return to_route('admin.umkm.index')->with('error', 'Data gagal disimpan');
        }
    }

    public function edit(Umkm $umkm)
    {
        $umkm = Umkm::get()->first();
        return view('admin.Umkm.edit', [
            'umkm' => $umkm
        ]);
    }

    public function update(Request $request, Umkm $umkm)
    {
        $this->validate($request, [
            'alamat' => 'required',
            'name' => 'required',
            'desc' => 'required',
            'description' => 'required',
            'image' => 'file|image|mimes:png,jpg,jpeg'
        ]);

        if ($request->hasFile('image')) {
            if (File::exists('upload/umkm/' . $umkm->image)) {
                File::delete('upload/umkm/' . $umkm->image);
            }
            $file = $request->file('image');
            $uploadFile = $file->hashName();
            $file->move('upload/umkm/', $uploadFile);
            $umkm->image = $uploadFile;
        }

        $umkm->name = $request->input('name');
        $umkm->slug = Str::slug($request->name, '-');
        $umkm->alamat = $request->input('alamat');
        $umkm->desc = $request->input('desc');
        $umkm->description = $request->input('description');
        $umkm->update();

        if ($umkm) {
            return to_route('admin.umkm.index')->with('success', 'Data berhasil diupdate');
        } else {
            return to_route('admin.umkm.index')->with('error', 'Data gagal diupdate');
        }
    }

    public function destroy($id)
    {
        $umkm = Umkm::findOrFail($id);
        if (File::exists('upload/umkm/' . $umkm->image)) {
            File::delete('upload/umkm/' . $umkm->image);
        }
        $umkm->delete();
        return redirect()->route('admin.umkm.index')->with('success', 'UMKM deleted successfully');
    }
}
