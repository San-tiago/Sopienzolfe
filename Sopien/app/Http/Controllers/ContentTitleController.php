<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\ContentTitle;
use Auth;

class ContentTitleController extends Controller
{
    //
    public function addTitle(Request $request){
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
        return view ('admin.add_contentTitle',compact(
            'user_count','pending_count',
            'approved_count','inprocess_count',
            'Ondelivery_count','received_count',
            'receivedorder_count','cancelledorder_count',
            'pendingorder_count','adminmessage_count','uri'));
    }

    public function insert_contentTitle(Request $request){
        $request->get('title');
        $form_data = array(
          'title' => $request->get('title'),
       
      );
    
      ContentTitle::create($form_data);
      return redirect('/admin/content');
    }


    public function edit_contentTitle(Request $request, $id){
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
    
        $contentTitle = ContentTitle::where('id', $id)->get();
    
       return view('admin.edit_contenttitle',compact(
        'user_count','pending_count',
        'approved_count','inprocess_count',
        'Ondelivery_count','received_count',
        'receivedorder_count','cancelledorder_count',
        'pendingorder_count','adminmessage_count','uri','contentTitle'));
    
    }
    public function update_contentTitle(Request $request, $id){

        $title = ContentTitle::find($id);
        $title->update($request->all());
    
        return redirect('/admin/content')->with('title_content','Title Updated Successfuly!');
    }
}
