<!doctype html>

<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed layout-compact" dir="ltr"
    data-theme="theme-default" data-assets-path="../../assets/" data-template="vertical-menu-template" data-style="light">

@include('profile.layout.head')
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
            @include('layout.sidebar')
            <div class="layout-page">
                <!-- Navbar -->
                @include('layout.navbar')
                <!-- / Navbar -->
                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Content -->
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card mb-6">
                                    <!-- Account -->
                                    <div class="card-body">
                                        <div class="d-flex align-items-start align-items-sm-center gap-6">
                                            <img src="{{ asset ('storage/profile-ava/'.$data->avatar) }}" alt="user-avatar"
                                                class="d-block w-px-100 h-px-100 rounded-4" id="uploadedAvatar" />
                                            {{-- <div class="button-wrapper">
                                                <label for="upload" class="btn btn-primary me-3 mb-4" tabindex="0">
                                                    <span class="d-none d-sm-block">Upload Foto Baru</span>
                                                    <i class="ri-upload-2-line d-block d-sm-none"></i>
                                                    <input type="file" id="upload" name="avatar"
                                                        class="account-file-input" hidden
                                                        accept="image/png, image/jpeg" />
                                                </label>
                                                <button type="button"
                                                    class="btn btn-outline-danger account-image-reset mb-4">
                                                    <i class="ri-refresh-line d-block d-sm-none"></i>
                                                    <span class="d-none d-sm-block">Reset</span>
                                                </button>
                                                <div>Allowed JPG, GIF or PNG. Max size of 800K</div>
                                            </div> --}}
                                        </div>
                                    </div>
                                    <div class="card-body pt-0">
                                        <form id="formAccountSettings" method="POST" action="{{ route('update', ['id' => Auth::id()]) }}" enctype="multipart/form-data">
                                            @csrf
                                            @method('PATCH')
                                            <div class="row mt-1 g-5">
                                                <div class="col-md-6">
                                                    <div class="form-floating form-floating-outline">
                                                        <input class="form-control" type="text" id="firstname"
                                                            name="firstname" value="{{ $data->firstname }}" autofocus />
                                                        <label for="firstname">Nama Depan</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-floating form-floating-outline">
                                                        <input class="form-control" type="text" name="lastname"
                                                            id="lastname" value="{{ $data->lastname }}" />
                                                        <label for="lastname">Nama Belakang</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-floating form-floating-outline">
                                                        <input class="form-control" type="text" id="email"
                                                            name="email" value="{{ $data->email }}"
                                                            placeholder="{{ $data->email }}" />
                                                        <label for="email">E-mail</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-floating form-floating-outline">
                                                        <input class="form-control" type="password" id="password"
                                                            name="password" placeholder="******" />
                                                        <label for="password">Password</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-floating form-floating-outline">
                                                        <input type="text" class="form-control" id="organization"
                                                            name="organization" value="{{ $data->organization }}" />
                                                        <label for="organization">Organisasi</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="input-group input-group-merge">
                                                        <div class="form-floating form-floating-outline">
                                                            <input type="text" id="phonenumber" name="phonenumber"
                                                                class="form-control"
                                                                value="{{ $data->phonenumber }}" />
                                                            <label for="phonenumber">Nomor Telp</label>
                                                        </div>
                                                        <span class="input-group-text">ID (+62)</span>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-floating form-floating-outline">
                                                        <input type="text" class="form-control" id="address"
                                                            name="address" value="{{ $data->address }}" />
                                                        <label for="address">Alamat</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-floating form-floating-outline">
                                                        <input class="form-control" type="text" id="state"
                                                            name="state" value="{{ $data->state }}" />
                                                        <label for="state">Kota</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-floating form-floating-outline">
                                                        <input type="text" class="form-control" id="zipcode"
                                                            name="zipcode" value="{{ $data->zipcode }}" />
                                                        <label for="zipcode">Zip Code</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-floating form-floating-outline">
                                                        <input type="text" class="form-control" id="country"
                                                            name="country" value="{{ $data->country }}" />
                                                        <label for="country">Negara</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-floating form-floating-outline">
                                                        <input type="file" class="form-control" id="avatar"
                                                            name="avatar" />
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mt-6">
                                                <button type="submit" class="btn btn-primary me-3">Save
                                                    changes</button>
                                                <button type="reset"
                                                    class="btn btn-outline-secondary">Reset</button>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- /Account -->
                                </div>
                                {{-- <div class="card">
                                    <h5 class="card-header mb-1">Nonaktifkan Akun</h5>
                                    <div class="card-body">
                                        <div class="mb-6 col-12 mb-0">
                                            <div class="alert alert-warning">
                                                <h6 class="alert-heading mb-1">Apakah Anda yakin ingin menghapus akun
                                                    Anda?</h6>
                                                <p class="mb-0">Setelah Anda menghapus akun, tidak ada jalan kembali.
                                                    Pastikan.</p>
                                            </div>
                                        </div>
                                        <form id="formAccountDeactivation" onsubmit="return false">
                                            <div class="form-check mb-6">
                                                <input class="form-check-input" type="checkbox"
                                                    name="accountActivation" id="accountActivation" />
                                                <label class="form-check-label" for="accountActivation">Saya
                                                    mengonfirmasi penonaktifan akun saya</label>
                                            </div>
                                            <button type="submit" class="btn btn-danger deactivate-account" disabled>
                                                Nonaktifkan Akun
                                            </button>
                                        </form>
                                    </div>
                                </div> --}}
                            </div>
                        </div>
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
    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->

    @include('profile.layout.script')
</body>

</html>
