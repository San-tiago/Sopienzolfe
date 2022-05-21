<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Menu;
use App\User;
use App\Order;
use App\Receipt;
use App\Category;
use App\Message;
use App\Gcash;
use App\Content;
use App\ContentTitle;
use App\ReceiverDetails;
use DB;
use PDF;
use Auth;
use App\OpeningHour;
use Storage;
use Carbon\Carbon;
use App\Notifications\UserNotification;
class AdminController extends Controller
{
    //
    public function __construct()
{
    $this->middleware('auth');
}

    public function reports(){
        $uri = request()->segment(2);

        $users = DB::table('users')->where('is_admin','==',0)->get();
        $receipts = DB::table('receipts')->paginate(7);
    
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
    
        $admin_id = auth::user()->id;
            $adminmessage_count = DB::table('messages')->where([
               'to_id' => $admin_id,
               'seen' => 0
           ])->count();
    
           $received_orders = Order::where([
            'status' => 'Received'
            ])->orderBy('email')->get();
            $userlist = User::orderBy("name")->paginate(10);
        return view('admin.reports',compact('users','userlist','received_orders','receipts','adminmessage_count','approved_count','pending_count','inprocess_count','Ondelivery_count','received_count','uri'));
    }
    public function index(Request $request){
          $uri = $request->path();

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
        return view ('admin.admin_dashboard',compact(
                        'user_count','pending_count',
                        'approved_count','inprocess_count',
                        'Ondelivery_count','received_count',
                        'receivedorder_count','cancelledorder_count',
                        'pendingorder_count','adminmessage_count','uri'));
    }

    public function menu(Request $request){
          $uri = $request->path();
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

        $admin_id = auth::user()->id;
        $adminmessage_count = DB::table('messages')->where([
            'to_id' => $admin_id,
            'seen' => 0
        ])->count();
        $category = Category::all();
        $menus = Menu::orderBy('food_name')->paginate(5);
        return view('admin.menu', compact(
            'menus',
            'adminmessage_count',
            'category',
            'pending_count','approved_count','inprocess_count','Ondelivery_count','received_count','uri'
            )
            
            );

        
    }
    public function orders(){
        $users = User::where('provider_id','=', null)->get();
        return view ('admin.order',[
            'users' => $users,
        ]);
    }

    // F I L T E R E D  O R D E R S / U S E R
    public function filtered_pendingorders(Request $request, $email){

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

        $admin_id = auth::user()->id;
        $adminmessage_count = DB::table('messages')->where([
            'to_id' => $admin_id,
            'seen' => 0
        ])->count();

        $details = ReceiverDetails::where('fromemail', $email)->latest('created_at')->first();
        //Order::where('email', $email)->get();
       
        $users = User::where([
            'Order_Status' => 'Pending',
            ])->get();
       $filtered_pendingorders = Order::where([
           'email'=> $email,
           'status'=> 'Pending'
           ])->get();
       $total_filtered_pendingorders = Order::where([
           'email'=> $email,
           'status'=> 'Pending'
           ])->sum('menu_price');
        $customer = User::where('email',$email)->get();
        return view('admin.filtered_pendingorders',compact('filtered_pendingorders',
        'adminmessage_count',
        'users','total_filtered_pendingorders',
        'details','pending_count','approved_count','inprocess_count','Ondelivery_count','received_count','customer','uri')); 
       
    }
    public function filtered_approveorders(Request $request,$email){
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

        $admin_id = auth::user()->id;
        $adminmessage_count = DB::table('messages')->where([
            'to_id' => $admin_id,
            'seen' => 0
        ])->count();
        $details = ReceiverDetails::where('fromemail', $email)->latest('created_at')->first();

        $users = User::where([
            'Order_Status' => 'Approved',
            ])->get();
       $filtered_approveorders = Order::where([
           'email'=> $email,
           'status'=> 'Approved'
           ])->get();
       $total_filtered_approveorders = Order::where([
           'email'=> $email,
           'status'=> 'Approved'
           ])->sum('menu_price');
        return view('admin.filtered_approveorders',compact('filtered_approveorders','adminmessage_count','users','total_filtered_approveorders','details','pending_count','approved_count','inprocess_count','Ondelivery_count','received_count','uri')); 
       
    }
    public function filtered_processorders(Request $request, $email){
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
        
        $admin_id = auth::user()->id;
        $adminmessage_count = DB::table('messages')->where([
            'to_id' => $admin_id,
            'seen' => 0
        ])->count();
        $details = ReceiverDetails::where('fromemail', $email)->latest('created_at')->first();

        $users = User::where([
         
            'Order_Status' => 'Processed',
            ])->get();
       $filtered_processorders = Order::where([
           'email'=> $email,
           'status'=> 'Processed'
           ])->get();
       $total_filtered_processorders = Order::where([
           'email'=> $email,
           'status'=> 'Processed'
           ])->sum('menu_price');
        return view('admin.filtered_processorders',compact('filtered_processorders','adminmessage_count','users','total_filtered_processorders','details','pending_count','approved_count','inprocess_count','Ondelivery_count','received_count','uri')); 
       
    }
    public function filtered_ondeliveryorders(Request $request,$email){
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

        $admin_id = auth::user()->id;
        $adminmessage_count = DB::table('messages')->where([
            'to_id' => $admin_id,
            'seen' => 0
        ])->count();

        $details = ReceiverDetails::where('fromemail', $email)->latest('created_at')->first();

        $users = User::where([
            'Order_Status' => 'On Delivery',
            ])->get();
       $filtered_ondeliveryorders = Order::where([
           'email'=> $email,
           'status'=> 'On Delivery'
           ])->get();
       $total_filtered_ondeliveryorders = Order::where([
           'email'=> $email,
           'status'=> 'On Delivery'
           ])->sum('menu_price');
        return view('admin.filtered_ondeliveryorders',compact('filtered_ondeliveryorders','adminmessage_count','users','total_filtered_ondeliveryorders','details','pending_count','approved_count','inprocess_count','Ondelivery_count','received_count','uri')); 
       
    }
    public function filtered_cancelledorders(Request $reques,$id){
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

        $admin_id = auth::user()->id;
        $adminmessage_count = DB::table('messages')->where([
            'to_id' => $admin_id,
            'seen' => 0
        ])->count();
        $filtered_cancelledorders = User::find($id)->orders()->where('status','Cancelled')->get();
        return view('admin.filtered_cancelledorders',compact('pending_count','adminmessage_count','approved_count','inprocess_count','Ondelivery_count','received_count','filtered_cancelledorders','uri')); 
       
    }

