
@extends('layouts.menu')

@section('content')

   <!-- Start Gallery -->
   <div class="gallery-box">
                <div class="container">
                        <div class="w-100 row">
                            <div class="">
                                <div class="w-100 ">
                                 <div class="w-100 d-flex justify-content-center align-item-center">
                                <img class="w-25" src="{{asset('images/sopien.jpg')}}"/>
                                </div>
                            </div>
                           <form action="{{url('/add-rating')}}" method="post">
                                    @csrf
                                    <div class="rating-css">
                                            <div class="star-icon">
                                                <input type="radio" value="1" name="product_rating" checked id="rating1">
                                                <label for="rating1" class="fa fa-star"></label>
                                                <input type="radio" value="2" name="product_rating" id="rating2">
                                                <label for="rating2" class="fa fa-star"></label>
                                                <input type="radio" value="3" name="product_rating" id="rating3">
                                                <label for="rating3" class="fa fa-star"></label>
                                                <input type="radio" value="4" name="product_rating" id="rating4">
                                                <label for="rating4" class="fa fa-star"></label>
                                                <input type="radio" value="5" name="product_rating" id="rating5">
                                                <label for="rating5" class="fa fa-star"></label>
                                            </div>
                                            <input type="hidden" name="user_id" value="{{ Auth::id()}}">
                                        </div>
                                    <div class="d-flex justify-content-center align-item-center w-100"> 
                                            <div class=" w-25 py-2">
                                                    <textarea type="text" placeholder="Comment ..." class="w-100 py-3 px-2" name="comment"></textarea>
                                                </div>
                                    </div>
                                        <div class="d-flex justify-content-center align-item-center ">
                                            <div class="px-2">
                                                <a href="/home" class="btn btn-common">Later</a>
                                            </div>
                                            <div class="px-2">
                                                <button class="btn btn-common" type="submit">Submit</button>
                                            </div>
                                        </div>
                           </form>
                        </div>
                    </div>
             





@endsection



