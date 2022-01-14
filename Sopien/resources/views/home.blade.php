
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
   <div class="gallery-box">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                           
                            @if(session('receiverForm'))
                                <div class="alert alert-success text-center w-50 m-auto" role="alert">
                                 {{Session::get('receiverForm')}}
                                </div>
                            @endif
                            @if(session('rating'))
                            <div class="d-flex justify-content-center alert alert-success" role="alert">
                                <h5>{{Session::get('rating')}}</h5>
                            </div>
                            @endif
                            <div class="w-100 d-flex justify-content-center py-4">
                                <form action="/search" method="get" class="w-75">
                                    <div class="d-flex w-100">
                                        <input type="search" name="search" class="form-control" placeholder="Search Menu ...">
                                        <span><button type="submit" class="btn btn-common ">Search</button></span>
                                    </div>
                                </form>
                            </div>
							<div class="d-flex flex-row justify-content-center mb-1 pt-1">
								@if($menus_count > 0) 
									@if(Auth::user()->Order_Status == 'None' && $menus_count > 0)
										<div class="p-2">
											<h3>
											<a class="nav-link btn btn-common " href="{{url('/receiver_page')}}"  role="tab">Create Order</a>
											</h3>
										</div>
                                    @elseif(auth::user()->Order_Status == 'Pending' || auth::user()->Order_Status == 'Approved' || auth::user()->Order_Status == 'Processed' || auth::user()->Order_Status == 'On-Delivery')
                                        <div class="p-2 pr-6">
											<h3>
											<a class="btn btn-common " href="{{url('/myorder')}}"  role="tab">Track Order</a>
											</h3>
										</div>
									@endif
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
                                @else
                                    <div>
                                        <p class="display-4">No Result</p>
                                    </div>
								@endif
							</div>
                        </div>
                    </div>
                    <div class="tz-gallery container">
                        @if(count($cart) == 0)
                                    <div class="row mb-5">
                                        @foreach($menus as $menu)
                                        
                                                    <div class="col-sm-12 col-md-4 col-lg-4 mb-5 h-25"> 
                                                        <div class="lightbox h-75">
                                                            <img class="img-fluid h-100" src="{{asset('images/'.$menu->image)}}" alt="">
                                                        </div>
                                                        <strong><p>{{$menu->food_name}}</p></strong>
                                                        <p class="card-text">Description: {{$menu->description}}</p>
                                                        <p class="card-text"> <strong>Price: P{{$menu->price}}</strong></p>
                                                        <form action="{{url('/order')}}" method = "post">
                                                                @csrf
                                                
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
                                                                
                                                                @if(Auth::user()->Order_Status == 'Ordering')
                                                                    <label> Quantity: </label><input type="number" class="form-control w-27" aria-label="Username" aria-describedby="basic-addon1" min="1" name = "quantity" value = "1"><br>
                                                                    <input type="submit" value = "Add to Food Cart" class="btn btn-primary" id="AddtoCart" onclick="addtoCart()">
                                                                @endif

                                                            </form>
                                                    </div>
                                        @endforeach
                                      
                                        </div> 
                                    <div class="w-100 d-flex justify-content-center">
                                            {{ $menus->links() }}
                                    </div>
                        @else
                            @foreach($cart as $cart)
                                
                            <div class="row mb-5">
                                    @foreach($menus as $menu)
                                            @if($cart != $menu->food_name)
                                                <div class="col-sm-12 col-md-4 col-lg-4 mb-5"> 
                                                    <a class="lightbox">
                                                        <img class="img-fluid "style="object-fit: cover; width:100%" src="{{asset('images/'.$menu->image)}}" alt="">
                                                    </a>
                                                    <strong><p>{{$menu->food_name}}</p></strong>
                                                    <p class="card-text">Description: {{$menu->description}}</p>
                                                    <p class="card-text"> <strong>Price: P{{$menu->price}}</strong></p>
                                                    <form action="{{url('/order')}}" method = "post">
                                                            @csrf
                                            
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
                                                            
                                                            @if(Auth::user()->Order_Status == 'Ordering')
                                                                <label> Quantity: </label><input type="number" class="form-control w-27" aria-label="Username" aria-describedby="basic-addon1" min="1" name = "quantity" value = "1"><br>
                                                                <input type="submit" value = "Add to Food Cart" class="btn btn-primary" id="AddtoCart" onclick="addtoCart()">
                                                            @endif

                                                        </form>
                                                </div>
                                            @else
                                            <div class="col-sm-12 col-md-4 col-lg-4 mb-5"> 
                                                    <a class="lightbox">
                                                        <img class="img-fluid "style="object-fit: cover; width:100%" src="{{asset('images/'.$menu->image)}}" alt="">
                                                    </a>
                                                    <strong><p>{{$menu->food_name}}</p></strong>
                                                    <p class="card-text">Description: {{$menu->description}}</p>
                                                    <p class="card-text"> <strong>Price: P{{$menu->price}}</strong></p>
                                                    <button class="btn btn-success" disabled>
                                                        Added to Cart
                                                    </button>
                                                </div>
                                            @endif
                                            @endforeach
                                        </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
            <!-- End Gallery -->


<script>
	function addtoCart(){
        alert("Add to cart successfully!")
    }
</script>
@endif


@endsection



