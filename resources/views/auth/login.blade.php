<!DOCTYPE html>
<html lang="en">
@include('auth.layout.master')

<body>
    <div class="position-relative">
        <div class="authentication-wrapper authentication-basic container-p-y p-4 p-sm-0">
            <div class="authentication-inner py-6">
                <div class="card p-md-7 p-1">
                    <div class="app-brand justify-content-center mt-5">
                        <a href="{{ url('/') }}" class="app-brand-link gap-2">
                            <span class="app-brand-logo demo"><img src="{{ asset('assets/img/icon.png') }}" width="110"
                                    height="150" viewBox="0 0 38 20" alt="Logo"></span>
                        </a>
                    </div>
                    <div class="card-body mt-1">
                        <h4 class="mb-1">
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ config('variables.templateName') }}
                        </h4>
                        <p class="mb-5">
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Please
                            sign-in to your account </p>
                        @if (session('error'))
                            <div class="alert alert-danger">
                                <b>Opps!</b> {{ session('error') }}
                            </div>
                        @endif
                        <form id="formAuthentication" class="mb-5" action="{{ route('actionlogin') }}" method="post">
                            @csrf
                            <div class="form-floating form-floating-outline mb-5">
                                <input type="email" class="form-control" id="email" name="email"
                                    placeholder="Enter your email or username" autocomplete="off" autofocus>
                                <label for="email">Email or Username</label>
                            </div>
                            <div class="mb-5">
                                <div class="form-password-toggle">
                                    <div class="input-group input-group-merge">
                                        <div class="form-floating form-floating-outline">
                                            <input type="password" id="password" class="form-control" name="password"
                                                placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                                aria-describedby="password" />
                                            <label for="password">Password</label>
                                        </div>
                                        <span class="input-group-text cursor-pointer"><i
                                                class="ri-eye-off-line"></i></span>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-5">
                                <button class="btn btn-secondary d-grid w-100" type="submit">Sign in</button>
                            </div>
                        </form>
                    </div>
                </div>
                <img alt="mask" src="{{ asset('assets/img/illustrations/14624.jpg') }}"
                    class="authentication-image d-none d-lg-block" />
            </div>
        </div>
    </div>
    @include('auth.layout.secondary')
</body>

</html>
