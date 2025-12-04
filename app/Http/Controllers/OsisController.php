<?php

namespace App\Http\Controllers;

use App\Models\OsisActivity;

class OsisController extends Controller
{
    public function index()
    {
        $osisActivities = OsisActivity::latest()->paginate(9);

        // view kamu: resources/views/osis/osis.blade.php
        return view('osis.osis', compact('osisActivities'));
    }

    public function show($slug)
{
    $osis = OsisActivity::where('slug', $slug)->firstOrFail();

    // optional: ambil kegiatan lain (exclude current)
    $relatedActivities = OsisActivity::where('id', '!=', $osis->id)
        ->latest('activity_date')
        ->take(3)
        ->get();

    return view('osis.detailosis', compact('osis', 'relatedActivities'));
}
}
