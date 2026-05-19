<!DOCTYPE html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact" dir="ltr"
    data-theme="theme-default" data-assets-path="../../assets/" data-template="vertical-menu-template" data-style="light">

@include('po.layout.headedit')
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
                @include('po.layout.sidebar3')
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-6 row-gap-4">
                            <div class="d-flex flex-column justify-content-center">
                                <h4 class="mb-1">&nbsp;Edit PO</h4>
                            </div>
                        </div>
                        <div class="card mb-12">
                            <form class="card-body" action="{{ route('updatepo', ['id' => $data->id]) }}" method="POST"
                                autocomplete="off" enctype="multipart/form-data">
                                @csrf
                                <div class="row invoice-add">
                                    <!-- Invoice Add-->
                                    <div class="row mx-0 px-6 row-gap-6">
                                        <div class="col-md-6 ps-0">
                                            @foreach ($editpo as $item)
                                                <dt
                                                    class="col-sm-12 mb-2 d-md-flex align-items-center justify-content-start">
                                                    <span class="fw-normal">Company Name :</span>
                                                </dt>
                                                <dd class="col-sm-12">
                                                    <input type="text" class="form-control"
                                                        placeholder="{{ $item->cpny_name }}"
                                                        value="{{ $item->cpny_name }}" id="cpny_name" name="cpny_name"
                                                        required />
                                                </dd>
                                                <dt
                                                    class="col-sm-12 mb-2 d-md-flex align-items-center justify-content-start">
                                                    <span class="fw-normal">Company Address :</span>
                                                </dt>
                                                <dd class="col-sm-12">
                                                    <input type="text" class="form-control"
                                                        placeholder="{{ $item->cpny_address }}"
                                                        value="{{ $item->cpny_address }}" id="cpny_address"
                                                        name="cpny_address" required />
                                                </dd>
                                                <dt
                                                    class="col-sm-12 mb-2 d-md-flex align-items-center justify-content-start">
                                                    <span class="fw-normal">Company NPWP :</span>
                                                </dt>
                                                <dd class="col-sm-12">
                                                    <input type="text" class="form-control"
                                                        placeholder="{{ $item->npwp }}" value="{{ $item->npwp }}"
                                                        id="npwp" name="npwp" required />
                                                </dd>
                                            @endforeach
                                        </div>
                                        <div class="col-md-6 col-8 pe-0 ps-0 ps-md-2">
                                            </br>
                                            </br>
                                            <dl class="row mb-0 gx-4">
                                                <dt
                                                    class="col-sm-5 mb-2 d-md-flex align-items-center justify-content-start">
                                                    <span class="fw-normal">PO Number</span>
                                                </dt>
                                                @foreach ($editpo as $item2)
                                                    <dd class="col-sm-7">
                                                        <div class="input-group input-group-merge input-group-sm">
                                                            <span class="input-group-text">#</span>
                                                            <input type="text" class="form-control"
                                                                placeholder="{{ $item2->po_number }}"
                                                                value="{{ $item2->po_number }}" id="po_number"
                                                                name="po_number" required />
                                                        </div>
                                                    </dd>
                                                    <dt
                                                        class="col-sm-5 mb-2 d-md-flex align-items-center justify-content-start">
                                                        <span class="fw-normal">Date PO:</span>
                                                    </dt>
                                                    <dd class="col-sm-7">
                                                        <input type="date"
                                                            class="form-control form-control-sm invoice-date"
                                                            placeholder="{{ $item2->date_po }}"
                                                            value="{{ $item2->date_po }}" name="date_po" required />
                                                    </dd>
                                                    <dt
                                                        class="col-sm-5 mb-2 d-md-flex align-items-center justify-content-start">
                                                        <span class="fw-normal">Term Of Payment (TOP) :</span>
                                                    </dt>
                                                    <dd class="col-sm-7">
                                                        <input type="text" class="form-control"
                                                            placeholder="{{ $item2->term_of_payment }}"
                                                            value="{{ $item2->term_of_payment }}" id="term_of_payment"
                                                            name="term_of_payment" required />
                                                    </dd>
                                                @endforeach
                                            </dl>
                                        </div>
                                        <div class="col-md-6 ps-0">
                                            <div class="d-flex svg-illustration align-items-center gap-2 mb-6">
                                                <span class="app-brand-text demo menu-text fw-semibold ms-2">PURCHASE
                                                    ORDER FOR</span>
                                            </div>
                                            @foreach ($editpo as $item3)
                                                <dt
                                                    class="col-sm-12 mb-2 d-md-flex align-items-center justify-content-start">
                                                    <span class="fw-normal">Company Name :</span>
                                                </dt>
                                                <dd class="col-sm-12">
                                                    <input type="text" class="form-control"
                                                        placeholder="{{ $item3->cpny_name_customer }}"
                                                        value="{{ $item3->cpny_name_customer }}"
                                                        id="cpny_name_customer" name="cpny_name_customer" required />
                                                </dd>
                                                <dt
                                                    class="col-sm-12 mb-2 d-md-flex align-items-center justify-content-start">
                                                    <span class="fw-normal">Company Address :</span>
                                                </dt>
                                                <dd class="col-sm-12">
                                                    <input type="text" class="form-control"
                                                        placeholder="{{ $item3->cpny_address_customer }}"
                                                        value="{{ $item3->cpny_address_customer }}"
                                                        id="cpny_address_customer" name="cpny_address_customer"
                                                        required />
                                                </dd>
                                                <dt
                                                    class="col-sm-12 mb-2 d-md-flex align-items-center justify-content-start">
                                                    <span class="fw-normal">City :</span>
                                                </dt>
                                                <dd class="col-sm-12">
                                                    <input type="text" class="form-control"
                                                        placeholder="{{ $item3->cpny_city_customer }}"
                                                        value="{{ $item3->cpny_city_customer }}"
                                                        id="cpny_city_customer" name="cpny_city_customer" required />
                                                </dd>
                                                <dt
                                                    class="col-sm-12 mb-2 d-md-flex align-items-center justify-content-start">
                                                    <span class="fw-normal">Phone :</span>
                                                </dt>
                                                <dd class="col-sm-12">
                                                    <input type="text" class="form-control"
                                                        placeholder="{{ $item3->cpny_phone_customer }}"
                                                        value="{{ $item3->cpny_phone_customer }}"
                                                        id="cpny_phone_customer" name="cpny_phone_customer"
                                                        required />
                                                </dd>
                                                <dt
                                                    class="col-sm-12 mb-2 d-md-flex align-items-center justify-content-start">
                                                    <span class="fw-normal">Mobile :</span>
                                                </dt>
                                                <dd class="col-sm-12">
                                                    <input type="text" class="form-control"
                                                        placeholder="{{ $item3->cpny_mobile_customer }}"
                                                        value="{{ $item3->cpny_mobile_customer }}"
                                                        id="cpny_mobile_customer" name="cpny_mobile_customer"
                                                        required />
                                                </dd>
                                            @endforeach
                                        </div>
                                        <div class="col-md-6 col-8 pe-0 ps-0 ps-md-2">
                                            <div class="d-flex svg-illustration align-items-center gap-2 mb-6">
                                                <span class="app-brand-text demo menu-text fw-semibold ms-2">SHIP
                                                    TO</span>
                                            </div>
                                            @foreach ($editpo as $item4)
                                                <dt
                                                    class="col-sm-12 mb-2 d-md-flex align-items-center justify-content-start">
                                                    <span class="fw-normal">Company Address :</span>
                                                </dt>
                                                <dd class="col-sm-12">
                                                    <input type="text" class="form-control"
                                                        placeholder="{{ $item4->address_ship }}"
                                                        value="{{ $item4->address_ship }}" id="address_ship"
                                                        name="address_ship" required />
                                                </dd>
                                                <dt
                                                    class="col-sm-12 mb-2 d-md-flex align-items-center justify-content-start">
                                                    <span class="fw-normal">City :</span>
                                                </dt>
                                                <dd class="col-sm-12">
                                                    <input type="text" class="form-control"
                                                        placeholder="{{ $item4->city_ship }}"
                                                        value="{{ $item4->city_ship }}" id="city_ship"
                                                        name="city_ship" required />
                                                </dd>
                                                <dt
                                                    class="col-sm-12 mb-2 d-md-flex align-items-center justify-content-start">
                                                    <span class="fw-normal">Phone :</span>
                                                </dt>
                                                <dd class="col-sm-12">
                                                    <input type="text" class="form-control"
                                                        placeholder="{{ $item4->phone_ship }}"
                                                        value="{{ $item4->phone_ship }}" id="phone_ship"
                                                        name="phone_ship" required />
                                                </dd>
                                                <dt
                                                    class="col-sm-12 mb-2 d-md-flex align-items-center justify-content-start">
                                                    <span class="fw-normal">Mobile :</span>
                                                </dt>
                                                <dd class="col-sm-12">
                                                    <input type="text" class="form-control"
                                                        placeholder="{{ $item4->mobile_ship }}"
                                                        value="{{ $item4->mobile_ship }}" id="mobile_ship"
                                                        name="mobile_ship" required />
                                                </dd>
                                            @endforeach
                                        </div>
                                        <div class="card-body p-0 pb-6" id="table">
                                            </br>
                                            @foreach ($editdetailpo as $item5)
                                                <div class="mb-4" data-repeater-list="group-a">
                                                    <div class="repeater-wrapper pt-0 pt-md-9" data-repeater-item>
                                                        <div class="d-flex border rounded position-relative pe-0">
                                                            <div class="row w-100 p-5 gx-5">
                                                                <input type="hidden" name="po_detail_id[]"
                                                                    value="{{ $item5->id }}">
                                                                <div class="col-md-4 col-12 mb-md-0 mb-4">
                                                                    <p class="h6 repeater-title">Product Item / Name
                                                                    </p>
                                                                    <input type="text" class="form-control"
                                                                        placeholder="{{ $item5->product_name }}"
                                                                        value="{{ $item5->product_name }}"
                                                                        name="product_name[]" required />
                                                                    </br>
                                                                    <textarea class="form-control" rows="2" placeholder="{{ $item5->item_info }}" name="item_info[]" required>{{ $item5->item_info }}</textarea>
                                                                </div>
                                                                <div class="col-md-3 col-12 mb-md-0 mb-4">
                                                                    <p class="h6 repeater-title">Cost</p>
                                                                    <input type="text"
                                                                        class="form-control invoice-item-price mb-5"
                                                                        placeholder="Rp. {{ number_format($item5->cost, 0, '.', '.') }}"
                                                                        name="cost[]" required />
                                                                    <input type="hidden" name="po_detail_id[]"
                                                                        value="{{ $item5->cost }}">
                                                                </div>
                                                                <div class="col-md-2 col-12 mb-md-0 mb-4">
                                                                    <p class="h6 repeater-title">Qty</p>
                                                                    <input type="text"
                                                                        class="form-control invoice-item-qty"
                                                                        placeholder="{{ $item5->qty }}"
                                                                        name="qty[]" required />
                                                                    <input type="hidden" name="po_detail_id[]"
                                                                        value="{{ $item5->qty }}">
                                                                </div>
                                                                <div class="col-md-3 col-12 mb-md-0 mb-4">
                                                                    <p class="h6 repeater-title">Price</p>
                                                                    <input type="text"
                                                                        class="form-control invoice-item-price mb-5"
                                                                        placeholder="Rp. {{ number_format($item5->price, 0, '.', '.') }}"
                                                                        name="price[]" required />
                                                                    <input type="hidden" name="po_detail_id[]"
                                                                        value="{{ $item5->price }}">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="row row-gap-4">
                                            @foreach ($editpo as $item6)
                                                <div class="col-md-6 mb-md-0 mb-3">
                                                    <div class="d-flex align-items-center mb-4">
                                                        <label for="salesperson" class="me-2 h6 mb-0">Description
                                                            :</label>
                                                    </div>
                                                    <textarea class="form-control" rows="2" id="description" placeholder="{{ $item6->description }}"
                                                        name="description">{!! htmlspecialchars_decode($item6->description) !!}</textarea>
                                                    <input type="hidden" name="subtotal"
                                                        value="{{ $item6->description }}">
                                                </div>
                                            @endforeach
                                            <div class="col-md-6 d-flex justify-content-md-end mt-2">
                                                <div class="invoice-calculations">
                                                    <div class="d-flex justify-content-between mb-1">
                                                        <span class="w-px-100">Subtotal :</span>
                                                        <input type="text"
                                                            class="form-control invoice-item-price mb-5"
                                                            placeholder="Rp. {{ number_format($editdetailpo->first()->subtotal, 0, '.', '.') }}"
                                                            id="subtotal" name="subtotal" required />
                                                        <input type="hidden" name="subtotal"
                                                            value="{{ $editdetailpo->first()->subtotal }}">
                                                    </div>
                                                    <div class="d-flex justify-content-between mb-1">
                                                        <span class="w-px-100">Discount :</span>
                                                        <input type="text"
                                                            class="form-control invoice-item-price mb-5"
                                                            placeholder="{{ $editdetailpo->first()->discount }} %"
                                                            id="discount" name="discount" required />
                                                        <input type="hidden" name="subtotal"
                                                            value="{{ $editdetailpo->first()->discount }}">
                                                    </div>
                                                    <div class="d-flex justify-content-between mb-1">
                                                        <span class="w-px-100">Tax :</span>
                                                        <input type="text"
                                                            class="form-control invoice-item-price mb-5"
                                                            placeholder="{{ $editdetailpo->first()->tax }} %"
                                                            id="tax" name="tax" required />
                                                        <input type="hidden" name="subtotal"
                                                            value="{{ $editdetailpo->first()->tax }}">
                                                    </div>
                                                    <hr class="my-2" />
                                                    <div class="d-flex justify-content-between mb-1">
                                                        <span class="w-px-100">Total : </span>
                                                        <h6 class="mb-0" id="total" name="total">Rp.
                                                            {{ number_format($editdetailpo->first()->total_price, 0, '.', '.') }}
                                                        </h6>
                                                        <input type="hidden" name="total"
                                                            value="{{ $editdetailpo->first()->total_price }}">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <button type="submit" class="btn btn-primary">Update PO</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    @include('layout.footer')
                    <div class="content-backdrop fade"></div>
                </div>
            </div>
        </div>
        <div class="layout-overlay layout-menu-toggle"></div>
        <div class="drag-target"></div>
    </div>
    @include('po.layout.script')
</body>

</html>
