
@extends('layouts.admin_layout')
@section('dashboard')
<div class="content">
        <div class="container-fluid">
          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div class="card-header">
                  <h4 class="text-center text-secondary">Orders Details</h4>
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
                      @foreach($filtered_approveorders as $filtered_approveorder)
                        <tr>
                            <td>{{$filtered_approveorder->menu_name}}</td>
                            <td >{{$filtered_approveorder->menu_category}}</td>
                            <td>{{$filtered_approveorder->quantity}}</td>
                            <td>P{{$filtered_approveorder->menu_price}}.00</td>  
                           

                        </tr>
                        @endforeach
                     
                       
                      </tbody>
                    
                    </table>
                  </div>
                  @if($details['note'])
                        <div class="alert alert-warning w-50 " role="alert">
                           Order Note: "{{$details['note']}}"
                        </div>
                    @endif
                </div>
                <div class="px-4 py-2">
                   
                    @if($details['start_order_process'])
                    <h3>Estimated Order Process</h3>
                      <div class="table text-truncate">
                        <label for="" class="text-secondary">Order Process Start</label>
                        <input 
                        type="datetime-local" 
                        name="start_order_process" 
                        value ="{{$details['start_order_process']}}"
                        class="px-1"
                        readonly> 
                      </div>
                      <div>
                        <label for="" class="text-secondary">Order Process End</label>
                        <input 
                        type="datetime-local" 
                        value ="{{$details['end_order_process']}}"
                        class="px-1"
                        name="start_order_process" readonly> 
                      </div>
                      <div class="py-2">
                      <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#editestimateModal">
                      Edit
                    </button>
                      </div>
                    </div>
                    
                    @endif
              </div>
            </div>
            
            <div class="col-md-12 w-50">
              <div class="card w-100">
                
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table text-truncate">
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
                            <td >P {{$total_filtered_approveorders + 150}}.00</td>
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



<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
  Process Order
</button>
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
        Are you sure you want to process this order?
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <a href="{{url('/admin/processing-order/'.$filtered_approveorder->order_id.'/'.$filtered_approveorder->email)}}">
            <button type="button" class="btn btn-primary">Confirm</button>
         </a>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="estimateModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">  Set Estimated Order Process</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
            <form action="{{url('/admin/update-estimatedtime/'.$details['fromemail'])}}" method="post">
             @csrf 
            <div>
                <div>
                  <label for="" class="text-secondary">Order Process Start</label>
                </div>
                <input type="datetime-local" 
                name="start_order_process"
                > 
              </div>
            <div>
              <div>
                  <label for="" class="text-secondary">Order Process End</label>
                  </div>
                  <input type="datetime-local" 
                  name="end_order_process">
                  
              </div>
        
              <div class="modal-footer"> 
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
             
              <button type="submit" class="btn btn-primary">Confirm</button>
            </div>
            </form>
      </div>
    
    </div>
  </div>
</div>


<div class="modal fade" id="editestimateModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Edit  Set Estimated Order Process</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
            <form action="{{url('/admin/update-estimatedtime/'.$details['fromemail'])}}" method="post">
             @csrf 
            <div>
                <div>
                  <label for="" class="text-secondary">Order Process Start</label>
                </div>
                <input type="datetime-local" 
                value ="{{$details['start_order_process']}}"
                name="start_order_process"
                > 
              </div>
            <div>
              <div>
                  <label for="" class="text-secondary">Order Process End</label>
                  </div>
                  <input type="datetime-local" 
                  value ="{{$details['end_order_process']}}"
                  name="end_order_process"> 
              </div>
        
              <div class="modal-footer"> 
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
             
              <button type="submit" class="btn btn-primary">Update</button>
            </div>
            </form>
      </div>
    
    </div>
  </div>
</div>
    
   <script>
     var today = new Date();
    var deliver = today.setDate(today.getDate()+ 2);
    deliver = new Date(deliver).toISOString().slice(0, 16);
    document.getElementsByName("end_order_process")[0].min = deliver;
   </script>






@endsection