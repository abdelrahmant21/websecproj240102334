@extends('layouts.master')

@section('title','Multiplication Table')

@section('content')

<h2>Multiplication Table of {{ $j }}</h2>

<ul>

@for($i=1;$i<=10;$i++)

<li>{{ $j }} × {{ $i }} = {{ $j*$i }}</li>

@endfor

</ul>

@endsection