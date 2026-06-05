<div class="tile">
    <h2 class="text-lg font-medium text-gray-900">
        {{ __('Update Password') }}
    </h2>

    <p class="mt-1 text-sm text-gray-600">
        {{ __('Ensure your account is using a long, random password to stay secure.') }}
    </p>

    <form method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

        <!-- Current Password -->
        <div class="form-group row">
            <label class="control-label col-md-3">{{__('Current Password')}}</label>
            <div class="col-md-8">
                <input id="password" type="password" class="form-control" name="current_password" required autocomplete="current_password">
                @if($errors->updatePassword->get('current_password'))
                @foreach ($errors->updatePassword->get('current_password') as $errormsg)
                <span class="invalid-feedback d-block" role="alert">
                    <strong>* {{ $errormsg }}</strong>
                </span>
                @endforeach
                @endif
            </div>
        </div>

        <!-- New Password -->
        <div class="form-group row">
            <label class="control-label col-md-3">{{__('New Password')}}</label>
            <div class="col-md-8">
                <input id="password" type="password" class="form-control" name="password" required autocomplete="new-password">
                @if($errors->updatePassword->get('password'))
                @foreach ($errors->updatePassword->get('password') as $errormsg)
                <span class="invalid-feedback d-block " role="alert">
                    <strong>* {{ $errormsg }}</strong>
                </span>
                @endforeach
                @endif
            </div>
        </div>

        <!-- Confirm Password -->
        <div class="form-group row">
            <label class="control-label col-md-3">{{__('Confirm Password')}}</label>
            <div class="col-md-8">
                <input id="password_confirmation" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                @if($errors->updatePassword->get('password_confirmation'))
                @foreach ($errors->updatePassword->get('password_confirmation') as $errormsg)
                <span class="invalid-feedback d-block" role="alert">
                    <strong>* {{ $errormsg }}</strong>
                </span>
                @endforeach
                @endif
            </div>
        </div>

        <div class="tile-footer">
            <button class="btn btn-primary" type="submit">{{ __('Save') }}</button>
        </div>

    </form>
</div>