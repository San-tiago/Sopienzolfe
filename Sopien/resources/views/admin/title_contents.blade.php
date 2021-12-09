@extends('layouts.admin_layout')

@section('dashboard')
<div>
<h1>Title Contents</h1>
<div class="my-3">
   <a href="{{url('/admin/add-titlecontent/'.$titleID)}}"> <button class="btn btn-primary">Add Content</button></a>
</div>
<table class="table table-bordered">
     <thead>
         <tr>
         
            <th scope="col" class="text-center">Content</th>
            <th scope="col" class="text-center" colspan="3">Action</th>
        </tr>
    </thead>
     <tbody>
        @foreach($contents as $content)
        <tr>
            <td class="text-center">{{$content->content}}</td>
            <td class="text-center"> <a href="{{url('/admin/edit-titlecontent/'.$content->id)}}"> <button class="btn btn-info btn-sm">Edit</button></a> </td>
            <td class="text-center"><a href="{{url('/admin/delete-titlecontent/'.$content->id)}}">  <button class="btn btn-danger btn-sm">Delete</button></a></td>
            
        </tr>
        @endforeach
        
    </table>

</div>
@endsection