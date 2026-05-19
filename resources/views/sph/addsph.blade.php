<!DOCTYPE html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact" dir="ltr"
    data-theme="theme-default" data-assets-path="../../assets/" data-template="vertical-menu-template" data-style="light">

@include('sph.layout.head')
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
                @include('sph.layout.sidebar')
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <form action="{{ route('savesph') }}" method="POST" autocomplete="off" enctype="multipart/form-data">
                            @csrf
                            <div class="app-inventory">
                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-6 row-gap-4">
                                    <div class="d-flex flex-column justify-content-center">
                                        <h4 class="mb-1">Add a new SPH</h4>
                                    </div>
                                    <div class="d-flex align-content-center flex-wrap gap-4">
                                        <button type="submit" class="btn btn-primary">Publish product</button>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-lg-12">
                                        <div class="card mb-6">
                                            <div class="card-header">
                                                <h5 class="card-tile mb-0">SPH information</h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="row mb-3 gx-3">
                                                    <div class="col">
                                                        <div class="col">
                                                            <div class="form-floating form-floating-outline">
                                                                <select id="selectSales" class="select2 form-select"
                                                                    data-placeholder="Sales Name" data-allow-clear="true"
                                                                    name="sales_name">
                                                                    <option selected>--SELECT NAME--</option>
                                                                    <option value="Agus L">Agus L</option>
                                                                    <option value="Agus M">Agus M</option>
                                                                    <option value="Danang">Danang</option>
                                                                    <option value="Ridwan">Ridwan</option>
                                                                    <option value="Sasa">Sasa</option>
                                                                    <option value="Rizaldy">Rizaldy</option>
                                                                    <option value="Suryo">Suryo</option>
                                                                    <option value="Decky">Decky</option>
                                                                </select>
                                                                <label for="sales_name">Sales Name</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-floating form-floating-outline">
                                                            <input type="date" id="multicol-birthdate" class="form-control dob-picker" name="date_sph" placeholder="YYYY-MM-DD" />
                                                            <label for="cpny_name">Date SPH</label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-floating form-floating-outline">
                                                            <input type="text" class="form-control" id="cpny_name"
                                                                placeholder="Comapny Name" name="cpny_name"
                                                                aria-label="Comapny Name" />
                                                            <label for="cpny_name">Company Name</label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-floating form-floating-outline">
                                                            <input type="text" class="form-control" id="address_cpny"
                                                                placeholder="Comapny Address" name="address_cpny"
                                                                aria-label="Comapny Address" />
                                                            <label for="address_cpny">Address Company</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row mb-3 gx-3">
                                                    <div class="col">
                                                        <div class="form-floating form-floating-outline">
                                                            <input type="text" class="form-control" id="project_name"
                                                                placeholder="Project Name" name="project_name"
                                                                aria-label="Project Name" />
                                                            <label for="project_name">Project Name</label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-floating form-floating-outline">
                                                            <input type="text" class="form-control" id="product"
                                                                placeholder="Product Name" name="product"
                                                                aria-label="Product Name" />
                                                            <label for="product">Product</label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-floating form-floating-outline">
                                                            <input type="text" class="form-control" id="series"
                                                                placeholder="Series Name" name="series"
                                                                aria-label="Series Name" />
                                                            <label for="series">Series</label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-floating form-floating-outline">
                                                            <input type="text" class="form-control" id="pixel"
                                                                placeholder="Pixel Pitch" name="pixel"
                                                                aria-label="Pixel Pitch" />
                                                            <label for="pixel">Pixel Pitch</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row mb-3 gx-3">
                                                    <div class="col">
                                                        <div class="form-floating form-floating-outline">
                                                            <select id="selectType" class="select2 form-select"
                                                                data-placeholder="Option" data-allow-clear="true"
                                                                name="type">
                                                                <option value="Indoor">Indoor</option>
                                                                <option value="Outdoor">Outdoor</option>
                                                                <option value="Flexible Indoor">Flexible Indoor</option>
                                                                <option value="Flexible Outdoor">Flexible Outdoor</option>
                                                                <option value="IFP">IFP</option>
                                                                <option value="KIOSK">KIOSK</option>
                                                                <option value="Digital Signage Touch">Digital Signage Touch</option>
                                                                <option value="Digital Signage Non Touch">Digital Signage Non Touch</option>
                                                                <option value="Video Wall">Video Wall</option>
                                                            </select>
                                                            <label for="type">Type</label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-floating form-floating-outline">
                                                            <select id="selectSize" class="select2 form-select"
                                                                data-placeholder="Option" data-allow-clear="true"
                                                                name="size">
                                                                <option data-type="indoor,flex_indoor,outdoor,flex_outdoor" value="P 1.8">P 1.8</option>
                                                                <option data-type="indoor,flex_indoor,outdoor,flex_outdoor" value="P 2.5">P 2.5</option>
                                                                <option data-type="indoor,flex_indoor,outdoor,flex_outdoor" value="P 5.0">P 5.0</option>
                                                                <option data-type="ifp" value="IFP 55 inch">IFP 55' inch</option>
                                                                <option data-type="ifp" value="IFP 65 inch">IFP 65' inch</option>
                                                                <option data-type="ifp" value="IFP 75 Inch">IFP 75' inch</option>
                                                                <option data-type="ifp" value="IFP 86 Inch">IFP 86' inch</option>
                                                                <option data-type="ifp" value="IFP 98 Inch">IFP 98' inch</option>
                                                                <option data-type="ifp" value="IFP 110 Inch">IFP 110' inch</option>
                                                                <option data-type="vw" value="VW 46 Inch">Video Wall 46' inch</option>
                                                                <option data-type="vw" value="VW 49 Inch">Video Wall 49' inch</option>
                                                                <option data-type="vw" value="VW 55 Inch">Video Wall 55' inch</option>
                                                            </select>
                                                            <label for="size">Size</label>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <div class="form-floating form-floating-outline">
                                                            <input type="text" class="form-control" id="tkdn" placeholder="TKDN" name="tkdn" aria-label="TKDN" />
                                                            <label for="tkdn">TKDN</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <p class="mb-1" name="description">Description (Optional)</p>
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
                                                    <input type="hidden" name="description" id="description-input">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                @include('sph.layout.footer')
                <div class="content-backdrop fade"></div>
            </div>
        </div>
    </div>
    @include('sph.layout.script')
</body>

</html>
