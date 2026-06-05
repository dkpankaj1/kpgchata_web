<x-guest-layout>

    <section class="material-half-bg">
        <div class="cover"></div>
    </section>

    <section class="login-content">

        <div class="logo">
            <img src="{{ asset('static/techwizi_logo.png') }}" alt="">
        </div>

        <div class="login-box">

            <form class="login-form" method="POST" action="{{ route('login') }}">
                @csrf

                <h3 class="login-head">
                    <i class="fa fa-lg fa-fw fa-user"></i>SIGN IN
                </h3>

                <!-- User Email -->
                <div class="form-group">
                    <label class="control-label">{{ __('Email') }}</label>
                    <input id="email" type="email" class="form-control" name="email"
                        value="{{ old('email') }}">
                    @error('email')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- User Password -->
                <div class="form-group">
                    <label class="control-label">{{ __('PASSWORD') }}</label>
                    <input id="password" type="password" class="form-control " name="password">
                    @error('password')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="form-group">
                    <div class="utility">
                        <div class="animated-checkbox">
                            <label>
                                <input type="checkbox"><span class="label-text"> {{ __('Remember Me') }}</span>
                                <input class="form-check-input" type="checkbox" name="remember" id="remember"
                                    {{ old('remember') ? 'checked' : '' }}>
                            </label>
                        </div>

                    </div>
                </div>

                <div class="form-group btn-container">
                    <button class="btn btn-primary btn-block"><i
                            class="fa fa-sign-in fa-lg fa-fw"></i>{{ __('SIGN IN') }}</button>
                </div>

            </form>

        </div>

    </section>











</x-guest-layout>
