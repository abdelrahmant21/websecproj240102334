@extends('layouts.master')

@section('title','Even Numbers')

@section('content')

<h2>Even Numbers</h2>

<ul>

@for($i=1;$i<=20;$i++)

@if($i%2==0)

<li>{{ $i }}</li>

@endif

@endfor

</ul>

@endsection