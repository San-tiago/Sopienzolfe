
@extends('layouts.admin_layout')
@section('dashboard')
<h3 class="mb-5">Edit Content</h3>
<div class="d-flex justify-content-center w-100">
@foreach($titlecontent as $content)
    <form class="w-100 container"  action="{{url('/admin/update-titlecontent/'.$content->id)}}" method="post">
        @csrf
                <div class="form-group w-100 py-3">
                    <label for="exampleInputEmail1" class="font-weight-bold">Content</label>
                    <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter email" name="content" value="{{$content->content}}">
                </div>
                
        @endforeach

    <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>
@endsection