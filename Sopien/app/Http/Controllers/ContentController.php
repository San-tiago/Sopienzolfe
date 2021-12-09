<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\OpeningHour;
use App\Content;
use DB;
use Auth;
class ContentController extends Controller
{
    //


    public function add_content(Request $request){
      $uri = request()->segment(2);
     $approved_count = DB::table('notifications')
     ->where([
         'data->data' => 'Order Approved',
         'read_at' => null
         ])
     ->count();
      $pending_count = DB::table('notifications')
     ->where([
         'data->data' => 'Pending Order',
         'read_at' => null
         ])
     ->count();
      $inprocess_count = DB::table('notifications')
     ->where([
         'data->data' => 'Order In-process',
         'read_at' => null
         ])
     ->count();
      $Ondelivery_count = DB::table('notifications')
     ->where([
         'data->data' => 'Order On-delivery',
         'read_at' => null
         ])
     ->count();
      $received_count = DB::table('notifications')
     ->where([
         'data->data' => 'Order Received',
         'read_at' => null
         ])
     ->count();
      $receivedorder_count = DB::table('receiver_details')
     ->where([
         'transac_status' => 1
         ])
     ->count();
      $cancelledorder_count = DB::table('receiver_details')
     ->where([
         'transac_status' => 'Cancelled'
         ])
     ->count();
      $pendingorder_count = DB::table('receiver_details')
     ->where([
         'transac_status' => 'Pending'
         ])
     ->count();
      $user_count = DB::table('users')
     ->count();
     
     
     $admin_id = auth::user()->id;
     $adminmessage_count = DB::table('messages')->where([
         'to_id' => $admin_id,
         'seen' => 0
     ])->count();
  
     return view('admin.add_content',compact(
      'user_count','pending_count',
      'approved_count','inprocess_count',
      'Ondelivery_count','received_count',
      'receivedorder_count','cancelledorder_count',
      'pendingorder_count','adminmessage_count','uri'));
  
  }

  public function insert_content(Request $request) {
    $request->get('email');
    $form_data = array(
      'email' => $request->get('email'),
      'phone_no' => $request->get('phone_no'),
      'location' => $request->get('location'),
  );

  Content::create($form_data);
  return redirect('/admin/content');
  }



  public function edit_content(Request $request){
    $uri = request()->segment(2);
   $approved_count = DB::table('notifications')
   ->where([
       'data->data' => 'Order Approved',
       'read_at' => null
       ])
   ->count();
    $pending_count = DB::table('notifications')
   ->where([
       'data->data' => 'Pending Order',
       'read_at' => null
       ])
   ->count();
    $inprocess_count = DB::table('notifications')
   ->where([
       'data->data' => 'Order In-process',
       'read_at' => null
       ])
   ->count();
    $Ondelivery_count = DB::table('notifications')
   ->where([
       'data->data' => 'Order On-delivery',
       'read_at' => null
       ])
   ->count();
    $received_count = DB::table('notifications')
   ->where([
       'data->data' => 'Order Received',
       'read_at' => null
       ])
   ->count();
    $receivedorder_count = DB::table('receiver_details')
   ->where([
       'transac_status' => 1
       ])
   ->count();
    $cancelledorder_count = DB::table('receiver_details')
   ->where([
       'transac_status' => 'Cancelled'
       ])
   ->count();
    $pendingorder_count = DB::table('receiver_details')
   ->where([
       'transac_status' => 'Pending'
       ])
   ->count();
    $user_count = DB::table('users')
   ->count();
   
   
   $admin_id = auth::user()->id;
   $adminmessage_count = DB::table('messages')->where([
       'to_id' => $admin_id,
       'seen' => 0
   ])->count();

    $contents = DB::table('contents')->get();

   return view('admin.edit_content',compact(
    'user_count','pending_count',
    'approved_count','inprocess_count',
    'Ondelivery_count','received_count',
    'receivedorder_count','cancelledorder_count',
    'pendingorder_count','adminmessage_count','uri','contents'));

}

public function update_content(Request $request){
    $oh = Content::find(1);
    $oh->update($request->all());

    return redirect('/admin/content')->with('business_info','Updated Successfuly!');
}



  
}
