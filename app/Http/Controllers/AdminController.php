<?php

namespace App\Http\Controllers;

use App\Models\Spot;
use App\Models\Umkm;
use App\Models\User;
use App\Models\Kolab;
use App\Models\Therbal;
use App\Models\Centre_Point;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    public function dashboard(){
        // return view('admin.dashboard');

        $centrePoint = Centre_Point::get()->first();
        $spot = Spot::get();
        $homestayCount = Spot::count();
        $umkmCount = Umkm::count();
        $kolabCount = Kolab::count();
        $therbalCount = Therbal::count();

        return view('admin.dashboard',[
            'centrePoint' => $centrePoint,
            'spot' => $spot,
            'homestayCount' => $homestayCount,
            'umkmCount' => $umkmCount,
            'kolabCount' => $kolabCount,
            'therbalCount' => $therbalCount,
        ]);
    }

    // public function detailSpot($slug)
    // {
    //     $spot = Spot::where('slug',$slug)->first();
    //     return view('admin.detailSpot',['spot' => $spot]);
    // }

    public function host(){
        return view('admin.host');
    }

    public function index(Request $request){
        // $data = User::get();
        $data = new User;
        if ($request->get('search')) {
            $data = $data->where('name', 'LIKE', '%'.$request->get('search').'%')
            ->orWhere('email', 'LIKE', '%'.$request->get('search').'%');
        }

        $data = $data->get();
        return view('admin.index', compact('data','request'));
    }

    public function admin(Request $request){
        // $data = User::get();
        $data = new User;
        if ($request->get('search')) {
            $data = $data->where('name', 'LIKE', '%'.$request->get('search').'%')
            ->orWhere('email', 'LIKE', '%'.$request->get('search').'%');
        }

        $data = $data->get();
        return view('admin.admin', compact('data','request'));
    }

    public function dataHost(Request $request){
        // $data = User::get();
        $data = new User;
        if ($request->get('search')) {
            $data = $data->where('name', 'LIKE', '%'.$request->get('search').'%')
            ->orWhere('email', 'LIKE', '%'.$request->get('search').'%');
        }

        $data = $data->get();
        return view('admin.dataHost', compact('data','request'));
    }

    public function create(){
        return view('admin.create');
    }

    public function createHost(){
        return view('admin.createHost');
    }

    public function store(Request $request){
        $validator = Validator::make($request->all(),[
            'email' => 'required|email|unique:users',
            'nama' => 'required',
            'password' => 'required',
            'role' => 'required',
        ]);
        if($validator->fails()){
            return redirect()->back()->withInput()->withErrors($validator);
        }
        $data['email'] = $request->email;
        $data['name'] = $request->nama;
        $data['password'] = Hash::make($request->password);
        $data['role'] = $request->role;

        User::create($data);
        return redirect()->route('admin.admin')->with('success', 'Data baru berhasil ditambahkan');
        // return redirect()->back()->with('success', 'Data baru berhasil ditambahkan');
    }

    public function storeHost(Request $request){
        $validator = Validator::make($request->all(),[
            'email' => 'required|email|unique:users',
            'nama' => 'required',
            'password' => 'required',
            'role' => 'required',
        ]);
        if($validator->fails()){
            return redirect()->back()->withInput()->withErrors($validator);
        }
        $data['email'] = $request->email;
        $data['name'] = $request->nama;
        $data['password'] = Hash::make($request->password);
        $data['role'] = $request->role;

        User::create($data);
        return redirect()->route('admin.dataHost')->with('success', 'Data baru berhasil ditambahkan');
        // return redirect()->back()->with('success', 'Data baru berhasil ditambahkan');
    }

    public function edit(Request $request, $id){
        $data = User::find($id);

        return view('admin.edit', compact('data'));
    }

    public function editHost(Request $request, $id){
        $data = User::find($id);

        return view('admin.editHost', compact('data'));
    }

    public function update(Request $request, $id){
        $validator = Validator::make($request->all(),[
            // 'email' => 'required|email|unique:users',
            'email' => 'required|email',
            'nama' => 'required',
            'password' => 'nullable',
        ]);
        if($validator->fails()){
            return redirect()->back()->withInput()->withErrors($validator);
        }
        $data['email'] = $request->email;
        $data['name'] = $request->nama;

        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        User::whereId($id)->update($data);
        return redirect()->route('admin.admin')->with('success', 'Data berhasil diperbarui');
        // return redirect()->back()->with('success', 'Data berhasil diperbarui');
    }

    public function updateHost(Request $request, $id){
        $validator = Validator::make($request->all(),[
            'email' => 'required|email',
            'nama' => 'required',
            'password' => 'nullable',
        ]);
        if($validator->fails()){
            return redirect()->back()->withInput()->withErrors($validator);
        }
        $data['email'] = $request->email;
        $data['name'] = $request->nama;

        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        User::whereId($id)->update($data);
        return redirect()->route('admin.dataHost')->with('success', 'Data berhasil diperbarui');
        // return redirect()->back()->with('success', 'Data berhasil diperbarui');
    }

    public function delete(Request $request, $id){
        $data = User::find($id);

        if ($data) {
            $data->delete();
        }
        // return redirect()->route('admin.index');
        return redirect()->back()->with('success', 'Data berhasil dihapus');
    }

    public function map(){
        return view('admin.map');
    }

    public function marker(){
        return view('admin.marker');
    }

    public function layerGroup(){
        return view('admin.layerGroup');
    }

    public function getKoordinat(){
        return view('admin.getKoordinat');
    }


    // public function spots()
    // {
    //     $centrePoint = Centre_Point::get()->first();
    //     $spot = Spot::get();

    //     return view('frontend.home',[
    //         'centrePoint' => $centrePoint,
    //         'spot' => $spot
    //     ]);
    // }

}
