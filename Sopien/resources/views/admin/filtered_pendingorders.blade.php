
@extends('layouts.admin_layout')

@section('dashboard')

<div class="content">
        <div class="container-fluid">
          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div class="card-header">
                  <h4 class="text-center text-secondary" style="color">Order Details</h4>
                </div>
                @foreach($filtered_pendingorders as $filtered_pendingorder)
                @endforeach
                <form action="{{url('/view-pending-receipt/pdf/'.$filtered_pendingorder->email.'/'.$filtered_pendingorder->user_id)}}" method="post" class="pl-4">
                    @csrf
                  <button type="submit" class="btn btn-primary ">View Receipt</button>
                </form>
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table text-truncate">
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
                        <th >
                          Payment Type
                        </th>
                        <th>
                          Address
                        </th>
                     
                      </thead>
                      <tbody>
                        <tr>
                        <td>{{$details['order_number']}}</td>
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
                    <table class="table">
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
                      @foreach($filtered_pendingorders as $filtered_pendingorder)
                        <tr>
                            <td>{{$filtered_pendingorder->menu_name}}</td>
                            <td >{{$filtered_pendingorder->menu_category}}</td>
                            <td >{{$filtered_pendingorder->quantity}}</td>

                            <td >P{{$filtered_pendingorder->menu_price}}.00</td>  
                           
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
                            <td >P {{$total_filtered_pendingorders + 150}}.00</td>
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
  Accept Order
</button>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Accept Order</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        Are you sure do you want to accept this order?
      </div>
      <div class="modal-footer">
      <button type="button" class="secondaryBtn" data-dismiss="modal">Close</button>
      <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#downloadModal">
          Confirm
      </button>
      </div>
    </div>
  </div>
</div>
    
   

   <!--      <form action="{{url('/decline-order/'.$filtered_pendingorder->order_id.'/'.$filtered_pendingorder->email)}}" method="POST">
        @csrf
            <div class="input-group mb-3">
                    <input type="text" name = "message"class="form-control" placeholder="Send message" aria-label="Recipient's username" aria-describedby="basic-addon2">
                    <div class="input-group-append">
                        <input class="btn btn-danger" type="submit" value = "Decline Order">
                    </div>
                    
                </div>
        </form> -->
<!--         <a href="{{url('/decline-order/'.$filtered_pendingorder->order_id.'/'.$filtered_pendingorder->email)}}"><button class="btn btn-danger" type="submit">Decline Order</button></a>
 -->        
      <!-- Button trigger modal -->
      
        <button type="button" class="secondaryBtn" data-toggle="modal" data-target="#cancelOrderModal">
          Decline Order
        </button>
      

<!-- Modal -->
<div class="modal fade" id="cancelOrderModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Decline Order</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        Are you sure do you want to decline this order?
      <form action="{{url('/decline-order/'.$filtered_pendingorder->order_id.'/'.$filtered_pendingorder->email)}}" method="post">
        @csrf
      </div>

      
      <div class="modal-footer">
        <button type="button" class="secondaryBtn" data-dismiss="modal">Close</button>
        <a href="">
          <button type="submit" class="btn btn-primary">Confirm</button>
        </a>
      </form>
      </div>
    </div>
  </div>
</div>
        
        @if(session('adminmessage_sent'))
            <div class="d-flex justify-content-center alert alert-success" role="alert">
             <h5>{{Session::get('adminmessage_sent')}}</h5>
            </div>
         @endif
</div>






<!-- Button trigger modal -->


<!--Confirm Modal Modal -->
<div class="modal fade" id="downloadModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Order Receipt</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        Do you want to download the receipt?
      </div>
      <div class="modal-footer">
      <form action="{{url('/admin/approving-order/'.$filtered_pendingorder->order_id.'/'.$filtered_pendingorder->email)}}" method="post">
          @csrf
            
                <a href="">
                    <button type="submit" class="secondaryBtn " id="approveButton">No</button>
                </a>
        </form>
      <form action="{{url('/receipt/pdf/'.$filtered_pendingorder->email.'/'.$filtered_pendingorder->user_id)}}" method="post">
        @csrf
            
               
    
       
              
             <!--  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button> -->
              <button type="submit" class="btn btn-primary " onclick="generate()">Yes</button>

        </form>
      </div>
    </div>
  </div>
</div>
<script>
/* let approveButton = document.getElementById("approveButton");
let generateButton = document.getElementById("generateButton");
let payment = document.getElementById("payment");
let text = document.getElementById("text");
approveButton.style.display = "none";
text.style.display = "none"; */

  function generate(){
    approveButton.style.display = "block";
    text.style.display = "block";
    generateButton.style.display = "none";
    payment.style.display = "none";

  }
</script>
@endsection