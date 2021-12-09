
@extends('layouts.admin_layout')
@section('dashboard')
<div class="d-flex justify-content-center w-100">
    <form class="w-100 container"  action="{{url('/admin/update-content')}}" method="post">
    @csrf
        
        @foreach($contents as $content)
        
            <h3 class="mb-5">Edit Business Info</h3>
                <div class="form-group w-100 py-3">
                    <label for="exampleInputEmail1" class="font-weight-bold">Email address</label>
                    <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter email" name="email" value="{{$content->email}}">
                </div>
                <div class="form-group w-100 py-3">
                    <label for="exampleInputPassword1">Contact Number</label>
                    <input type="text" class="form-control" id="exampleInputPassword1" placeholder="Contact Number" name="phone_no" value="{{$content->phone_no}}">
                </div>
                <div class="form-group w-100 py-3">
                    <label for="exampleInputPassword1">Location</label>
                    <input type="text" class="form-control" id="exampleInputPassword1" placeholder="Location" name="location" value="{{$content->location}}">
                </div>
        @endforeach

    <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>
@endsection