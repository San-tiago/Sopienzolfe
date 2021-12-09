
@extends('layouts.admin_layout')

@section('dashboard')
<div>


<h1>Received Orders</h1>
        
        <div>
        <a href="/admin/receivedorders"><button class="btn btn-outline-secondary">Back</button></a>
            <button  class="btn btn-outline-primary">Print</button>
        </div>
        <table class="table table-bordered">
            <thead>
                <tr>
               
           
                <th scope="col" class="text-center">Received by</th>
                <th scope="col" class="text-center">Payment Type</th>
                <th scope="col" class="text-center">Address</th>
                <th scope="col" class="text-center">Date</th>
                <th scope="col" class="text-center">Food Item(s)</th>
                <th scope="col" class="text-center">Total</th>
              <!--   <th scope="col" class="text-center">Order Summary</th> -->
                </tr>
                </thead>
             <tbody>

      
        @foreach($order_history as $orderhistory)
            <tr>
            
                <td class="text-center">{{$orderhistory->receivername}}</td>
                <td class="text-center">{{$orderhistory->payment_type}}</td>
                <td class="text-center">{{$orderhistory->receiveraddress}}</td>
                <td class="text-center">{{date('d-m-Y', strtotime($orderhistory->created_at))}}</td>
                <td>
                @foreach($filtered_receivedorders as $menu) 
                    @if($orderhistory->id === $menu->order_id)
                        {{ $menu->menu_name}},
                       
                    @endif
                    
                @endforeach
                
                </td>
              
                <td>
                @php
                    $total= App\Order::where([
                    'order_id' => $orderhistory->id,
                    'status'=> 'Received'
                    ])->sum('menu_price');
                @endphp
                {{$total + 150}}
                </td>
               <!--  <td class="text-center">
                    <a href="{{url('/view/summary-orders/'.$orderhistory->id.'/'.$orderhistory->fromemail)}}">
                        <button type="button" class="btn btn-primary">View</button>
                    </a>
                </td> -->
            </tr>
         @endforeach

                </tbody>
            </table>
        
    </div>

</div>
@endsection