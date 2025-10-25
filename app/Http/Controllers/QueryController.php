<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Student;
use Illuminate\Http\Request;

class QueryController extends Controller
{
    public function index()
    {
        // 1. Sản phẩm có giá lớn hơn 100000
        $expensiveProducts = Product::where('price', '>', 100000)->get();

        // 2. Đếm số sản phẩm theo từng danh mục (Category -> Product)
        $productCountByCategory = Category::withCount('products')->get();

        // 3. Sản phẩm giá cao nhất
        $maxPriceProduct = Product::orderBy('price', 'desc')->first();

        // 4. Trung bình giá sản phẩm
        $averagePrice = Product::avg('price');

        // 5. Tổng số lượng tồn kho
        $totalStock = Product::sum('stock');

        // 6. Danh sách sinh viên kèm số môn học đã đăng ký
        $studentsWithCourseCount = Student::withCount('courses')->get();

        return view('queries.index', compact(
            'expensiveProducts',
            'productCountByCategory',
            'maxPriceProduct',
            'averagePrice',
            'totalStock',
            'studentsWithCourseCount'
        ));
    }
}
