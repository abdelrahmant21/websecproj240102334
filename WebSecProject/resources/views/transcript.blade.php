@extends('layouts.master')

@section('title','Transcript')

@section('content')

<h2>Student Transcript</h2>

<p>Name: {{ $student['name'] }}</p>
<p>ID: {{ $student['id'] }}</p>
<p>Level: {{ $student['level'] }}</p>

<table class="table table-bordered">

<tr>
<th>Course</th>
<th>Credit</th>
<th>Grade</th>
</tr>

@foreach($courses as $c)

<tr>
<td>{{ $c['title'] }}</td>
<td>{{ $c['credit'] }}</td>
<td>{{ $c['grade'] }}</td>
</tr>

@endforeach

</table>

@endsection