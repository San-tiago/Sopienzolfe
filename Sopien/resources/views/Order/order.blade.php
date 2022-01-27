@extends('layouts.menu')

@section('content')
@if(Auth::user()->Account_Status == 'Deactivated')
        <div class="d-flex justify-content-center">
            <div class="alert alert-danger " role="alert">
                Your account have been deactivated because of too much cancelled orders
            </div>
        </div>
@else
<form action="{{url('/placeorder')}}" method="post">
@csrf
    @if($orders->isEmpty())
    <div class="w-100 d-flex justify-content-center pt-5 h-100">
        <div class="w-100 d-flex justify-content-center pt-5">
            <div class=>
                <img class="w-100 h-25" src="{{asset('images/sopien.jpg')}}"/>
                <p class="text-center font-weight-bold ">Your food cart is empty.</p>
                <div class="w-100 d-flex justify-content-center">
                <a href="/home" class="btn btn-common">Click here to order</a>
                </div>
            </div>
        </div>
    </div>
    @else
          <!-- Start Gallery -->  
          <div class="gallery-box">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="heading-title text-center">
                                <h2>Your Food Cart</h2>
                            </div>
                        </div>
                    </div>
                    <div class="tz-gallery">
                    <div><h3>Total: P <span id="gtotal"></span></h3></div>
                        <div class="row mb-5">
                        
                        @foreach($orders as $order)
                            <div class="col-sm-12 col-md-4 col-lg-4 mb-5"> 
                                <a class="lightbox">
                                    <img class="img-fluid" src="{{asset('images/'.$order->menu_image)}}" alt="Gallery Images">
                                </a>
                                <input type="hidden" value=" {{$order->id}}" name="rowid[]">
                                <strong><p>{{$order->menu_name}}</p></strong>
                                <div class="">
                                    <p class="font-weight-bold">Quantity: </p><input type="number" class="iquantity" value="{{$order->quantity}}" min="1" name="quantity[]" onchange='subTotal()'>
                                </div>
                                <div class="d-flex font-weight-bold"><p>Sub Total: P</p> <p class="card-text  itotal">{{$order->menu_price}}</p></div>
                                <div class="btn btn-danger" data-toggle="modal" data-target="#removeModal">Remove</div>
                                <input type="hidden" class="iprice" value="{{$order->menu_price}}">
                            </div>
                        
                        @endforeach
                    </div>

                    <div class="d-flex justify-content-between border-bottom mb-3">
                        <p class="text-secondary ml-5">Shipping Fee</p>
                        <p class="text-secondary mr-5">P 150</p>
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
                        <p class="text-secondary ml-5">Payment Type</p>
                        <p class="text-secondary mr-5">{{$user_address->payment_type}}</p>
                    </div>
                    <div class="d-flex justify-content-between border-bottom mb-3">
                        <p class="text-secondary ml-5">Delivery Address</p>
                        <p class="text-secondary mr-5">{{$user_address->receiveraddress}}</p>
                    </div>
                    @endforeach

                        @if($total > 0)
                            <div class="d-flex p-2 d-flex justify-content-center border my-5">
                                <h1 name="total" class="font-weight-bold">Total:{{$total + 150}}</h1>
                            </div>
                            

                        <button type="button" class="btn btn-primary w-100 d-flex p-2 d-flex justify-content-center mt-5" data-toggle="modal" data-target="#exampleModal">
                            Checkout
                        </button>
                        @else
                                    <div class="d-flex p-2 d-flex justify-content-center">
                                        <a href="/receiver_page">
                                            <button type="button" class="btn btn-primary">Click here to Create Order
                                            </button>
                                        </a>
                                    </div>
                               
                        @endif
                    </div>
                </div>
            </div>
            <!-- End Gallery -->



                                      
                                        
                                         <!-- Modal -->
                                <div class="modal fade" id="removeModal" tabindex="-1" role="dialog" aria-labelledby="removeModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel"></h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            Are you sure you want to remove {{$order->menu_name}}?
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                            <a href="{{url('order/delete/'.$order->id)}}"><button type="button" class="btn btn-primary">Yes</button></a>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                     
                    
                             
                    

                    <!-- Button trigger modal -->


                    <!-- Modal -->
                    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel"></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                                Are you sure do you want to checkout now?
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Confirm</button> 
                        </div>
                        </div>
                    </div>
                    </div>

</form>
          
                <script>
                    var gt = 0
                    var iprice = document.getElementsByClassName('iprice');
                    var iquantity = document.getElementsByClassName('iquantity');
                    var itotal = document.getElementsByClassName('itotal');
                    var gtotal = document.getElementById('gtotal');

                    function subTotal(){
                        gt= 0 
                        for(i=0;i<iprice.length;i++){

                            itotal[i].innerText = (iprice[i].value) * (iquantity[i].value)
                            gt = gt + (iprice[i].value) * (iquantity[i].value)
                        }
                        gtotal.innerText = gt + 150
                    }
                    subTotal()

                    function remove(){
                        alert("Order Removed Successfully!")
                    }
                </script>      
    @endif
@endif
@endsection