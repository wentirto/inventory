<?php

namespace App\Http\Controllers;

use App\Models\DemagedProduct;
use App\Models\DmgProduct;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class HomeController extends Controller
{
    public function index()
    {
        $userId = Auth::user()->id;

        $data = User::find($userId);

        return view('dashboard.index', compact('data'));
    }

    public function addproduct()
    {
        $userId = Auth::user()->id;

        $data = User::find($userId);

        return view('product.addproduct', compact('data'));
    }

    public function editproduct(Request $request, $id)
    {
        $userId = Auth::user()->id;
        $data = User::find($userId);

        $editproduct = Product::find($id);

        return view('product.editproduct', compact('data', 'editproduct'));
    }

    public function saveproduct(Request $request)
    {
        Product::create([
            'id'            => $request->id,
            'p_name'        => $request->p_name,
            'type'          => $request->type,
            'size'          => $request->size,
            'p_sn'          => $request->p_sn,
            'p_pn'          => $request->p_pn,
            'unit'          => $request->unit,
            'qty'           => $request->qty,
            'weight'        => $request->weight,
            'description'   => $request->description,
        ]);

        return redirect()->route('addproduct')->with('success', 'New Product successfully Saved');
    }

    public function updateproduct(Request $request, $id)
    {
        $idproduct = Product::findOrFail($id);
        $data = [
            'id'            => $request->id,
            'p_name'        => $request->p_name,
            'type'          => $request->type,
            'size'          => $request->size,
            'p_sn'          => $request->p_sn,
            'p_pn'          => $request->p_pn,
            'unit'          => $request->unit,
            'qty'           => $request->qty,
            'weight'        => $request->weight,
            'description'   => $request->description,
        ];

        Product::updateOrInsert(
            ['id' => $id],
            $data
        );

        return redirect()->route('editproduct', ['id' => $idproduct->id])->with('success', 'Product successfully updated');
    }

    public function deleteproduct($id): RedirectResponse
    {
        $product = Product::findorFail($id);

        $user = $product->user;
        if ($user) {
            $user->delete();
        }
        $product->delete();

        return redirect()->route('editproduct')->with(['success' => 'Product successfully delete']);
    }

    public function damagedproduct()
    {
        $userId = Auth::user()->id;

        $data = User::find($userId);

        return view('product.damagedproduct', compact('data'));
    }

    public function editdamageproduct(Request $request, $id)
    {
        $userId = Auth::user()->id;
        $data = User::find($userId);

        $editdmgproduct = DmgProduct::find($id);

        return view('product.editdmgproduct', compact('data', 'editdmgproduct'));
    }

    public function savedemagedproduct(Request $request)
    {
        $data = DmgProduct::create([
            'id'            => $request->id,
            'p_name'        => $request->p_name,
            'type'          => $request->type,
            'size'          => $request->size,
            'p_sn'          => $request->p_sn,
            'p_pn'          => $request->p_pn,
            'unit'          => $request->unit,
            'qty'           => $request->qty,
            'weight'        => $request->weight,
            'description'   => $request->description,
        ]);
        // dd($data)->exit();
        $data->save();

        return redirect()->route('damagedproduct')->with('success', 'Demaged product successfully saved');
    }

    public function updatedmgproduct(Request $request, $id)
    {
        $idproduct = Product::findorfail($id);
        $data = [
            'id'            => $request->id,
            'p_name'        => $request->p_name,
            'type'          => $request->type,
            'size'          => $request->size,
            'p_sn'          => $request->p_sn,
            'p_pn'          => $request->p_pn,
            'unit'          => $request->unit,
            'qty'           => $request->qty,
            'weight'        => $request->weight,
            'description'   => $request->description,
        ];

        DmgProduct::updateOrInsert(
            ['id' => $id],
            $data
        );

        return redirect()->route('editdamageproduct', ['id' => $idproduct->id])->with('success', 'Product successfully updated');
    }

    public function deletedmgproduct($id): RedirectResponse
    {
        $dmgproduct = DmgProduct::findorFail($id);

        $user = $dmgproduct->user;
        if ($user) {
            $user->delete();
        }
        $dmgproduct->delete();

        return redirect()->route('editdamageproduct')->with(['success' => 'Product successfully delete']);
    }

    public function listproduct()
    {
        $userId = Auth::user()->id;
        $data = User::find($userId);

        $data1 = Product::select('products.*')
            ->get();

        $data2 = DmgProduct::select('dmg_products.*')
            ->get();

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

        return view('product.listproducts', compact('data', 'data1', 'data2', 'totalIndoor1', 'totalIndoor2', 'totalIndoor3', 'totalOutdoor1', 'totalOutdoor2', 'totalOutdoor3'));
    }
}
