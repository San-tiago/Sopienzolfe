
@extends('layouts.admin_layout')
@section('dashboard')

<div class="content">
        <div class="container-fluid">
          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div class="card-header">
                  <h4 class="text-center text-secondary">Order Details</h4>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table text-truncate">
                      <thead class=" text-primary">
                        <th>
                          Email
                        </th>
                        <th>
                          Receiver Name
                        </th>
                        <th>
                          Payment Type
                        </th>
                        <th>
                          Address
                        </th>
                       
                      </thead>
                      <tbody>
                        <tr>
                        <td>{{$details['fromemail']}}</td>
                        <td >{{$details['receivername']}}</td>
                        <td >{{$details['payment_type']}}</td>
                        <td >{{$details['receiveraddress']}}</td>
                        

                        </tr>
                       
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-12">
              <div class="card">
              <table class="table text-truncate">
                      <thead class=" text-primary">
                       
                        <th>
                        Municipality/City
                        </th>
                        <th>
                         Province/Region
                        </th>
                        <th>
                         Contact Number
                        </th>
                        <th>
                         Delivery Date
                        </th>
                        <th>
                         Delivery Time
                        </th>
                      </thead>
                      <tbody>
                        <tr>
                      
                        <td >{{$details['municipality/city']}}</td>
                        <td >{{$details['province']}}</td>
                        <td >{{$details['receivercontactnumber']}}</td>  
                        <td >{{date('m/d/Y', strtotime($details['delivery_date']))}}</td>  
                        <td >{{date('h:i a', strtotime($details['delivery_date']))}}</td>  
                        </tr>
                       
                      </tbody>
                    </table>
              </div>
            </div>

            <div class="col-md-12"> 
              <div class="card">
                
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table text-truncate">
                      <thead class=" text-primary">
                        <th>
                          Food Name
                        </th>
                        <th>
                          Category
                        </th>
                   
                        <th>
                        Quantity
                        </th>
                        <th>
                         Sub Total
                        </th>
                    
                      </thead>
                      <tbody>
                      @foreach($filtered_processorders as $filtered_processorder)
                        <tr>
                            <td>{{$filtered_processorder->menu_name}}</td>
                            <td >{{$filtered_processorder->menu_category}}</td>
                            <td>{{$filtered_processorder->quantity}}</td>
                            <td>P {{$filtered_processorder->menu_price}}.00</td>  
                           

                        </tr>
                        @endforeach
            
                       
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>


            
            <div class="col-md-12 w-25">
              <div class="card w-50">
                
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table">
                      <thead class=" text-primary">
                        <th>
                          Shipping Fee
                        </th> 
                        <th>
                          Total
                        </th>
                        
                      </thead>
                      <tbody>
                        <tr>
                            <td>P 150.00</td>
                            <td >P {{$total_filtered_processorders + 150}}.00</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-12"> 
              <div class="card">
                
                <div class="card-body">
                  <div class="table-responsive">
                  @if(!$details['delivery_platform'] && !$details['rider_name'] && !$details['rider_contactnumber'])
                      <form action="{{url('/update-riderdetails/'.$details['id'])}}" method="post">
                        @csrf
                        <div class="form-group">
                          <h4 for="exampleInputEmail1" class="">Delivery Platform</h4>
                          <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Ex. Food Panda, Sopienzolfe" value="{{ old('delivery_platform') }}" name="delivery_platform">
                              @error('delivery_platform')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                              @enderror
                        </div>
                        <div class="form-group">
                        <h4 for="exampleInputEmail1" class="">Rider Name</h4>
                          <input type="text" class="form-control" id="exampleInputPassword1" placeholder="" name="rider_name"  value="{{ old('rider_name') }}">
                          @error('rider_name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                              @enderror
                        </div>
                        <h4 for="exampleInputEmail1" class="">Contact Number</h4>
                          <input type="text" class="form-control" id="contactnumber" placeholder="Ex. 09999999999" name="rider_contactnumber" value="{{ old('rider_contactnumber') }}" maxLength="13">
                          @error('rider_contactnumber')
                                <span class="invalid-feedback" role="alert">
                                  <strong>Contact number is required. Please provide 11 digits number.</strong>
                                </span>
                            @enderror
                        </div>
                        @if($errors->any())
                          <div class="alert alert-danger">
                              <p><strong>Opsss something went wrong</strong></p>
                              <ul>
                              @foreach ($errors->all() as $error)
                                  <li>{{ $error }}</li>
                              @endforeach
                              </ul>
                          </div>
                      @endif
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                  
                  @else
                  <form >
                      
                        <div class="form-group">
                          <h4 for="exampleInputEmail1" class="">Delivery Platform</h4>
                          <input readonly type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Ex. Food Panda, Sopienzolfe" value="{{$details['delivery_platform'] }}" name="delivery_platform">
                            
                        </div>
                        <div class="form-group">
                        <h4 for="exampleInputEmail1" class="">Rider Name</h4>
                          <input readonly type="text" class="form-control" id="exampleInputPassword1" placeholder="" name="rider_name"  value="{{ $details['rider_name'] }}">
                         
                        </div>
                        <h4 for="exampleInputEmail1" class="">Contact Number</h4>
                          <input readonly type="text" class="form-control" id="exampleInputPassword1" placeholder="Ex. 09999999999" name="rider_contactnumber" value="{{ $details['rider_contactnumber'] }}">
                        
                        </div>
                    
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#editModal">Edit</button>
                    </form>
                    @if($errors->any())
                          <div class="alert alert-danger">
                              <p><strong>Opsss something went wrong</strong></p>
                              <ul>
                              @foreach ($errors->all() as $error)
                                  <li>{{ $error }}</li>
                              @endforeach
                              </ul>
                          </div>
                      @endif
                  @endif
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
<div>
  
@if($details['delivery_platform'] && $details['rider_name'] && $details['rider_contactnumber'])

<div class="pl-4 py-4">
    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
      Deliver Order
    </button>
</div>
@endif

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Deliver Order</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        Are you sure you want to deliver this order?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <a href="{{url('/admin/delivering-order/'.$filtered_processorder->order_id.'/'.$filtered_processorder->email)}}">
            <button type="button" class="btn btn-primary">Confirm</button>
         </a>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Delivery Details</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
      <form action="{{url('/update-riderdetails/'.$details['id'])}}" method="post">
                        @csrf
                        <div class="form-group">
                          <h4 for="exampleInputEmail1" class="">Delivery Platform</h4>
                          <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Ex. Food Panda, Sopienzolfe" value="{{$details['delivery_platform'] }}" name="delivery_platform">
                              @error('delivery_platform')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                              @enderror
                        </div>
                        <div class="form-group">
                        <h4 for="exampleInputEmail1" class="">Rider Name</h4>
                          <input type="text" class="form-control" id="exampleInputPassword1" placeholder="" name="rider_name"  value="{{$details['rider_name'] }}">
                          @error('rider_name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                              @enderror
                        </div>
                        <h4 for="exampleInputEmail1" class="">Contact Number</h4>
                          <input type="text" class="form-control" id="exampleInputPassword1" placeholder="Ex. 09999999999" name="rider_contactnumber" value="{{$details['rider_contactnumber'] }}">
                          @error('rider_contactnumber')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        @if($errors->any())
                          <div class="alert alert-danger">
                              <p><strong>Opsss something went wrong</strong></p>
                              <ul>
                              @foreach ($errors->all() as $error)
                                  <li>{{ $error }}</li>
                              @endforeach
                              </ul>
                          </div>
                      @endif
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        
                            <button type="submit" class="btn btn-primary">Update</button>
                      
                      </div>
                    </form>
      </div>
  
    </div>
  </div>
</div>
    
   







@endsection