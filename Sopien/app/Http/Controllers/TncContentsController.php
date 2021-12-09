<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use DB;
use App\TncContents;
class TncContentsController extends Controller
{
    //
    public function viewContent(Request $request, $id){
    $contents = TncContents::where('title_id',$id)->get();
    $titleID = $id;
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
        return view ('admin.title_contents',compact(
            'user_count','pending_count',
            'approved_count','inprocess_count',
            'Ondelivery_count','received_count',
            'receivedorder_count','cancelledorder_count',
            'pendingorder_count','adminmessage_count','uri','titleID','contents'));
    }

    public function add_titleContent(Request $request, $id){
    $titleID = $id;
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
        return view ('admin.tnc_content',compact(
            'user_count','pending_count',
            'approved_count','inprocess_count',
            'Ondelivery_count','received_count',
            'receivedorder_count','cancelledorder_count',
            'pendingorder_count','adminmessage_count','uri','titleID'));
    }

    public function insert_tnccontent(Request $request){

        $form_data = array(
          'content' => $request->get('content'),
          'title_id' => $request->get('title_id'),
       
      );
      TncContents::create($form_data);
      $id = $request->get('title_id');
      return redirect('/admin/view-contents/'.$id);
    }

    public function edit_titlecontent(Request $request, $id){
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
    
        $titlecontent = TncContents::where('id', $id)->get();
    
       return view('admin.edit_titlecontent',compact(
        'user_count','pending_count',
        'approved_count','inprocess_count',
        'Ondelivery_count','received_count',
        'receivedorder_count','cancelledorder_count',
        'pendingorder_count','adminmessage_count','uri','titlecontent'));
    
    }

    public function update_titlecontent(Request $request, $id){

        $content = TncContents::find($id);
        $content->update($request->all());
    
        return redirect('/admin/content');
    }

    public function delete_titlecontent($id){
        $content = TncContents::find($id);
        $content -> delete();
        return back()->with('delete','Deleted Successfuly!');
    }
}
