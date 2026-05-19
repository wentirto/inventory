<!DOCTYPE html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact" dir="ltr"
    data-theme="theme-default" data-assets-path="../../assets/" data-template="vertical-menu-template" data-style="light">

@include('po.layout.head')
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
                @include('po.layout.sidebar')
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div
                            class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-6 row-gap-4">
                            <div class="d-flex flex-column justify-content-center">
                                <h4 class="mb-1">&nbsp;Add a new PO</h4>
                            </div>
                        </div>
                        <div class="card mb-12">
                            <form class="card-body" action="{{ route('savepo') }}" method="POST" autocomplete="off"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="row invoice-add">
                                    <div class="row mx-0 px-3 row-gap-6">
                                        <div class="col-md-6 ps-0">
                                            <div class="d-flex svg-illustration align-items-center gap-2 mb-6">
                                                <span class="app-brand-logo demo"><img
                                                        src="{{ asset('assets/img/icon.png') }}" width="25"
                                                        height="30" viewBox="0 0 38 20" alt="Logo"></span>
                                                <span class="app-brand-text demo menu-text fw-semibold ms-2">GIK
                                                    VISION</span>
                                            </div>
                                            <dt
                                                class="col-sm-12 mb-2 d-md-flex align-items-center justify-content-start">
                                                <span class="fw-normal">Company Name :</span>
                                            </dt>
                                            <dd class="col-sm-12">
                                                <input type="text" class="form-control" placeholder="Company Address"
                                                    id="cpny_name" name="cpny_name" required />
                                            </dd>
                                            <dt
                                                class="col-sm-12 mb-2 d-md-flex align-items-center justify-content-start">
                                                <span class="fw-normal">Company Address :</span>
                                            </dt>
                                            <dd class="col-sm-12">
                                                <input type="text" class="form-control" placeholder="Company Address"
                                                    id="cpny_address" name="cpny_address" required />
                                            </dd>
                                            <dt
                                                class="col-sm-12 mb-2 d-md-flex align-items-center justify-content-start">
                                                <span class="fw-normal">Company NPWP :</span>
                                            </dt>
                                            <dd class="col-sm-12">
                                                <input type="text" class="form-control" placeholder="Company NPWP"
                                                    id="npwp" name="npwp" required />
                                            </dd>
                                        </div>
                                        <div class="col-md-6 col-8 pe-0 ps-0 ps-md-2">
                                            </br>
                                            </br>
                                            <dl class="row mb-0 gx-4">
                                                <dt
                                                    class="col-sm-5 mb-2 d-md-flex align-items-center justify-content-start">
                                                    <span class="fw-normal">PO Number</span>
                                                </dt>
                                                <dd class="col-sm-7">
                                                    <div class="input-group input-group-merge input-group-sm">
                                                        <span class="input-group-text">#</span>
                                                        <input type="text" class="form-control" placeholder="45678"
                                                            id="po_number" name="po_number" required />
                                                    </div>
                                                </dd>
                                                <dt
                                                    class="col-sm-5 mb-2 d-md-flex align-items-center justify-content-start">
                                                    <span class="fw-normal">Date PO:</span>
                                                </dt>
                                                <dd class="col-sm-7">
                                                    <input type="date"
                                                        class="form-control form-control-sm invoice-date"
                                                        placeholder="YYYY/MM/DD" name="date_po" required />
                                                </dd>
                                                <dt
                                                    class="col-sm-5 mb-2 d-md-flex align-items-center justify-content-start">
                                                    <span class="fw-normal">Term Of Payment (TOP) :</span>
                                                </dt>
                                                <dd class="col-sm-7">
                                                    <input type="text" class="form-control"
                                                        placeholder="Term Of Payment" id="term_of_payment"
                                                        name="term_of_payment" required />
                                                </dd>
                                            </dl>
                                        </div>
                                        <div class="col-md-6 ps-0">
                                            <div class="d-flex svg-illustration align-items-center gap-2 mb-6">
                                                <span class="app-brand-text demo menu-text fw-semibold ms-2">PURCHASE
                                                    ORDER FOR</span>
                                            </div>
                                            <dt
                                                class="col-sm-12 mb-2 d-md-flex align-items-center justify-content-start">
                                                <span class="fw-normal">Company Name :</span>
                                            </dt>
                                            <dd class="col-sm-12">
                                                <input type="text" class="form-control" placeholder="Company Name"
                                                    id="cpny_name_customer" name="cpny_name_customer" required />
                                            </dd>
                                            <dt
                                                class="col-sm-12 mb-2 d-md-flex align-items-center justify-content-start">
                                                <span class="fw-normal">Company Address :</span>
                                            </dt>
                                            <dd class="col-sm-12">
                                                <input type="text" class="form-control"
                                                    placeholder="Company Address" id="cpny_address_customer"
                                                    name="cpny_address_customer" required />
                                            </dd>
                                            <dt
                                                class="col-sm-12 mb-2 d-md-flex align-items-center justify-content-start">
                                                <span class="fw-normal">City :</span>
                                            </dt>
                                            <dd class="col-sm-12">
                                                <input type="text" class="form-control" placeholder="City"
                                                    id="cpny_city_customer" name="cpny_city_customer" required />
                                            </dd>
                                            <dt
                                                class="col-sm-12 mb-2 d-md-flex align-items-center justify-content-start">
                                                <span class="fw-normal">Phone :</span>
                                            </dt>
                                            <dd class="col-sm-12">
                                                <input type="text" class="form-control" placeholder="Phone"
                                                    id="cpny_phone_customer" name="cpny_phone_customer" required />
                                            </dd>
                                            <dt
                                                class="col-sm-12 mb-2 d-md-flex align-items-center justify-content-start">
                                                <span class="fw-normal">Mobile :</span>
                                            </dt>
                                            <dd class="col-sm-12">
                                                <input type="text" class="form-control" placeholder="Mobile Phone"
                                                    id="cpny_mobile_customer" name="cpny_mobile_customer" required />
                                            </dd>
                                        </div>
                                        <div class="col-md-6 col-8 pe-0 ps-0 ps-md-2">
                                            <div class="d-flex svg-illustration align-items-center gap-2 mb-6">
                                                <span class="app-brand-text demo menu-text fw-semibold ms-2">SHIP
                                                    TO</span>
                                            </div>
                                            <dt
                                                class="col-sm-12 mb-2 d-md-flex align-items-center justify-content-start">
                                                <span class="fw-normal">Company Address :</span>
                                            </dt>
                                            <dd class="col-sm-12">
                                                <input type="text" class="form-control"
                                                    placeholder="Company Address" id="address_ship"
                                                    name="address_ship" required />
                                            </dd>
                                            <dt
                                                class="col-sm-12 mb-2 d-md-flex align-items-center justify-content-start">
                                                <span class="fw-normal">City :</span>
                                            </dt>
                                            <dd class="col-sm-12">
                                                <input type="text" class="form-control" placeholder="City"
                                                    id="city_ship" name="city_ship" required />
                                            </dd>
                                            <dt
                                                class="col-sm-12 mb-2 d-md-flex align-items-center justify-content-start">
                                                <span class="fw-normal">Phone :</span>
                                            </dt>
                                            <dd class="col-sm-12">
                                                <input type="text" class="form-control" placeholder="Phone"
                                                    id="phone_ship" name="phone_ship" required />
                                            </dd>
                                            <dt
                                                class="col-sm-12 mb-2 d-md-flex align-items-center justify-content-start">
                                                <span class="fw-normal">Mobile :</span>
                                            </dt>
                                            <dd class="col-sm-12">
                                                <input type="text" class="form-control" placeholder="Mobile Phone"
                                                    id="mobile_ship" name="mobile_ship" required />
                                            </dd>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-12 mb-lg-0 mb-6">
                                        <hr class="mt-0 mb-6" />
                                        <div class="card-body p-0 pb-6" id="table">
                                            <div class="row">
                                                <div class="col-12">
                                                    <button type="button" class="btn btn-sm btn-primary"
                                                        id="add">
                                                        <i class="ri-add-line ri-14px me-1_5"></i>
                                                        Add Item
                                                    </button>
                                                </div>
                                            </div>
                                            </br>
                                            <div class="mb-4" data-repeater-list="group-a">
                                                <div class="repeater-wrapper pt-0 pt-md-9" data-repeater-item>
                                                    <div class="d-flex border rounded position-relative pe-0">
                                                        <div class="row w-100 p-5 gx-5">
                                                            <div class="col-md-4 col-12 mb-md-0 mb-4">
                                                                <p class="h6 repeater-title">Product Item / Name</p>
                                                                <input type="text" class="form-control"
                                                                    placeholder="Product Item / Name"
                                                                    name="inputs[0][product_name]" required />
                                                                </br>
                                                                <textarea class="form-control" rows="2" placeholder="Item Information" name="inputs[0][item_info]" required></textarea>
                                                            </div>
                                                            <div class="col-md-3 col-12 mb-md-0 mb-4">
                                                                <p class="h6 repeater-title">Cost</p>
                                                                <input type="text"
                                                                    class="form-control invoice-item-price mb-5"
                                                                    placeholder="Rp" name="inputs[0][cost]"
                                                                    required />
                                                            </div>
                                                            <div class="col-md-2 col-12 mb-md-0 mb-4">
                                                                <p class="h6 repeater-title">Qty</p>
                                                                <input type="text"
                                                                    class="form-control invoice-item-qty"
                                                                    placeholder="0" name="inputs[0][qty]" required />
                                                            </div>
                                                            <div class="col-md-3 col-12 mb-md-0 mb-4">
                                                                <p class="h6 repeater-title">Price</p>
                                                                <input type="text"
                                                                    class="form-control invoice-item-price mb-5"
                                                                    placeholder="Rp" name="inputs[0][price]"
                                                                    required />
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
                                                        <label for="salesperson" class="me-2 h6 mb-0">Description
                                                            :</label>
                                                    </div>
                                                    <textarea class="form-control" rows="2" id="description" placeholder="Description" name="description">Wrote Something</textarea>
                                                </div>
                                                <div class="col-md-6 d-flex justify-content-md-end mt-2">
                                                    <div class="invoice-calculations">
                                                        <div class="d-flex justify-content-between mb-1">
                                                            <span class="w-px-100">Subtotal :</span>
                                                            <input type="text"
                                                                class="form-control invoice-item-price mb-5"
                                                                placeholder="Rp" min="12" id="subtotal"
                                                                name="subtotal" required />
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-1">
                                                            <span class="w-px-100">Discount :</span>
                                                            <input type="text"
                                                                class="form-control invoice-item-price mb-5"
                                                                placeholder="%" min="12" id="discount"
                                                                name="discount" required />
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-1">
                                                            <span class="w-px-100">Tax :</span>
                                                            <input type="text"
                                                                class="form-control invoice-item-price mb-5"
                                                                placeholder="PPN/PPH" min="12" id="tax"
                                                                name="tax" required />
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
                                        <div class="d-flex align-content-center flex-wrap gap-4">
                                            <button type="submit" class="btn btn-primary">Update SPH</button>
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
