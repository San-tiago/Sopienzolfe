@extends('layouts.menu')

@section('content')
    <!-- Order Status -->

	@if($paymenttype['transac_status'] == 2)  
    <div class="gallery-box">
                <div class="container h-100">
                    <div class="row pt-5">
                        <div class="col d-flex justify-content-center">
                            <div class="w-100">
                                <div class="w-100 text-center">
                                    <h3 class="font-weight-bold h3">Delivery Proof</h3>
                                    <p class="font-weight-semibold h6">Your order has been delivered!</p>
                                </div>
                                <div>
                                    <img class="img-fluid" src="{{asset('images/'.$paymenttype['proof'])}}" alt="Gallery Images">
                                </div>
                            </div>
                        </div>
                     
        
                        <div class="w-100 col">
                            <div class="">
                                <div class="w-100 ">
                                 <div class="w-100 d-flex justify-content-center align-item-center">
                                        <img class="w-50" src="{{asset('images/sopien.jpg')}}"/>
                         
                                </div>
                                <div class="text-center">
                                    <p class="font-weight-bold text-uppercase h5">How are we doing?</p>
                                    <p>Your reviews keep our service even better.</p>
                                </div>
                            </div>
                           <form action="{{url('/add-rating/'.$paymenttype['id'])}}" method="post" class="w-100">
                                    @csrf
                                    <div class="rating-css">
                                            <div class="star-icon">
                                                <input type="radio" value="1" name="product_rating" checked id="rating1">
                                                <label for="rating1" class="fa fa-star"></label>
                                                <input type="radio" value="2" name="product_rating" id="rating2">
                                                <label for="rating2" class="fa fa-star"></label>
                                                <input type="radio" value="3" name="product_rating" id="rating3">
                                                <label for="rating3" class="fa fa-star"></label>
                                                <input type="radio" value="4" name="product_rating" id="rating4">
                                                <label for="rating4" class="fa fa-star"></label>
                                                <input type="radio" value="5" name="product_rating" id="rating5">
                                                <label for="rating5" class="fa fa-star"></label>
                                            </div>
                                            <input type="hidden" name="user_id" value="{{ Auth::id()}}">
                                        </div>
                                    <div class="w-100"> 
                                            <div class=" w-100 px-4">
                                                    <textarea type="text" placeholder="Comment ..." class="w-100 py-3 px-2" name="comment"></textarea>
                                            </div>
                                    </div>
                                        <div class="d-flex justify-content-center align-item-center ">
                                            <div class="px-2">
                                                <a href="/home" class="btn btn-common">Later</a>
                                            </div>
                                            <div class="px-2">
                                                <button class="btn btn-common" type="submit">Submit</button>
                                            </div>
                                        </div>
                           </form>
                        </div>
                    </div>
                </div>
    @endif
