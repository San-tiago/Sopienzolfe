@extends('layouts.app')

@section('content')

<!-- Start All Pages -->
<div class="all-page-title page-breadcrumb">
		<div class="container text-center">
			<div class="row">
				<div class="col-lg-12">
					<h1>Registration</h1>
				</div>
			</div>
		</div>
	</div>
	<!-- End All Pages -->
<div class="reservation-box">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<div class="heading-title text-center">
						<h2>Registration Form</h2>
						<p>Please fillup the following information</p>
					</div>
				</div>
			</div>
            @if(Session::get('registeration_failed'))
            <div class="alert alert-danger" role="alert">
                {{Session::get('registeration_failed')}}
            </div>
            @endif
			<div class="row">
				<div class="col-lg-12 col-sm-12 col-xs-12">
				    <div class="contact-block">
                        <form method="POST" action="{{ route('register') }}">
                            @csrf
                            <div class="row">
								<div class="col-md-6">
                                <div class="col-md-12">
                                        <p class="font-weight-bold">Last Name </p>
                                            <div class="form-group">
                                                <input id="name" type="text"  placeholder="" class="form-control @error('lastname') is-invalid @enderror" name="lastname" value="{{ old('lastname') }}"  autocomplete="name" autofocus>
                                                @error('lastname')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    
                                       
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <p class="font-weight-bold">First Name </p>
                                                <input id="name" placeholder="" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}"  autocomplete="name" >
                                                @error('name')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <p class="font-weight-bold">Middle Name </p>
                                            <div class="form-group">
                                                <input id="name" placeholder="" type="text" class="form-control @error('middlename') is-invalid @enderror" name="middlename" value="{{ old('middlename') }}"  autocomplete="name" autofocus>
                                                @error('middlename')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                        <p class="font-weight-bold">Email </p>
                                            <div class="form-group">
                                                <input id="name" type="text"  placeholder="" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}"  autocomplete="name" autofocus>
                                                @error('email')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                        <p class="font-weight-bold">Password </p>
                                            <div class="form-group">
                                                <input id="name" type="password"  placeholder="" class="form-control @error('password') is-invalid @enderror" name="password" value="{{ old('password') }}"  autocomplete="name" autofocus>
                                                @error('password')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                       
                                    </div>

                                    
                                    <div class="col-md-6">
                                    <div class="col-md-12">
                                    <p class="font-weight-bold">Confirm Password </p>
                                            <div class="form-group">
                                                <input id="name" type="password" class="form-control @error('password_confirmation') is-invalid @enderror" name="password_confirmation"  autocomplete="name" autofocus>
                                                @error('password_confirmation')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                 
                                        <div class="col-md-12">
                                        <p class="font-weight-bold">Address </p>
                                            <div class="form-group">
                                                <input id="name" type="text"  placeholder="Street" class="form-control @error('street') is-invalid @enderror" name="street" value="{{ old('street') }}"  autocomplete="name" autofocus>
                                                @error('street')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <input id="name" type="text"  placeholder="Barangay" class="form-control @error('barangay') is-invalid @enderror" name="barangay" value="{{ old('barangay') }}"  autocomplete="name" autofocus>
                                                @error('barangay')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <input id="name" type="text"  placeholder="City" class="form-control @error('city') is-invalid @enderror" name="city" value="{{ old('city') }}"  autocomplete="name" autofocus>
                                                @error('city')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                        <p class="font-weight-bold">Contact Number </p>
                                            <div class="form-group">
                                                <input id="contactnumber" type="text"   class="form-control @error('contactnumber') is-invalid @enderror mx-2" name="contactnumber" value="{{ old('contactnumber') }}"  autocomplete="name" autofocus maxlength="13"> <br>
                                                
                                                @error('contactnumber')
                                                   
                                                    <span class="invalid-feedback d-flex align-items-center" role="alert">
                                                        <strong>Contact number is required. Please provide 11 digits number.</strong>
                                                    </span>
                                                @enderror
                                               
                                            </div>
                                        </div>
                                    </div>
                                    </div>
                                </div class="w-100">
                                    <div class="w-100" >
                                        <div class="w-100 d-flex justify-content-center py-5">
                                            <button  class="btn btn-common w-25 mx-auto" id="submit" type="submit" onsubmit="formValidation()">
                                                        {{ __('Register') }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                         </div>
                    </div>
				</div>
			</div>
		</div>
	</div> 
</div>    

<script>
    const forms = document.querySelectorAll('form');
const form = forms[0];

function formValidation(){
    Array.from(form.elements).forEach((input) => {
  console.log(input.value);
});
}
</script>
@endsection
