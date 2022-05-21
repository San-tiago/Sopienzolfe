<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Nunito:200,600" rel="stylesheet">
        <link href="{{ asset('css/home.css') }}" rel="stylesheet">
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

        <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">   
    <script src="https://kit.fontawesome.com/114bfafc96.js" crossorigin="anonymous"></script>
   
    <!-- Mobile Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
 
     <!-- Site Metas -->
    <title>Sopienzolfe</title>  
    <meta name="keywords" content="">
    <meta name="description" content="">
    <meta name="author" content="">

    <!-- Site Icons -->
    <link rel="shortcut icon" href="{{asset('images/favicon.ico')}}" type="image/x-icon">
    <link rel="apple-touch-icon" href="{{asset('images/apple-touch-icon.png')}}">

    <!-- Bootstrap CSS {{asset('')}}-->
    <link rel="stylesheet" href="{{asset('css/bootstrap.min.css')}}">    
	<!-- Site CSS -->
    <link rel="stylesheet" href="{{asset('css/style.css')}}">    
    <!-- Responsive CSS -->
    <link rel="stylesheet" href="{{asset('css/responsive.css')}}">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{asset('css/custom.css')}}">

    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->


    </head>
    <style>
            .drop-message{
                background-color: #f6993f;
                color: white;
                border-radius: 8px;
                padding: 15px;
                margin: 1rem 0;
                animation-name: drop;
                animation-duration: 0.8s;
                transition: all .5s ease;
                
            }
            @keyframes drop {
                from {
                    opacity: 0;
                    transform: translateY(-20px);
                
                }
                to {
                    opacity: 1;
                    transform: translateY(0px);
                }
            }
			.order-items{
                display: grid;
            }
            .cart{
                width: 100%;
                max-height: 100vh;
                display: flex;
                justify-content: flex-end;
                overflow-y: auto;
                }
            .cart-container{
                z-index: 2;
                position: fixed;
                background-color: white;
                width: 22%;
                overflow-x: hidden;
                overflow-y: auto;
                height: 41rem;
                margin-top: 4rem;
                padding: 1rem 0;
                
            }
            .orderdetail-container{
                z-index: 2;
                position: fixed;
                background-color: white;
                width: 30%;
                overflow-x: hidden;
                overflow-y: auto;
                height: 34rem;
                margin-top: 4rem;
                
            }
            .cart-container h5{
            font-size: 1.3rem;
            color:white;

            }
            .orderdetail-container h5{
            font-size: 1.3rem;
            color:white;

            }
            .cart-text{
             
                background-color: rgb(214,81,6);
                
            }
            .menu-container{
                padding-right: 10rem;
                width: 100%;
            }
            .fa-cart-plus{
                font-size: 5rem;
            }
            .addToCartBtn{
                background-color: rgb(214,81,6);
                color: white;
            }
            .gallery-box-order-detail {
                padding-right: 15rem;
            }
            .orders{
                padding-right: 14rem;
                padding-left: 5rem;
            }
            .btn-checkout{
                background-color: rgb(214,81,6);
                color: white;
            }
            
            .order-status{
                
            }
            .orderstatus-container{
                z-index: 2;
                position: fixed;
                background-color: white;
                width: 22%;
                overflow-x: hidden;
                overflow-y: auto;
                height: 34rem;
                margin-top: 4rem;
                
            }
            .status{
                width: 100%;
            }
            .cart{
                display:none;
            }
            .orderstatus-container h5{
            font-size: 1.3rem;
            color:white;

            }

            .menu_container{
                padding: 1.5rem;
            }

            .create_orderdesktop{
                display:none;
            }
           
@media (min-width:1025px) { 
    body{
        -moz-transform: scale(0.8, 0.8); /* Moz-browsers */
    zoom: 0.8; /* Other non-webkit browsers */
    zoom: 80%; /* Webkit browsers */
    }
    .order-items{
        padding-left: 2rem;
                grid-template-columns: repeat(3,350px);
                grid-gap: 2.6rem;
            }
    .status-container{
                padding-right: 20rem;
            }
    .status{
                width: 25%;
            }
    .cart{
                display:flex;
            }
    .menu_container { 
        width: 70% !important;
        display:grid;
        grid-template-columns: repeat(3,400px);
        grid-gap: 1.5rem;
        padding-left:1rem;
    }

    .menu_image_container{
        width: 400px;
        height: 200px;
    }

   .menu_image_container img{
        object-fit: cover !important;
        object-position:  !important;
        height:100% !important;
        width: 100% !important;
        
    }
    .createorder_mobile{
        display:none !important;
      
    }
    .create_orderdesktop{
                display:block;
            }
}
           
		</style>
