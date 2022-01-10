
@extends('layouts.admin_layout')
@section('dashboard')
    
<h1 class = "pending-order-h1">Approved Orders</h1>
<div class="main-section">
    
    <!-- <div class="btn-group">
      <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        Partially Paid
      </button>
      <div class="dropdown-menu">
            @foreach($users as $user)
              @if($user->amount_paid == 'Partial')
                <a href="{{url('/admin/approve-order/'.$user->email)}}" class ="dropdown-item">
                {{$user->email}}
                </a>
              @endif
          
            @endforeach
        </div>
    </div>
    <div class="btn-group">
      <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        Fully Paid
      </button>
      <div class="dropdown-menu">
            @foreach($users as $user)
              @if($user->amount_paid == 'Full')
                <a href="{{url('/admin/approve-order/'.$user->email)}}" class ="dropdown-item">
                 {{$user->email}}
                </a>
              @endif
            
            @endforeach
        </div>
    </div> -->
    <div>
          <form action="/search-approved">
          <input type="text" placeholder="Search ... " name="approved_search" class="py-1 px-2">
          <span><button type="submit" class="btn btn-primary ">Search</button></span>
          </form>
      </div>

<div class="col-md-12">
              <div class="card">
                
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table">
                      <thead class=" text-primary">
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
                                @if($user->Order_Status === 'Approve' && $user->email === $order->fromemail)
                                    <tr>
                                        <td>{{$order->order_number}}</td>
                                        <td >{{$order->fromemail}}</td>
                                        <td>{{$order->receivercontactnumber}}</td>
                                        <td><a href="{{url('/admin/approve-order/'.$order->fromemail)}}"><button class="btn btn-info">View Order Detail</button></a></td>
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

@endsection