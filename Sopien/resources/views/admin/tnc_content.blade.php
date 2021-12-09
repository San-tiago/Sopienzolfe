
@extends('layouts.admin_layout')
@section('dashboard')
<div class="d-flex justify-content-center w-100">
    <form class="w-100 container"  action="{{url('/admin/insert-tnc_content')}}" method="post">
    @csrf
       
            <h3 class="mb-5">Add Content</h3>
                <div class="form-group w-100 py-3">
                    <label for="exampleInputEmail1" class="font-weight-bold">Content</label>
                    <input type="text" class="form-control"  aria-describedby="emailHelp" placeholder="Enter Content" name="content">
                </div>
                <div class="form-group w-100 py-3 d-none">
                    <label for="exampleInputEmail1" class="font-weight-bold">Title</label>
                    <input type="text" class="form-control"  aria-describedby="emailHelp" placeholder="Enter Title" name="title_id" value="{{$titleID}}">
                </div>
            
    <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>
@endsection