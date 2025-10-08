@extends('layouts.app')
@section('content')
<div class="container">
    <h2>Danh sách Users và Profile</h2>
    
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Tên User</th>
                <th>Email</th>
                <th>Địa chỉ</th>
                <th>Số điện thoại</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->profile->address ?? 'Chưa có' }}</td>
                <td>{{ $user->profile->phone ?? 'Chưa có' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $users->links() }}
</div>
@endsection