    public function filtered_receivedorders(Request $request,$id,$email){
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

        $admin_id = auth::user()->id;
        $adminmessage_count = DB::table('messages')->where([
            'to_id' => $admin_id,
            'seen' => 0
        ])->count();

         $order_history = ReceiverDetails::where([
            'fromemail' => $email,
            'transac_status' => 2
            ])->paginate(3);
        
        
         $filtered_receivedorders = Order::where([
                'email'=> $email,
                'status'=> 'Received'
            ])->get();

        $email = $email;

        
         /*  $filtered_receivedorders = User::find($id)->orders()->where('status','Received')->get();
          $total_filtered_receivedorders = User::find($id)->orders()->where('status','Received')->sum('menu_price'); */
     
        return view('admin.filtered_receivedorders',compact('pending_count','adminmessage_count','approved_count','inprocess_count','Ondelivery_count','received_count','order_history','uri','filtered_receivedorders','email')); 
       
    }

    //P R O C E S S I N G  O R D E R S !
    public function approvingorder(Request $request, $order_id,$email){
       
        User::where('email', $email)->update(['Order_Status'=>'Approve']);
        Order::where([
            'email'=>$email,
            'order_id'=>$order_id
            ])->when($email,function ($query,$email) {

            $query->where([
                'email' => $email,
                ])->whereNotIn('status',['Received','Cancelled','Declined'])->get();
                        })->update(['status'=>'Approved']);
         $status = 'Order Approved';

        User::find(1)->notify(new UserNotification($status));

        $note = $request->input('note');
         $user = ReceiverDetails::where([
            'fromemail' => $email,
            'transac_status' => 0,
            
            ])->update([
                'note' => $note,
            ]);

        return redirect('/admin/pendingorders');
      
        
        
    }
    public function update_estimatedtime(Request $request, $email){
       $start = $request->input('start_order_process');
       $end = $request->input('end_order_process');
        ReceiverDetails::where([
            'fromemail'=>$email,
    
            ])->latest()->update([
                'start_order_process' =>  $start,
                'end_order_process' => $end
            ]);
        return back();
    }
    public function processingorder($order_id,$email){
        User::where('email', $email)->update(['Order_Status'=>'Processed']);
        Order::where([
            'email'=>$email,
            'order_id'=>$order_id
            ])->when($email,function ($query,$email) {

            $query->where([
                'email' => $email,
                ])->whereNotIn('status',['Received','Cancelled'])->get();
                        })->update(['status'=>'Processed']);
            $status = 'Order In-process';
            User::find(1)->notify(new UserNotification($status));
        return redirect('/admin/approvedorders');
    }
    public function deliveringorder($order_id,$email){
        User::where('email', $email)->update(['Order_Status'=>'On Delivery']);
        Order::where([
            'email'=>$email,
            'order_id'=>$order_id
            ])->when($email,function ($query,$email) {

            $query->where([
                'email' => $email,
                ])->whereNotIn('status',['Received','Cancelled'])->get();
                        })->update(['status'=>'On Delivery']);
                        $status = 'Order On-delivery';
                        User::find(1)->notify(new UserNotification($status));
        return redirect('/admin/processedorders');    
    }
    public function receivingorder($id,$email){
        DB::table('users')->where('email',$email)->increment('completed_orders_count');
        User::where('email', $email)->update(['Order_Status'=>'None']);
        // kailangan mo mapasa yung receiver details id sa baba
        DB::table('receiver_details')->where('id',$id)->update(['transac_status' => 2]);
        Order::where([
            'email' => $email,
            'order_id' => $id,
            ])->when($email,function ($query,$email) {

            $query->where([
                'email' => $email,
                ])->whereNotIn('status',['Received','Cancelled'])->get();
                        })->update(['status'=>'Received']);
        $status = 'Order Received';
        User::find(1)->notify(new UserNotification($status));

 /*        date_default_timezone_set('Asia/Manila');
        $todayDate = Carbon::now()->format('Y-m-d H:i:s');
        dd($todayDate); */
        return redirect('/admin/ondeliveryorders');    
    }


