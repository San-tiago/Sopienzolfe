<?php

namespace App\Http\Controllers;
use App\ReceiverDetails;
use Illuminate\Http\Request;

class RiderController extends Controller
{
    //

   public function update(Request $request, $id){

   
    
    $request->validate([
        'delivery_platform' => [ 'required','string'],
        'rider_name' => [ 'required','string'],
        'rider_contactnumber' => ['required', 'string','min:13','max:13'],
    ],
    [
        'rider_contactnumber.min' => 'The contact number must be 11 digits number',
    ]
);

     ReceiverDetails::where('id',$id)->update([
        'delivery_platform' => $request->input('delivery_platform'),
        'rider_name' => $request->input('rider_name'),
        'rider_contactnumber' => $request->input('rider_contactnumber'),
    ]); 

return back();
   }


}
