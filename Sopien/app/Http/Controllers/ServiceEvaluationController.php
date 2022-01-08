<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Menu;
use App\User;
use App\Order;
use App\Category;
use App\Message;
use App\CustomerReview;
use App\ReceiverDetails;
use App\Content;
use App\ContentTitle;
use App\TncContents;
use App\OpeningHour;
use App\ServiceEvaluation;
use Auth;
use DB;

class ServiceEvaluationController extends Controller
{
    //
    public function index(Request $request){   
        $uri = request()->segment(1);
        $contents = Content::orderBy('email')->get();
        $oh = OpeningHour::orderBy('id')->get();
        $email = auth::user()->email;
        $users = User::all();
        $message_count = db::table('messages')->where([
            'seen'=> 0,
            'from_id' => 1
            ])->count();

        $menus = Menu::all();
        $menus_count = count($menus);
        $categories = Category::orderBy('category')->get();
        /* $check = DB::table('receiver_details')
                ->where([
                    'fromemail' => Auth::user()->email,
                    ])
                ->latest()
                ->get(); */
        $new_transac = ReceiverDetails::where('fromemail',Auth::user()->email)->max('id');
          /*  $new_transac = DB::table('receiver_details')->where(
                            'id' => \DB::raw("(select max(`id`) from receiver_details)"),
                            'fromemail' => Auth::user()->email
                            )->get(); */
         $decline_messages_count = Message::where([
             'to_useremail'=> $email,
             'read_at'=> 0
             ])->count();
         $decline_messages = Message::where('to_useremail',$email)->orderBy('created_at','desc')->get();
         $message_count = db::table('messages')->where([
            'seen'=> 0,
            'from_id' => 1
            ])->count();
            $user = Auth::user()->email;
        $orders = Order::where([
            'email'=>$user,
            'status'=> ' ',
            ])->get(); 

         $cart = [];

         foreach($orders as $order){
            
           array_push($cart, $order->menu_name);
         }
       
        return view('CustomerReview.review',compact('menus','categories','users','new_transac','menus_count','decline_messages','decline_messages_count','message_count','uri','contents','oh','cart'));
    
    }

    public function add (Request $request,$id){
        ReceiverDetails::where('id', $id)->update(['transac_status'=> 1]);
        $star_rated = $request->input('product_rating');
        $user_id = $request->input('user_id');
        $comment = $request->input('comment');

        ServiceEvaluation::create([
            'user_id' => $user_id,
            'star_rated' => $star_rated,
            'comment' => $comment,
        ]);
        $request->session()->flash('rating','Thank you for rating our service!');
        return redirect('/home');
    }

}
