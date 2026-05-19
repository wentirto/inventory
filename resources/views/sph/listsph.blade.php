<!DOCTYPE html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact" dir="ltr"
    data-theme="theme-default" data-assets-path="../../assets/" data-template="vertical-menu-template" data-style="light">
@include('sph.layout.headlistsph')

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            @include('layout.navbar')
            <div class="layout-page">
                @include('sph.layout.sidebar2')
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div
                            class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-6 row-gap-4">
                            <div class="d-flex flex-column justify-content-center">
                                <h4 class="mb-1">List SPH</h4>
                                <p class="mb-0">Items stock in warehouse</p>
                            </div>
                        </div>
                        <div class="card mb-6">
                            <div class="card-widget-separator-wrapper">
                                <div class="card-body card-widget-separator">
                                    <div class="row gy-4 gy-sm-1">
                                        <div class="col-sm-6 col-lg-3">
                                            <h4 class="mb-0">INDOOR</h4>
                                            <div class="d-flex justify-content-between align-items-start card-widget-1 border-end pb-4 pb-sm-0">
                                                <div>
                                                    <h5 class="mb-0">{{ $totalIndoor1 }} Pcs</h5>
                                                    <p class="mb-0">1.8</p>
                                                </div>
                                                <div>
                                                    <h5 class="mb-0">{{ $totalIndoor2 }} Pcs</h5>
                                                    <p class="mb-0">2.5</p>
                                                </div>
                                                <div>
                                                    <h5 class="mb-0">{{ $totalIndoor3 }} Pcs</h5>
                                                    <p class="mb-0">5.0</p>
                                                </div>
                                                <div class="avatar me-sm-6">
                                                    <span class="avatar-initial rounded-3">
                                                        <i class="ri-instance-line text-heading ri-26px"></i>
                                                    </span>
                                                </div>
                                            </div>
                                            <hr class="d-none d-sm-block d-lg-none me-6" />
                                        </div>
                                        <div class="col-sm-6 col-lg-3">
                                            <h4 class="mb-0">OUTDOOR</h4>
                                            <div class="d-flex justify-content-between align-items-start card-widget-2 border-end pb-4 pb-sm-0">
                                                <div>
                                                    <h5 class="mb-0">{{ $totalOutdoor1 }} Pcs</h5>
                                                    <p class="mb-0">1.8</p>
                                                </div>
                                                <div>
                                                    <h5 class="mb-0">{{ $totalOutdoor2 }} Pcs</h5>
                                                    <p class="mb-0">2.5</p>
                                                </div>
                                                <div>
                                                    <h5 class="mb-0">{{ $totalOutdoor3 }} Pcs</h5>
                                                    <p class="mb-0">5.0</p>
                                                </div>
                                                <div class="avatar me-lg-6">
                                                    <span class="avatar-initial rounded-3">
                                                        <i class="ri-instance-fill text-heading ri-26px"></i>
                                                    </span>
                                                </div>
                                            </div>
                                            <hr class="d-none d-sm-block d-lg-none" />
                                        </div>
                                        <div class="col-sm-6 col-lg-3">
                                            <h4 class="mb-0">FLEX INDOOR</h4>
                                            <div
                                                class="d-flex justify-content-between align-items-start border-end pb-4 pb-sm-0 card-widget-3">
                                                <div>
                                                    <h5 class="mb-0">24</h5>
                                                    <p class="mb-0">1.8</p>
                                                </div>
                                                <div>
                                                    <h5 class="mb-0">24</h5>
                                                    <p class="mb-0">2.5</p>
                                                </div>
                                                <div>
                                                    <h5 class="mb-0">24</h5>
                                                    <p class="mb-0">5.0</p>
                                                </div>
                                                <div class="avatar me-lg-6">
                                                    <span class="avatar-initial rounded-3">
                                                        <i class="ri-apps-line text-heading ri-26px"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-lg-3">
                                            <h4 class="mb-0">FLEX OUTDOOR</h4>
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <h5 class="mb-0">24</h5>
                                                    <p class="mb-0">1.8</p>
                                                </div>
                                                <div>
                                                    <h5 class="mb-0">24</h5>
                                                    <p class="mb-0">2.5</p>
                                                </div>
                                                <div>
                                                    <h5 class="mb-0">24</h5>
                                                    <p class="mb-0">5.0</p>
                                                </div>
                                                <div class="avatar me-lg-6">
                                                    <span class="avatar-initial rounded-3">
                                                        <i class="ri-apps-fill text-heading ri-26px"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    </br></br>
                                    <div class="row gy-4 gy-sm-1">
                                        <div class="col-sm-6 col-lg-3">
                                            <h4 class="mb-0">IFP</h4>
                                            <div class="d-flex justify-content-between align-items-start card-widget-1 border-end pb-4 pb-sm-0">
                                                <div>
                                                    <h5 class="mb-0">{{ $totalIndoor1 }}</h5>
                                                    <p class="mb-0">55"</p>
                                                </div>
                                                <div>
                                                    <h5 class="mb-0">{{ $totalIndoor2 }}</h5>
                                                    <p class="mb-0">65"</p>
                                                </div>
                                                <div>
                                                    <h5 class="mb-0">{{ $totalIndoor3 }}</h5>
                                                    <p class="mb-0">75"</p>
                                                </div>
                                                <div>
                                                    <h5 class="mb-0">{{ $totalIndoor3 }}</h5>
                                                    <p class="mb-0">86"</p>
                                                </div>
                                                <div>
                                                    <h5 class="mb-0">{{ $totalIndoor3 }}</h5>
                                                    <p class="mb-0">98"</p>
                                                </div>
                                                <div>
                                                    <h5 class="mb-0">{{ $totalIndoor3 }}</h5>
                                                    <p class="mb-0">110"</p>
                                                </div>
                                                <div class="avatar me-sm-6">
                                                    <span class="avatar-initial rounded-3">
                                                        <i class="ri-tv-2-line text-heading ri-26px"></i>
                                                    </span>
                                                </div>
                                            </div>
                                            <hr class="d-none d-sm-block d-lg-none me-6" />
                                        </div>
                                        <div class="col-sm-6 col-lg-3">
                                            <h4 class="mb-0">KIOSK</h4>
                                            <div
                                                class="d-flex justify-content-between align-items-start card-widget-2 border-end pb-4 pb-sm-0">
                                                <div>
                                                    <h5 class="mb-0">0 Pcs</h5>
                                                    <p class="mb-0">???</p>
                                                </div>
                                                <div>
                                                    <h5 class="mb-0">{{ $totalOutdoor2 }} Pcs</h5>
                                                    <p class="mb-0">???</p>
                                                </div>
                                                <div>
                                                    <h5 class="mb-0">{{ $totalOutdoor3 }} Pcs</h5>
                                                    <p class="mb-0">???</p>
                                                </div>
                                                <div class="avatar me-lg-6">
                                                    <span class="avatar-initial rounded-3">
                                                        <i class="ri-store-line text-heading ri-26px"></i>
                                                    </span>
                                                </div>
                                            </div>
                                            <hr class="d-none d-sm-block d-lg-none" />
                                        </div>
                                        <div class="col-sm-6 col-lg-3">
                                            <h4 class="mb-0">Digital Signaged</h4>
                                            <div
                                                class="d-flex justify-content-between align-items-start border-end pb-4 pb-sm-0 card-widget-3">
                                                <div>
                                                    <h5 class="mb-0">0</h5>
                                                    <p class="mb-0">???</p>
                                                </div>
                                                <div>
                                                    <h5 class="mb-0">0</h5>
                                                    <p class="mb-0">???</p>
                                                </div>
                                                <div>
                                                    <h5 class="mb-0">0</h5>
                                                    <p class="mb-0">???</p>
                                                </div>
                                                <div class="avatar me-lg-6">
                                                    <span class="avatar-initial rounded-3">
                                                        <i class="ri-tv-line text-heading ri-26px"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-lg-3">
                                            <h4 class="mb-0">Video Wall</h4>
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <h5 class="mb-0">0</h5>
                                                    <p class="mb-0">46"</p>
                                                </div>
                                                <div>
                                                    <h5 class="mb-0">0</h5>
                                                    <p class="mb-0">49"</p>
                                                </div>
                                                <div>
                                                    <h5 class="mb-0">0</h5>
                                                    <p class="mb-0">55"</p>
                                                </div>
                                                <div class="avatar me-lg-6">
                                                    <span class="avatar-initial rounded-3">
                                                        <i class="ri-dashboard-fill text-heading ri-26px"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </br></br>
                        <!-- Product List Table -->
                        <div class="card">
                            <div class="card-datatable table-responsive">
                                <table id="myTable" class="datatables-products table">
                                    <thead>
                                        <tr>
                                            <th>id</th>
                                            <th>Sales Name</th>
                                            <th>Date SPH</th>
                                            <th>Company Name</th>
                                            <th>Project Name</th>
                                            <th>Product</th>
                                            <th>Series</th>
                                            <th>Pixel Pitch</th>
                                            <th>Size</th>
                                            <th>TKDN</th>
                                            <th class="cell-fit">Action</th>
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
    @include('sph.layout.script2')
</body>

</html>
