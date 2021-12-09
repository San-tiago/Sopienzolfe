@extends('layouts.admin_layout')
@section('dashboard')

<div class="col-md-12">
@foreach($menusales as $menusale)
              <div class="card">
              <div class="card-header card-header-primary">
                  <h4 class="card-title ">{{$menusale->menu_name}}</h4>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table">
                      <thead class=" text-primary">
                        <th >ID</th>
                        <th >Food Item</th>
                        <th >Total Price</th>
                        <th >Quantity</th>
                        <th >Date</th>
                      </thead>
                      <tbody>
                   
                        <tr>
                        <td >{{$menusale->id}}</td>
                        <td >{{$menusale->menu_name}}</td>
                        <td >{{$menusale->menu_price}}</td>
                        <td >{{$menusale->quantity}}</td>
                        <td >{{$menusale->created_at}}</td>   
                        </tr>
                        @endforeach
                        
                       
                      </tbody>
                    </table>
                    <h3>Total : {{$menusales_sum}}</h3>
                  </div>
                </div>
              </div>
            </div>
@endsection