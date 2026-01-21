<?php

namespace App\Http\Controllers\Backend;

use App\Models\Centre_Point;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class CentrePointController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data = new Centre_Point;
        if ($request->get('search')) {
            $data = $data->where('coordinates', 'LIKE', '%'.$request->get('search').'%');
            // ->orWhere('email', 'LIKE', '%'.$request->get('search').'%');
        }

        $data = $data->get();
        return view('admin.CentrePoint.index', compact('data','request'));
    }


    // public function index()
    // {
    //     return view('admin.CentrePoint.index');
    // }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.CentrePoint.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(Request $request)
    // {
    //     $this->validate($request, [
    //         'coordinate' => 'required'
    //     ]);

    //     $centerPoint = new Centre_Point;
    //     $centerPoint->coordinates = $request->input('coordinate');
    //     $centerPoint->save();

    //     if ($centerPoint) {
    //         return to_route('admin.centre-point')->with('success','Data berhasil disimpan');
    //     } else {
    //         return to_route('admin.centre-point')->with('error','Data gagal disimpan');
    //     }

    // }

    public function store(Request $request)
    {
        $this->validate($request,[
            'coordinate' => 'required'
        ]);

        $centerPoint = new Centre_Point;
        $centerPoint->coordinates = $request->input('coordinate');
        $centerPoint->save();

        if ($centerPoint) {
            return to_route('admin.centre-point.index')->with('success','Data berhasil disimpan');
        } else {
            return to_route('admin.centre-point.index')->with('error','Data gagal disimpan');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */

    // public function edit(Request $request, $id)
    // {
    //     $data = Centre_Point::find($id);

    //     return view('admin.CentrePoint.edit', compact('data'));
    // }

    public function edit(Centre_Point $centrePoint)
    {
        $centrePoint = Centre_Point::findOrFail($centrePoint->id);
        return view('admin.CentrePoint.edit',['centrePoint' => $centrePoint]);
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, $id)
    // {
    //     $validator = Validator::make($request->all(),[
    //         'coordinate' => 'required',
    //     ]);
    //     if($validator->fails()){
    //         return redirect()->back()->withInput()->withErrors($validator);
    //     }
    //     $data['coordinates'] = $request->coordinate;

    //     Centre_Point::whereId($id)->update($data);
    //     return redirect()->route('admin.centre-point');
    // }


    public function update(Request $request, Centre_Point $centrePoint)
    {
        $centrePoint = Centre_Point::findOrFail($centrePoint->id);
        $centrePoint->coordinates = $request->input('coordinate');
        $centrePoint->update();

        if ($centrePoint) {
            return to_route('admin.centre-point.index')->with('success','Data berhasil diupdate');
        } else {
            return to_route('admin.centre-point.index')->with('error','Data gagal diupdate');
        }
    }

    /**
     * Remove the specified resource from storage.
     */


    // public function destroy(Request $request, $id){
    //     $data = Centre_Point::find($id);

    //     if ($data) {
    //         $data->delete();
    //     }
    //     return redirect()->route('admin.centre-point');
    // }


    public function destroy($id)
    {
        $centrePoint = Centre_Point::findOrFail($id);
        $centrePoint->delete();
        return redirect()->back();
    }

    // public function destroy(string $id)
    // {
    //     //
    // }
}