<body>
    <div id="app">
    <!-- Start header -->
	<header class="top-navbar">
		<nav class="navbar navbar-expand-lg navbar-light bg-light">
			<div class="container">
				<a class="navbar-brand" href="index.html">
					Sopienzolfe 
				</a>
				<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbars-rs-food" aria-controls="navbars-rs-food" aria-expanded="false" aria-label="Toggle navigation">
				  <span class="navbar-toggler-icon"></span>
				</button>
                @if(Auth::user()->Account_Status != 'Deactivated')

                    <div class="collapse navbar-collapse" id="navbars-rs-food">
                        <ul class="navbar-nav ml-auto">
                        @if($uri == 'home')
                            <li class="nav-item active"><a class="nav-link" href="/home">Menu</a></li>  
                        @else
                            <li class="nav-item "><a class="nav-link" href="/home">Menu</a></li>  
                        @endif         
                                  
                            @if($uri == 'myorder' || $uri == 'my-cancelled-orders' || $uri =='order-history' || $uri == 'cancelled-orders' || $uri =='history-orders')  
                                <li class="nav-item active dropdown">
                            @else
                                <li class="nav-item dropdown">
                            @endif
                                <a class="nav-link active dropdown-toggle" href="#" id="dropdown-a" data-toggle="dropdown">Order</a>
                                <div class="dropdown-menu" aria-labelledby="dropdown-a">
                            @if(auth::user()->Order_Status == 'Pending' || auth::user()->Order_Status == 'Approve' || auth::user()->Order_Status == 'Processed' || auth::user()->Order_Status == 'On Delivery')
                                <a class="dropdown-item" href="{{url('/myorder')}}">Track My Orders</a>
                            @endif
                                <a class="dropdown-item" href="{{url('/my-cancelled-orders/'. Auth::user()->email)}}">Cancelled Orders</a>
                                <a class="dropdown-item" href="{{url('/order-history/'. Auth::user()->email)}}">Order History</a>
                                </div>	
                            </li>
                            
                            @if(Auth::user()->Order_Status == 'Ordering')
                                <li class="nav-item"> <a class="nav-link" href="{{url('/customer-order')}}">
                                <span class="badge badge-danger ">
                                    {{auth::user()->unreadNotifications->count()}}
                                </span>
                                <i class="fas fa-shopping-cart" aria-hidden="true"></i>
                                    Food Cart
                                </a></li>
                            @endif
                        <li class="nav-item"><a href="{{url('/chatify')}}" class="nav-link">
                            <span class="badge badge-danger ">{{$message_count ?? ''}}</span>
                            <i class="fa fa-comment" aria-hidden="true"></i></a></li>

                            <li class="nav-item" data-toggle="modal" data-target="#notif"> <a class="nav-link">
                                <span class="badge badge-danger ">
                                {{$decline_messages_count ?? ''}}
                                </span>
                                <i class="fas fa-bell" aria-hidden="true"></i>
                                
                                </a></li>
                            <!-- Authentication Links -->
                            @guest
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                                @if (Route::has('register'))
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                    </li>
                                @endif
                            @else
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" id="dropdown-a" data-toggle="dropdown">{{ Auth::user()->name }} <span class="caret"></span></a>
                                    <div class="dropdown-menu" aria-labelledby="dropdown-a">
                                        
                                            <a class="dropdown-item" href="{{ route('logout') }}"
                                            onclick="event.preventDefault();
                                                            document.getElementById('logout-form').submit();">
                                                {{ __('Logout') }}
                                            </a>
                                            <a class="dropdown-item" href="{{url(('/account-settings'))}}">Account Settings</a>

                                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                                @csrf
                                            </form>
                                    </div>
                                </li>
                            @endguest
                        </ul>
                    </div>
                @endif
			</div>
		</nav>




	</header>
        <main class="py-4">
                <!-- Modal -->
                <div class="modal fade" id="notif" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Notification</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                        @foreach($decline_messages as $decline_message)
                            <div class="alert alert-info" role="alert">
                                {{$decline_message->message}}</br>
                                <small>{{$decline_message->created_at}}</small><br>
                                @if($decline_message->read_at == 0)
                                 <a href="{{url('/mark-asread/'.$decline_message->id)}}"><span>Mark as read</span></a>
                                @endif
                            </div>
                        @endforeach
                        
                        </div>
                        <div>
                        
                        </div>
                    </div>
                </div>
                </div>

                
            @yield('content')
        </main>
        
    </div>
    
   
	
	<!-- Start Footer -->
	<footer class="footer-area bg-f">
		<div class="container">	
			<div class="row">
				<div class="col-lg-4 col-md-6">
					<h3>About Us</h3>
					<a href="{{ url('/terms&conditions') }}"><p>Terms and Conditions</p></a>
                    <a href=""><p>Privacy Policy</p></a>
				</div>
				<div class="col-lg-4 col-md-6">
					<h3>Follow us on</h3>
					
					<ul class="list-inline f-social">
						<li class="list-inline-item"><a href="#"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
						<li class="list-inline-item"><a href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
						<li class="list-inline-item"><a href="#"><i class="fa fa-linkedin" aria-hidden="true"></i></a></li>
						<li class="list-inline-item"><a href="#"><i class="fa fa-google-plus" aria-hidden="true"></i></a></li>
						<li class="list-inline-item"><a href="#"><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
					</ul>
				</div>
				<!-- <div class="col-lg-3 col-md-6">
					<h3>Contact information</h3>
					<p><span class="text-color">0966 591 3386</span></p>
				</div> -->
				
				<div class="col-lg-4 col-md-6">
					<h3>Opening hours</h3>
				@if(count($oh) != 0)
					@foreach($oh as $opening)
						<p><span class="text-color">Monday : </span>{{date('h:i A', strtotime($opening->oh_mon_start))}} - {{date('h:i A', strtotime($opening->oh_mon_end))}}</p>
						<p><span class="text-color">Tue :</span>{{date('h:i A', strtotime($opening->oh_tue_start))}} - {{date('h:i A', strtotime($opening->oh_tue_end))}}</p>
						<p><span class="text-color">Wed :</span> {{date('h:i A', strtotime($opening->oh_wed_start))}} - {{date('h:i A', strtotime($opening->oh_wed_end))}}</p>
						<p><span class="text-color">Thur :</span> {{date('h:i A', strtotime($opening->oh_thur_start))}} - {{date('h:i A', strtotime($opening->oh_thur_end))}}</p>
						<p><span class="text-color">Fri :</span> {{date('h:i A', strtotime($opening->oh_fri_start))}} - {{date('h:i A', strtotime($opening->oh_fri_end))}}</p>
						<p><span class="text-color">Sat :</span> {{date('h:i A', strtotime($opening->oh_sat_start))}} - {{date('h:i A', strtotime($opening->oh_sat_end))}}</p>
						<p><span class="text-color">Sun :</span> {{date('h:i A', strtotime($opening->oh_sun_start))}} - {{date('h:i A', strtotime($opening->oh_sun_end))}}</p>
					@endforeach
				@else
						<p><span class="text-color">Monday : </span>Close</p>
						<p><span class="text-color">Tue :</span>Close</p>
						<p><span class="text-color">Wed :</span>Close</p>
						<p><span class="text-color">Thur :</span> Close</p>
						<p><span class="text-color">Fri :</span>Close/p>
						<p><span class="text-color">Sat :</span> Close</p>
						<p><span class="text-color">Sun :</span> Close</p>
				@endif
				</div>
			</div>
		</div>
		
	</footer>
	<!-- End Footer -->
