@extends('layouts.app')

@section('content')
<h2>Kết quả bài 8 – Eloquent Query Builder</h2>

<hr>
<h3>1. Sản phẩm có giá > 100,000</h3>
<ul>
    @foreach($expensiveProducts as $p)
        <li>{{ $p->name }} - {{ number_format($p->price) }} đ</li>
    @endforeach
</ul>

<hr>
<h3>2. Số lượng sản phẩm theo từng danh mục</h3>
<ul>
    @foreach($productCountByCategory as $cat)
        <li>{{ $cat->name }}: {{ $cat->products_count }} sản phẩm</li>
    @endforeach
</ul>

<hr>
<h3>3. Sản phẩm có giá cao nhất</h3>
@if($maxPriceProduct)
    <p>
        {{ $maxPriceProduct->name }} - 
        {{ number_format($maxPriceProduct->price) }} đ
    </p>
@endif

<hr>
<h3>4. Trung bình giá sản phẩm</h3>
<p>{{ number_format($averagePrice, 2) }} đ</p>

<hr>
<h3>5. Tổng số lượng tồn kho</h3>
<p>{{ $totalStock }} sản phẩm</p>

<hr>
<h3>6. Danh sách sinh viên kèm số môn đã đăng ký</h3>
<ul>
    @foreach($studentsWithCourseCount as $student)
        <li>
            {{ $student->name }} ({{ $student->email }}) - 
            {{ $student->courses_count }} môn học
        </li>
    @endforeach
</ul>
@endsection