    // F E T C H I N G  O R D E R S 

    public function approvedorders(Request $request){

         $uri = $request->path();
      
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
        
        DB::table('notifications')->where(['data->data' => 'Order Approved',
        'read_at' => null
        ])->update(['read_at'=>Carbon::now()]);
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

        $admin_id = auth::user()->id;
        $adminmessage_count = DB::table('messages')->where([
            'to_id' => $admin_id,
            'seen' => 0
        ])->count();
        $users = User::where([
            
            'Order_Status' => 'Approve',
            ])->get();
            $orders = ReceiverDetails::where('transac_status',0)->paginate(7);
       $approved_orders = Order::where([
            'status' => 'Approved'
            ])->get();
        return view('admin.approve_orders',compact('orders','adminmessage_count','approved_orders','users','pending_count','approved_count','inprocess_count','Ondelivery_count','received_count','uri'));
    }
    public function pendingorders(Request $request){
        //  $orders = User::find(1)->orders;
        //$user = Order::find(1)->users;
          $uri = $request->path();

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

        
        $admin_id = auth::user()->id;
        $adminmessage_count = DB::table('messages')->where([
            'to_id' => $admin_id,
            'seen' => 0
        ])->count();

        DB::table('notifications')->where(['data->data' => 'Pending Order',
            'read_at' => null
        ])->update(['read_at'=>Carbon::now()]);


        
        
         $users = User::where([
            
            'Order_Status' => 'Pending',
            ])->get();
             $orders = ReceiverDetails::where('transac_status',0)->paginate(10);
      $pending_orders = Order::where([
            'status' => 'Pending'
            ])->get(); 
     
        return view('admin.pending_orders',compact('pending_orders','adminmessage_count','orders','users','pending_count','approved_count','inprocess_count','Ondelivery_count','received_count','uri'));
    }
    public function processedorders(Request $request){

          $uri = $request->path();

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

        $admin_id = auth::user()->id;
        $adminmessage_count = DB::table('messages')->where([
            'to_id' => $admin_id,
            'seen' => 0
        ])->count();

        DB::table('notifications')->where(['data->data' => 'Order In-process',
        'read_at' => null
    ])->update(['read_at'=>Carbon::now()]);
        $users = User::where([
            
            'Order_Status' => 'Processed',
            ])->get();

    $orders = ReceiverDetails::where('transac_status',0)->paginate(7);

       $processed_orders = Order::where([
            'status' => 'Processed'
            ])->get();
        return view('admin.processed_orders',compact('processed_orders','orders','adminmessage_count','users','pending_count','approved_count','inprocess_count','Ondelivery_count','received_count','uri'));
    }
    public function ondeliveryorders(Request $request){
          $uri = $request->path();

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

        $admin_id = auth::user()->id;
        $adminmessage_count = DB::table('messages')->where([
            'to_id' => $admin_id,
            'seen' => 0
        ])->count();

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
        DB::table('notifications')->where(['data->data' => 'Order On-delivery',
        'read_at' => null
    ])->update(['read_at'=>Carbon::now()]);
        $users = User::where([
          
            'Order_Status' => 'On Delivery',
            ])->get();
        $orders = ReceiverDetails::where('transac_status',0)->paginate(7);
       $ondelivery_orders = Order::where([
            'status' => 'On Delivery'
            ])->get();
        return view('admin.ondelivery_orders',compact('ondelivery_orders','orders','adminmessage_count','users','pending_count','approved_count','inprocess_count','Ondelivery_count','received_count','uri'));
    }
    public function receivedorders(Request $request){
          $uri = $request->path();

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

       $admin_id = auth::user()->id;
       $adminmessage_count = DB::table('messages')->where([
           'to_id' => $admin_id,
           'seen' => 0
       ])->count();

        DB::table('notifications')->where(['data->data' => 'Order Received',
        'read_at' => null
        ])->update(['read_at'=>Carbon::now()]);
        
        $users = User::where('completed_orders_count', '>',0)->get();

        if(count($users) >= 5){
            $users = User::where('completed_orders_count', '>',0)->paginate(5);
        }
       $received_orders = Order::where([
            'status' => 'Received'
            ])->orderBy('email')->get();
        return view('admin.received_orders',compact('received_orders','adminmessage_count','users','pending_count','approved_count','inprocess_count','Ondelivery_count','received_count','uri'));
    }

    public function cancelledorders(Request $request){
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

        $admin_id = auth::user()->id;
        $adminmessage_count = DB::table('messages')->where([
           'to_id' => $admin_id,
           'seen' => 0
       ])->count();


       $users = User::where('cancelled_orders_count', '>',0)->get();
       $cancelled_orders = Order::where([
            'status' => 'Cancelled'
            ])->orderBy('menu_name')->get();
        
        return view('admin.cancelled_orders',compact('cancelled_orders','adminmessage_count','users','pending_count','approved_count','inprocess_count','Ondelivery_count','received_count','uri'));
    }

