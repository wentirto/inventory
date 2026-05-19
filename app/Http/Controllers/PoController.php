<?php

namespace App\Http\Controllers;

use App\Models\PoCust;
use App\Models\PoDetail;
use App\Models\PoVendor;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class PoController extends Controller
{
    public function addpo()
    {
        $userId = Auth::user()->id;

        $data = User::find($userId);

        return view('po.addpo', compact('data'));
    }

    protected function calculateTotal($subtotal, $discount, $tax)
    {
        // Calculate the discount amount
        $discountAmount = ($subtotal * $discount) / 100;

        // Calculate the discounted subtotal
        $discountedSubtotal = $subtotal - $discountAmount;

        // Calculate the tax amount
        $taxAmount = ($discountedSubtotal * $tax) / 100;

        // Calculate the total
        $total = $discountedSubtotal + $taxAmount;

        return $total;
    }

    public function savepo(Request $request)
    {

        $validatedData = $request->validate([
            'subtotal' => 'required|numeric',
            'discount' => 'required|numeric',
            'tax' => 'required|numeric',
            'inputs.*.product_name' => 'required|string',
            'inputs.*.item_info' => 'required|string',
            'inputs.*.cost' => 'required|numeric',
            'inputs.*.qty' => 'required|integer',
            'inputs.*.price' => 'required|numeric',
        ]);

        $subtotal = intval(preg_replace('/[^0-9]/', '', $request->input('subtotal')));
        $total_price = $this->calculateTotal($validatedData['subtotal'], $validatedData['discount'], $validatedData['tax']);

        $poCust = PoCust::create([
            'id'                    => $request->id,
            'cpny_name'             => $request->cpny_name,
            'cpny_address'          => $request->cpny_address,
            'npwp'                  => $request->npwp,
            'date_po'               => $request->date_po,
            'po_number'             => $request->po_number,
            'term_of_payment'       => $request->term_of_payment,
            'cpny_name_customer'    => $request->cpny_name_customer,
            'cpny_address_customer' => $request->cpny_address_customer,
            'cpny_city_customer'    => $request->cpny_city_customer,
            'cpny_phone_customer'   => $request->cpny_phone_customer,
            'cpny_mobile_customer'  => $request->cpny_mobile_customer,
            'address_ship'          => $request->address_ship,
            'city_ship'             => $request->city_ship,
            'phone_ship'            => $request->phone_ship,
            'mobile_ship'           => $request->mobile_ship,
            'description'           => $request->description,
        ]);

        $poId = $poCust->id;

        foreach ($request->inputs as $value) {
            PoDetail::create([
                'po_id'                 => $poId,
                'product_name'          => $value['product_name'],
                'item_info'             => $value['item_info'],
                'cost'                  => $value['cost'],
                'qty'                   => $value['qty'],
                'price'                 => $value['price'],
                'subtotal'              => $subtotal,
                'discount'              => $request->discount,
                'tax'                   => $request->tax,
                'total_price'           => $total_price,
            ]);
        }
        // dd($request->all());
        return redirect()->route('addpo')->with('success', 'New PO Customer successfully Saved');
    }

    public function listpo()
    {
        $userId = Auth::user()->id;
        $data = User::find($userId);

        $datapocustomer = PoCust::select('po_custs.*')->get();

        return view('po.listpo', compact('data', 'datapocustomer'));
    }

    public function detailpo()
    {
        $userId = Auth::user()->id;
        $data = User::find($userId);

        $pocust = PoCust::select('po_custs.*')->get();
        $detailcust = PoDetail::join('po_custs', 'po_details.po_id', '=', 'po_custs.id')
            // ->select('po_details.*')
            ->get();

        return view('po.detailpo', compact('data', 'pocust', 'detailcust'));
    }

    public function editpo(Request $request, $id)
    {
        $userId = Auth::user()->id;
        $data = User::find($userId);

        $id = PoCust::with('details')->get();
        $editpo = PoCust::find($id);
        $editdetailpo = PoDetail::find($id);

        $editdetailpo2 = PoDetail::where('po_id', $id)->first();

        return view('po.editpo', compact('data', 'editpo', 'editdetailpo', 'editdetailpo2'));
    }

    public function updatepo(Request $request, $id)
    {
        $validatedData = $request->validate([
            'product_name' => 'required|array',
            'product_name.*' => 'required|string',
            'item_info' => 'required|array',
            'item_info.*' => 'required|string',
            'cost' => 'required|array',
            'cost.*' => 'required|numeric',
            'qty' => 'required|array',
            'qty.*' => 'required|integer',
            'price' => 'required|array',
            'price.*' => 'required|numeric',
            'subtotal' => 'required|numeric',
            'discount' => 'required|numeric',
            'tax' => 'required|numeric',
            'cpny_name' => 'required|string',
            'cpny_address' => 'required|string',
            'po_detail_id' => 'required|array',
            'po_detail_id.*' => 'required|integer',
        ]);

        $po = PoCust::findOrFail($id);
        $total_price = $this->calculateTotal($validatedData['subtotal'], $validatedData['discount'], $validatedData['tax']);
        $dataPoCust = [
            'cpny_name'             => $request->cpny_name,
            'cpny_address'          => $request->cpny_address,
            'npwp'                  => $request->npwp,
            'date_po'               => $request->date_po,
            'po_number'             => $request->po_number,
            'term_of_payment'       => $request->term_of_payment,
            'cpny_name_customer'    => $request->cpny_name_customer,
            'cpny_address_customer' => $request->cpny_address_customer,
            'cpny_city_customer'    => $request->cpny_city_customer,
            'cpny_phone_customer'   => $request->cpny_phone_customer,
            'cpny_mobile_customer'  => $request->cpny_mobile_customer,
            'address_ship'          => $request->address_ship,
            'city_ship'             => $request->city_ship,
            'phone_ship'            => $request->phone_ship,
            'mobile_ship'           => $request->mobile_ship,
            'description'           => $request->description,
        ];

        $po->update($dataPoCust);

        $product_names = $request->input('product_name');
        $item_infos = $request->input('item_info');
        $costs = $request->input('cost');
        $qtys = $request->input('qty');
        $prices = $request->input('price');
        $po_detail_ids = $request->input('po_detail_id');

        foreach ($po_detail_ids as $index => $po_detail_id) {
            $poDetail = PoDetail::find($po_detail_id);
            if ($poDetail) {
                $poDetail->product_name = $product_names[$index];
                $poDetail->item_info = $item_infos[$index];
                $poDetail->cost = $costs[$index];
                $poDetail->qty = $qtys[$index];
                $poDetail->price = $prices[$index];
                $poDetail->subtotal = $validatedData['subtotal']; // Assuming equal distribution
                $poDetail->discount = $validatedData['discount']; // Assuming equal distribution
                $poDetail->tax = $validatedData['tax'];
                $poDetail->save();
            }
        }
        // dd($index);
        return redirect()->route('editpo', ['id' => $po->id])->with('success', 'PO successfully updated');
    }

    public function deletepo($id): RedirectResponse
    {
        $dmgproduct = PoCust::findorFail($id);

        $user = $dmgproduct->user;
        if ($user) {
            $user->delete();
        }
        $dmgproduct->delete();

        return redirect()->route('editpo')->with(['success' => 'PO successfully delete']);
    }
}
