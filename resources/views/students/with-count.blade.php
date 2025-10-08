@extends('layouts.app')
@section('content')
<div class="container">
    <h2>Sinh viên với số lượng môn học</h2>
    
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Tên sinh viên</th>
                <th>Email</th>
                <th>Số lượng môn học</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $student)
            <tr>
                <td>{{ $student->name }}</td>
                <td>{{ $student->email }}</td>
                <td><span class="badge bg-success">{{ $student->courses_count }}</span></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Quay lại</a>
</div>
@endsection