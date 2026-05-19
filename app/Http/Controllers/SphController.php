<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sph;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class SphController extends Controller
{
    public function addsph()
    {
        $userId = Auth::user()->id;

        $data = User::find($userId);

        return view('sph.addsph', compact('data'));
    }

    public function editsph(Request $request, $id)
    {
        $userId = Auth::user()->id;
        $data = User::find($userId);

        $editsph = Sph::find($id);

        return view('sph.editsph', compact('data', 'editsph'));
    }

    public function savesph(Request $request)
    {
        $data = Sph::create([
            'id'            => $request->id,
            'sales_name'    => $request->sales_name,
            'date_sph'      => $request->date_sph,
            'cpny_name'     => $request->cpny_name,
            'address_cpny'  => $request->address_cpny,
            'project_name'  => $request->project_name,
            'product'       => $request->product,
            'series'        => $request->series,
            'pixel'         => $request->pixel,
            'type'          => $request->type,
            'description'   => $request->description,
            'size'          => $request->size,
            'tkdn'          => $request->tkdn,
        ]);

        return redirect()->route('addsph')->with('success', 'New SPH successfully Saved');
    }

    public function updatesph(Request $request, $id)
    {
        $idsph = Sph::findorfail($id);
        $data = [
            'id'            => $request->id,
            'sales_name'    => $request->sales_name,
            'date_sph'      => $request->date_sph,
            'cpny_name'     => $request->cpny_name,
            'address_cpny'  => $request->address_cpny,
            'project_name'  => $request->project_name,
            'product'       => $request->product,
            'series'        => $request->series,
            'pixel'         => $request->pixel,
            'type'          => $request->type,
            'description'   => $request->description,
            'size'          => $request->size,
            'tkdn'          => $request->tkdn,
        ];

        Sph::updateOrInsert(
            ['id' => $id],
            $data
        );

        return redirect()->route('editsph', ['id' => $idsph->id])->with('success', 'SPH successfully updated');
    }

    public function listsph()
    {
        $userId = Auth::user()->id;
        $data = User::find($userId);

        $datasph = Sph::select('sphs.*')
            ->get();

        // dd($datasph);

        // $data1 = Sph::select('sphs.*')
        //     ->get();

        $dataIndoor = Product::where('type', 'indoor')
            ->get();

        $dataOutdoor = Product::where('type', 'outdoor')
            ->get();

        $totalIndoor1 = 0;
        $totalIndoor2 = 0;
        $totalIndoor3 = 0;
        $totalOutdoor1 = 0;
        $totalOutdoor2 = 0;
        $totalOutdoor3 = 0;

        foreach ($dataIndoor as $product) {
            if ($product->size == 'P 1.8') {
                if ($product->unit == 'Box') {
                    $quantity = $product->qty * 40;
                } else {
                    $quantity = $product->qty;
                }
                $totalIndoor1 += $quantity;
            } elseif ($product->size == 'P 2.5') {
                if ($product->unit == 'Box') {
                    $quantity = $product->qty * 40;
                } else {
                    $quantity = $product->qty;
                }
                $totalIndoor2 += $quantity;
            } elseif ($product->size == 'P 5.0') {
                if ($product->unit == 'Box') {
                    $quantity = $product->qty * 40;
                } else {
                    $quantity = $product->qty;
                }
                $totalIndoor3 += $quantity;
            }
        }

        foreach ($dataOutdoor as $product) {
            if ($product->size == 'P 1.8') {
                if ($product->unit == 'Box') {
                    $quantity = $product->qty * 40;
                } else {
                    $quantity = $product->qty;
                }
                $totalOutdoor1 += $quantity;
            } elseif ($product->size == 'P 2.5') {
                if ($product->unit == 'Box') {
                    $quantity = $product->qty * 40;
                } else {
                    $quantity = $product->qty;
                }
                $totalOutdoor2 += $quantity;
            } elseif ($product->size == 'P 5.0') {
                if ($product->unit == 'Box') {
                    $quantity = $product->qty * 40;
                } else {
                    $quantity = $product->qty;
                }
                $totalOutdoor3 += $quantity;
            }
        }

        return view('sph.listsph', compact('data', 'datasph', 'totalIndoor1', 'totalIndoor2', 'totalIndoor3', 'totalOutdoor1', 'totalOutdoor2', 'totalOutdoor3'));
    }

    public function deletesph($id): RedirectResponse
    {
        $dmgproduct = Sph::findorFail($id);

        $user = $dmgproduct->user;
        if ($user) {
            $user->delete();
        }
        $dmgproduct->delete();

        return redirect()->route('editsph')->with(['success' => 'Product successfully Delete']);
    }
    
}
