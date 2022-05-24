
@extends('layouts.admin_layout')

@section('dashboard')
<!-- <h1 class = "pending-order-h1 text-uppercase text-center">Order History</h1>
 --><!-- <div class="main-section">
    
    <div class="btn-group">
  <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
    From Customer
  </button>
  <div class="dropdown-menu">
        @foreach($users as $user)
        <a href="{{url('/admin/received-order/'.$user->id.'/'.$user->email)}}" class ="dropdown-item">
         {{$user->email}}
        </a>
        @endforeach
    </div>
   

</div> -->

<!-- <div class="w-100 bg-primary">
          <form action="/search-received">
          <input type="text" placeholder="Search ... " name="received_search" class="py-1 px-2">
          <span><button type="submit" class="btn btn-primary ">Search</button></span>
          </form>
</div> -->
<h1 class="h1 text-uppercase font-weight-bold text-center">Order History report</h1>
      <div class="w-75 mx-auto py-2 ">
          <form action="/search-received" class="container">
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
                      <thead class=" text-primary">
                        <th>
                          #
                        </th>
                        <th>
                          First Name
                        </th>
                        <th>
                          Middle Name
                        </th>
                        <th>
                          Last Name
                        </th>
                        <th>
                        Email
                        </th> 
                        <th>
                        Action
                        </th>
                     
                      </thead>
                      <tbody>
              
                        @foreach($users as $user)
                           <tr>
                            <td>{{$loop->iteration}}</td>
                            <td>{{$user->name}}</td>
                            <td>{{$user->middlename}}</td>
                            <td>{{$user->lastname}}</td>
                            <td>{{$user->email}}</td>
                            <td><a href="{{url('/admin/received-order/'.$user->id.'/'.$user->email)}}"><button class="btn btn-info">View Order Histories</button></a></td>
                           </tr>
                        @endforeach
                      </tbody>
                    </table>
                    <div class="w-100 d-flex justify-content-center">
                    {{ $users->links() }}
                    </div>
                  </div>
                </div>
              </div>
            </div>





            <h1 class="h1 text-uppercase font-weight-bold text-center">User REPORT</h1>


<div class="d-flex w-50 mx-auto justify-content-center">
    <form action="{{url('/user-list/pdf')}}" method="post" class="px-2">
    @csrf
        <button type="submit" class="btn btn-primary"> Generate List</button>
    </form>
    <form action="{{url('/view-user-list/pdf')}}" method="post" class="px-2">
    @csrf
        <button type="submit" class="btn btn-primary"> Preview Print Report</button>
    </form>
</div>
<div class="card">
<table class="table  ">
        <thead>
         <tr>

            <th scope="col" class="text-center"> #</th>
            <th scope="col" class="text-center"> Status</th>
            <th scope="col" class="text-center"> First Name</th>
            <th scope="col" class="text-center"> Middle Name</th>
            <th scope="col" class="text-center">Last Name</th>
            <!-- <th scope="col" class="text-center">Count of Completed Orders</th>
            <th scope="col" class="text-center">Count of Cancelled Orders</th> -->
            <th scope="col" class="text-center">Account Status</th>
            <th scope="col" class="text-center">Action</th>
            <th scope="col" class="text-center">Details</th>
            </tr>
        </thead>
        <tbody>
        @foreach($userlist as $user)
            @if ($user->id == 1)
              @continue
            @endif
     <tr>
     <td>{{$loop->iteration}}</td>
        <td class="text-center">
             @if($user->isOnline())
             <span class="text-success">Online</span>
            @else
                <span class="text-default">Offline</span>
            @endif
        </td>
        <td class="text-center">
            {{$user->name}}
        </td>
        <td class="text-center">{{$user->middlename}}</td>
        <td class="text-center">{{$user->lastname}}</td>
     <!--    <td class="text-center">{{$user->completed_orders_count}}</td>
        <td class="text-center">{{$user->cancelled_orders_count}}</td> -->

        @if($user->Account_Status === 'Active')
            <td class="text-center"><p class="btn btn-success">{{$user->Account_Status}}</p></td>
        @else
        <td class="text-center"><p class="btn btn-danger">{{$user->Account_Status}}</p></td>

        @endif


        @if($user->Account_Status === 'Active')
            <td class="text-center"><a href="{{url('/admin/deactivate_account/'.$user->id)}}" class="deactivate">Deactivate</a></td>

        @else
            <td class="text-center"><a href="{{url('/admin/activate_account/'.$user->id)}}"><button class="btn btn-success ">Activate</button></a></td>
        @endif
        <td>
            <a href="{{url('/user-details/'.$user->id)}}"><button class="btn btn-primary">View Details</button></a>
        </td>
        </tr>
        @endforeach
    
        </tbody>
    </table>
</div>
<div class="w-100 d-flex justify-content-center">
                                            {{ $userlist->links() }}
                                    </div>
</div>

@endsection