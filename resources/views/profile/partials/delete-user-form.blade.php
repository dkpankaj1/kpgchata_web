<div class="tile">
    <h2 class="text-lg font-medium ">
        {{ __('Delete Account') }}
    </h2>

    <p class="mt-1 text-sm">
        {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
    </p>

    <div class="tile-footer">
        <button class="btn btn-danger" data-toggle="modal" data-target="#deleteAccountModel" type="submit">{{ __('Delete Account') }}</button>
    </div>

    <!-- account delete model -->
    <!-- Modal -->
    <div class="modal fade" id="deleteAccountModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger text-light">
                    <h5 class="modal-title" id="exampleModalLongTitle">{{__('Are you sure your want to delete your account?')}}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span class="text-light"  aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <form method="post" id="delete-ac-form" action="{{ route('admin.profile.destroy') }}" class="p-6">
                        @csrf
                        @method('delete')
                        <p class="text-danger text-justify">{{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}</p>

                        <!-- Current Password -->
                        <div class="form-group">
                            <label class="control-label ">{{__('Password')}}</label>
                            <input id="password" type="password" class="form-control" name="password" required>
                           
                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
                    <button type="button" onclick="document.getElementById('delete-ac-form').submit()" class="btn btn-danger">{{ __('Delete Account') }}</button>
                </div>
            </div>
        </div>
    </div>
    <!-- /account delete model -->

</div>