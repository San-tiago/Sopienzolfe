
@extends('layouts.menu')

@section('content')

@if(Auth::user()->Account_Status == 'Deactivated')
<div class="w-90 card text-center mb-5 mt-5 pb-5">
  <div class="card-header bg-danger">
     <p class="text-white fw-bold">Account Deactivated</p> 
  </div>
  <div class="card-body">
    <h5 class="card-title">FROM ADMIN</h5>
    <p class="card-text">Your account has been deactivated.Please contact us on .</p>
    <a href="#" class="btn btn-light ">sopienzolfe@gmail.com</a>
  </div>
  <div class="card-footer text-muted">
    
  </div>
</div>
@else
   <!-- Start Gallery -->
   <div class="gallery-box ">
              
    <!-- SIDE CART -->
        @if(Auth::user()->Order_Status == 'Ordering')
                 <div class=" d-sm-none d-lg-flex cart pr-2">
                   <div class="cart-container shadow ">
                       <div class="w-100 d-flex justify-content-center align-items-center cart-text pt-2">
                           <h5 class="font-weight-bold">Food Cart</h5>
                       </div>
                    @if($cart)
                        @foreach($orders as $order)
                        <div class=" px-3 py-3">
                                <div class="px-1">
                                    <img class="img-fluid w-100 h-100" src="{{asset('images/'.$order->menu_image)}}" alt="">
                                </div>
                                <div class="py-4">
                                    <strong><p class="h3">{{$order->menu_name}}</p></strong>
                                    <p class="h5"> <strong>Price: P{{$order->menu_price}}.00</strong></p>      
                                </div> 
                        </div>
                        @endforeach
                    @else
                        <div class="w-100 d-flex justify-content-center">
                            <div class="py-4">
                                <i class="fas fa-cart-plus"></i>
                            </div>
                        </div>
                        <div class="w-100 text-center">
                                <p>Your cart is empty</p>
                        </div>
                    @endif
                   </div>
                </div>
            @endif
    <!-- SIDE CART END-->    
                          
                            <div class="search w-100 mx-auto my-3">
                                <form action="/search" method="get" class="container">
                                    <div class="d-flex w-100">
                                        <input type="search" name="search" class="form-control" placeholder="Search Menu ...">
                                        <span><button type="submit" class="btn btn-common ">Search</button></span>
                                    </div>
                                </form>
                            </div>
                            @if(session('added_cart'))
                            <div class="drop-message add-to-cart text-center w-50 m-auto my-3 " role="alert">
                                    <p class="h5">Added to cart successfully!</p>
                            </div>
                            @endif
                            @if(session('receiverForm'))
                                <div class="drop-message text-center w-50 m-auto my-3" role="alert">
                                    <p class="h5">{{Session::get('receiverForm')}}</p>
                                </div>
                            @endif
                            @if(session('rating'))
                            <div class="drop-message text-center w-50 m-auto my-3" role="alert">
                                    <p class="h5">{{Session::get('rating')}}</p>
                                </div>
                            @endif
                            <div class=" container mx-auto">
                            @if($menus_count > 0) 
								
                            </div>
                            <div class="createorder_mobile text-center py-2">
                                    @if(Auth::user()->Order_Status == 'None' && $menus_count > 0)
										<div class="p-2 ">
											<h3>
											<a class="nav-link btn btn-common w-75 " href="{{url('/receiver_page')}}"  role="tab">Create Order</a>
											</h3>
										</div>
                                    @elseif(auth::user()->Order_Status == 'Pending' || auth::user()->Order_Status == 'Approved' || auth::user()->Order_Status == 'Processed' || auth::user()->Order_Status == 'On-Delivery')
                                        <div class="p-2 pr-6">
											<h3>
											<a class="btn btn-common w-75" href="{{url('/myorder')}}"  role="tab">Track Order</a>
											</h3>
										</div>
									@endif
                                </div>
                <div class="container menu-container">
                        <div class="w-100 ">
                              
							<div class="w-100 ">
                              
                                <div class=" d-flex py-3 w-100 mx-auto ">
                                   <div class="create_orderdesktop">
                                   @if(Auth::user()->Order_Status == 'None' && $menus_count > 0)
										<div class="p-2 ">
											<h3>
											<a class="nav-link btn btn-common w-100 " href="{{url('/receiver_page')}}"  role="tab">Create Order</a>
											</h3>
										</div>
                                    @elseif(auth::user()->Order_Status == 'Pending' || auth::user()->Order_Status == 'Approved' || auth::user()->Order_Status == 'Processed' || auth::user()->Order_Status == 'On-Delivery')
                                        <div class="p-2 pr-6">
											<h3>
											<a class="btn btn-common " href="{{url('/myorder')}}"  role="tab">Track Order</a>
											</h3>
										</div>
									@endif
                                   </div>
                                    <div class="p-2">
										<h3>
                                        @if($uri == 'home')
										<a class="nav-link border-bottom border-dark" href="{{url('/home')}}" role="tab">All</a>
                                        @else
                                        <a class="nav-link " href="{{url('/home')}}" role="tab">All</a>
                                        @endif
										</h3>
									</div>
									@foreach($categories as $category)
										<div class="p-2">
											<h3>
                                            @if($uri == '$category')
												<a class="nav-link border-bottom border-dark" href="/menu/{{$category->category}}">{{$category->category}}</a>
                                            @else
                                            <a class="nav-link" href="/menu/{{$category->category}}">{{$category->category}}</a>

                                            @endif
											</h3>
										</div>
									@endforeach
                                </div>
                                @else
                                    <div>
                                        <p class="display-4">No Result</p>
                                    </div>
								@endif
							</div>
                        </div>
                
                  
                </div>

                @if(Auth::user()->Order_Status == 'Ordering')
                <div class="menu_container">
                @else
                <div class="menu_container mx-auto">
                @endif
              
                                        @foreach($menus as $menu)
                                                    <div class="container col-sm-12 col-md-12 mb-5 pb-3 "> 
                                                       <div class="w-100">
                                                        <div class="menu_image_container">
                                                            <img class="img-fluid" src="{{asset('images/'.$menu->image)}}" alt="">
                                                        </div>
                                                        <div class="w-100 py-3">
                                                            <strong><p class="h2">{{$menu->food_name}}</p></strong>
                                                            <p class="card-text py-2">Description: {{$menu->description}}</p>
                                                            <p class="card-text h4"> <strong>Price: P{{$menu->price}}.00</strong></p>
                                                        </div>
                                                        <div class=" h-25">
                                                        <form action="{{url('/order')}}" method = "post" class="h-100">
                                                                @csrf
                                                                <div class="d-none">
                                                                @foreach($users as $user)
                                                                @if($user->email === Auth::user()->email)
                                                                <input type="hidden" value="{{$user->id}}" name = "user_id"><br>
                                                                @endif
                                                            @endforeach 
                                                                <input type="hidden" value ="{{ Auth::user()->email }}" name="email">
                                                                <input type="hidden" value = "{{$menu->food_name}}" name = "menu_name">
                                                        
                                                
                                                                <input type="hidden" value = "{{$menu->menu_category}}" name = "menu_category">
                                                                <input type="hidden" value = "{{$menu->description}}" name = "menu_description">

                                                                
                                                                <input type="hidden" value = "{{$menu->price}}" name = "menu_price">
                                                                <input type="hidden" value = "{{$menu->image}}" name = "menu_image">
                                                                <input type="hidden" value="{{$new_transac}}" name = "order_id">
                                                                <input type="hidden" value="{{$menu->id}}" name = "menu_id">
                                                                </div>
                                                                @if(Auth::user()->Order_Status == 'Ordering')
                                                                            <input type="hidden" class="form-control d-none" aria-label="Username" aria-describedby="basic-addon1" min="1" name = "quantity" value = "1"><br>
                                                                            <input type="submit" value = "Add to Food Cart" class="btn addToCartBtn" id="AddtoCart" >
                                                                  
                                                                @endif
                                                         

                                                            </form>
                                                        </div>
                                                       </div>
                                                    </div>
                                        @endforeach
                        </div>
                        <div class="container">
                                   
                                   <div class="w-100 d-flex justify-content-center">
                                           {{ $menus->links() }}
                                   </div>
                      
                   </div>
            </div>
            <!-- End Gallery -->


<script>
	/* function addtoCart(){
        alert("Add to cart successfully!")
    } */
</script>
@endif


@endsection



