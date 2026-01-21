<?php

namespace App\Http\Controllers;

use App\Models\Spot;
use App\Models\Umkm;
use App\Models\Kolab;
use App\Models\Therbal;
use App\Models\Testimonial;
use App\Models\Centre_Point;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    public function index()
    {
        $spot = Spot::take(3)->get();
        $testimonials = Testimonial::where('is_active', true)->get();
        return view('index', compact('spot','testimonials'));
    }

    public function homes(){
        // return view('admin.dashboard');

        $centrePoint = Centre_Point::get()->first();
        $spot = Spot::paginate(9);

        return view('homestay',[
            'centrePoint' => $centrePoint,
            'spot' => $spot
        ]);
    }

    public function therbal(){
        $therbal = Therbal::paginate(9);
        $kolab = Kolab::get();

        return view('therbal',[
            'therbal' => $therbal,
            'kolab' => $kolab
        ]);
    }

    public function umkm(){
        $umkm = Umkm::paginate(9);
        $kolab = Kolab::get();

        return view('package',[
            'umkm' => $umkm,
            'kolab' => $kolab
        ]);
    }

    public function detailSpot($slug)
    {
        $spot = Spot::where('slug',$slug)->first();
        return view('detailSpot',['spot' => $spot]);
    }

    public function detailUmkm($slug)
    {
        $umkm = Umkm::where('slug',$slug)->first();
        return view('detailUmkm',['umkm' => $umkm]);
    }

    public function detailKolab($slug)
    {
        $kolab = Kolab::where('slug',$slug)->first();
        return view('detailKolab',['kolab' => $kolab]);
    }

    public function detailTherbal($slug)
    {
        $therbal = Therbal::where('slug',$slug)->first();
        return view('detailTherbal',['therbal' => $therbal]);
    }
}
