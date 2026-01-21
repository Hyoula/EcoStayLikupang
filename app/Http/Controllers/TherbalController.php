<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Therbal;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class TherbalController extends Controller
{
    public function index(Request $request)
    {
        $data = Therbal::all();;
        if ($request->get('search')) {
            $data = $data->where('name', 'LIKE', '%'.$request->get('search').'%');
        }
        return view('admin.Therbal.index', compact('data','request'));
    }

    public function create()
    {
        $therbal = Therbal::get()->first();
        return view('admin.Therbal.create', ['therbal' => $therbal]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'name' => 'required',
            'desc' => 'required',
            'description' => 'required',
            'image' => 'file|image|mimes:png,jpg,jpeg'
        ]);
        if($validator->fails()){
            return redirect()->back()->withInput()->withErrors($validator);
        }
        $therbal = new Therbal;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $uploadFile = $file->hashName();
            $file->move('upload/therbal/', $uploadFile);
            $therbal->image = $uploadFile;
        }

        $therbal->name = $request->input('name');
        $therbal->slug = Str::slug($request->name, '-');
        $therbal->desc = $request->input('desc');
        $therbal->description = $request->input('description');
        $therbal->save();


        if ($therbal) {
            return to_route('admin.therbal.index')->with('success', 'Data berhasil disimpan');
        } else {
            return to_route('admin.therbal.index')->with('error', 'Data gagal disimpan');
        }
    }

    public function edit(Therbal $therbal)
    {
        $therbal = Therbal::get()->first();
        return view('admin.Therbal.edit', [
            'therbal' => $therbal
        ]);
    }

    public function update(Request $request, Therbal $therbal)
    {
        $this->validate($request, [
            'name' => 'required',
            'desc' => 'required',
            'description' => 'required',
            'image' => 'file|image|mimes:png,jpg,jpeg'
        ]);

        if ($request->hasFile('image')) {
            if (File::exists('upload/therbal/' . $therbal->image)) {
                File::delete('upload/therbal/' . $therbal->image);
            }
            $file = $request->file('image');
            $uploadFile = $file->hashName();
            $file->move('upload/therbal/', $uploadFile);
            $therbal->image = $uploadFile;
        }

        $therbal->name = $request->input('name');
        $therbal->slug = Str::slug($request->name, '-');
        $therbal->desc = $request->input('desc');
        $therbal->description = $request->input('description');
        $therbal->update();

        if ($therbal) {
            return to_route('admin.therbal.index')->with('success', 'Data berhasil diupdate');
        } else {
            return to_route('admin.therbal.index')->with('error', 'Data gagal diupdate');
        }
    }

    public function destroy($id)
    {
        $therbal = Therbal::findOrFail($id);
        if (File::exists('upload/therbal/' . $therbal->image)) {
            File::delete('upload/therbal/' . $therbal->image);
        }
        $therbal->delete();
        return redirect()->route('admin.therbal.index')->with('success', 'Therbal deleted successfully');
    }
}
