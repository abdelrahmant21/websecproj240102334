@extends('layouts.master')

@section('title','Prime Numbers')

@section('content')

<h2>Prime Numbers</h2>

<ul>

@for($i=2;$i<=50;$i++)

@php
$prime=true;

for($j=2;$j<$i;$j++){

if($i%$j==0){
$prime=false;
break;
}

}
@endphp

@if($prime)

<li>{{ $i }}</li>

@endif

@endfor

</ul>

@endsection