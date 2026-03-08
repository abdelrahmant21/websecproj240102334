@extends('layouts.master')

@section('title','GPA Simulator')

@section('content')

<h2>GPA Simulator</h2>

<table class="table table-bordered">

<thead class="table-dark">
<tr>
<th>Course</th>
<th>Credit</th>
<th>Grade</th>
</tr>
</thead>

<tbody>

@foreach($courses as $i=>$c)

<tr>

<td>{{ $c['code'] }} - {{ $c['title'] }}</td>

<td id="credit-{{ $i }}">{{ $c['credit'] }}</td>

<td>

<select id="grade-{{ $i }}" onchange="calcGPA()" class="form-select">

<option value="">Select</option>
<option value="4">A</option>
<option value="3">B</option>
<option value="2">C</option>
<option value="1">D</option>
<option value="0">F</option>

</select>

</td>

</tr>

@endforeach

</tbody>
</table>

<h4>Total Credits: <span id="totalCredits">0</span></h4>
<h4>GPA: <span id="gpa">0.00</span></h4>

<div id="courseData" data-count="{{ count($courses) }}"></div>

<script>

function calcGPA(){

let credits = 0
let points = 0

let count = parseInt(document.getElementById('courseData').getAttribute('data-count'))

for(let i=0;i<count;i++){

let credit = parseFloat(document.getElementById('credit-'+i).innerText)

let grade = parseFloat(document.getElementById('grade-'+i).value)

if(!isNaN(grade)){

credits += credit
points += grade * credit

}

}

let gpa = credits>0 ? points/credits : 0

document.getElementById('totalCredits').innerText = credits
document.getElementById('gpa').innerText = gpa.toFixed(2)

}

</script>

@endsection