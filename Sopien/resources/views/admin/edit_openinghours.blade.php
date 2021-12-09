
@extends('layouts.admin_layout')
@section('dashboard')
<div class="d-flex justify-content-center w-100">
        <div class="w-100">
        @foreach($openinghours as $oh)
           <form class="px-5"  action="{{url('/admin/update-oh')}}" method="post" >
                @csrf
                <h3 class="mb-5">Edit Opening Hours</h3>
                <div class="form-group w-100 mb-3">
                    <label for="exampleInputEmail1" class="font-weight-bold">Monday</label>
                    <div class="container py-3">
                       <div class="row">
                            <div class="col">
                                    <label for="">Start</label>
                                    <input type="time" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="oh_mon_start" value="{{$oh->oh_mon_start}}">
                            </div>
                            <div class="col">
                                    <label for="">Closing</label>
                                    <input type="time" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="oh_mon_end" value="{{$oh->oh_mon_end}}">
                            </div>
                       </div>
                    </div>
                </div>
                <div class="form-group w-100 mb-3">
                    <label for="exampleInputEmail1" class="font-weight-bold">Tuesday</label>
                    <div class="container py-3">
                       <div class="row">
                            <div class="col">
                                    <label for="">Start</label>
                                    <input type="time" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="oh_tue_start" value="{{$oh->oh_tue_start}}">
                            </div>
                            <div class="col">
                                    <label for="">Closing</label>
                                    <input type="time" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="oh_tue_end" value="{{$oh->oh_tue_end}}">
                            </div>
                       </div>
                    </div>
                </div>
                <div class="form-group w-100 mb-3">
                    <label for="exampleInputEmail1" class="font-weight-bold">Wednesday</label>
                    <div class="container py-3">
                       <div class="row">
                            <div class="col">
                                    <label for="">Start</label>
                                    <input type="time" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="oh_wed_start" value="{{$oh->oh_wed_start}}">
                            </div>
                            <div class="col">
                                    <label for="">Closing</label>
                                    <input type="time" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="oh_wed_end" value="{{$oh->oh_wed_end}}">
                            </div>
                       </div>
                    </div>
                </div>
                <div class="form-group w-100 mb-3">
                    <label for="exampleInputEmail1" class="font-weight-bold">Thursday</label>
                    <div class="container py-3">
                       <div class="row">
                            <div class="col">
                                    <label for="">Start</label>
                                    <input type="time" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="oh_thur_start" value="{{$oh->oh_thur_start}}">
                            </div>
                            <div class="col">
                                    <label for="">Closing</label>
                                    <input type="time" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="oh_thur_end" value="{{$oh->oh_thur_end}}">
                            </div>
                       </div>
                    </div>
                </div>
                <div class="form-group w-100 mb-3">
                    <label for="exampleInputEmail1" class="font-weight-bold">Friday</label>
                    <div class="container py-3">
                       <div class="row">
                            <div class="col">
                                    <label for="">Start</label>
                                    <input type="time" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="oh_fri_start" value="{{$oh->oh_fri_start}}">
                            </div>
                            <div class="col">
                                    <label for="">Closing</label>
                                    <input type="time" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="oh_fri_end" value="{{$oh->oh_fri_end}}">
                            </div>
                       </div>
                    </div>
                </div>
                <div class="form-group w-100 mb-3">
                    <label for="exampleInputEmail1" class="font-weight-bold">Saturday</label>
                    <div class="container py-3">
                       <div class="row">
                            <div class="col">
                                    <label for="">Start</label>
                                    <input type="time" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="oh_sat_start" value="{{$oh->oh_sat_start}}">
                            </div>
                            <div class="col">
                                    <label for="">Closing</label>
                                    <input type="time" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="oh_sat_end" value="{{$oh->oh_sat_end}}">
                            </div>
                       </div>
                    </div>
                </div>
                <div class="form-group w-100 mb-3">
                    <label for="exampleInputEmail1" class="font-weight-bold">Sunday</label>
                    <div class="container py-3">
                       <div class="row">
                            <div class="col">
                                    <label for="">Start</label>
                                    <input type="time" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="oh_sun_start" value="{{$oh->oh_sun_start}}">
                            </div>
                            <div class="col">
                                    <label for="">Closing</label>
                                    <input type="time" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="oh_sun_end" value="{{$oh->oh_sun_end}}">
                            </div>
                       </div>
                    </div>
                </div>
                <button type="submit" >Submit</button>
            </form>
        @endforeach
        </div>
</div>
@endsection