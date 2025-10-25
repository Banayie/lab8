@extends('layouts.app')

@section('content')
<h2>Thêm sản phẩm mới</h2>

@if($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('products.store') }}" method="POST">
    @csrf
    <label>Tên sản phẩm</label>
    <input type="text" name="name" value="{{ old('name') }}" required>

    <label>Giá</label>
    <input type="number" name="price" value="{{ old('price') }}" required>

    <label>Tồn kho</label>
    <input type="number" name="stock" value="{{ old('stock') }}" required>

    <label>Danh mục</label>
    <select name="category_id" required>
        @foreach($categories as $c)
            <option value="{{ $c->id }}">{{ $c->name }}</option>
        @endforeach
    </select>

    <button type="submit">Lưu</button>
</form>
@endsection
