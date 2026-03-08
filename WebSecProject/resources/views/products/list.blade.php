@extends('layouts.master')

@section('title','Products')

@section('content')

<div class="row">

@foreach($products as $p)

<div class="col-md-4">

<div class="card mb-4">

<img src="{{ $p['image'] }}" class="card-img-top">

<div class="card-body">

<h5>{{ $p['name'] }}</h5>

<p>{{ $p['description'] }}</p>

<p><b>{{ $p['price'] }} EGP</b></p>

<button class="btn btn-primary">Add To Cart</button>

</div>

</div>

</div>

@endforeach

</div>

@endsection