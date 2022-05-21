<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
//tsaka itooo
use Illuminate\Auth\Events\Registered;
//need din to sa baba
use Illuminate\Http\Request;



class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/login';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {   
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'lastname' => ['required', 'string', 'max:255'],
            'middlename' => ['required', 'string', 'max:255'],
            'street' => ['required', 'string', 'max:255'],
            'barangay' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'contactnumber' => ['required', 'string','unique:users','min:13','max:13'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:10','max:12', 'confirmed'],
            'password_confirmation' => ['required', 'string', 'min:10','max:12', 'confirmed'],
        ],
        [
            'name.required' => 'First Name field is required.',
            'lastname.required' => 'Last Name field is required.',
            'middlename.required' => 'Middle Name field is required.',
            'street.required' => 'Street field is required.',
            'barangay.required' => 'Barangay field is required.',
            'city.required' => 'City field is required.',
            'contactnumber.required' => 'Contact number field is required.',
            'password.required' => 'Password field is required.',
            'password_confirmation.required' => 'Confirm password field is required.',
        ]
    
    );
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\User
     */
    protected function create(array $data)
    {
        
        return User::create([
            'name' => $data['name'],
            'middlename' => $data['middlename'],
            'lastname' => $data['lastname'],
            'email' => $data['email'],
            'street' => $data['street'],
            'barangay' => $data['barangay'],
            'city' => $data['city'],
            'contactnumber' => $data['contactnumber'],
            'password' => Hash::make($data['password']),
        ]);
    }

    // ito din dagdag para redirect sa login
    public function register(Request $request)
{
    
    if($this->validator($request->all())->validate()){
        event(new Registered($user = $this->create($request->all())));
        $request->session()->flash('register','You may now log-in!');
        return redirect($this->redirectPath('/login'));
    }
    else{
        $request->session()->flash('registeration_failed','Registration failed. Please specify all needed information properly');
        return back();
    }
    

   
   

}
}
