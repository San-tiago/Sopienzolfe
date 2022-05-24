
@extends('layouts.admin_layout')

@section('dashboard')
<div>

<h1 class="h1 text-uppercase font-weight-bold text-center">Order History</h1>

        
        <div>
        <a href="/admin/reports"><button class="btn btn-outline-secondary">Back</button></a>
           @if(count($order_history) > 0)
           <div class="d-flex justify-content-center">
            <form action="{{url('/order-history/pdf/'.$email)}}" method="post" class="px-2">
                @csrf
                
                <button  class="btn btn-outline-primary" type="submit">Generate Order History</button>
            </form>
            <form action="{{url('/view-order-history/pdf/'.$email)}}" method="post" class="px-2">
                @csrf
                
                <button  class="btn btn-outline-primary" type="submit">Preview Print Report</button>
            </form>
            </div>
           @endif
        </div>
        <div class="card">
                
                <div class="card-body">
                  <div class="table-responsive">
        @if(count($order_history) > 0)
                    <table class="table text-truncate">
                        <thead>
                            <tr>
                        
                    
                            <th scope="col" class="text-center">Order Number</th>
                            <th scope="col" class="text-center">Received by</th>
                            <th scope="col" class="text-center">Payment Type</th>
                            <th scope="col" class="text-center">Date</th>
                            <th scope="col" class="text-center">Action </th>
                        <!--   <th scope="col" class="text-center">Order Summary</th> -->
                            </tr>
                            </thead>
                        <tbody>

                
                    @foreach($order_history as $orderhistory)
                        <tr>
                        
                            <td class="text-center">{{$orderhistory->order_number}}</td>
                            <td class="text-center">{{$orderhistory->receivername}}</td>
                            <td class="text-center">{{$orderhistory->payment_type}}</td>
                            <td class="text-center">{{date('d-m-Y', strtotime($orderhistory->delivery_date))}}</td>
                           <!--  <td>
                            @foreach($filtered_receivedorders as $menu) 
                                @if($orderhistory->id === $menu->order_id)
                                    {{ $menu->menu_name}} ({{$menu->quantity}}),
                                
                                @endif
                                
                            @endforeach
                            
                            </td> -->
                        
                         <!--    <td>
                            @php
                                $total= App\Order::where([
                                'order_id' => $orderhistory->id,
                                'status'=> 'Received'
                                ])->sum('menu_price');
                            @endphp
                            P{{$total + 150}}
                            </td> -->
                        <!--  <td class="text-center">
                                <a href="{{url('/view/summary-orders/'.$orderhistory->id.'/'.$orderhistory->fromemail)}}">
                                    <button type="button" class="btn btn-primary">View</button>
                                </a>
                            </td> -->

                            <td>
                                <a href="{{url('/view-receipt/pdf/'.$orderhistory->id.'/'.$orderhistory->fromemail)}}"><button class="btn btn-primary">View Details</button></a>
                            </td>
                        </tr>
                            
                    @endforeach

                            </tbody>
                        </table>
            </div>
            </div>
            </div>
            {{ $order_history->links() }}
        @else
           <div class="w-100 text-center">
              <h3>No Record</h3>
           </div>
        @endif
        
    </div>

</div>
@endsection