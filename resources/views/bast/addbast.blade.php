<!DOCTYPE html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact" dir="ltr"
    data-theme="theme-default" data-assets-path="../../assets/" data-template="vertical-menu-template" data-style="light">

@include('bast.layout.headadd')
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
                @include('bast.layout.sidebar')
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-6 row-gap-4">
                            <div class="d-flex flex-column justify-content-center">
                                <h4 class="mb-1">&nbsp;Add a new BAST</h4>
                            </div>
                        </div>
                        <div class="card mb-12">
                            <form class="card-body" action="{{ route('savebast') }}" method="POST" autocomplete="off" enctype="multipart/form-data">
                                @csrf
                                <div class="row invoice-add">
                                    <div class="row mx-0 px-3 row-gap-6">
                                        <div class="col-md-6 col-8 pe-0 ps-0 ps-md-2">
                                            <div class="d-flex svg-illustration align-items-center gap-2 mb-6">
                                                <span class="app-brand-text demo menu-text fw-semibold ms-2">FIRST PARTY</span>
                                            </div>
                                            <dl class="row mb-0 gx-4">
                                                <dt class="col-sm-5 mb-2 d-md-flex align-items-center justify-content-start">
                                                    <span class="fw-normal">Name : </span>
                                                </dt>
                                                <dd class="col-sm-7">
                                                    <input type="text" class="form-control" placeholder="First Party Name" id="first_party" name="first_party" required />
                                                </dd>
                                                <dt class="col-sm-5 mb-2 d-md-flex align-items-center justify-content-start">
                                                    <span class="fw-normal">Address :</span>
                                                </dt>
                                                <dd class="col-sm-7">
                                                    <input type="text" class="form-control" placeholder="Company Address" id="address" name="address" required />
                                                </dd>
                                                <dt class="col-sm-5 mb-2 d-md-flex align-items-center justify-content-start">
                                                    <span class="fw-normal">Position :</span>
                                                </dt>
                                                <dd class="col-sm-7">
                                                    <input type="text" class="form-control" placeholder="Position" id="first_position" name="first_position" required />
                                                </dd>
                                            </dl>
                                        </div>
                                        <div class="col-md-6 col-8 pe-0 ps-0 ps-md-2">
                                            </br>
                                            </br>
                                            <dl class="row mb-0 gx-4">
                                                <dt class="col-sm-5 mb-2 d-md-flex align-items-center justify-content-start">
                                                    <span class="fw-normal">PO Number</span>
                                                </dt>
                                                <dd class="col-sm-7">
                                                    <div class="input-group input-group-merge input-group-sm">
                                                        {{-- <span class="input-group-text">#</span> --}}
                                                        <input type="text" class="form-control" placeholder="45678"
                                                            id="no_po" name="no_po" required />
                                                    </div>
                                                </dd>
                                                <dt class="col-sm-5 mb-2 d-md-flex align-items-center justify-content-start">
                                                    <span class="fw-normal">Date PO:</span>
                                                </dt>
                                                <dd class="col-sm-7">
                                                    <input type="date"
                                                        class="form-control form-control-sm invoice-date"
                                                        placeholder="YYYY/MM/DD" name="date" required />
                                                </dd>
                                            </dl>
                                        </div>
                                        <div class="col-md-6 col-8 pe-0 ps-0 ps-md-2">
                                            <div class="d-flex svg-illustration align-items-center gap-2 mb-6">
                                                <span class="app-brand-text demo menu-text fw-semibold ms-2">SECOND PARTY</span>
                                            </div>
                                            <dl class="row mb-0 gx-4">
                                                <dt class="col-sm-5 mb-2 d-md-flex align-items-center justify-content-start">
                                                    <span class="fw-normal">Name : </span>
                                                </dt>
                                                <dd class="col-sm-7">
                                                    <input type="text" class="form-control" placeholder="Second Party Name" id="seconf_party" name="second_party" required />
                                                </dd>
                                                <dt class="col-sm-5 mb-2 d-md-flex align-items-center justify-content-start">
                                                    <span class="fw-normal">Address :</span>
                                                </dt>
                                                <dd class="col-sm-7">
                                                    <input type="text" class="form-control" placeholder="Company Address" id="address_sparty" name="address_sparty" required />
                                                </dd>
                                                <dt class="col-sm-5 mb-2 d-md-flex align-items-center justify-content-start">
                                                    <span class="fw-normal">Position :</span>
                                                </dt>
                                                <dd class="col-sm-7">
                                                    <input type="text" class="form-control" placeholder="Position" id="second_position" name="second_position" required />
                                                </dd>
                                            </dl>
                                        </div>
                                        <div class="col-md-6 col-8 pe-0 ps-0 ps-md-2">
                                            </br>
                                            </br>
                                            <dl class="row mb-0 gx-4">
                                                <dt
                                                    class="col-sm-5 mb-2 d-md-flex align-items-center justify-content-start">
                                                    <span class="fw-normal">Fiscal Yaer :</span>
                                                </dt>
                                                <dd class="col-sm-7">
                                                    <input type="text" class="form-control" placeholder="ex.2024" id="fiscal_year" name="fiscal_year" required />
                                                </dd>
                                            </dl>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-12 mb-lg-0 mb-6">
                                        <hr class="mt-0 mb-6" />
                                        <div class="card-body p-0 pb-6" id="table">
                                            <div class="row">
                                                <div class="col-12">
                                                    <button type="button" class="btn btn-sm btn-primary" id="add">
                                                        <i class="ri-add-line ri-14px me-1_5"></i> Add Item
                                                    </button>
                                                </div>
                                            </div>
                                            </br>
                                            <div class="mb-4" data-repeater-list="group-a">
                                                <div class="repeater-wrapper pt-0 pt-md-9" data-repeater-item>
                                                    <div class="d-flex border rounded position-relative pe-0">
                                                        <div class="row w-100 p-5 gx-5">
                                                            <div class="col-md-10 col-12 mb-md-0 mb-4">
                                                                <p class="h6 repeater-title">Product Item / Name</p>
                                                                <input type="text" class="form-control" placeholder="Product Item / Name" name="inputs[0][item]" required />
                                                                </br>
                                                            </div>
                                                            <div class="col-md-2 col-12 mb-md-0 mb-4">
                                                                <p class="h6 repeater-title">Qty</p>
                                                                <input type="text" class="form-control invoice-item-qty" placeholder="0" name="inputs[0][qty]" required />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <hr class="my-1" />
                                        <div class="card-body px-0 pb-6">
                                            <div class="row row-gap-4">
                                                <div class="col-md-12 mb-md-0 mb-3">
                                                    <div class="d-flex align-items-center mb-4">
                                                        <label for="note" class="me-2 h6 mb-0">Note :</label>
                                                    </div>
                                                    <textarea class="form-control" rows="2" id="detail_product" placeholder="Note" name="detail_product">Wrote Something</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-content-center flex-wrap gap-4">
                                            <button type="submit" class="btn btn-primary">Save BAST</button>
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
    @include('bast.layout.scriptadd')
</body>

</html>
