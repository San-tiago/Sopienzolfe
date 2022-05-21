
@extends('layouts.admin_layout')

@section('dashboard')



@if(session('adminmessage_sent'))
    <div class="d-flex h-25 justify-content-center alert alert-success" role="alert">
        <h5>{{Session::get('adminmessage_sent')}}</h5>
    </div>
@endif

@if($pending_orders->isEmpty())
<div class="card py-4">
<h1 class="h1 text-uppercase font-weight-bold text-center">No data available</h1>
</div>
@else
<div class="main-section">
    <h1 class="h1 text-uppercase font-weight-bold text-center">Pending Orders</h1>
      <div class="w-75 mx-auto py-2 pl-5">
          <form action="/search-pending" class="container">
              <div class="row">
                <div class="col-8 p-2 ">
                  <input type="text" placeholder="Search ... " name="pending_search" class="w-100 p-2 rounded search-container">
                </div>
                <div class="col-4 d-flex align-items-center">
                    <button type="submit" class="btn btn-primary ">Search</button>
                </div>
              </div>
          </form>
      </div>



  <div class="col-md-12">
              <div class="card">
                
                <div class="card-body">
                  <div class="table-responsive">
                    
                    <table class="table">
                      <thead class=" text-primary  ">
                        <th>
                          Order Number
                        </th>
                        <th>
                          From email
                        </th>
                        <th>
                          Contact Number
                        </th>
                        <th>
                          Action
                        </th>
                   
                        
                      </thead>
                      <tbody>
                  
                      @foreach($orders as $order)
                          @foreach($users as $user)
                                @if($user->Order_Status === 'Pending' && $user->email === $order->fromemail)
                                    <tr>
                                        <td>{{$order->order_number}}</td>
                                        <td >{{$order->fromemail}}</td>
                                        <td>{{$order->receivercontactnumber}}</td>
                                        <td><a href="{{url('/admin/pending-order/'.$order->fromemail)}}"><button class="btn btn-info">View Order Detail</button></a></td>
                                    </tr>
                                @endif
                            @endforeach
                        @endforeach
                        
                       
                      </tbody>
                    
                    </table>
                    {{ $orders->links() }}
                  </div>
                </div>
              </div>
            </div>
@endif

@endsection