    public function sales(Request $request){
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

        $admin_id = auth::user()->id;
        $adminmessage_count = DB::table('messages')->where([
           'to_id' => $admin_id,
           'seen' => 0
       ])->count();


        //DAILY
        $orders_today = Order::whereDate('created_at',today())->where('status','Received')->get(); // orders today
       
       $totalsales_today = Order::whereDate('created_at',today())->where('status','Received')->sum('menu_price'); // total daily sales
        //MONTHLY
        $orders_month = Order::whereYear('created_at',now()->year)->whereMonth('created_at',now()->month)->where('status','Received')->get(); // orders in month
        $totalsales_monthly = Order::whereYear('created_at',now()->year)->whereMonth('created_at',now()->month)->where('status','Received')->sum('menu_price'); // total monthly sales
            
        //MENU
       $menus = Menu::orderBy('food_name')->get();
       /*  foreach($menus as $menu){
           $menu_id = $menu->id;
            $menu = Menu::find($menu_id)->menu()->where('status','Received')->sum('menu_price');
        } */

        if(count($orders_today) == 0){
            $orders_today = [
                'result' => 'No Order',
            ];
        }
       return view ('admin.sale',compact(
                                        'orders_today',
                                        'adminmessage_count',
                                        'orders_month',
                                        'totalsales_today',
                                        'totalsales_monthly',
                                        'menus',
                                        'pending_count','approved_count','inprocess_count','Ondelivery_count','received_count','uri'));

    }

    public function filtered_menusales(Request $request, $id){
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

        $admin_id = auth::user()->id;
        $adminmessage_count = DB::table('messages')->where([
           'to_id' => $admin_id,
           'seen' => 0
       ])->count();

        $menu = Menu::find($id);
        $menu_name = $menu['food_name'];
        $menusales_sum = Order::where([
            'menu_name' => $menu_name,
            'status' => 'Received'
            ])->sum('menu_price');
        $menusales = Order::where([
            'menu_name' => $menu_name,
            'status' => 'Received'
            ])->get();
       //  $menu_name = Menu::where('id',$id)->get('food_name');
       /*  $menu_details = Menu::where('id',$id)->get(); */
      
   
      return view('admin.filtered_menusales',compact('menusales_sum','menusales','adminmessage_count','pending_count','approved_count','inprocess_count','Ondelivery_count','received_count','uri')); 
    }

    // USER MANAGEMENT! 

    public function users(Request $request){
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
        
        $admin_id = auth::user()->id;
        $adminmessage_count = DB::table('messages')->where([
           'to_id' => $admin_id,
           'seen' => 0
       ])->count();

        $users = User::orderBy("name")->paginate(5);

        return view ('admin.user',compact('users','adminmessage_count','pending_count','approved_count','inprocess_count','Ondelivery_count','received_count','uri'));
    }

    public function deactivate_account($id){
        User::where('id', $id)->update(['Account_Status'=>'Deactivated']);
        return back();
    }
    public function activate_account($id){
        User::where('id', $id)->update(['Account_Status'=>'Active']);   
        return back();
    }

    public function view_summary(Request $request,$id,$email){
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

        $admin_id = auth::user()->id;
        $adminmessage_count = DB::table('messages')->where([
           'to_id' => $admin_id,
           'seen' => 0
       ])->count();


        $orders= Order::where([
           'email' => $email,
           'order_id' => $id,
           'status' => 'Received'
           ])->get();
       $total= Order::where([
           'order_id' => $id,
           'status' => 'Received'
           ])->sum('menu_price');
       return view('admin.view_summary',compact('orders','adminmessage_count','total','pending_count','approved_count','inprocess_count','Ondelivery_count','received_count','uri'));
   }


   public function decline_order(Request $request,$order_id,$email){

    DB::table('orders')
    ->where([
        'order_id' => $order_id,
        'email' => $email
    ])->update(['status' => 'Declined']);
    
    DB::table('users')
    ->where([
        'email' => $email
    ])
    ->update(['Order_Status' => 'None']);


    $message = $request->input('message');
    date_default_timezone_set('Asia/Manila');
    $date = Carbon::now()->toDateTimeString();

    DB::table('message')->insert(
        [
        'to_useremail' => $email, 
        'message' => $message,
        'created_at' => $date]
    );
    $request->session()->flash('adminmessage_sent','Message Sent!');
       //User::find($id)->notify(new UserNotification($message));

   //##########################################################################
// ITEXMO SEND SMS API - PHP - CURL-LESS METHOD
// Visit www.itexmo.com/developers.php for more info about this API
//##########################################################################
function itexmo($number,$message,$apicode,$passwd){

   
    $url = 'https://www.itexmo.com/php_api/api.php';
    $itexmo = array('1' => $number, '2' => $message, '3' => $apicode, 'passwd' => $passwd);
    $param = array(
        'http' => array(
            'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
            'method'  => 'POST',
            'content' => http_build_query($itexmo),
        ),
    );
    $context  = stream_context_create($param);
    return file_get_contents($url, false, $context);
}
//##########################################################################

    $this->validate($request, [
        'message' => 'required',
        
    ]);

    $contact_number = $request->input('contactnumber');
    $txtmessage = $request->input('message');   
    $api = "TR-ATANA055256_LK62W";
    $password = "j!ypaibre[";

   /*   $result = itexmo($contact_number,$txtmessage,$api,$password);
            if ($result == ""){
              "iTexMo: No response from server!!!
            Please check the METHOD used (CURL or CURL-LESS). If you are using CURL then try CURL-LESS and vice versa.	
            Please CONTACT US for help. ";	
            }
            else if ($result == 0){
            
                                

                        
                    
            } */
          /*   else{	
              "Error Num ". $result . " was encountered!";
            } */
       
    
    
    /* Message::create($request->all()); */
    return redirect('/admin/pendingorders');
   }
   public function receipts(Request $request){
      $uri = request()->segment(2);

    $users = DB::table('users')->where('is_admin','==',0)->get();
    $receipts = DB::table('receipts')->get();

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

    $admin_id = auth::user()->id;
        $adminmessage_count = DB::table('messages')->where([
           'to_id' => $admin_id,
           'seen' => 0
       ])->count();

    return view('admin.receipts',compact('users','receipts','adminmessage_count','approved_count','pending_count','inprocess_count','Ondelivery_count','received_count','uri'));
   }

