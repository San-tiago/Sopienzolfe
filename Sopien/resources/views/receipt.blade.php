
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
  
    <style>
        /* -------------------------------------
    GLOBAL
    A very basic CSS reset
------------------------------------- */
* {
    margin: 0;
    padding: 0;
    font-family: "Helvetica Neue", "Helvetica", Helvetica, Arial, sans-serif;
    box-sizing: border-box;
    font-size: 14px;
}
th{

    text-transform: uppercase;
}
td, th{
    white-space: nowrap;
    
}
img {
    max-width: 100%;
}

body {
    -webkit-font-smoothing: antialiased;
    -webkit-text-size-adjust: none;
    width: 100% !important;
    height: 100%;
    line-height: 1.6;
    padding: 0 2rem;
}

/* Let's make sure all tables have defaults */
table td {
}

/* -------------------------------------
    BODY & CONTAINER
------------------------------------- */
body {
    background-color: white;
}

.body-wrap {
    background-color: white;
    width: 100%;
}

.container {
    display: block !important;
    width: 100%;
    margin: 0 auto !important;
    /* makes it centered */
    clear: both !important;
}

.content {
    width:100%;
    display: block;
    padding: 20px;
}

/* -------------------------------------
    HEADER, FOOTER, MAIN
------------------------------------- */
.main {
    background: #fff;
/*     border: 1px solid #e9e9e9; */
    border-radius: 3px;
}

.content-wrap {
    padding: 20px;
}

.content-block {
    padding: 0 0 20px;
}

.header {
    width: 100%;
    margin-bottom: 20px;
}

.footer {
    width: 100%;
    clear: both;
    color: #999;
    padding: 20px;
}
.footer a {
    color: #999;
}
.footer p, .footer a, .footer unsubscribe, .footer  {
    font-size: 12px;
}

/* -------------------------------------
    TYPOGRAPHY
------------------------------------- */
h1, h2, h3 {
    font-family: "Helvetica Neue", Helvetica, Arial, "Lucida Grande", sans-serif;
    color: #000;
    margin: 40px 0 0;
    line-height: 1.2;
    font-weight: 400;
}

h1 {
    font-size: 32px;
    font-weight: 500;
}

h2 {
    font-size: 24px;
}

h3 {
    font-size: 18px;
}

h4 {
    font-size: 14px;
    font-weight: 600;
}

p, ul, ol {
    margin-bottom: 10px;
    font-weight: normal;
}
p li, ul li, ol li {
    margin-left: 5px;
    list-style-position: inside;
}

/* -------------------------------------
    LINKS & BUTTONS
------------------------------------- */
a {
    color: #1ab394;
    text-decoration: underline;
}

.btn-primary {
    text-decoration: none;
    color: #FFF;
    background-color: #1ab394;
    border: solid #1ab394;
    border-width: 5px 10px;
    line-height: 2;
    font-weight: bold;
    text-align: center;
    cursor: pointer;
    display: inline-block;
    border-radius: 5px;
    text-transform: capitalize;
}

/* -------------------------------------
    OTHER STYLES THAT MIGHT BE USEFUL
------------------------------------- */
.last {
    margin-bottom: 0;
}

.first {
    margin-top: 0;
}

.aligncenter {
    text-align: center;
}

.alignright {
    text-align: right;
}

.alignleft {
    text-align: left;
}

.clear {
    clear: both;
}

/* -------------------------------------
    ALERTS
    Change the class depending on warning email, good email or bad email
------------------------------------- */
.alert {
    font-size: 16px;
    color: #fff;
    font-weight: 500;
    padding: 20px;
    text-align: center;
    border-radius: 3px 3px 0 0;
}
.alert a {
    color: #fff;
    text-decoration: none;
    font-weight: 500;
    font-size: 16px;
}
.alert.alert-warning {
    background: #f8ac59;
}
.alert.alert-bad {
    background: #ed5565;
}
.alert.alert-good {
    background: #1ab394;
}

