
@extends('layouts.admin_layout')
@section('dashboard')
<div>


<h1>On Delivery Orders</h1>
       

<div class="content">
        <div class="container-fluid">
          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div class="card-header card-header-primary">
                  <h4 class="card-title ">Orders Details</h4>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table">
                      <thead class=" text-primary">
                        <th>
                          Order Number
                        </th>
                        <th>
                          Email
                        </th>
                        <th>
                          Receiver Name
                        </th>
                        <th>
                          Address
                        </th>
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
                         Delivery Date & Time
                        </th>
                      </thead>
                      <tbody>
                        <tr>
                        <td>{{$details['order_number']}}</td>
                        <td>{{$details['fromemail']}}</td>
                        <td >{{$details['receivername']}}</td>
                        <td >{{$details['receiveraddress']}}</td>
                        <td >{{$details['municipality/city']}}</td>
                        <td >{{$details['province']}}</td>
                        <td >{{$details['receivercontactnumber']}}</td>  
                        <td >{{date('m/d/Y h:i a', strtotime($details['delivery_date']))}}</td>  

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
                    <table class="table">
                      <thead class=" text-primary">
                        <th>
                          Food Name
                        </th>
                        <th>
                          Category
                        </th>
                        <th>
                          Description
                        </th>
                        <th>
                        Quantity
                        </th>
                        <th>
                         Sub Total
                        </th>
                        
                      </thead>
                      <tbody>
                      @foreach($filtered_ondeliveryorders as $filtered_ondeliveryorder)
                        <tr>
                            <td>{{$filtered_ondeliveryorder->menu_name}}</td>
                            <td >{{$filtered_ondeliveryorder->menu_category}}</td>
                            <td>{{$filtered_ondeliveryorder->menu_description}}</td>
                            <td>{{$filtered_ondeliveryorder->quantity}}</td>
                            <td>{{$filtered_ondeliveryorder->menu_price}}</td>  
                        </tr>
                        @endforeach
                        <tr class="mt-5">
                          <td>Shipping Fee: P150</td><q></q>
                        </tr>
                        <tr col-span="5">
                            <td><h3>Total: P {{$total_filtered_ondeliveryorders + 150}}</h3></td>
                        </tr>
                       
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
<div>

  <!-- FORM WITH VALUE -->
  @if($details['proof'])
        <div class="w-100 h-100 py-5 px-2 card-body">
          <h5 class="font-weight-bold h3">Delivery Proof</h5>
            <div class="">
              <img class=" w-50 h-50" src="{{asset('images/'.$details['proof'])}}" alt="Gallery Images">
            </div>
        </div>
            <div class="d-flex">
                  <div class="py-4 px-1">
                    <div>
                      <label for="" class="text-secondary">Date Delivered</label>
                    </div>
                    <input type="date" 
                    value="{{$details['date_delivered']}}"
                    name="date_delivered"
                    readonly
                    > 
                  </div>
                  <div class="py-4 px-1">
                    <div>
                      <label for="" class="text-secondary">Time Delivered</label>
                    </div>
                    <input type="time" 
                    value="{{$details['time_delivered']}}"
                    name="time_delivered"
                    readonly
                    > 
                  </div>
              </div>
       <div class="d-flex flex-col">
          <div>
              <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#editModal">
              Edit  
            </button>
          </div>
          <div>
              <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
              Mark As Received 
            </button>
          </div>
       </div>
  @else
  <!--FORM NO VALUE -->
  <img id="thumb" src="{{asset('images/image-upload.png')}}" class="previewImage img-fluid w-25 h-25"/>
    <form action="{{url('/insert-proof/'.$details['id'])}}" method="post" enctype="multipart/form-data">
          @csrf        
              <label>Proof Image</label>
              <input name = "image" type="file" class="form-control w-25" id="" aria-describedby="emailHelp"  onchange="preview()">
              <span style="color: red">@error('image'){{$message}}@enderror</span><br>
        
              <span style="color: red; display:none" id="notImageupload" class="text-center font-weight-bold h3">The file is not an Image</span><br>
              <div class="d-flex">
                  <div class="py-4 px-1">
                    <div>
                      <label for="" class="text-secondary">Date Delivered</label>
                    </div>
                    <input type="date" 
              
                    name="date_delivered"
                    > 
                  </div>
                  <div class="py-4 px-1">
                    <div>
                      <label for="" class="text-secondary">Time Delivered</label>
                    </div>
                    <input type="time" 
                
                    name="time_delivered"
                    > 
                  </div>
              </div>
          <input type="submit" name="" value="Submit"  class="upload btn btn-outline-primary">
          
        
      </form>
      
  @endif

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Process Order</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        Are you sure you want to mark as received this order?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <a href="{{url('/admin/receiving-order/'.$filtered_ondeliveryorder->order_id.'/'.$filtered_ondeliveryorder->email)}}">
            <button type="button" class="btn btn-primary">Confirm</button>
         </a>
      </div>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
  
      <div class="modal-body">
      <div class="h-25">
        <img class="img-fluid w-100 h-100" src="{{asset('images/'.$details['proof'])}}" alt="Gallery Images" id="thumb2">
      </div>
      <span style="color: red; display:none" id="notImage" class="text-center font-weight-bold h3">The file is not an Image</span><br>

      <form action="{{url('/update-proof/'.$details['id'])}}" method="post" enctype="multipart/form-data" class="w-100">
          @csrf        
              <label>Proof Image</label>
              <input name = "editimage" type="file" class="form-control w-100" id="exampleInputEmail1" aria-describedby="emailHelp" value="{{$details['proof']}}"  onchange="editpreview()">
              <span style="color: red">@error('image'){{$message}}@enderror</span><br>
              <div class="d-flex">
                  <div class="py-4 px-1">
                    <div>
                      <label for="" class="text-secondary">Date Delivered</label>
                    </div>
                    <input type="date" 
                    value="{{$details['date_delivered']}}"
                    name="edit_date_delivered"
                    > 
                  </div>
                  <div class="py-4 px-1">
                    <div>
                      <label for="" class="text-secondary">Time Delivered</label>
                    </div>
                    <input type="time" 
                    value="{{$details['time_delivered']}}"
                    name="edit_time_delivered"
                    > 
                  </div>
              </div>
      
          <input type="submit" name="update" id=""  value="Update"  class="editbtn btn btn-outline-primary">
          
          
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
      </div>
    
    </div>
  </div>
</div>
    
   







@endsection