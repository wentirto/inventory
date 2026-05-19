<?php

namespace App\Http\Controllers;

use App\Models\Surduk;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LatterSupportController extends Controller
{
    public function addlattersupport()
    {
        $userId = Auth::user()->id;

        $data = User::find($userId);

        return view('surduk.tambahsurduk', compact('userId', 'data'));
    }

    public function listlattersupport()
    {
        $userId = Auth::user()->id;
        $data = User::find($userId);

        $datasurduk = Surduk::select('surduks.*')
            ->get();

        return view('surduk.listsurduk', compact('data', 'datasurduk'));
    }

    public function savelattersupport(Request $request)
    {
        $data = Surduk::create([
            'id'                   => $request->id,
            'no_los'               => $request->no_los,
            'agency_name'          => $request->agency_name,
            'sales_name'           => $request->sales_name,
            'sales_address'        => $request->sales_address,
            'position'             => $request->position,
            'sales_company'        => $request->sales_company,
            'sales_address'        => $request->sales_address,
            'product_name'         => $request->product_name,
            'partner_name'         => $request->partner_name,
            'partner_address'      => $request->partner_address,
            'procurement_name'     => $request->procurement_name,
            'detail_procurement'   => $request->detail_procurement,
        ]);

        return redirect()->route('addlattersupport')->with('success', 'New Latter Of Support successfully Saved');
    }
}