/* -------------------------------------
    INVOICE
    Styles for the billing table
------------------------------------- */
.invoice {
    margin: 0px auto;
    text-align: left;
    width: 80%;
}
.invoice td {
    padding: 5px 0;
}
.invoice .invoice-items {
    width: 100%;
}
.invoice .invoice-items  {
    border-top: #eee 1px solid;
}
.invoice .invoice-items .total  {
    border-top: 2px solid #333;
    border-bottom: 2px solid #333;
    font-weight: 700;
}
.Logo{
   
    width: 170px;
    height: 150px;
    object-fit: cover;
}
.info{
    padding-top: 90px;
    padding-left: 37px;
    padding-left: 37px;
}
.info img{
margin: 0px;
}
.info p{
    margin: 0 0 0 10px;
}
.info span{
    font-weight: bold;
}
.title{
    margin-top: 30px;
    width: 100%;
    padding-left: 37px;
}
/* -------------------------------------
    RESPONSIVE AND MOBILE FRIENDLY STYLES
------------------------------------- */
table {
  font-family: arial, sans-serif;
  border-collapse: collapse;
  width: 100%;
  padding: 1rem 3rem;
}

td, th {
  border: 1px solid #dddddd;
  text-align: center;
  padding: 8px;
}

tr:nth-child(even) {
  background-color: #dddddd;
}
@media only screen and (max-width: 640px) {
    h1, h2, h3, h4 {
        font-weight: 600 !important;
        margin: 20px 0 5px !important;
    }

    h1 {
        font-size: 22px !important;
    }

    h2 {
        font-size: 18px !important;
    }

    h3 {
        font-size: 16px !important;
    }

    .container {
        width: 100% !important;
    }

    .content, .content-wrap {
        padding: 10px !important;
    }

    .invoice {
        width: 100% !important;
    }
}
    </style>
</head>
<body>

<div class="info">
    <img src="{{public_path('images/sopien.jpg')}}" alt="Sopien Logo" class="Logo">
    <div>
    <p> <span> Addess: </span> Silang Cavite</p>
<p> <span>Contact Number : </span> 0966 591 3386
</p>
    </div>
</div>
<div class="title">
    <h2>Order Details</h2>
</div>


<table class="table text-truncate">
  <tr class="table text-truncate">
    <th class="">Order Number</th>
    <th>Received By</th>
    <th>Payment Type</th>   
    <th>Address</th>   

  </tr>
  <tr>
    @foreach($details as $detail)
        <td>{{$detail->order_number}}</td>
        <td>{{$detail->receivername}}</td>
        <td>{{$detail->payment_type}}</td>
        <td>{{$detail->receiveraddress}}</td>


    @endforeach
  </tr>

</table>

<table class="table text-truncate">
  <tr class="table text-truncate ">

    <th class="text-center">Delivery Date</th>   
    <th>Delivery Time</th>   

  </tr>
  <tr>
    @foreach($details as $detail)

        <td>{{date('d-m-Y', strtotime($detail->delivery_date))}}</td>
        <td>{{date('h:i a', strtotime($detail->delivery_date))}}</td>

    @endforeach
  </tr>

</table>
<div class="title">
    <h2>Food Item(s)</h2>
</div>
<table>

    <tr>
        <th>Food Name</th>
        <th>Quantity</th>
        <th>Item Cost</th>
    </tr>
   
    @foreach($filtered_pendingorders as  $filtered_pendingorder)
    <tr>
        <td>{{$filtered_pendingorder->menu_name}}</td>
        <td >{{$filtered_pendingorder->quantity}}</td>
        <td class="">P {{{$filtered_pendingorder->menu_price}}}.00</td>
    </tr>
    @endforeach
</table>
<table>
    <tr>
        <th>Shipping Fee</th>
        <th class="text-uppercase">Total</th>
    </tr>
    <tr>
        <td>P 150.00</td>
        <td class="">P {{{$total_filtered_pendingorders+150}}}.00</td>
    </tr>
</table>



<hr class="mt-5">
<div class="d-flex justify-content-center w-100 py-5">
    <h4 style="text-align:center">Nothing follows</h4>
</div>
</body>
</html>
</body>
</html>