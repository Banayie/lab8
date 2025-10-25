@extends('layouts.app')

@section('content')
<h2>Chỉnh sửa sản phẩm</h2>

@if($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('products.update', $product->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Tên sản phẩm</label>
    <input type="text" name="name" value="{{ old('name', $product->name) }}" required>

    <label>Giá</label>
    <input type="number" name="price" value="{{ old('price', $product->price) }}" required>

    <label>Tồn kho</label>
    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required>

    <label>Danh mục</label>
    <select name="category_id" required>
        @foreach($categories as $c)
            <option value="{{ $c->id }}" @if($product->category_id == $c->id) selected @endif>{{ $c->name }}</option>
        @endforeach
    </select>

    <button type="submit">Cập nhật</button>
</form>
@endsection
