@extends('layouts.app')
@section('content')
<div class="container">
    <h2>Danh mục với số lượng sản phẩm</h2>
    
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Tên danh mục</th>
                <th>Mô tả</th>
                <th>Số lượng sản phẩm</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $category)
            <tr>
                <td>{{ $category->name }}</td>
                <td>{{ $category->description }}</td>
                <td><span class="badge bg-primary">{{ $category->products_count }}</span></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Quay lại</a>
</div>
@endsection