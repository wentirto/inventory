<!DOCTYPE html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact" dir="ltr"
    data-theme="theme-default" data-assets-path="../../assets/" data-template="vertical-menu-template" data-style="light">
@include('surduk.layout.headlist')

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            @include('layout.navbar')
            <div class="layout-page">
                @include('surduk.layout.sidebar2')
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-6 row-gap-4">
                            <div class="d-flex flex-column justify-content-center">
                                <h4 class="mb-1">Latter Of Support</h4>
                            </div>
                        </div>
                        <div class="d-flex align-content-end flex-wrap gap-4">
                            <a href="{{ route('addlattersupport') }}" class="btn btn-primary">
                                <div data-i18n="Add PO Customer">Create Latter Of Support</div>
                            </a>
                        </div>
                        </br>
                        <div class="card">
                            <div class="card-datatable table-responsive">
                                <table id="myTable" class="datatables-products table">
                                    <thead>
                                        <tr>
                                            <th>Number</th>
                                            <th>Name</th>
                                            <th>Company</th>
                                            <th>Product Name</th>
                                            <th>To Company</th>
                                            <th>Address</th>
                                            <th>For</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div>
                    </br>
                    @include('layout.footer')
                    <div class="content-backdrop fade"></div>
                </div>
            </div>
        </div>
        <div class="layout-overlay layout-menu-toggle"></div>
        <div class="drag-target"></div>
    </div>
    @include('surduk.layout.script2')
</body>

</html>
