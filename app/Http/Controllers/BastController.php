<?php

namespace App\Http\Controllers;

use App\Models\Bast;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BastController extends Controller
{
    public function listbast(Request $request)
    {
        $userId = Auth::user()->id;
        $data = User::find($userId);

        $databast = Bast::select('basts.*')
            ->whereNotNull('date')
            ->get();

        return view('bast.listbast', compact('data', 'databast'));
    }

    public function addbast()
    {
        $userId = Auth::user()->id;

        $data = User::find($userId);

        return view('bast.addbast', compact('data'));
    }

    public function savebast(Request $request)
    {
        $data = Bast::create([
            'id'                   => $request->id,
            'date'                 => $request->date,
            'address'              => $request->address,
            'first_party'          => $request->first_party,
            'first_position'       => $request->first_position,
            'second_party'         => $request->second_party,
            'address_sparty'       => $request->address_sparty,
            'second_position'      => $request->second_position,
            'no_po'                => $request->no_po,
            'fiscal_year'          => $request->fiscal_year,
            'detail_product'       => $request->detail_product,
        ]);

        foreach ($request->inputs as $value) {
            Bast::create([
                'item'                  => $value['item'],
                'qty'                   => $value['qty'],
                'no_po'                 => $request->no_po,
            ]);
        }

        return redirect()->route('addbast')->with('success', 'New Latter Of Support successfully Saved');
    }
}
