<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\PoCust;
use App\Models\PoDetail;
use App\Models\PoVendor;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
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

    public function addinvoice()
    {
        $userId = Auth::user()->id;

        $data = User::find($userId);

        $invoice = PoCust::select('po_custs.*')
            ->get();

        $listInvoice = Invoice::select('invoices.*')
            ->get();

        $price = PoDetail::sum('price');
        $discount = DB::table('po_details')
            ->value('discount');
        $tax = DB::table('po_details')
            ->value('tax');

        $discountAmount = ($price * $discount) / 100;
        $discountedSubtotal = $price - $discountAmount;
        $taxAmount = ($discountedSubtotal * $tax) / 100;
        $sumInvoice = $discountedSubtotal + $taxAmount;

        $dueclient = Invoice::select('cust_name', DB::raw('MIN(total) as price')) // Mengambil 1 nilai price untuk tiap nama unik
            ->groupBy('cust_name') // Mengelompokkan berdasarkan nama customer
            ->get() // Ambil hasilnya
            ->sum('price');

        $sumclient = Invoice::select('cust_name', DB::raw('MIN(id) as id')) // Mengambil 1 nilai price untuk tiap nama unik
            ->groupBy('cust_name') // Mengelompokkan berdasarkan nama customer
            ->get() // Ambil hasilnya
            ->sum('id');

        return view('invoice.addinvoice', compact('data', 'invoice', 'sumclient', 'sumInvoice', 'listInvoice', 'dueclient'));
    }

    public function createinvoice()
    {
        $userId = Auth::user()->id;

        $data = User::find($userId);

        // Perhitungan berdasarkan no_invoice yang sama
        $invoiceCust = PoCust::join('po_details', 'po_custs.id', 'po_details.po_id')
            ->select('cpny_name_customer', 'cpny_address_customer', 'cpny_city_customer', 'cpny_phone_customer', 'po_number', 'total_price')
            ->groupBy('cpny_name_customer', 'po_number', 'cpny_address_customer', 'cpny_city_customer', 'cpny_phone_customer', 'total_price')
            ->get();

        $product = Product::select('products.*')
            ->get();

        return view('invoice.forminvoice', compact('data', 'invoiceCust', 'product'));
    }

    public function viewinvoice(Request $request, $id)
    {
        $userId = Auth::user()->id;

        $data = User::find($userId);

        $invoice = Invoice::select('invoice_id', 'date_issue', 'due_date', 'cust_name', 'cust_address', 'cust_city', 'cust_phone', 'gross_amount', 'sales_name', 'invoice_msg', 'subtotal', 'discount', 'tax', 'total', 'note')
            ->groupBy('invoice_id', 'date_issue', 'due_date', 'cust_name', 'cust_address', 'cust_city', 'cust_phone', 'gross_amount', 'sales_name', 'invoice_msg', 'subtotal', 'discount', 'tax', 'total', 'note')
            ->get();

        $invoice2 = Invoice::select('invoices.product_name', 'invoices.item_info', 'invoices.cost', 'invoices.qty', 'invoices.price')
            ->groupBy('invoices.product_name', 'invoices.cost', 'invoices.item_info', 'invoices.qty', 'invoices.price')
            ->get();

        return view('invoice.detail', compact('data', 'invoice', 'invoice2'));
    }

    public function saveinvoice(Request $request)
    {
        $validatedData = $request->validate([
            'subtotal' => 'required|numeric',
            'discount' => 'required|numeric',
            'tax' => 'required|numeric',
            'inputs.*.product_name' => 'required|string',
            'inputs.*.cost' => 'required|numeric',
            'inputs.*.qty' => 'required|integer',
            'inputs.*.price' => 'required|numeric',
        ]);

        $gross_amount = intval(preg_replace('/[^0-9]/', '', $request->input('gross_amount')));
        $total = $this->calculateTotal($validatedData['subtotal'], $validatedData['discount'], $validatedData['tax']);

        foreach ($request->inputs as $key => $input) {
            Invoice::create([
                'id'            => $request->id,
                'invoice_id'    => $request->invoice_id,
                'date_issue'    => $request->date_issue,
                'due_date'      => $request->due_date,
                'cust_name'     => $request->cust_name,
                'cust_address'  => $request->cust_address,
                'cust_city'     => $request->cust_city,
                'cust_phone'    => $request->cust_phone,
                'gross_amount'  => $gross_amount,
                'product_name'  => $input['product_name'],
                'item_info'     => $input['item_info'] ?? null,
                'cost'          => $input['cost'],
                'qty'           => $input['qty'],
                'price'         => $input['price'],
                'sales_name'    => $request->sales_name,
                'invoice_msg'   => $request->invoice_msg,
                'subtotal'      => $validatedData['subtotal'],
                'discount'      => $validatedData['discount'],
                'tax'           => $validatedData['tax'],
                'total'         => $total,
                'note'          => $request->note,
            ]);
        }
        // dd($request->all());

        return redirect()->route('createinvoice')->with('success', 'New Invoice Customer Successful Saved');
    }

    public function editinvoice(Request $request, $id)
    {
        $userId = Auth::user()->id;

        $data = User::find($userId);

        $id = Invoice::find($id);
        $editinvoice = Invoice::find($id);

        $invoiceCust = PoCust::join('po_details', 'po_custs.id', 'po_details.po_id')
            ->select('cpny_name_customer', 'cpny_address_customer', 'cpny_city_customer', 'cpny_phone_customer', 'po_number', 'total_price')
            ->groupBy('cpny_name_customer', 'po_number', 'cpny_address_customer', 'cpny_city_customer', 'cpny_phone_customer', 'total_price')
            ->get();

        $product = Product::select('products.*')
            ->get();

        return view('invoice.editinvoice', compact('data', 'editinvoice', 'invoiceCust', 'product'));
    }
}
