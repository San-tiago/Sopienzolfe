@extends('layouts.menu')

@section('content')
<div class="gallery-box">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<div class="heading-title text-center">
						<h2>Food Ordered</h2>
					</div>
				</div>
			</div>
        <div class="py-2">
            Time & Date Delivered: <span>{{$date_delivered}} - {{date('h:i:A', strtotime($time_delivered))}}</span>
        </div>
        <table class="table table-bordered">
            <thead>
                <tr>
                <th scope="col" class="text-center">Food Name</th>
                <th scope="col" class="text-center">Category</th>
                <th scope="col" class="text-center">Description</th>
                <th scope="col" class="text-center">Quantity</th>
                <th scope="col" class="text-center">Price</th>
                </tr>
                </thead>
             <tbody>

      
        @foreach($orders as $order)
                    <tr>
                   
                        <td class="text-center">{{$order->menu_name}}</td>
                        <td class="text-center">{{$order->menu_category}}</td>
                        <td class="text-center">{{$order->menu_description}}</td>
                        <td class="text-center">{{$order->quantity}}</td>
                        <td class="text-center">{{$order->menu_price}}</td>  
                    </tr>
                    @endforeach

                    </tbody>
                </table>
        <div>
            <p>Shipping Fee: P150</p>
        </div>
        </table>

        <div class="d-flex p-2 d-flex justify-content-center table-bordered"><h1 name="total">Total:{{$total + 150}}</h1>
        </div>
    </div>
</div>

@endsection