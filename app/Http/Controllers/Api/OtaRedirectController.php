<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\RedirectLog;

class OtaRedirectController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'id_akomodasi' => 'required|integer',
            'nama_ota'     => 'required|in:agoda,traveloka,trip,booking',
            'redirect_url' => 'required|url',
        ]);

        RedirectLog::create([
            'id_user'      => Auth::id(),
            'tracking_id'  => $request->cookie('tracking_id'),
            'id_akomodasi' => $request->id_akomodasi,
            'nama_ota'     => $request->nama_ota,
            'created_at'   => now(),
            'ip_address'   => $request->ip(),
            'user_agent'   => $request->userAgent(),
        ]);

        // Return URL ke Flutter, biar Flutter yang handle redirect/open browser
        return response()->json([
            'success'      => true,
            'redirect_url' => $request->redirect_url
        ]);
    }
}