   public function customer_receipts(Request $request,$user_id,$user_email)
   {
      $uri = request()->segment(2);

    $user = $user_email;
    $receipts = DB::table('receipts')->where('customer_id',$user_id)->orderby('created_at')->paginate(5);
    $admin_id = auth::user()->id;
        $adminmessage_count = DB::table('messages')->where([
           'to_id' => $admin_id,
           'seen' => 0
       ])->count();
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
    return view('admin.customer_receipts',compact('user','receipts','adminmessage_count','approved_count','pending_count','inprocess_count','Ondelivery_count','received_count','uri'));

   }

   public function view_receipt($receipt_name){
    $path = public_path('receipts/');
    $receiptname = $receipt_name;
    return response()->file($path.'/'.$receiptname);
   }

   public function generateReceipt(Request $request,$email,$id){
    $user = $email;
    $user_id = $id;
    $date = Carbon::now()->format('d-m-Y');
    $details =  DB::table('receiver_details')->where([
            ['transac_status','=','0'],
            ['fromemail','=', $email]
           ])->orderBy('created_at', 'desc')
           ->limit(1)->get();
/*      $details = DB::table('receiver_details')->where('fromemail',$email)->max('id')->get();
 */     $filtered_pendingorders = Order::where([
        'email'=> $email,
        'status'=> 'Pending'
        ])->get();
    $total_filtered_pendingorders = Order::where([
        'email'=> $email,
        'status'=> 'Pending'
        ])->sum('menu_price');

    $pdf = PDF::loadview('receipt',[
        'user' => $user,
        'filtered_pendingorders' => $filtered_pendingorders,
        'total_filtered_pendingorders' => $total_filtered_pendingorders,
        'details' => $details,
        'date' => $date
        ]);
   
    $path = public_path('receipts');
    $receipt_name = $date.'_'.$user.'receipt.pdf'; 

    /* DB::table('receipts')->insert(
        ['customer_id' => $user_id, 
        'receipt_name' => $receipt_name,
        'created_at' => $date
        ]
    );  */



    
     Receipt::firstOrCreate([
        'customer_id' => $user_id, 
        'receipt_name' => $receipt_name,
        
    ]); 

    $pdf->save($path.'/'.$receipt_name);
     $amount_paid = $request->input('amount_paid');
    User::where('id',$user_id)->update(['amount_paid' => $amount_paid]);
    
/*     return $pdf->stream($date.'_'.$user.'receipt.pdf', array("Attachment" => false));
 */    return $pdf->download($date.'_'.$user.'receipt.pdf');
     
       //return view('receipt',compact('filtered_pendingorders','total_filtered_pendingorders','user'));

   }


   public function viewPendingReceipt(Request $request,$email,$id){
    $user = $email;
    $user_id = $id;
    $date = Carbon::now()->format('d-m-Y');
    $details =  DB::table('receiver_details')->where([
            ['transac_status','=','0'],
            ['fromemail','=', $email]
           ])->orderBy('created_at', 'desc')
           ->limit(1)->get();
/*      $details = DB::table('receiver_details')->where('fromemail',$email)->max('id')->get();
 */     $filtered_pendingorders = Order::where([
        'email'=> $email,
        'status'=> 'Pending'
        ])->get();
    $total_filtered_pendingorders = Order::where([
        'email'=> $email,
        'status'=> 'Pending'
        ])->sum('menu_price');

    $pdf = PDF::loadview('receipt',[
        'user' => $user,
        'filtered_pendingorders' => $filtered_pendingorders,
        'total_filtered_pendingorders' => $total_filtered_pendingorders,
        'details' => $details,
        'date' => $date
        ]);
   
    $path = public_path('receipts');
    $receipt_name = $date.'_'.$user.'receipt.pdf'; 

    /* DB::table('receipts')->insert(
        ['customer_id' => $user_id, 
        'receipt_name' => $receipt_name,
        'created_at' => $date
        ]
    );  */



    
     Receipt::firstOrCreate([
        'customer_id' => $user_id, 
        'receipt_name' => $receipt_name,
        
    ]); 

    $pdf->save($path.'/'.$receipt_name);
     $amount_paid = $request->input('amount_paid');
    User::where('id',$user_id)->update(['amount_paid' => $amount_paid]);
    
    return $pdf->stream($date.'_'.$user.'receipt.pdf', array("Attachment" => false));
     
       //return view('receipt',compact('filtered_pendingorders','total_filtered_pendingorders','user'));

   }

