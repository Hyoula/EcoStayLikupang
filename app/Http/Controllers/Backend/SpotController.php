<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Centre_Point;
use App\Models\Spot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class SpotController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index(Request $request)
    {
        $data = Spot::all();;
        if ($request->get('search')) {
            $data = $data->where('coordinates', 'LIKE', '%'.$request->get('search').'%')
            ->orWhere('name', 'LIKE', '%'.$request->get('search').'%');
        }

        // $data = $data->get();
        return view('admin.Spot.index', compact('data','request'));
    }
    // public function index()
    // {
    //     return view('admin.Spot.index');
    // }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $centerPoint = Centre_Point::get()->first();
        return view('admin.Spot.create', ['centerPoint' => $centerPoint]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'coordinate' => 'required',
            'name' => 'required',
            'pemilik' => 'required',
            'no_telp' => 'required',
            'description' => 'required',
            'image' => 'file|image|mimes:png,jpg,jpeg'
        ]);

        $spot = new Spot;
        if ($request->hasFile('image')) {

            /**
             * Upload file to public folder
             */
            $file = $request->file('image');
            $uploadFile = $file->hashName();
            $file->move('upload/spots/', $uploadFile);
            $spot->image = $uploadFile;

            /**
             * Upload file image to storage
             */
            // $file = $request->file('image');
            // $file->storeAs('public/ImageSpots',$file->hashName());
            // $spot->image = $file->hashName();
        }

        $spot->name = $request->input('name');
        $spot->slug = Str::slug($request->name, '-');
        $spot->pemilik = $request->input('pemilik');
        $spot->no_telp = $request->input('no_telp');
        $spot->description = $request->input('description');
        $spot->coordinates = $request->input('coordinate');
        $spot->save();

        // Generate QR Code
        $qrCodeData = route('detail-spot', ['slug' => $spot->slug]);
        // $qrCode = base64_encode(QrCode::format('png')->size(200)->generate($qrCodeData));
        $qrCode = QrCode::size(200)->generate($qrCodeData);
        $spot->qr_code = base64_encode($qrCode);
        $spot->save();

        if ($spot) {
            return to_route('admin.spot.index')->with('success', 'Data berhasil disimpan');
        } else {
            return to_route('admin.spot.index')->with('error', 'Data gagal disimpan');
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
    public function edit(Spot $spot)
    {
        $centerPoint = Centre_Point::get()->first();
        return view('admin.Spot.edit', [
            'centerPoint' => $centerPoint,
            'spot' => $spot
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Spot $spot)
    {
        $this->validate($request, [
            'coordinate' => 'required',
            'name' => 'required',
            'pemilik' => 'required',
            'no_telp' => 'required',
            'description' => 'required',
            'image' => 'file|image|mimes:png,jpg,jpeg'
        ]);

        if ($request->hasFile('image')) {

            /**
             * Hapus file image pada folder public/upload/spots
             */
            if (File::exists('upload/spots/' . $spot->image)) {
                File::delete('upload/spots/' . $spot->image);
            }

            /**
             * Proses upload file image ke folder public/upload/spots
             */
            $file = $request->file('image');
            $uploadFile = $file->hashName();
            $file->move('upload/spots/', $uploadFile);
            $spot->image = $uploadFile;

            /**
             * Proses hapus & upload file image ke folder public/upload/spots
             */
            // Storage::disk('local')->delete('public/ImageSpots/' . ($spot->image));
            // $file = $request->file('image');
            // $file->storeAs('public/ImageSpots', $file->hashName());
            // $spot->image = $file->hashName();
        }

        $spot->name = $request->input('name');
        $spot->slug = Str::slug($request->name, '-');
        $spot->pemilik = $request->input('pemilik');
        $spot->no_telp = $request->input('no_telp');
        $spot->description = $request->input('description');
        $spot->coordinates = $request->input('coordinate');

        // Generate QR Code hanya jika belum ada
        if (empty($spot->qr_code)) {
            $qrCodeData = route('detail-spot', ['slug' => $spot->slug]);
            // $qrCode = base64_encode(QrCode::format('png')->size(200)->generate($qrCodeData));
            $qrCode = QrCode::size(200)->generate($qrCodeData);
            $spot->qr_code = $qrCode;
        }

        $spot->update();

        if ($spot) {
            return to_route('admin.spot.index')->with('success', 'Data berhasil diupdate');
        } else {
            return to_route('admin.spot.index')->with('error', 'Data gagal diupdate');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $spot = Spot::findOrFail($id);
        if (File::exists('upload/spots/' . $spot->image)) {
            File::delete('upload/spots/' . $spot->image);
        }

        //Storage::disk('local')->delete('public/ImageSpots/' . ($spot->image));
        $spot->delete();
        return redirect()->route('admin.spot.index')->with('success', 'Spot deleted successfully');
    }
}
