
@extends('layouts.admin_layout')

@section('dashboard')

<h1 class = "pending-order-h1">Pending Orders</h1>

@if(session('adminmessage_sent'))
    <div class="d-flex h-25 justify-content-center alert alert-success" role="alert">
        <h5>{{Session::get('adminmessage_sent')}}</h5>
    </div>
@endif
<div class="main-section">
    
  <div class="btn-group">
    <!--   <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        From Customer
      </button>
      <div class="dropdown-menu">
          @foreach($users as $user)
          <a href="{{url('/admin/pending-order/'.$user->email)}}" class ="dropdown-item">
          {{$user->email}}
          </a>
          @endforeach
      </div> -->
      <div>
          <form action="/search-pending">
          <input type="text" placeholder="Search ... " name="pending_search" class="py-1 px-2">
          <span><button type="submit" class="btn btn-primary ">Search</button></span>
          </form>
      </div>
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
@endsection