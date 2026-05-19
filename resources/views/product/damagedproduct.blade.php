<!doctype html>

<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact" dir="ltr"
    data-theme="theme-default" data-assets-path="../../assets/" data-template="vertical-menu-template" data-style="light">

@include('product.layout.headdmgproduct')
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
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->
            @include('layout.navbar')
            <!-- / Menu -->
            <!-- Layout container -->
            <div class="layout-page">
                <!-- Navbar -->
                @include('product.layout.sidebar2')
                <!-- / Navbar -->
                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Content -->

                    <div class="container-xxl flex-grow-1 container-p-y">
                        <form action="{{ route('savedemagedproduct') }}" method="POST" autocomplete="off"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="app=inventory">
                                <!-- Add Product -->
                                <div
                                    class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-6 row-gap-4">
                                    <div class="d-flex flex-column justify-content-center">
                                        <h4 class="mb-1">Add a Damaged Product</h4>
                                        <p class="mb-0">Damaged Item Data</p>
                                    </div>
                                    <div class="d-flex align-content-center flex-wrap gap-4">
                                        {{-- <button class="btn btn-outline-secondary">Discard</button>
                                        <button class="btn btn-outline-primary">Save draft</button> --}}
                                        <button type="submit" class="btn btn-primary">Publish product</button>
                                    </div>
                                </div>
                                <div class="row">
                                    <!-- First column-->
                                    <div class="col-12 col-lg-12">
                                        <!-- Product Information -->
                                        <div class="card mb-6">
                                            <div class="card-header">
                                                <h5 class="card-tile mb-0">Product information</h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="form-floating form-floating-outline mb-5">
                                                    <input type="text" class="form-control" id="p_name"
                                                        placeholder="Product Name" name="p_name"
                                                        aria-label="Product Name" />
                                                    <label for="product_name">Product Name</label>
                                                </div>
                                                <div class="row mb-3 gx-3">
                                                    <div class="col">
                                                        <div class="form-floating form-floating-outline">
                                                            <select id="selectType" class="select2 form-select"
                                                                data-placeholder="Option" data-allow-clear="true" name="type">
                                                                <option selected> -- Type -- </option>
                                                                <option value="indoor">Indoor</option>
                                                                <option value="outdoor">Outdoor</option>
                                                                <option value="flex_indoor">Flexible Indoor</option>
                                                                <option value="flex_outdoor">Flexible Outdoor</option>
                                                                <option value="ifp">IFP</option>
                                                                <option value="kiosk">KIOSK</option>
                                                                <option value="ds_touch">Digital Signage Touch</option>
                                                                <option value="ds_nontouch">Digital Signage Non Touch
                                                                </option>
                                                                <option value="vw">Video Wall</option>
                                                            </select>
                                                            <label for="selectType">Type</label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-floating form-floating-outline">
                                                            <select id="selectSize" class="select2 form-select"
                                                                data-placeholder="Option" data-allow-clear="true" name="size">
                                                                <option selected> -- Size -- </option>
                                                                <option
                                                                    data-type="indoor,flex_indoor,outdoor,flex_outdoor"
                                                                    value="p18">P 1.8</option>
                                                                <option
                                                                    data-type="indoor,flex_indoor,outdoor,flex_outdoor"
                                                                    value="p25">P 2.5</option>
                                                                <option
                                                                    data-type="indoor,flex_indoor,outdoor,flex_outdoor"
                                                                    value="p55">P 5.0</option>
                                                                <option data-type="ifp" value="ifp55">IFP 55' inch
                                                                </option>
                                                                <option data-type="ifp" value="ifp65">IFP 65' inch
                                                                </option>
                                                                <option data-type="ifp" value="ifp75">IFP 75' inch
                                                                </option>
                                                                <option data-type="ifp" value="ifp86">IFP 86' inch
                                                                </option>
                                                                <option data-type="ifp" value="ifp98">IFP 98' inch
                                                                </option>
                                                                <option data-type="ifp" value="ifp110">IFP 110' inch
                                                                </option>
                                                                <option data-type="vw" value="vw46">Video Wall 46'
                                                                    inch</option>
                                                                <option data-type="vw" value="vw49">Video Wall 49'
                                                                    inch</option>
                                                                <option data-type="vw" value="vw55">Video Wall 55'
                                                                    inch</option>
                                                            </select>
                                                            <label for="selectSize">Size</label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-floating form-floating-outline">
                                                            <input type="text" class="form-control" id="p_sn"
                                                                placeholder="Serial No" name="p_sn"
                                                                aria-label="SN Product" />
                                                            <label for="serial_number">Serial Number</label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-floating form-floating-outline">
                                                            <input type="text" class="form-control" id="p_pn"
                                                                placeholder="Part Number" name="p_pn"
                                                                aria-label="Part Number" />
                                                            <label for="part_number">Part Number</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row mb-3 gx-3">
                                                    <div class="col">
                                                        <div class="form-floating form-floating-outline">
                                                            <select id="select2Basic" class="select2 form-select"
                                                                data-placeholder="Option" data-allow-clear="true">
                                                                <option selected> -- Unit -- </option>
                                                                <option value="box">Box</option>
                                                                <option value="pcs">Pcs</option>
                                                                <option value="unit">Unit</option>
                                                            </select>
                                                            <label for="selectUnit">Unit</label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-floating form-floating-outline">
                                                            <input type="text" class="form-control" id="qty"
                                                                placeholder="Quantity" name="qty"
                                                                aria-label="Quantity" />
                                                            <label for="quantity">Quantity</label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-floating form-floating-outline">
                                                            <input type="text" class="form-control" id="weight"
                                                                placeholder="weight" name="weight"
                                                                aria-label="Product Weight" />
                                                            <label for="weight">Weight</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- Comment -->
                                                <div>
                                                    <p class="mb-1">Description (Optional)</p>
                                                    <div class="form-control p-0 pt-1">
                                                        <div class="comment-toolbar border-0 border-bottom"
                                                            id="description">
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
                                                            id="ecommerce-category-description"></div>
                                                    </div>
                                                    <input type="hidden" name="description" id="description-input">
                                                </div>
                                            </div>
                                        </div>
                                        <!-- /Product Information -->
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <!-- / Content -->

                    <!-- Footer -->
                    @include('layout.footer')
                    <!-- / Footer -->

                    <div class="content-backdrop fade"></div>
                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>

        <!-- Drag Target Area To SlideIn Menu On Small Screens -->
        <div class="drag-target"></div>
    </div>
    <!-- / Layout wrapper -->
    @include('product.layout.script')
</body>
