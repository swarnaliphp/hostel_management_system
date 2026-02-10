@extends('admin.layouts.app')
@section('content')
<form method="POST" action="{{ route('students.store') }}">
@csrf
<input name="name" placeholder="Name">
<input name="email" placeholder="Email">
<input name="roll_no" placeholder="Roll No">
<input name="course" placeholder="Course">
<button>Add</button>
</form>
@endsection