
@extends('layouts.admin_layout')
@section('dashboard')
<h3 class="mb-5">Edit Title</h3>
<div class="d-flex justify-content-center w-100">
@foreach($contentTitle as $title)
    <form class="w-100 container"  action="{{url('/admin/update-contentTitle/'.$title->id)}}" method="post">
        @csrf
                <div class="form-group w-100 py-3">
                    <label for="exampleInputEmail1" class="font-weight-bold">Title</label>
                    <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter email" name="title" value="{{$title->title}}">
                </div>
                
        @endforeach

    <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>
@endsection