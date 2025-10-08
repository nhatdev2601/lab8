@extends('layouts.app')
@section('content')
<div class="container">
    <h2>Sản phẩm có giá > 100,000 đ</h2>
    
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Tên</th>
                <th>Giá</th>
                <th>Danh mục</th>
                <th>Tồn kho</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>{{ $product->name }}</td>
                <td class="text-danger"><strong>{{ number_format($product->price) }} đ</strong></td>
                <td>{{ $product->category->name }}</td>
                <td>{{ $product->stock }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Quay lại</a>
</div>
@endsection