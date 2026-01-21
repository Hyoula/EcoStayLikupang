<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Kolab;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class KolabController extends Controller
{
    public function index(Request $request)
    {
        $data = Kolab::all();;
        if ($request->get('search')) {
            $data = $data->where('name', 'LIKE', '%'.$request->get('search').'%');
        }
        return view('admin.Kolab.index', compact('data','request'));
    }

    public function create()
    {
        $kolab = Kolab::get()->first();
        return view('admin.Kolab.create', ['kolab' => $kolab]);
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
        $kolab = new Kolab;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $uploadFile = $file->hashName();
            $file->move('upload/kolab/', $uploadFile);
            $kolab->image = $uploadFile;
        }

        $kolab->name = $request->input('name');
        $kolab->slug = Str::slug($request->name, '-');
        $kolab->alamat = $request->input('alamat');
        $kolab->desc = $request->input('desc');
        $kolab->description = $request->input('description');
        $kolab->save();


        if ($kolab) {
            return to_route('admin.kolab.index')->with('success', 'Data berhasil disimpan');
        } else {
            return to_route('admin.kolab.index')->with('error', 'Data gagal disimpan');
        }
    }

    public function edit(Kolab $kolab)
    {
        $kolab = Kolab::get()->first();
        return view('admin.Kolab.edit', [
            'kolab' => $kolab
        ]);
    }

    public function update(Request $request, Kolab $kolab)
    {
        $this->validate($request, [
            'alamat' => 'required',
            'name' => 'required',
            'desc' => 'required',
            'description' => 'required',
            'image' => 'file|image|mimes:png,jpg,jpeg'
        ]);

        if ($request->hasFile('image')) {
            if (File::exists('upload/kolab/' . $kolab->image)) {
                File::delete('upload/kolab/' . $kolab->image);
            }
            $file = $request->file('image');
            $uploadFile = $file->hashName();
            $file->move('upload/kolab/', $uploadFile);
            $kolab->image = $uploadFile;
        }

        $kolab->name = $request->input('name');
        $kolab->slug = Str::slug($request->name, '-');
        $kolab->alamat = $request->input('alamat');
        $kolab->desc = $request->input('desc');
        $kolab->description = $request->input('description');
        $kolab->update();

        if ($kolab) {
            return to_route('admin.kolab.index')->with('success', 'Data berhasil diupdate');
        } else {
            return to_route('admin.kolab.index')->with('error', 'Data gagal diupdate');
        }
    }

    public function destroy($id)
    {
        $kolab = Kolab::findOrFail($id);
        if (File::exists('upload/kolab/' . $kolab->image)) {
            File::delete('upload/kolab/' . $kolab->image);
        }
        $kolab->delete();
        return redirect()->route('admin.kolab.index')->with('success', 'Kolab deleted successfully');
    }
}
