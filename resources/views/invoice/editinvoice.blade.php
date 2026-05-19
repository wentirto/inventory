<!DOCTYPE html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact" dir="ltr"
    data-theme="theme-default" data-assets-path="../../assets/" data-template="vertical-menu-template" data-style="light">

@include('invoice.layout.head2')
@if (session('success'))
    <div class="bs-toast toast toast-ex animate__animated my-2" role="alert" aria-live="assertive" aria-atomic="true"
        data-bs-delay="2000" id="successToast">
        <div class="toast-header">
            <i class="ri-checkbox-circle-fill text-success me-2"></i>
            <div class="me-auto fw-medium">Notification</div>
            <small class="text-muted">Just now</small>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body">{{ session('success') }}</div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var successToast = new bootstrap.Toast(document.getElementById('successToast'));
            successToast.show();
        });
    </script>
@endif

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            @include('layout.navbar')
            <div class="layout-page">
                @include('invoice.layout.sidebar')
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <form class="card-body" action="{{ route('updateinvoice', ['id' => Auth::id()]) }}" method="POST" autocomplete="off" enctype="multipart/form-data">
                            @csrf
                            <div class="row invoice-add">
                                <!-- Invoice Add-->
                                <div class="col-lg-9 col-12 mb-lg-0 mb-6">
                                    <div class="card invoice-preview-card p-sm-12 p-6">
                                        <div class="card-body invoice-preview-header rounded-4 text-heading p-6 px-3">
                                            <div class="row mx-0 px-3 row-gap-6">
                                                <div class="col-md-8 ps-0">
                                                    <div class="d-flex svg-illustration align-items-center gap-2 mb-6">
                                                        <span class="app-brand-logo demo"><img
                                                                src="{{ asset('assets/img/icon.png') }}" width="25"
                                                                height="30" viewBox="0 0 38 20"
                                                                alt="Logo"></span>
                                                        <span class="app-brand-text demo menu-text fw-semibold ms-2">GIK VISION</span>
                                                    </div>
                                                    <p class="mb-1">RSK GALAXY</p>
                                                    <p class="mb-1">RSK GALAXY</p>
                                                    <p class="mb-0">021-</p>
                                                </div>
                                                <div class="col-md-4 col-8 pe-0 ps-0 ps-md-2">
                                                    <dl class="row mb-0 gx-4">
                                                        <dt
                                                            class="col-sm-5 mb-2 d-md-flex align-items-center justify-content-start">
                                                            <span
                                                                class="h5 text-capitalize mb-0 text-nowrap">Invoice</span>
                                                        </dt>
                                                        <dd class="col-sm-7">
                                                            <div class="input-group input-group-merge input-group-sm">
                                                                <span class="input-group-text">#</span>
                                                                <input type="text" class="form-control" placeholder="45678" id="invoice_id" name="invoice_id" required/>
                                                            </div>
                                                        </dd>
                                                        <dt
                                                            class="col-sm-5 mb-2 d-md-flex align-items-center justify-content-start">
                                                            <span class="fw-normal">Date Issued:</span>
                                                        </dt>
                                                        <dd class="col-sm-7">
                                                            <input type="date" class="form-control form-control-sm invoice-date" placeholder="YYYY/MM/DD" name="date_issue" required/>
                                                        </dd>
                                                        <dt
                                                            class="col-sm-5 d-md-flex align-items-center justify-content-start">
                                                            <span class="fw-normal text-nowrap">Due Date:</span>
                                                        </dt>
                                                        <dd class="col-sm-7 mb-0">
                                                            <input type="date" class="form-control form-control-sm due-date" placeholder="YYYY/MM/DD" name="due_date" required/>
                                                        </dd>
                                                    </dl>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body py-6 px-0">
                                            <div class="row">
                                                <div class="col-md-8 col-sm-5 col-12 mb-sm-0 mb-6">
                                                    <h6>Invoice To:</h6>
                                                    <select class="form-select mb-4 w-50" id="customer-select" required>
                                                        <option selected>--SELECT NAME--</option>
                                                        @foreach ($invoiceCust as $customer)
                                                            <option value="{{ $customer->cpny_name_customer }}"
                                                                data-address="{{ $customer->cpny_address_customer }}"
                                                                data-city="{{ $customer->cpny_city_customer }}"
                                                                data-phone="{{ $customer->cpny_phone_customer }}"
                                                                data-address2="{{ $customer->cpny_address_customer }}"
                                                                data-city2="{{ $customer->cpny_city_customer }}"
                                                                data-phone2="{{ $customer->cpny_phone_customer }}"
                                                                data-price="{{ $customer->total_price  }}">
                                                                {{ $customer->cpny_name_customer }} - PO No. {{ $customer->po_number }}
                                                            </option>
                                                        @endforeach
                                                        <input type="hidden" name="cust_name" value="{{ $customer->cpny_name_customer ?? 'Default Value' }} - PO No {{ $customer->po_number }}" id="description-input">
                                                    </select>
                                                    <p class="mb-1" id="customer-address" name="cust_address"></p>
                                                    <input type="hidden" name="cust_address" value="{{ $customer->cpny_address_customer ?? 'Default Value' }}" id="cust_address">
                                                    <p class="mb-1" id="customer-city" name="cust_city"></p>
                                                    <input type="hidden" name="cust_city" value="{{ $customer->cpny_city_customer ?? 'Default Value' }}" id="cust_city">
                                                    <p class="mb-1" id="customer-phone" name="cust_phone"></p>
                                                        <input type="hidden" name="cust_phone" value="{{ $customer->cpny_phone_customer ?? 'Default Value' }}" id="cust_phone">
                                                    <p class="mb-0"></p>
                                                </div>
                                                <div class="col-md-4 col-sm-7">
                                                    <h6>Bill To:</h6>
                                                    <table>
                                                        <tbody>
                                                            <tr>
                                                                <td class="pe-4">Total Due:</td>
                                                                <td id="price" name="price" value="{{ $invoiceCust->first()->total_price ?? 'Default Value' }}"></td>
                                                                <input type="hidden" name="gross_amount" value="{{ $invoiceCust->first()->total_price ?? 'Default Value' }}" id="gross_amount">
                                                            </tr>
                                                            <p>
                                                                <tr>
                                                                    <td class="pe-4">
                                                                        <p class="mb-1" id="customer-address2"></p>
                                                                        <p class="mb-1" id="customer-city2"></p>
                                                                        <p class="mb-1" id="customer-phone2"></p>
                                                                    </td>
                                                                </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <hr class="mt-0 mb-6" />
                                        <div class="card-body p-0 pb-6" id="table">
                                            {{-- <form class="source-item"> --}}
                                            <div class="row">
                                                <div class="col-12">
                                                    <button type="button" class="btn btn-sm btn-primary"
                                                        id="add">
                                                        <i class="ri-add-line ri-14px me-1_5"></i> Add Item
                                                    </button>
                                                </div>
                                            </div>
                                            </br>
                                            <div class="mb-4" data-repeater-list="group-a">
                                                <div class="repeater-wrapper pt-0 pt-md-9" data-repeater-item>
                                                    <div class="d-flex border rounded position-relative pe-0">
                                                        <div class="row w-100 p-5 gx-5">
                                                            <div class="col-md-4 col-12 mb-md-0 mb-4">
                                                                <p class="h6 repeater-title">Item</p>
                                                                <select class="form-select item-details mb-5">
                                                                    @foreach ($product as $pr)
                                                                        <option selected disabled>Select Item</option>
                                                                        <option value="{{ $pr->p_name }}"name="product_name">{{ $pr->p_name }}</option>
                                                                    @endforeach
                                                                </select>
                                                                <textarea class="form-control" rows="2" placeholder="Item Information" name="inputs[0][item_info]"></textarea>
                                                                <input type="hidden" name="inputs[0][product_name]" value="{{ $pr->p_name }}" id="product_name">
                                                            </div>
                                                            <div class="col-md-3 col-12 mb-md-0 mb-4">
                                                                <p class="h6 repeater-title">Cost</p>
                                                                <input type="text" class="form-control invoice-item-price mb-5" placeholder="Rp" name="inputs[0][cost]" required/>
                                                            </div>
                                                            <div class="col-md-2 col-12 mb-md-0 mb-4">
                                                                <p class="h6 repeater-title">Qty</p>
                                                                <input type="text" class="form-control invoice-item-qty" placeholder="0" min="1" name="inputs[0][qty]" required/>
                                                            </div>
                                                            <div class="col-md-3 col-12 mb-md-0 mb-4">
                                                                <p class="h6 repeater-title">Price</p>
                                                                <input type="text" class="form-control invoice-item-price mb-5" placeholder="Rp" name="inputs[0][price]" required/>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <hr class="my-1" />
                                        <div class="card-body px-0 pb-6">
                                            <div class="row row-gap-4">
                                                <div class="col-md-6 mb-md-0 mb-3">
                                                    <div class="d-flex align-items-center mb-4">
                                                        <label for="salesperson"
                                                            class="me-2 h6 mb-0">Salesperson:</label>
                                                        <input type="text" class="form-control"
                                                            placeholder="Sales Name" name="sales_name" required/>
                                                    </div>
                                                    <input type="text" class="form-control" id="invoiceMsg"
                                                        placeholder="Thanks for your business" name="invoice_msg" required/>
                                                </div>
                                                <div class="col-md-6 d-flex justify-content-md-end mt-2">
                                                    <div class="invoice-calculations">
                                                        <div class="d-flex justify-content-between mb-1">
                                                            <span class="w-px-100">Subtotal :</span>
                                                            <input type="text" class="form-control invoice-item-price mb-5" placeholder="Rp" min="12" id="subtotal" name="subtotal" required/>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-1">
                                                            <span class="w-px-100">Discount :</span>
                                                            <input type="text" class="form-control invoice-item-price mb-5" placeholder="%" min="12" id="discount" name="discount" required/>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-1">
                                                            <span class="w-px-100">Tax :</span>
                                                            <input type="text" class="form-control invoice-item-price mb-5" placeholder="PPN/PPH" min="12" id="tax" name="tax" required/>
                                                        </div>
                                                        <hr class="my-2" />
                                                        <div class="d-flex justify-content-between">
                                                            <span class="w-px-100">Total :</span>
                                                            <h6 class="mb-0" id="total" name="total"></h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <hr class="my-0" />
                                        <div class="card-body py-6 px-0">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div>
                                                        <label for="note"
                                                            class="fw-medium text-heading mb-1">Note:</label>
                                                        <textarea class="form-control" rows="2" id="note" placeholder="Invoice note" name="note">Wrote Something</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-12 invoice-actions">
                                    <div class="card mb-6">
                                        <div class="card-body">
                                            <button type="submit"
                                                class="btn btn-outline-secondary d-grid w-100">Save</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    @include('layout.footer')
                    <div class="content-backdrop fade"></div>
                </div>
            </div>
        </div>
        <div class="layout-overlay layout-menu-toggle"></div>
        <div class="drag-target"></div>
    </div>
    @include('invoice.layout.script2')
</body>

</html>
