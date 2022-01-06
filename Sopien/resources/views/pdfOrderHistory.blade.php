<!DOCTYPE html>
<html>
<head>
<style>
#customers {
  font-family: Arial, Helvetica, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

#customers td, #customers th {
  border: 1px solid #ddd;
  padding: 8px;
}

#customers tr:nth-child(even){background-color: #f2f2f2;}

#customers tr:hover {background-color: #ddd;}

#customers th {
  padding-top: 12px;
  padding-bottom: 12px;
  text-align: left;
  background-color: #FFA500;
  color: white;
}
</style>
</head>
<body>

<h1>Order History</h1>

<table id="customers">
  <tr>
    <th>Received By</th>
    <th>Payment Type</th>
    <th>Addess</th>
    <th>Contact Number</th>
    <th>Date</th>
    <th>Food Item(s)</th>
    <th>Total</th>
  </tr>
@foreach($order_history as $history)
    <tr>
        <td>
            {{$history->receivername}}
        </td>
        <td>
            {{$history->payment_type}}
        </td>
        <td>
            {{$history->receiveraddress}}
        </td>
        <td>
            {{$history->receivercontactnumber}}
        </td>
        <td>
            {{$history->created_at}}
        </td>
        <td>
               @foreach($ho as $orderhistory)
                    @if($history->id === $orderhistory->order_id)
                        {{$orderhistory->menu_name}} ({{$orderhistory->quantity}}),
                    @endif
               @endforeach
        </td>
        <td>
        @foreach($ho as $orderhistory)
                    @if($history->id === $orderhistory->order_id)
                        P{{$total + 150}}
                    @endif
               @endforeach
        </td>
    </tr>
    
@endforeach
</table>

</body>
</html>