@if(auth::user()->Order_Status !== 'Ordering' && auth::user()->Order_Status !== 'None')
    <div class="cart pr-2">
    @foreach($orders as $order)
    @endforeach
        <div class="orderstatus-container shadow rounded">
            <div class="w-100 d-flex justify-content-center align-items-center cart-text pt-2">
                <h5 class="font-weight-bold">Order Details</h5>
            </div>
            <div class="pt-5">
                            <div class="w-100 d-flex justify-content-between ">
                                <p class="text-secondary ml-3">Shipping Fee</p>
                                <p class="text-secondary mr-3">P 150</p>
                            </div>
                           
                            @foreach($user_form as $user_address)
                                    <div class="d-flex justify-content-between w-100">
                                        <p class="text-secondary ml-3">Order Number</p>
                                        <p class="text-secondary mr-3">{{$user_address->order_number}}</p>
                                    </div>
                                    <div class="d-flex justify-content-between w-100">
                                        <p class="text-secondary ml-3">Delivery Date</p>
                                        <p class="text-secondary mr-3">{{date('m/d/Y h:i a', strtotime($user_address->delivery_date ))}}</p>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between w-100">
                                        <p class="text-secondary ml-3">Payment Type</p>
                                        <p class="text-secondary mr-3">{{$paymenttype['payment_type']}}</p>
                                    </div>
                                    <div class="d-flex justify-content-between w-100">
                                        <p class="text-secondary ml-3">Delivery Address</p>
                                        <p class="text-secondary mr-3">{{$user_address->receiveraddress}}</p>
                                    </div>
                            @endforeach
                            <div>
                                
                           
                            </div>
                            <div class="px-3">
                                <h3 class="font-weight-bold">
                                    Total: P <span>  {{$orders_sum + 150}}</span>
                                </h3>
                            </div>
                            <div class="d-flex p-2 d-flex justify-content-center" >
                    @if(Auth::user()->Order_Status == 'Pending')   
                        <!-- Button payment modal -->
                        <div class=""d-flex flex-col w-100>
                            <button type="button" class="btn btn-common w-100 my-2" data-toggle="modal" data-target="#exampleModal">
                                Pay Here
                            </button> 
                            <!-- Button trigger modal -->
                            <button type="button" class="btn btn-danger w-100" data-toggle="modal" data-target="#cancelModal">
                            Cancel Orders
                            </button>
                        </div>
                    @endif
            </div>
                        </div>  
        </div>
    </div>
    <div class="gallery-box status-container">
               
		<div class="container w-100 ">
			<div class="row">
				<div class="col-lg-12">
					<div class="py-4 text-center">
						<h2 class="h1">Order Status</h1>
					
					</div>
				</div>
			</div>
			<div class="container w-100">
        <div class="table-bordered d-lg-flex justify-content-around shadow-sm p-3 mb-3 bg-white rounded flex-nowrap w-100">
         <div class="status">
            @if(Auth::user()->Order_Status == 'Pending' || Auth::user()->Order_Status == 'Approve' || Auth::user()->Order_Status == 'Processed' || Auth::user()->Order_Status == 'On Delivery' )
            <div class="d-flex justify-content-center">
                    <div class="">
                        <div class="d-flex justify-content-center py-2 ">
                            <i class="fas fa-check-circle text-success fa-2x" style="width: 500px height: 500px" ></i>
                        </div>
                        <div class="d-flex justify-content-center">
                            <button style="cursor:context-menu;" class="btn btn-common ">Pending</button>
                        </div>
                        <div class="py-2">
                            <p>Your order is placed successfully</p>
                        </div>
                    
                    </div>
            </div>
            @else
                <button style="cursor:none;" class="btn btn-secondary">Pending</button>
            @endif
        </div>
        <div class="status">
            @if(Auth::user()->Order_Status == 'Approve' || Auth::user()->Order_Status == 'Processed' || Auth::user()->Order_Status == 'On Delivery' )
            <div class="d-flex justify-content-center">
                    <div>
                        <div class="d-flex justify-content-center py-2 ">
                            <i class="fas fa-check-circle text-success fa-2x"></i>
                        </div>
                        <div class="d-flex justify-content-center">
                            <button  style="cursor:context-menu;" class="btn btn-common ">Approved</button>
                        </div>
                        <div class="py-2 text-center">
                            <p>Your order has been approved by the admin</p>
                        </div>
                    
                    </div>
            </div>
            @else
                <div class="d-flex justify-content-center">
                        <div>
                            <div class="d-flex justify-content-center py-2 ">
                            <i class="fas fa-times-circle fa-2x"></i>
                            </div>
                            <div class="d-flex justify-content-center">
                                <button  style="cursor:context-menu;"class="btn btn-secondary ">Approved</button>
                            </div>
                            <div class="py-2 text-center">
                                <p>Your order has been approved by the admin</p>
                            </div>
                        
                        </div>
                </div>
            @endif
         </div>
        <div class="status">
            @if(Auth::user()->Order_Status == 'Processed' || Auth::user()->Order_Status == 'On Delivery' )
                <div class="d-flex justify-content-center">
                        <div>
                            <div class="d-flex justify-content-center py-2 ">
                                <i class="fas fa-check-circle text-success fa-2x"></i>
                            </div>
                            <div class="d-flex justify-content-center">
                                <button  style="cursor:context-menu;"class="btn btn-common ">In-Process</button>
                            </div>
                            <div class="py-2 text-center">
                                <p>Your order is being processed</p>
                            </div>
                        
                        </div>
                </div>
            @else
                <div class="d-flex justify-content-center">
                            <div>
                                <div class="d-flex justify-content-center py-2 ">
                                <i class="fas fa-times-circle fa-2x"></i>
                                </div>
                                <div class="d-flex justify-content-center">
                                    <button  style="cursor:context-menu;"class="btn btn-secondary ">In-Process</button>
                                </div>
                                <div class="py-2 text-center">
                                    <p>Your order is being processed</p>
                                </div>
                            
                            </div>
                    </div>
            @endif
        </div>
        <div class="status">
            @if(Auth::user()->Order_Status == 'On Delivery' )
            <div class="d-flex justify-content-center">
                        <div>
                            <div class="d-flex justify-content-center py-2 ">
                                <i class="fas fa-check-circle text-success fa-2x"></i>
                            </div>
                            <div class="d-flex justify-content-center">
                                <button style="cursor:context-menu;"class="btn btn-common ">On-Delivery</button>
                            </div>
                            <div class="py-2 text-center">
                                <p>Your order is on the way</p>
                            </div>
                        
                        </div>
                </div>
            @else
            <div class="d-flex justify-content-center">
                            <div>
                                <div class="d-flex justify-content-center py-2 ">
                                <i class="fas fa-times-circle fa-2x"></i>
                                </div>
                                <div class="d-flex justify-content-center">
                                    <button  style="cursor:context-menu;" class="btn btn-secondary ">On-Delivery</button>
                                </div>
                                <div class="py-2 text-center">
                                <p>Your order is on the way</p>
                                </div>
                            
                            </div>
                    </div>
            @endif
             
        </div>
    </div>