</body>
<!-- ALL JS FILES -->
    <script src="js/jquery-3.2.1.min.js"></script>
	<script src="js/popper.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
    
    <!-- ALL PLUGINS -->
	<script src="js/jquery.superslides.min.js"></script>
	<script src="js/images-loded.min.js"></script>
	<script src="js/isotope.min.js"></script>
	<script src="js/baguetteBox.min.js"></script>
	<script src="js/form-validator.min.js"></script>
    <script src="js/contact-form-script.js"></script>
    <script src="js/custom.js"></script>
    <script>

    $(function(){
        var $name = $('#message')
        $.ajax({
            url: "https://psgc.gitlab.io/api/regions/040000000/cities/",
            type: "GET",
            dataType: "JSON",
            data:JSON.stringify({ }),
            success:function(data){
                $.each(data,function(i, city){
                    $name.append("<option>"+ city.name+"</option>");
                })
                //console.log('success',data)
                   // $('.messages').append("<li>"+JSON.stringify(data)+"</li>");
            }
        });
    })

    $(function(){
        var $province = $('#province')
        $.ajax({
            url: "https://psgc.gitlab.io/api/regions/040000000/provinces/",
            type: "GET",
            dataType: "JSON",
            data:JSON.stringify({ }),
            success:function(data){
                console.log('success',data)
                $.each(data,function(i, city){
                    $province.append("<option>"+ city.name+"</option>");
                })
            }
        });
    })
    $(function(){
        var $ncr_cities = $('#message')
        $.ajax({
            url: "https://psgc.gitlab.io/api/regions/130000000/cities/",
            type: "GET",
            dataType: "JSON",
            data:JSON.stringify({ }),
            success:function(data){
                console.log('success',data)
                $.each(data,function(i, city){
                    $ncr_cities.append("<option>"+ city.name+"</option>");
                })
            }
        });
    })

    function addtoCart(){
        alert("Add to cart successfully!");
    }

    $(document).ready(function() {
      // Javascript method's body can be found in assets/js/demos.js
  
      $('#contactnumber').keyup(function (event) {
            addHyphen (this);
        });

    });
    function addHyphen (element) {
        let val = $(element).val().split('-').join('');   // Remove dash (-) if mistakenly entered.

        let finalVal = val.match(/.{1,4}/g).join('-');    // Add (-) after 3rd every char.
        $(element).val(finalVal);		// Update the input box.
    }

</script>
</html>
