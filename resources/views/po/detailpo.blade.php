<!DOCTYPE html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact" dir="ltr"
    data-theme="theme-default" data-assets-path="../../assets/" data-template="vertical-menu-template" data-style="light">
@include('po.layout.detailpo')

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            @include('layout.navbar')
            <div class="layout-page">
                @include('po.layout.sidebar3')
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="row invoice-preview">
                            <div class="col-xl-12 col-md-12 col-12 mb-md-0 mb-12">
                                <div class="card invoice-preview-card p-sm-12 p-6">
                                    @foreach ($pocust as $data)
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
                                                    <p class="mb-1">Company Name : {{ $data->cpny_name }}</p>
                                                    <p class="mb-1">Company Address : {{ $data->cpny_address }}</p>
                                                    <p class="mb-0">Company Phone : {{ $data->npwp }}</p>
                                                </div>
                                                <div>
                                                    <h5 class="mb-6">PO Number #{{ $data->po_number }}</h5>
                                                    <div class="mb-1">
                                                        <span>Date PO :</span>
                                                        <span>{{ $data->date_po }}</span>
                                                    </div>
                                                    <div>
                                                        <span>Term Of Payment:</span>
                                                        <span>{{ $data->term_of_payment }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        </br>
                                        <div class="card-body py-0 px-0">
                                            <div class="d-flex justify-content-between flex-wrap gap-6">
                                                <div>
                                                    <h6 class="px-6">Purchase Order For:</h6>
                                                    <p class="mb-1 px-6">Company Name : {{ $data->cpny_name_customer }}</p>
                                                    <p class="mb-1 px-6">Company Address : {{ $data->cpny_address_customer }}</p>
                                                    <p class="mb-1 px-6">Company City : {{ $data->cpny_city_customer }}</p>
                                                    <p class="mb-1 px-6">Company Phone : {{ $data->cpny_phone_customer }}</p>
                                                    <p class="mb-1 px-6">Company Mobile : {{ $data->cpny_mobile_customer }}</p>
                                                </div>
                                                <div>
                                                    <h6 class="per-6">Ship To:</h6>
                                                    <p class="mb-1">Company Name : {{ $data->cpny_name_customer }}</p>
                                                    <p class="mb-1">Company Address : {{ $data->cpny_address_customer }}</p>
                                                    <p class="mb-1">Company City : {{ $data->cpny_city_customer }}</p>
                                                    <p class="mb-1">Company Phone : {{ $data->cpny_phone_customer }}</p>
                                                    <p class="mb-1">Company Mobile : {{ $data->cpny_mobile_customer }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </br>
                                    @endforeach
                                    <div class="table-responsive border rounded-4 border-bottom-0">
                                        <table class="table m-0">
                                            <thead>
                                                <tr>
                                                    <th>Product Item</th>
                                                    <th>Cost</th>
                                                    <th>Qty</th>
                                                    <th>Price</th>
                                                    <th>Item Information</th>
                                                    <th>Description</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($detailcust as $data2)
                                                    <tr>
                                                        <td class="text-nowrap text-heading">{{ $data2->product_name }}
                                                        </td>
                                                        <td>Rp. {{ number_format($data2->cost, 0, ',', '.') }}</td>
                                                        <td>{{ $data2->qty }}</td>
                                                        <td>Rp. {{ number_format($data2->price, 0, ',', '.') }}</td>
                                                        <td class="text-nowrap">{{ $data2->item_info }}</td>
                                                        <td class="text-nowrap">{{ $data2->description }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table m-0 table-borderless">
                                            <tbody>
                                                <tr>
                                                    <td class="pe-0 py-6 w-px-100">
                                                        <p class="mb-1">Subtotal:</p>
                                                        <p class="mb-1">Discount:</p>
                                                        <p class="mb-1 border-bottom pb-2">Tax:</p>
                                                        <p class="mb-0 pt-2">Total:</p>
                                                    </td>
                                                    <td class="text-end px-0 py-0 w-px-0">
                                                        <p class="fw-medium mb-1">Rp. {{ number_format($detailcust->first()->subtotal, 0, ',', '.') }}</p>
                                                        <p class="fw-medium mb-1">{{ $detailcust->first()->discount }} %</p>
                                                        <p class="fw-medium mb-1 border-bottom pb-2">{{ $detailcust->first()->tax }} %</p>
                                                        <p class="fw-medium mb-0 pt-2">Rp. {{ number_format($detailcust->first()->total_price, 0, ',', '.') }}</p>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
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
    </div>
    @include('_partials.script')
</body>

</html>
