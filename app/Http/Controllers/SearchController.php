<?php

namespace App\Http\Controllers;

use App\Models\Kolab;
use App\Models\Spot;
use App\Models\Therbal;
use App\Models\Umkm;
use Illuminate\Http\Request;
// use Endroid\QrCode\QrCode;
// use Endroid\QrCode\Reader\QrReader;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Zxing\QrReader;

class SearchController extends Controller
{
    public function process(Request $request)
    {
        $image = $request->input('image');

        // Decode image
        $imageData = explode(',', $image)[1];
        $image = base64_decode($imageData);

        // Process image to extract QR code
        // For example, use a QR code decoding library

        $result = 'QR Code Data Here'; // Replace with actual QR Code data processing

        return response()->json(['result' => $result]);
    }

    public function store(Request $request){
        $cek = Spot::where([
            'id' => $request->id,
            'slug' => $request->slug,
            // 'name'=> $request->name
        ])->first();

        // return redirect()->route('detail-spot', ['slug' => $request->slug]);
        // $request->validate([
        //     'id' => 'required|integer',
        // ]);

        $spot = Spot::where('slug', $request->slug)->first();

        if ($spot) {
            return redirect()->route('detail-spot', ['slug' => $spot->slug]);
        } else {
            return redirect()->back()->with('error', 'Spot tidak ditemukan');
        }
    }

    public function image(Request $request)
    {
        if ($request->hasFile('qr_image')) {
            $request->validate([
                'qr_image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            ]);

            $image = $request->file('qr_image');
            $imagePath = $image->store('upload/qr_images');

            // Dekode QR Code untuk mendapatkan URL
            $decodedText = $this->decodeQRCode(Storage::path($imagePath));

            // Jika QR Code dapat dibaca dan berisi URL
            if ($decodedText) {
                return redirect()->to($decodedText);
            } else {
                return redirect()->back()->with('error', 'QR Code tidak dapat dibaca');
            }
        }

        return redirect()->back()->with('error', 'Tidak ada gambar yang diunggah');
    }

    private function decodeQRCode($imagePath)
    {
        // Memastikan bahwa path gambar adalah path yang valid dan dapat diakses
        if (file_exists($imagePath)) {
            $qrReader = new \Zxing\QrReader($imagePath); // Pastikan ZXing atau library yang sesuai terinstal
            $text = $qrReader->text(); // Mengambil teks dari QR Code
            return $text;
        }

        return null; // Mengembalikan null jika gambar tidak ada
    }

    public function search(Request $request)
    {
        $query = $request->input('query');

        // Cek apakah pencarian cocok dengan format yang diharapkan
        $spot = Spot::where('name', 'like', "%$query%")->first();
        $umkm = Umkm::where('name', 'like', "%$query%")->first();
        $therbal = Therbal::where('name', 'like', "%$query%")->first();
        $kolab = Kolab::where('name', 'like', "%$query%")->first();

        // Redirect ke halaman detail yang sesuai
        if ($spot) {
            return redirect()->route('detail-spot', $spot->slug);
        } elseif ($umkm) {
            return redirect()->route('detail-umkm', $umkm->slug);
        } elseif ($therbal) {
            return redirect()->route('detail-therbal', $therbal->slug);
        } elseif ($kolab) {
            return redirect()->route('detail-kolab', $kolab->slug);
        } else {
            // Jika tidak ditemukan, kembali ke halaman pencarian dengan pesan
            return redirect()->back()->with('error', 'Item tidak ditemukan');
        }
    }

}
