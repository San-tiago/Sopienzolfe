
@extends('layouts.admin_layout')
@section('dashboard')


<h1 class = "pending-order-h1">Received Orders</h1>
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
                  <div class="table-responsive ">
                    <table class="table text-truncate">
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
                            <td><a href="{{url('/admin/received-order/'.$user->id.'/'.$user->email)}}"><button class="btn btn-info">View Received Orders</button></a></td>
                           </tr>
                        @endforeach
                      </tbody>
                    </table>
                    @if(count($users) >= 5)
                    {{ $users->links() }}
                    @endif
                  </div>
                </div>
              </div>
            </div>

@endsection