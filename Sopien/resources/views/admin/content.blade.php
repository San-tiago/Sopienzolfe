@extends('layouts.admin_layout')

@section('dashboard')
<div class="all-page-title page-breadcrumb mb-3">
		<div class="container text-center">
			<div class="row">
				
			</div>
		</div>

        <div>
            <h5 class="font-weight-bold">Business Info</h5>
            @if(session('business_info'))
                <div class="d-flex justify-content-center alert alert-success" role="alert">
                    <p>{{Session::get('business_info')}}</p>
                </div>
            @endif
            @if(count($informations) == 0)
            <div class="py-6">
                <a href="{{url('/admin/add-content')}}"><button class="btn btn-primary">Add Info</button></a>
            </div>
            @else
            <div class="py-6">
                <a href="{{url('/admin/edit-content')}}"><button class="btn btn-info">Edit Info</button></a>
            </div>
            @endif
        </div>
        

        <div class="py-4">
        <table class="table">
            <thead>
                <tr >

                <th class="font-weight-bold">Email</th>
                <th class="font-weight-bold">Contact Number</th>
                <th class="font-weight-bold">Location</th>
                </tr>
                
            
            </thead>
                <tbody>
                @foreach($informations as $cont)
                    <tr>
                        <td>
                            {{$cont->email}}
                        </td>
                        <td>
                            {{$cont->phone_no}}
                        </td>
                        <td>
                            {{$cont->location}}
                        </td>
                    </tr>
                @endforeach
            </tbody>
            </table>
        </div>


        <div>
            <h5 class="font-weight-bold">Opening Hours</h5>
            @if(session('opening_hours'))
                <div class="d-flex justify-content-center alert alert-success" role="alert">
                    <p>{{Session::get('opening_hours')}}</p>
                </div>
            @endif
           @if(count($openinghours) == 0)
            <div class="py-6">
                <a href="{{url('/admin/opening-hours')}}"><button class="btn btn-primary">Add Opening Hours</button></a>
            </div>
            @else
            <div class="py-6">
                <a href="{{url('/admin/edit-opening-hours')}}"><button class="btn btn-info">Edit</button></a>
            </div>
            @endif
        </div>

        <div class="py-4">
        <table class="table">
            <thead>
          
                <tr >

                <th class="font-weight-bold">Monday</th>
                <th class="font-weight-bold">Tuesday</th>
                <th class="font-weight-bold">Wednesday</th>
                <th class="font-weight-bold">Thursday</th>
                <th class="font-weight-bold">Friday</th>
                <th class="font-weight-bold">Saturday</th>
                <th class="font-weight-bold">Sunday</th>
            
                </tr>
                
           
            </thead>
                <tbody>
                    @foreach($openinghours as $opening)
                        <td>{{date('h:i A', strtotime($opening->oh_mon_start))}} - {{date('h:i A', strtotime($opening->oh_mon_end))}}</td>
                        <td>{{date('h:i A', strtotime($opening->oh_tue_start))}} - {{date('h:i A', strtotime($opening->oh_tue_end))}}</td>
                        <td>{{date('h:i A', strtotime($opening->oh_wed_start))}} - {{date('h:i A', strtotime($opening->oh_wed_end))}}</td>
                        <td>{{date('h:i A', strtotime($opening->oh_thur_start))}} - {{date('h:i A', strtotime($opening->oh_thur_end))}}</td>
                        <td>{{date('h:i A', strtotime($opening->oh_fri_start))}} - {{date('h:i A', strtotime($opening->oh_fri_end))}}</td>
                        <td>{{date('h:i A', strtotime($opening->oh_sat_start))}} - {{date('h:i A', strtotime($opening->oh_sat_end))}}</td>
                        <td>{{date('h:i A', strtotime($opening->oh_sun_start))}} - {{date('h:i A', strtotime($opening->oh_sun_end))}}</td>
                    @endforeach
                </tbody>
            </table>
        </div>


        <div class="w-100">
            <h5 class="font-weight-bold">Terms & Conditions Titles</h5>
            @if(session('title_content'))
                <div class="d-flex justify-content-center alert alert-success" role="alert">
                    <p>{{Session::get('title_content')}}</p>
                </div>
            @endif
            <div>
               <a href="{{url('/add-title')}}"><button class="btn btn-secondary">Add Title</button></a>
            </div>
            <div class="w-100">
                <table>
                    <thead>
                        <tr>
                            <th>
                                Title
                            </th>
                      
                        <th>
                            Edit
                        </th>
                        <th>
                            Contents
                        </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($contentTitles as $contentTitle)
                        <tr>
                            <td>
                                {{$contentTitle->title}}
                            </td>
                            <td>
                                <a href="{{url('/admin/edit-title/'.$contentTitle->id)}}"><button class="btn btn-primary">Edit</button></a>
                            </td>
                            <td>
                                <a href="{{url('/admin/view-contents/'.$contentTitle->id)}}"><button class="btn btn-info">View Contents</button></a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
</div>
@endsection