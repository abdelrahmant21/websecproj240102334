@extends('layouts.master')

@section('title','Calculator')

@section('content')

<h2>Simple Calculator</h2>

<input id="n1" class="form-control mb-2" placeholder="Number 1">

<input id="n2" class="form-control mb-2" placeholder="Number 2">

<button onclick="calc('+')" class="btn btn-primary">+</button>
<button onclick="calc('-')" class="btn btn-warning">-</button>
<button onclick="calc('*')" class="btn btn-success">*</button>
<button onclick="calc('/')" class="btn btn-danger">/</button>

<h3 class="mt-3">Result: <span id="res">0</span></h3>

<script>

function calc(op){

let a=parseFloat(document.getElementById('n1').value)
let b=parseFloat(document.getElementById('n2').value)

let r=0

if(op=='+') r=a+b
if(op=='-') r=a-b
if(op=='*') r=a*b
if(op=='/') r=a/b

document.getElementById('res').innerText=r

}

</script>

@endsection