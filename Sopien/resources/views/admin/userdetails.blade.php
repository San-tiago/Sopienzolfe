@extends('layouts.admin_layout')

@section('dashboard')
<div>
<h1>User Details</h1>
@foreach($user as $detail)
<div class="d-flex">
    <form action="{{url('/user-details/pdf/'.$detail->id)}}" method="post">
    @csrf
        <button type="submit" class="btn btn-primary">Generate Details</button>
    </form>
    <form action="{{url('/view-user-details/pdf/'.$detail->id)}}" method="post">
    @csrf
        <button type="submit" class="btn btn-primary">Preview Print Report</button>
    </form>
</div>
<div class="w-100 d-flex justify-content-center">

        <div class="bg-white w-75">
           <div class="w-100  px-5 py-5">
              <div class="d-flex py-1">
                        <div class="px-4"> <label for="" class="h4 font-bold" style="font-weight: bold">Full Name:</label></div>
                        <div class="px-2">
                            <p>{{$detail->lastname}}, {{$detail->middlename }} {{$detail->name}}</p>
                        </div>
              </div>
              <div class="d-flex py-1">
                        <div class="px-4"> <label for="" class="h4 font-bold" style="font-weight: bold">Email :</label></div>
                        <div class="px-2">
                            <p>{{$detail->email}}</p>
                        </div>
              </div>
              <div class="d-flex py-1">
                        <div class="px-4"> <label for="" class="h4 font-bold" style="font-weight: bold">Contact Number :</label></div>
                        <div class="px-2">
                            <p>{{$detail->contactnumber}}</p>
                        </div>
              </div>
              <div class="d-flex py-1">
                        <div class="px-4"> <label for="" class="h4 font-bold" style="font-weight: bold">Address :</label></div>
                        <div class="px-2">
                            <p>{{$detail->street}}, {{$detail->barangay}} {{$detail->city}}</p>
                        </div>
              </div>
           </div>
        </div>
    @endforeach
</div>
</div>
@endsection