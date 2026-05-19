<!doctype html>

<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact" dir="ltr"
    data-theme="theme-default" data-assets-path="../../assets/" data-template="vertical-menu-template" data-style="light">

@include('surduk.layout.head')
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
                @include('surduk.layout.sidebar')
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <form action="{{ route('savelattersupport') }}" method="POST" autocomplete="off"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="app-inventory">
                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-6 row-gap-4">
                                    <div class="d-flex flex-column justify-content-center">
                                        <h4 class="mb-1">Create a new latter of support</h4>
                                        {{-- <p class="mb-0">Items to be stored in the warehouse</p> --}}
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-lg-12">
                                        <div class="card mb-6">
                                            <div class="card-header">
                                                <h5 class="card-tile mb-0">Latter of support information</h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="row mb-3 gx-3">
                                                    <div class="col">
                                                        <div class="form-floating form-floating-outline">
                                                            <input type="text" class="form-control" id="no_los"
                                                                placeholder="Number Latter Of Support" name="no_los"
                                                                aria-label="Number Latter Of Support" />
                                                            <label for="no_los">Number Latter Of Support</label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-floating form-floating-outline">
                                                            <input type="text" class="form-control" id="sales_name"
                                                                placeholder="Name Of Sign" name="sales_name"
                                                                aria-label="Name Of Sign" />
                                                            <label for="sales_name">Name Of Sign</label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-floating form-floating-outline">
                                                            <input type="text" class="form-control" id="position"
                                                                placeholder="Position" name="position"
                                                                aria-label="Position" />
                                                            <label for="position">Position</label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-floating form-floating-outline">
                                                            <input type="text" class="form-control"
                                                                id="sales_company" placeholder="Company"
                                                                name="sales_company" aria-label="Company" />
                                                            <label for="sales_company">Company</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row mb-3 gx-3"></div>
                                                <div class="col">
                                                    <div class="form-floating form-floating-outline">
                                                        <input type="text" class="form-control" id="sales_address" placeholder="Address" name="sales_address" aria-label="Address" />
                                                        <label for="sales_address">Address</label>
                                                    </div>
                                                </div>
                                                <div class="row mb-3 gx-3"></div>
                                                <div class="row mb-3 gx-3"></div>
                                                <div class="col">
                                                    <div class="form-floating form-floating-outline">
                                                        <textarea class="form-control" name="agency_name" id="agency_name" placeholder="Address" style="height: 60px" aria-label="To"></textarea>
                                                        <label for="to">To</label>
                                                    </div>
                                                </div>
                                                </br>
                                                <div class="row mb-3 gx-3">
                                                    <div class="col">
                                                        <div class="form-floating form-floating-outline">
                                                            <input type="text" class="form-control"
                                                                id="product_name" placeholder="Product Name"
                                                                name="product_name" aria-label="Product Name" />
                                                            <label for="product_name">Product Name</label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-floating form-floating-outline">
                                                            <input type="text" class="form-control"
                                                                id="partner_name" placeholder="To Company"
                                                                name="partner_name" aria-label="To Company" />
                                                            <label for="partner_name">To Company</label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-floating form-floating-outline">
                                                            <input type="text" class="form-control"
                                                                id="partner_address" placeholder="Part Number"
                                                                name="partner_address" aria-label="Address To" />
                                                            <label for="partner_address">Address To</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row mb-3 gx-3"></div>
                                                <div class="row mb-3 gx-3">
                                                    <div class="form-floating form-floating-outline mb-5">
                                                        <input type="text" class="form-control"
                                                            id="procurement_name" placeholder="Procurement Name"
                                                            name="procurement_name" aria-label="Procurement Name" />
                                                        <label for="procurement_name">Procurement Name</label>
                                                    </div>
                                                </div>
                                                <div>
                                                    <p class="mb-1" name="detail_procurement">The support we provide
                                                        includes :</p>
                                                    <div class="form-control p-0 pt-1">
                                                        <div class="comment-toolbar border-0 border-bottom">
                                                            <div class="d-flex justify-content-start">
                                                                <span class="ql-formats me-0">
                                                                    <button class="ql-bold"></button>
                                                                    <button class="ql-italic"></button>
                                                                    <button class="ql-underline"></button>
                                                                    <button class="ql-list" value="ordered"></button>
                                                                    <button class="ql-list" value="bullet"></button>
                                                                    <button class="ql-link"></button>
                                                                    <button class="ql-image"></button>
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="comment-editor border-0 pb-1"
                                                            id="ecommerce-description"></div>
                                                    </div>
                                                    <input type="hidden" name="detail_procurement"
                                                        id="description-input">
                                                </div>
                                                </br></br>
                                                <div class="d-flex align-content-center flex-wrap gap-4">
                                                    <button type="submit" class="btn btn-secondary">Save</button>
                                                </div>
                                            </div>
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
    @include('product.layout.script')
</body>
