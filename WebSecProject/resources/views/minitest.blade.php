@extends('layouts.master')

@section('title','MiniTest')

@section('content')

<h2>Supermarket Bill</h2>

<p>Bill No: {{ $bill->bill_no }}</p>
<p>Customer: {{ $bill->customer }}</p>

<table class="table table-bordered">

<tr>
<th>#</th>
<th>Item</th>
<th>Qty</th>
<th>Price</th>
<th>Total</th>
</tr>

@php $grand=0; @endphp

@foreach($bill->items as $i=>$item)

@php
$total=$item->qty*$item->price;
$grand+=$total;
@endphp

<tr>
<td>{{ $i+1 }}</td>
<td>{{ $item->name }}</td>
<td>{{ $item->qty }}</td>
<td>{{ $item->price }}</td>
<td>{{ $total }}</td>
</tr>

@endforeach

<tr>
<td colspan="4">Grand Total</td>
<td>{{ $grand }}</td>
</tr>

</table>

@endsection