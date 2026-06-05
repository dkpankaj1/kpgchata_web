<div class="tile">
    <h2 class="text-lg font-medium text-gray-900">
        {{ __('Profile Information') }}
    </h2>

    <p class="mt-1 text-sm text-gray-600">
        {{ __("Update your account's profile information and email address.") }}
    </p>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('admin.profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <!-- Name-->
        <div class="form-group row">
            <label class="control-label col-md-3">{{__('Name')}}</label>
            <div class="col-md-8">
                <input id="name" type="text" class="form-control  @error('name') is-invalid @enderror" name="name" value="{{old('name', $user->name)}}"  autofocus autocomplete="name">
                @error('name')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
            </div>
        </div>

        <!-- User Email -->
        <div class="form-group row">
            <label class="control-label col-md-3">{{__('Email')}}</label>
            <div class="col-md-8">
                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email',$user->email) }}" required autocomplete="email" autofocus>
                @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm text-danger">
                        {{ __('Your email address is unverified.') }}
                    </p>

                    <button type="button" onclick="document.getElementById('send-verification').submit();">
                        {{ __('Click here to re-send the verification email.') }}
                    </button>

                    @if (session('status') === 'verification-link-sent')
                    <p class="text-sm text-success">
                        {{ __('A new verification link has been sent to your email address.') }}
                    </p>
                    @endif
                </div>
                @endif
            </div>
        </div>

        <div class="tile-footer">
            <button class="btn btn-primary" type="submit">{{ __('Save') }}</button>
        </div>

    </form>
</div>