   public function generateOrderHistory($email){
    $order_history = ReceiverDetails::where([   
       'fromemail' => $email,
       'transac_status' => 2
       ])->get();
   
   
    $filtered_receivedorders = Order::where([
           'email'=> $email,
           'status'=> 'Received'
       ])->get();
   $ho = null;
   $total =Order::where([
    'order_id' => $email,
    'status'=> 'Received'
    ])->sum('menu_price');
 /*   foreach($order_history as $order){
       $ho = Order::where([
           'order_id' => $order->id,
           'status'=> 'Received'
           ])->get();
       $total = Order::where([
               'order_id' => $order->id,
               'status'=> 'Received'
               ])->sum('menu_price');
   } */

       $pdf = PDF::loadview('pdfOrderHistory',[
           'order_history' => $order_history,
           'filtered_receivedorders' => $filtered_receivedorders,
           'email' => $email,
           'ho' => $ho,
           'total' => $total
           ]);
       $path = public_path('orderhistories');
       $orderhistory_name = $email.'_OH.pdf'; 

/*         $pdf->save($path.'/'.$orderhistory_name); */
       return $pdf->download($email.'_OH.pdf');
  }
   public function viewOrderHistory($email){
    $order_history = ReceiverDetails::where([   
       'fromemail' => $email,
       'transac_status' => 2
       ])->get();
   
   
    $filtered_receivedorders = Order::where([
           'email'=> $email,
           'status'=> 'Received'
       ])->get();
   $ho = null;
   $total =Order::where([
    'order_id' => $email,
    'status'=> 'Received'
    ])->sum('menu_price');
 /*   foreach($order_history as $order){
       $ho = Order::where([
           'order_id' => $order->id,
           'status'=> 'Received'
           ])->get();
       $total = Order::where([
               'order_id' => $order->id,
               'status'=> 'Received'
               ])->sum('menu_price');
   } */

       $pdf = PDF::loadview('pdfOrderHistory',[
           'order_history' => $order_history,
           'filtered_receivedorders' => $filtered_receivedorders,
           'email' => $email,
           'ho' => $ho,
           'total' => $total
           ]);
       $path = public_path('orderhistories');
       $orderhistory_name = $email.'_OH.pdf'; 

/*         $pdf->save($path.'/'.$orderhistory_name); */
return $pdf->stream($email.'_OH.pdf', array("Attachment" => false));

  }
   public function generateUserList(){
      $users = User::where([
        'is_admin' => 0,
        ])->get();
    
        $pdf = PDF::loadview('pdfUserList',[
            'users' => $users,
        
            ]);

        $path = public_path('userlist');
        $list = 'userlist.pdf'; 
  
/*         $pdf->save($path.'/'.$orderhistory_name); */
        return $pdf->download($list.'.pdf');
   }
   public function viewUserList(){
      $users = User::where([
        'is_admin' => 0,
        ])->get();
    
        $pdf = PDF::loadview('pdfUserList',[
            'users' => $users,
        
            ]);

        $path = public_path('userlist');
        $list = 'userlist.pdf'; 
  
/*         $pdf->save($path.'/'.$orderhistory_name); */
return $pdf->stream($list.'.pdf', array("Attachment" => false));

   }
   public function generateUserDetails($id){
      
      $user = User::where([
        'id' => $id,
        ])->get();
    
        $pdf = PDF::loadview('pdfUserDetails',[
            'user' => $user,
        
            ]);

        $path = public_path('userlist');
        $list = '_details.pdf'; 
        
        foreach($user as $detail){
             $detail->lastname;
        }
        $name = $detail->lastname .$list;

        return $pdf->download($name.'.pdf');
   }
   public function viewUserDetails($id){
      
      $user = User::where([
        'id' => $id,
        ])->get();
    
        $pdf = PDF::loadview('pdfUserDetails',[
            'user' => $user,
        
            ]);

        $path = public_path('userlist');
        $list = '_details.pdf'; 
        
        foreach($user as $detail){
             $detail->lastname;
        }
        $name = $detail->lastname .$list;

        return $pdf->stream($name.'.pdf', array("Attachment" => false));

   }
   public function userDetails(Request $request, $id){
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

    $admin_id = auth::user()->id;
    $adminmessage_count = DB::table('messages')->where([
       'to_id' => $admin_id,
       'seen' => 0
   ])->count();
    
   $user = User::where('id',$id)->get();

       return view('admin.userdetails',compact('user','adminmessage_count','approved_count','pending_count','inprocess_count','Ondelivery_count','received_count','uri'));
   }

   public function messages(){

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
       
    $admin = User::find(1);
    $admin_email = $admin->email;
   /*  $messages = Message::where('from_useremail','!=',$admin_email)->get();
    $null = Message::where('from_useremail','!=',$admin_email)->whereNull('read_at')->count(); */
    date_default_timezone_set('Asia/Manila');
    $date = Carbon::now()->toDateTimeString();
/*     Message::where('from_useremail','!=',$admin_email)->whereNull('read_at')->update(['read_at' => $date]);   
 */
   
    return view('admin.messages',compact('messages','pending_count','approved_count','inprocess_count','Ondelivery_count','received_count',' '));
   }


   public function gcash_config(Request $request){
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


      $gcash = Gcash::where('id',1)->get();


        return view('admin.gcash',compact(
            'user_count','pending_count',
            'approved_count','inprocess_count',
            'Ondelivery_count','received_count',
            'receivedorder_count','cancelledorder_count',
            'pendingorder_count','adminmessage_count','uri','gcash'));
   }

