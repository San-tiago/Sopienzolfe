
@extends('layouts.admin_layout')
@section('dashboard')
<div>
<div class="all-page-title page-breadcrumb mb-3">
		<div class="container text-center">
			<div class="row">
				<div class="col-lg-12">
					<h1>Menu</h1>
				</div>
			</div>
		</div>
</div>
@if(session('menu'))
    <div class="d-flex h-25 justify-content-center alert alert-success" role="alert">
        <h5>{{Session::get('menu')}}</h5>
    </div>
@elseif(session('delete'))
    <div class="d-flex h-25 justify-content-center alert alert-danger" role="alert">
        <h5>{{Session::get('delete')}}</h5>
    </div>
@elseif(session('edit'))
    <div class="d-flex h-25 justify-content-center alert alert-info" role="alert">
        <h5>{{Session::get('edit')}}</h5>
    </div>
@endif
<table class="table table-bordered">
     <thead>
         <tr>
            <th scope="col" class="text-center">Image</th>
            <th scope="col" class="text-center">Category</th>
            <th scope="col" class="text-center">Food Name</th>
            <th scope="col" class="text-center">Description</th>
            <th scope="col" class="text-center">Price</th>
            <th scope="col"colspan="2" class="text-center">Action</th>
        </tr>
    </thead>
     <tbody>
     @foreach($menus as $menu)
        <tr>
            <td class="w-25">  
                <img class="img-fluid w-100 h-100" src="{{asset('images/'.$menu->image)}}" alt="Gallery Images">
            </td>
            <td class="text-center">{{$menu->food_name}}</td>
            <td class="text-center">{{$menu->menu_category}}</td>
            <td class="text-center">{{$menu->description}}</td>
            <td class="text-center">{{$menu->price}}</td>
            <td class="text-center"> <a href="{{url('/menu/edit/'.$menu->id)}}"><button class="btn btn-info">Edit</button></a></td>
            <td class="text-center"><a href="{{url('/menu/delete/'.$menu->id)}}"><button class="btn btn-danger">Delete</button></a></td>
            
        </tr>
        @endforeach
        
    </table>
    <div class="w-100 d-flex justify-content-center">
                                            {{ $menus->links() }}
                                    </div>
    <a href="{{url('/admin/categories')}}"><button  class="btn btn-outline-primary">Categories</button></a>
    @if(count($category) != 0)
    <a href="{{url('/admin/add-fooditem')}}"><button  class="btn btn-outline-primary">Add Food Item</button></a>
    @endif


    

</div>
@endsection