@endif
@if(Auth::user()->Order_Status == 'Processed' )

        @if($paymenttype['start_order_process'])
            <div>
            <h5 class="h3">Estimated Time Process</h5>

                        <div class="table">
                        <label for="" class="text-secondary">Order Process Start</label>
                        <input 
                        type="datetime-local" 
                        name="start_order_process" 
                        value ="{{$paymenttype['start_order_process']}}"
                        class="px-1"
                        readonly> 
                      </div>
                      <div>
                        <label for="" class="text-secondary">Order Process End</label>
                        <input 
                        type="datetime-local" 
                        value ="{{$paymenttype['end_order_process']}}"
                        class="px-1"
                        name="start_order_process" readonly> 
                      </div>
            </div>
        @endif
@endif

        @if($paymenttype['note'] && $paymenttype['transac_status'] == 0)
        <div class="alert alert-warning w-50 " role="alert">
            Note: {{$paymenttype['note']}}
        </div>
        @endif
		</div>
	</div>
    <!-- Order Status -->
   
    

<!-- Start Gallery -->
	<div class="gallery-box">
		<div class="container">
			<div class="tz-gallery">
				<div class="row ">
    @if(!$orders->isEmpty())
                    @foreach($orders as $order)
                        <div class=" col-sm-12 col-md-3 col-lg-4">
                            <div class="px-2" >
                                <img class="img-fluid" src="{{asset('images/'.$order->menu_image)}}" alt="Gallery Images" style=" object-fit: cover !important;
        object-position:  !important;
        height:100% !important;
        width: 100% !important;">
                            </div>
                            <div class="w-100 py-2 ">
                                <strong><p class="h3">{{$order->menu_name}}</p></strong>
                                <p class="card-text">Qty: {{$order->quantity}}</p>
                                <p class="card-text"> <strong>Sub Total: P {{$order->menu_price}}</strong></p>
                                </div>
                        </div>
                    @endforeach
               
				</div>
               
			</div>
           
		</div>
	    </div>  
        
                   <!--  <div class="d-flex justify-content-between border-bottom mb-3">
                        <p class="text-secondary ml-5">Payment Type</p>
                        <p class="text-secondary mr-5">{{$paymenttype['payment_type']}}</p>
                    </div>
                    <div class="d-flex justify-content-between border-bottom mb-3">
                        <p class="text-secondary ml-5">Shipping Fee</p>
                        <p class="text-secondary mr-5">P{{150}}</p>
                    </div>

                    <div class="d-flex justify-content-between border-bottom mb-3">
                        <p class="text-secondary ml-5">Order Time</p>
                        <p class="text-secondary mr-5">{{date('m/d/Y h:i:s a', strtotime($order->created_at))}}</p>
                    </div>

                    <div class="d-flex justify-content-between border-bottom mb-3">
                        <p class="text-secondary ml-5">Ship Date</p>
                        <p class="text-secondary mr-5">{{date('m/d/Y', strtotime($order->created_at. '+3 days'))}}</p>
                    </div>

                    @foreach($user_form as $user_address)
                    <div class="d-flex justify-content-between border-bottom mb-3">
                        <p class="text-secondary ml-5">Order Number</p>
                        <p class="text-secondary mr-5">{{$user_address->order_number}}</p>
                    </div>
                    <div class="d-flex justify-content-between border-bottom mb-3">
                        <p class="text-secondary ml-5">Delivery Address</p>
                        <p class="text-secondary mr-5">{{$user_address->receiveraddress}}</p>
                    </div>
                    @endforeach
       
        <div class="d-flex p-2 d-flex justify-content-center  my-5">
                                <h1 name="total" class="font-weight-bold">Total: P {{$orders_sum + 150}}</h1>
        </div> -->
      
	<!-- End Gallery -->
    

  
    @endif


    
   <!--  <div class="d-flex p-2 d-flex justify-content-center" >
                    @if(Auth::user()->Order_Status == 'Pending')   
                
                            <button type="button" class="btn btn-common mr-3" data-toggle="modal" data-target="#exampleModal">
                            Pay Here
                            </button> 
                   
                        <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#cancelModal">
                        Cancel Orders
                        </button>

                    @endif
            </div> -->

        @if(!$orders->isEmpty())
                            <!-- Cancel Order Modal -->
                    <div class="modal fade" id="cancelModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel"></h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                Do you want to cancel your order?
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <a href="{{url('/cancel-order/'.Auth::user()->email.'/'.$order->order_id)}}"><button type="button" class="btn btn-primary">Confirm</button> </a>
                            </div>
                            </div>
                        </div>
                    </div>
        @endif

              

                    <!-- Modal -->
                    <div class="modal fade w-   100" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog " role="document">
                        <div class="modal-content w-100">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Payment</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body d-flex justify-content-center w-100">
                            <div class="card" style="width: 18rem;">
                            @foreach($gcash as $gcash)

                                <img class="card-img-top" src="{{asset('../images/'.$gcash->gcash_image)}}" alt="Card image cap">
                                <p class="card-text align-self-center pt-2">or on this number below</p>
<!--                            <h2 id="gcash_number" class="card-text align-self-center" value="+6399999999">+6399999999</h2>
 -->                            <input type="text" value="{{$gcash->gcash_contactnumber}}" id="myInput" class="text-center rounded border border-info font-weight-bold" readonly>
                            @endforeach
                                <button type="button" class="btn btn-info mb-3" onclick="myFunction()">Copy</button>
                                <p class="card-text align-self-center p-md-3" mt-3>After sending the payment, just wait for the approval of your order. Thank you!</p>

                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                        </div>
                    </div>
                    </div>



<script>
function myFunction() {
  var copyText = document.getElementById("myInput");
  copyText.select();
  copyText.setSelectionRange(0, 99999)
  document.execCommand("copy");
  alert("Copied the text: " + copyText.value);
  
}
</script>
</div>
@endsection
