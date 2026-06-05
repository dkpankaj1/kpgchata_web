<x-website-layout>

    <div class="ttm-row only-one-section ttm-bgcolor-white clearfix">
        <div class="container">
            @if(Session::has('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success </strong> {{Session::get('success')}}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            @endif
            @if(Session::has('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error</strong> {{Session::get('error')}}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            @endif
        </div>
        <div class="container card">
            <!-- row -->
            <div class="row ">
                <div class="col-lg-12">
                    <div class="coupon_toggle">
                        <div class="coupon_code">
                            Student Registrarion
                        </div>
                    </div>
                    <form name="checkout" method="post" class="checkout row" action="{{route('admission.registration')}}">
                        @csrf

                        <div class="col-lg-12">
                            <h3>Student Registration</h3>
                            <div class="row">

                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label>Class<abbr>*</abbr></label>
                                        <Select class="form-control border @error('classname') is-invalid @enderror" name="classname" required>
                                            <option value="">-- Select Class --</option>
                                            <option {{old('classname') == "PlayWey" ? "selected" : ""}} value="PlayWey">PlayWey</option>
                                            <option {{old('classname') == "LKG" ? "selected" : ""}} value="LKG">LKG</option>
                                            <option {{old('classname') == "UKG" ? "selected" : ""}} value="UKG">UKG</option>
                                            <option {{old('classname') == "1ST" ? "selected" : ""}} value="1ST">1ST</option>
                                            <option {{old('classname') == "2ND" ? "selected" : ""}} value="2ND">2ND</option>
                                            <option {{old('classname') == "3RD" ? "selected" : ""}} value="3RD">3RD</option>
                                            <option {{old('classname') == "4TH" ? "selected" : ""}} value="4TH">4TH</option>
                                            <option {{old('classname') == "5TH" ? "selected" : ""}} value="5TH">5TH</option>
                                            <option {{old('classname') == "6TH" ? "selected" : ""}} value="6TH">6TH</option>
                                            <option {{old('classname') == "7TH" ? "selected" : ""}} value="7TH">7TH</option>
                                            <option {{old('classname') == "8TH" ? "selected" : ""}} value="8TH">8TH</option>
                                        </Select>
                                        @error('classname')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label>Phone<abbr>*</abbr></label>
                                        <input type="text" name="phone" class="form-control border @error('phone') is-invalid @enderror" placeholder="Enter Phone Number" value="{{old('phone')}}" require>
                                        @error('phone')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label>Email<abbr>*</abbr></label>
                                        <input type="text" name="email" class="form-control border @error('email') is-invalid @enderror" placeholder="Enter Email" value="{{old('email')}}" require>
                                        @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>First Name<abbr>*</abbr></label>
                                        <input type="text" name="firstname" class="form-control border @error('firstname') is-invalid @enderror" placeholder="Enter First Name" value="{{old('firstname')}}">
                                        @error('firstname')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Last Name<abbr>*</abbr></label>
                                        <input type="text" name="lastname" class="form-control border @error('lastname') is-invalid @enderror" placeholder="Enter Last Name" value="{{old('lastname')}}">
                                        @error('lastname')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Father Name<abbr>*</abbr></label>
                                        <input type="text" name="fathername" class="form-control border @error('fathername') is-invalid @enderror" placeholder="Enter Father Name" value="{{old('fathername')}}">
                                        @error('fathername')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Mother Name<abbr>*</abbr></label>
                                        <input type="text" name="mothername" class="form-control border @error('mothername') is-invalid @enderror" placeholder="Enter Mother Name" value="{{old('mothername')}}">
                                        @error('mothername')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Address<abbr>*</abbr></label>
                                        <textarea type="text" name="address" class="form-control border @error('address') is-invalid @enderror" placeholder="Enter Address">{{old('address')}}</textarea>
                                        @error('address')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>

                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-md-3 col-6">
                                    <input type="submit" class="btn btn-success w-100 pull-right" onClick="this.form.submit(); this.disabled=true; this.value='Sending…'; " value="Register" data-value="Submit">
                                </div>
                                <div class="col-md-3 col-6">
                                    <input type="reset" value="Reset" class="btn btn-dark w-100">
                                </div>
                            </div>
                        </div>
                    </form>

                    <br><br><br>
                </div>
            </div><!-- row end -->
        </div>
    </div>
</x-website-layout>