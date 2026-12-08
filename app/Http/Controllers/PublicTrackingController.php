<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;

class PublicTrackingController extends Controller
{
    /**
     * Halaman cek resi untuk umum (penerima paket), tanpa login.
     * Data pribadi pelanggan disamarkan dan data kurir tidak ditampilkan.
     */
    public function index(Request $request)
    {
        $number = strtoupper(trim(mb_substr((string) $request->query('resi', ''), 0, 40)));
        $searched = $number !== '';
        $shipment = null;
        $maskedCustomer = null;

        if ($searched) {
            $shipment = Shipment::with(['carrier', 'trackingEvents'])
                ->where('shipment_no', $number)
                ->first();

            if ($shipment) {
                $maskedCustomer = collect(explode(' ', $shipment->customer))
                    ->map(fn ($word) => mb_substr($word, 0, 1).str_repeat('•', max(mb_strlen($word) - 1, 0)))
                    ->implode(' ');
            }
        }

        return view('public.track', compact('number', 'searched', 'shipment', 'maskedCustomer'));
    }
}
