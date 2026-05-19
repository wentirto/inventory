<!DOCTYPE html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact" dir="ltr"
    data-theme="theme-default" data-assets-path="../../assets/" data-template="vertical-menu-template" data-style="light">
@include('invoice.layout.head3')

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            @include('layout.navbar')
            <div class="layout-page">
                @include('invoice.layout.sidebar')
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="row invoice-preview">
                            <div class="col-xl-12 col-md-12 col-12 mb-md-0 mb-12">
                                <div class="card invoice-preview-card p-sm-12 p-6">
                                    @foreach ($invoice as $data)
                                        <div class="card-body invoice-preview-header rounded-4 p-6">
                                            <div
                                                class="d-flex justify-content-between flex-xl-row flex-md-column flex-sm-row flex-column text-heading align-items-xl-center align-items-md-start align-items-sm-center flex-wrap gap-6">
                                                <div>
                                                    <div class="d-flex svg-illustration align-items-center gap-2 mb-6">
                                                        <span class="app-brand-logo demo">
                                                            <span style="color: var(--bs-primary)">
                                                                <img src="{{ asset('assets/img/favicon.png') }}"
                                                                    alt="Logo" style="width: 50px; height: 50px;">
                                                            </span>
                                                        </span>
                                                        <span class="mb-0 app-brand-text fw-semibold demo">GIK VISION</span>
                                                    </div>
                                                    <p class="mb-1">RSK GALAXY</p>
                                                    <p class="mb-1">RSK GALAXY</p>
                                                    <p class="mb-0">021-192992</p>
                                                </div>
                                                <div>
                                                    <h5 class="mb-6">Invoice #{{ $data->invoice_id }}</h5>
                                                    <div class="mb-1">
                                                        <span>Date Issues :</span>
                                                        <span>{{ $data->date_issue }}</span>
                                                    </div>
                                                    <div>
                                                        <span>Date Due:</span>
                                                        <span>{{ $data->due_date }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body py-6 px-0">
                                            <div class="d-flex justify-content-between flex-wrap gap-6">
                                                <div>
                                                    <h6>Invoice To:</h6>
                                                    <p class="mb-1">{{ $data->cust_name }}</p>
                                                    <p class="mb-1">{{ $data->cust_address }}</p>
                                                    <p class="mb-1">{{ $data->cust_city }}</p>
                                                    <p class="mb-1">{{ $data->cust_phone }}</p>
                                                </div>
                                                <div>
                                                    <h6>Bill To:</h6>
                                                    <table>
                                                        <tbody>
                                                            <tr>
                                                                <td class="pe-4">Total Due:</td>
                                                                <td>Rp. {{ number_format($data->gross_amount, 0, ',', '.') }}</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                    <div class="table-responsive border rounded-4 border-bottom-0">
                                        <table class="table m-0">
                                            <thead>
                                                <tr>
                                                    <th>Item</th>
                                                    <th>Description</th>
                                                    <th>Cost</th>
                                                    <th>Qty</th>
                                                    <th>Price</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($invoice2 as $data)
                                                    <tr>
                                                        <td class="text-nowrap text-heading">{{ $data->product_name }}
                                                        </td>
                                                        <td class="text-nowrap">{{ $data->item_info }}</td>
                                                        <td>Rp. {{ number_format($data->cost, 0), ',', '.' }}</td>
                                                        <td>{{ $data->qty }}</td>
                                                        <td>Rp. {{ number_format($data->price, 0, ',', '.') }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="table-responsive">
                                        @foreach ($invoice as $data)
                                            <table class="table m-0 table-borderless">
                                                <tbody>
                                                    <tr>
                                                        <td class="align-top px-0 py-6">
                                                            <p class="mb-1">
                                                                <span class="me-2 fw-medium text-heading">Salesperson:</span>
                                                                <span>{{ $data->sales_name }}</span>
                                                            </p>
                                                            <span class="me-2 fw-medium text-heading">Message :</span>
                                                            <span>{{ $data->invoice_msg }}</span>
                                                        </td>
                                                        <td class="pe-0 py-6 w-px-100">
                                                            <p class="mb-1">Subtotal:</p>
                                                            <p class="mb-1">Discount:</p>
                                                            <p class="mb-1 border-bottom pb-2">Tax:</p>
                                                            <p class="mb-0 pt-2">Total:</p>
                                                        </td>
                                                        <td class="text-end px-0 py-0 w-px-0">
                                                            <p class="fw-medium mb-1">Rp. {{ number_format($data->subtotal, 0, ',', '.') }}</p>
                                                            <p class="fw-medium mb-1">{{ $data->discount }} %</p>
                                                            <p class="fw-medium mb-1 border-bottom pb-2"> {{ $data->tax }} %</p>
                                                            <p class="fw-medium mb-0 pt-2">Rp. {{ number_format($data->total, 0, ',', '.') }}</p>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        @endforeach
                                    </div>
                                    <hr class="mt-0 mb-6" />
                                    <div class="card-body p-0">
                                        <div class="row">
                                            <div class="col-12">
                                                <span class="fw-medium text-heading">Note:</span>
                                                @foreach ($invoice as $data)
                                                    <span>{{ $data->note }}</span>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /Invoice -->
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
    @include('_partials.script')
</body>

</html>