   public function gcash_store(Request $request){
       $request->validate([
        'gcash_contactnumber' => 'required',
        'gcash_image' => 'required|mimes:jpg,jpeg'

    ]);

        $image = $request->file('gcash_image');
        echo $new_name = rand() . '.' .$image->getClientOriginalExtension();
        $image->move(public_path('images'),$new_name);

         $form_data = array(
            'gcash_contactnumber' => $request->gcash_contactnumber,
            'gcash_image' => $new_name
        );
/*         Gcash::firstOrCreate($form_data);
 */       
        $gcash = new Gcash;
        
        $gcash->gcash_contactnumber = request('gcash_contactnumber');
        $gcash->gcash_image = $new_name;
        $gcash->save();
/*         dd($gcash);
 */
        return redirect('/admin/gcash');
   }


   public function gcash_update(Request $request,$id){
   
    $request->validate([
        'gcash_contactnumber' => 'required',
        'gcash_image' => 'required|mimes:jpg,jpeg'
    ]);

    
     $gcash = Gcash::find($id);
    echo $gcash->gcash_contactnumber =$request->input('gcash_contactnumber');
    echo $gcash->gcash_image=$request->input('gcash_image');
   
    
    if($request->hasFile('gcash_image')){
        $image = $request->file('gcash_image');
        $filename = rand() . '.' .$image->getClientOriginalExtension();
        $location = public_path('images/'.$filename);
        $image->move(public_path('images'),$filename);
        
        $oldimage = $gcash->gcash_image;
        $gcash->gcash_image = $filename;
        Storage::delete($oldimage);
    }

    $gcash->save();
    return redirect('/admin/gcash');

}


public function content(Request $request){
    $uri = request()->segment(2);
    $informations =  DB::table('contents')->get();
    $openinghours = DB::table('opening_hours')->get();

    $contentTitles = ContentTitle::all();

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



   return view('admin.content',compact(
    'user_count','pending_count',
    'approved_count','inprocess_count',
    'Ondelivery_count','received_count',
    'receivedorder_count','cancelledorder_count',
    'pendingorder_count','adminmessage_count','uri','informations','openinghours','contentTitles'));

}



public function opening_hours(Request $request){
    $uri = request()->segment(2);
    $openinghours = DB::table('opening_hours')->get();    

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

   return view('admin.opening_hours',compact(
    'user_count','pending_count',
    'approved_count','inprocess_count',
    'Ondelivery_count','received_count',
    'receivedorder_count','cancelledorder_count',
    'pendingorder_count','adminmessage_count','uri','openinghours'));

}

public function edit_opening_hours (){
    $uri = request()->segment(2);
    $openinghours = DB::table('opening_hours')->where('id',1)->get();    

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

   return view('admin.edit_openinghours',compact(
    'user_count','pending_count',
    'approved_count','inprocess_count',
    'Ondelivery_count','received_count',
    'receivedorder_count','cancelledorder_count',
    'pendingorder_count','adminmessage_count','uri','openinghours'));
}

public function pending_search(Request $request){
   
    $orders = ReceiverDetails::where('transac_status',0)
        ->where(function ($query) use ($request) {
            $search = $request->get('pending_search');
            $query-> where('order_number','like','%'.$search.'%');
            $query->orWhere('fromemail','like','%'.$search.'%');
        })->paginate(7);
    $uri = $request->path();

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

   
   $admin_id = auth::user()->id;
   $adminmessage_count = DB::table('messages')->where([
       'to_id' => $admin_id,
       'seen' => 0
   ])->count();

   DB::table('notifications')->where(['data->data' => 'Pending Order',
       'read_at' => null
   ])->update(['read_at'=>Carbon::now()]);


   
   
    $users = User::where([
       
       'Order_Status' => 'Pending',
       ])->get();
      

   return view('admin.pending_orders',compact('adminmessage_count','orders','users','pending_count','approved_count','inprocess_count','Ondelivery_count','received_count','uri'));
   
}
public function approved_search(Request $request){
   
    $orders = ReceiverDetails::where('transac_status',0)
        ->where(function ($query) use ($request) {
            $search = $request->get('approved_search');
            $query-> where('order_number','like','%'.$search.'%');
            $query->orWhere('fromemail','like','%'.$search.'%');
        })->paginate(7);
    $uri = $request->path();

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

   
   $admin_id = auth::user()->id;
   $adminmessage_count = DB::table('messages')->where([
       'to_id' => $admin_id,
       'seen' => 0
   ])->count();

   DB::table('notifications')->where(['data->data' => 'Pending Order',
       'read_at' => null
   ])->update(['read_at'=>Carbon::now()]);


   
   
    $users = User::where([
       
       'Order_Status' => 'Approve',
       ])->get();
      

   return view('admin.approve_orders',compact('adminmessage_count','orders','users','pending_count','approved_count','inprocess_count','Ondelivery_count','received_count','uri'));
   
}
public function processed_search(Request $request){
   
    $orders = ReceiverDetails::where('transac_status',0)
        ->where(function ($query) use ($request) {
            $search = $request->get('processed_search');
            $query-> where('order_number','like','%'.$search.'%');
            $query->orWhere('fromemail','like','%'.$search.'%');
        })->paginate(7);
    $uri = $request->path();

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

   
   $admin_id = auth::user()->id;
   $adminmessage_count = DB::table('messages')->where([
       'to_id' => $admin_id,
       'seen' => 0
   ])->count();

   DB::table('notifications')->where(['data->data' => 'Pending Order',
       'read_at' => null
   ])->update(['read_at'=>Carbon::now()]);


   
   
    $users = User::where([
       
       'Order_Status' => 'Processed',
       ])->get();
      

   return view('admin.processed_orders',compact('adminmessage_count','orders','users','pending_count','approved_count','inprocess_count','Ondelivery_count','received_count','uri'));
   
}
public function ondelivery_search(Request $request){
   
    $orders = ReceiverDetails::where('transac_status',0)
        ->where(function ($query) use ($request) {
            $search = $request->get('ondelivery_search');
            $query-> where('order_number','like','%'.$search.'%');
            $query->orWhere('fromemail','like','%'.$search.'%');
        })->paginate(7);
    $uri = $request->path();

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

   
   $admin_id = auth::user()->id;
   $adminmessage_count = DB::table('messages')->where([
       'to_id' => $admin_id,
       'seen' => 0
   ])->count();

   DB::table('notifications')->where(['data->data' => 'Pending Order',
       'read_at' => null
   ])->update(['read_at'=>Carbon::now()]);


   
   
    $users = User::where([
       
       'Order_Status' => 'On Delivery',
       ])->get();
      

   return view('admin.ondelivery_orders',compact('adminmessage_count','orders','users','pending_count','approved_count','inprocess_count','Ondelivery_count','received_count','uri'));
   
}
public function received_search(Request $request){
    $users = User::where(function ($query) use ($request) {
            $search = $request->get('received_search');
            $query-> where('name','like','%'.$search.'%');
            $query-> where('middlename','like','%'.$search.'%');
            $query-> where('lastname','like','%'.$search.'%');
            $query->orWhere('email','like','%'.$search.'%');
        })->paginate(7);
    $uri = $request->path();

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

   
   $admin_id = auth::user()->id;
   $adminmessage_count = DB::table('messages')->where([
       'to_id' => $admin_id,
       'seen' => 0
   ])->count();

   DB::table('notifications')->where(['data->data' => 'Pending Order',
       'read_at' => null
   ])->update(['read_at'=>Carbon::now()]);

   return view('admin.received_orders',compact('adminmessage_count','users','pending_count','approved_count','inprocess_count','Ondelivery_count','received_count','uri'));
   
}

public function proof(Request $request, $id){
    $date_delivered = $request->input('date_delivered');
    $time_delivered = $request->input('time_delivered');

    $request->validate([
        'date_delivered' => 'required',
        'time_delivered' => 'required',
        'image' => 'required|image:max:2048|mimes:jpg,jpeg'
    ]);

    $image = $request->file('image');
    $new_name = rand() . '.' .$image->getClientOriginalExtension();
    $image->move(public_path('images'),$new_name);

    
    ReceiverDetails::where('id',$id)->update([
     'proof' => $new_name,
     'time_delivered' =>  $time_delivered ,
     'date_delivered' =>  $date_delivered 
 ]);
    return back();
}
public function update_proof(Request $request, $id){

    $request->validate([
        'edit_time_delivered' => 'required',
        'edit_date_delivered' => 'required',
        'editimage' => 'required|image:max:2048|mimes:jpg,jpeg'
    ]);
    $time_delivered = $request->input('edit_time_delivered');
    $edit_date_delivered = $request->input('edit_date_delivered');

    $image = $request->file('editimage');
    $new_name = rand() . '.' .$image->getClientOriginalExtension();
    $image->move(public_path('images'),$new_name);
 /*    $form_data = array(
       
        'proof' => $new_name
    ); */
/*     $request->session()->flash('menu','Menu was created successfully!');
 */    ReceiverDetails::where('id',$id)->update([
     'proof' => $new_name,
     'time_delivered' =>  $time_delivered ,
     'date_delivered' =>  $edit_date_delivered 

 ]);
    return back();
}


public function viewReceipt(Request $request,$id,$email){

    $user =  DB::table('receiver_details')->where('id',$id)
           ->get();

    $total= Order::where([
        'order_id' => $id,
        'status'=> 'Received',
        'email'=> $email,  
        ])->sum('menu_price');

        $order_history = ReceiverDetails::where([ 
            'fromemail'=> $email,  
            'id' => $id,
            ])->get();
        
        
         $filtered_receivedorders = Order::where([
             
                'email'=> $email,
                'status'=> 'Received'
            ])->get();
    $pdf = PDF::loadview('vieworderdetails',[
        'details' => $user,
        'total' => $total,
        'order_history' => $order_history,
        'filtered_receivedorders' => $filtered_receivedorders,
        ]);
   
    $path = public_path('receipts');
    $receipt_name = $id.'detailed_receipt.pdf'; 

    /* DB::table('receipts')->insert(
        ['customer_id' => $user_id, 
        'receipt_name' => $receipt_name,
        'created_at' => $date
        ]
    );  */

    
    return $pdf->stream($id.'detailed_receipt.pdf', array("Attachment" => false));;
     

   }

}
