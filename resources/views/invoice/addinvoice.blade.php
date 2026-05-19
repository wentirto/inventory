<!DOCTYPE html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact" dir="ltr"
    data-theme="theme-default" data-assets-path="../../assets/" data-template="vertical-menu-template" data-style="light">

@include('invoice.layout.head')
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
                        <div class="card mb-6">
                            <div class="card-widget-separator-wrapper">
                                <div class="card-body card-widget-separator">
                                    <div class="row gy-4 gy-sm-1">
                                        <div class="col-sm-6 col-lg-3">
                                            <div
                                                class="d-flex justify-content-between align-items-start card-widget-1 border-end pb-4 pb-sm-0">
                                                <div>
                                                    <h4 class="mb-0">{{ $sumclient }}</h4>
                                                    <p class="mb-0">Clients</p>
                                                </div>
                                                <div class="avatar me-sm-6">
                                                    <span class="avatar-initial rounded-3">
                                                        <i class="ri-user-line text-heading ri-26px"></i>
                                                    </span>
                                                </div>
                                            </div>
                                            <hr class="d-none d-sm-block d-lg-none me-6" />
                                        </div>
                                        <div class="col-sm-6 col-lg-3">
                                            <div
                                                class="d-flex justify-content-between align-items-start card-widget-1 border-end pb-4 pb-sm-0">
                                                <div>
                                                    <h4 class="mb-0">Rp {{ number_format($sumInvoice, 0, ',', '.') }}</h4>
                                                    <p class="mb-0">Total</p>
                                                </div>
                                                <div class="avatar me-sm-6">
                                                    <span class="avatar-initial rounded-3">
                                                        <i class="ri-wallet-3-line text-heading ri-26px"></i>
                                                    </span>
                                                </div>
                                            </div>
                                            <hr class="d-none d-sm-block d-lg-none me-6" />
                                        </div>
                                        <div class="col-sm-6 col-lg-3">
                                            <div
                                                class="d-flex justify-content-between align-items-start card-widget-2 border-end pb-4 pb-sm-0">
                                                <div>
                                                    <h4 class="mb-0">Rp {{ number_format($dueclient, 0, ',', '.') }}</h4>
                                                    <p class="mb-0">Pending</p>
                                                </div>
                                                <div class="avatar me-lg-6">
                                                    <span class="avatar-initial rounded-3">
                                                        <i class="ri-pages-line text-heading ri-26px"></i>
                                                    </span>
                                                </div>
                                            </div>
                                            <hr class="d-none d-sm-block d-lg-none" />
                                        </div>
                                        <div class="col-sm-6 col-lg-3">
                                            <div
                                                class="d-flex justify-content-between align-items-start border-end pb-4 pb-sm-0 card-widget-3">
                                                <div>
                                                    <h4 class="mb-0">Rp {{ number_format($dueclient, 0, ',', '.') }}</h4>
                                                    <p class="mb-0">Paid</p>
                                                </div>
                                                <div class="avatar me-sm-6">
                                                    <span class="avatar-initial rounded-3">
                                                        <i class="ri-wallet-line text-heading ri-26px"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex align-content-end flex-wrap gap-4">
                            <a href="{{ route('createinvoice') }}" class="btn btn-primary">
                                <div data-i18n="Add PO Customer">Create Invoice</div>
                            </a>
                        </div>
                        </br>
                        <div class="card">
                            <div class="card-datatable table-responsive">
                                <table id="myTable" class="invoice-list-table table">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>#Invoice Number</th>
                                            <th>Client / Vendor</th>
                                            <th>Total</th>
                                            <th class="text-truncate">Issued Date</th>
                                            <th>Balance</th>
                                            <th>Invoice Status</th>
                                            <th class="cell-fit">Actions</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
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
    @include('invoice.layout.script')
    {{-- @include('invoice.layout.script3') --}}
</body>

</html>
