<!doctype html>

<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact" dir="ltr"
    data-theme="theme-default" data-assets-path="../../assets/" data-template="vertical-menu-template" data-style="light">

@include('product.layout.headeditdmg')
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
                @include('product.layout.sidebar3')
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <form action="{{ route('updatedmgproduct', ['id' => $data->id]) }}" method="POST" autocomplete="off" enctype="multipart/form-data">
                            @csrf
                            <div class="app-inventory">
                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-6 row-gap-4">
                                    <div class="d-flex flex-column justify-content-center">
                                        <h4 class="mb-1">Edit Product</h4>
                                        <p class="mb-0">Items to be stored in the warehouse</p>
                                    </div>
                                    <div class="d-flex align-content-center flex-wrap gap-4">
                                        <button type="submit" class="btn btn-primary">Publish product</button>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-lg-12">
                                        <div class="card mb-6">
                                            <div class="card-header">
                                                <h5 class="card-tile mb-0">Product information</h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="form-floating form-floating-outline mb-5">
                                                    <input type="text" class="form-control" id="p_name" placeholder="Product Name" name="p_name" aria-label="Product Name" value="{{ $editdmgproduct->p_name}}"/>
                                                    <label for="ecommerce-product-name">Product Name</label>
                                                </div>
                                                <div class="row mb-3 gx-3">
                                                    <div class="col">
                                                        <div class="form-floating form-floating-outline">
                                                            <select id="selectType" class="select2 form-select" data-placeholder="Option" data-allow-clear="true" name="type">
                                                                <option selected>{{ $editdmgproduct->type }} </option>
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
                                                            <select id="selectSize" class="select2 form-select" data-placeholder="Option" data-allow-clear="true" name="size" id="size">
                                                                <option selected>{{ $editdmgproduct->size }}</option>
                                                                <option data-type="indoor,flex_indoor,outdoor,flex_outdoor" value="P 1.8">P 1.8</option>
                                                                <option data-type="indoor,flex_indoor,outdoor,flex_outdoor" value="P 2.5">P 2.5</option>
                                                                <option data-type="indoor,flex_indoor,outdoor,flex_outdoor" value="P 5.5">P 5.0</option>
                                                                <option data-type="ifp" value="IFP 55 Inch">IFP 55' inch</option>
                                                                <option data-type="ifp" value="IFP 65 Inch">IFP 65' inch</option>
                                                                <option data-type="ifp" value="IFP 75 Inch">IFP 75' inch</option>
                                                                <option data-type="ifp" value="IFP 86 Inch">IFP 86' inch</option>
                                                                <option data-type="ifp" value="IFP 98 Inch">IFP 98' inch</option>
                                                                <option data-type="ifp" value="IFP 110 Inch">IFP 110' inch</option>
                                                                <option data-type="vw" value="VW 46 Inch">Video Wall 46' inch</option>
                                                                <option data-type="vw" value="VW 49 Inch">Video Wall 49' inch</option>
                                                                <option data-type="vw" value="VW 55 Inch">Video Wall 55' inch</option>
                                                            </select>
                                                            <label for="selectSize">Size</label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-floating form-floating-outline">
                                                            <input type="text" class="form-control" id="p_sn" placeholder="Serial No" name="p_sn" aria-label="SN Product" value="{{ $editdmgproduct->p_sn }}" />
                                                            <label for="serial_number">SN</label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-floating form-floating-outline">
                                                            <input type="text" class="form-control" id="p_pn" placeholder="Part Number" name="p_pn" aria-label="Part Number" value="{{ $editdmgproduct->p_pn }}"/>
                                                            <label for="part_number">Part Number</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row mb-3 gx-3">
                                                    <div class="col">
                                                        <div class="form-floating form-floating-outline">
                                                            <select id="selectUnit" class="select2 form-select" data-placeholder="Option" data-allow-clear="true" name="unit" id="unit">
                                                                <option selected>{{ $editdmgproduct->unit }}</option>
                                                                <option value="Box">Box</option>
                                                                <option value="Pcs">Pcs</option>
                                                                <option value="Unit">Unit</option>
                                                            </select>
                                                            <label for="selectUnit">Unit</label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-floating form-floating-outline">
                                                            <input type="text" class="form-control" id="qty" placeholder="Quantity" name="qty" aria-label="Quantity" value="{{ $editdmgproduct->qty }}"/>
                                                            <label for="quantity">wty</label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-floating form-floating-outline">
                                                            <input type="text" class="form-control" id="weight" placeholder="weight" name="weight" aria-label="Product Weight" value="{{ $editdmgproduct->weight }}"/>
                                                            <label for="weight">Weight</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <p class="mb-1" name="description"></p>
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
                                                        <div class="comment-editor border-0 pb-1" id="ecommerce-description">{!! htmlspecialchars_decode($editdmgproduct->description) !!}</div>
                                                    </div>
                                                    <input type="hidden" name="description" id="description-input" value="{{ $editdmgproduct->description }}">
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
