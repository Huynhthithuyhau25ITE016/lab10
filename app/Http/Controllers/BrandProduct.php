<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use App\Models\Brand;

class BrandProduct extends Controller
{
    // Kiểm tra đăng nhập
    public function AuthLogin()
    {
        if (!Session::get('admin_id')) {
            return Redirect::to('/admin');
        }

        return null;
    }

    // Mở trang thêm thương hiệu
    public function add_brand_product()
    {
        if ($redirect = $this->AuthLogin()) {
            return $redirect;
        }

        return view('admin.add_brand_product');
    }

    // Liệt kê thương hiệu
    public function all_brand_product()
    {
        if ($redirect = $this->AuthLogin()) {
            return $redirect;
        }

        $all_brand_product = Brand::orderBy('brand_id', 'DESC')->get();

        return view('admin.all_brand_product')
            ->with('all_brand_product', $all_brand_product);
    }

    // Lưu thương hiệu
    public function save_brand_product(Request $request)
    {
        if ($redirect = $this->AuthLogin()) {
            return $redirect;
        }

        $request->validate([
            'brand_product_name' => 'required|string|max:255',
            'brand_slug' => 'required|string|max:255',
            'brand_product_desc' => 'required|string',
            'brand_product_status' => 'required|in:0,1',
        ]);

        $brand = new Brand();

        $brand->brand_name = $request->brand_product_name;
        $brand->brand_slug = $request->brand_slug;
        $brand->brand_desc = $request->brand_product_desc;
        $brand->brand_status = $request->brand_product_status;

        $brand->save();

        Session::put('message', 'Thêm thương hiệu sản phẩm thành công');

        return Redirect::to('/add-brand-product');
    }

    // Ẩn thương hiệu
    public function unactive_brand_product($brand_product_id)
    {
        if ($redirect = $this->AuthLogin()) {
            return $redirect;
        }

        DB::table('tbl_brand')
            ->where('brand_id', $brand_product_id)
            ->update(['brand_status' => 0]);

        Session::put('message', 'Đã ẩn thương hiệu sản phẩm');

        return Redirect::to('/all-brand-product');
    }

    // Hiển thị thương hiệu
    public function active_brand_product($brand_product_id)
    {
        if ($redirect = $this->AuthLogin()) {
            return $redirect;
        }

        DB::table('tbl_brand')
            ->where('brand_id', $brand_product_id)
            ->update(['brand_status' => 1]);

        Session::put('message', 'Đã hiển thị thương hiệu sản phẩm');

        return Redirect::to('/all-brand-product');
    }
}
