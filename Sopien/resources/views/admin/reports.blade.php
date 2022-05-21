
@extends('layouts.admin_layout')

@section('dashboard')
<h1 class = "pending-order-h1">Order History</h1>
<!-- <div class="main-section">
    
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

<div>
          <form action="/search-received">
          <input type="text" placeholder="Search ... " name="received_search" class="py-1 px-2">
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
                           <td>{{$user->name}}</td>
                            <td>{{$user->middlename}}</td>
                            <td>{{$user->lastname}}</td>
                            <td>{{$user->email}}</td>
                            <td><a href="{{url('/admin/received-order/'.$user->id.'/'.$user->email)}}"><button class="btn btn-info">View Order Histories</button></a></td>
                           </tr>
                        @endforeach
                      </tbody>
                    </table>
                  
                  </div>
                </div>
              </div>
            </div>





<h1>Users</h1>

<div class="d-flex">
    <form action="{{url('/user-list/pdf')}}" method="post">
    @csrf
        <button type="submit" class="btn btn-primary"> Generate List</button>
    </form>
    <form action="{{url('/view-user-list/pdf')}}" method="post">
    @csrf
        <button type="submit" class="btn btn-primary"> View List Report</button>
    </form>
</div>
<table class="table table-bordered">
        <thead>
         <tr>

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
            <td class="text-center"><a href="{{url('/admin/deactivate_account/'.$user->id)}}"><button class="btn btn-danger">Deactivate</button></a></td>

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
@endsection