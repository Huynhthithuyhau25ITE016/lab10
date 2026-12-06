<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;

class CategoryProduct extends Controller
{
    // Kiểm tra đăng nhập
    public function AuthLogin()
{
    if (!Session::get('admin_id')) {
        return Redirect::to('/admin');
    }

    return null;
}

    // Mở trang thêm danh mục
    public function add_category_product()
    {
        if ($redirect = $this->AuthLogin()) {
            return $redirect;
        }

        return view('admin.add_category_product');
    }

    // Hiển thị danh sách danh mục
    public function all_category_product()
    {
        if ($redirect = $this->AuthLogin()) {
            return $redirect;
        }

        $all_category_product = DB::table('tbl_category_product')->get();

        return view('admin.all_category_product')
            ->with('all_category_product', $all_category_product);
    }

    // Lưu danh mục vào database
    public function save_category_product(Request $request)
    {
        if ($redirect = $this->AuthLogin()) {
            return $redirect;
        }

        $data = array();

        $data['category_name'] = $request->category_product_name;

        $data['category_product_keywords'] = $request->category_product_keywords ?? '';

        $data['slug_category_product'] = $request->slug_category_product;

        $data['category_desc'] = $request->category_product_desc;

        $data['category_status'] = $request->category_product_status;

        DB::table('tbl_category_product')->insert($data);

        Session::put('message', 'Thêm danh mục sản phẩm thành công');

        return Redirect::to('/add-category-product');
    }

    // Bật trạng thái hiển thị
    public function active_category_product($category_id)
    {
        if ($redirect = $this->AuthLogin()) {
            return $redirect;
        }

        DB::table('tbl_category_product')
            ->where('category_id', $category_id)
            ->update(['category_status' => 1]);

        Session::put('message', 'Đã hiển thị danh mục sản phẩm');

        return Redirect::to('/all-category-product');
    }

    // Ẩn danh mục
    public function unactive_category_product($category_id)
    {
        if ($redirect = $this->AuthLogin()) {
            return $redirect;
        }

        DB::table('tbl_category_product')
            ->where('category_id', $category_id)
            ->update(['category_status' => 0]);

        Session::put('message', 'Đã ẩn danh mục sản phẩm');

        return Redirect::to('/all-category-product');
    }

    // Mở trang sửa danh mục
    public function edit_category_product($category_id)
    {
        if ($redirect = $this->AuthLogin()) {
            return $redirect;
        }

        $edit_category_product = DB::table('tbl_category_product')
            ->where('category_id', $category_id)
            ->first();

        if (!$edit_category_product) {
            Session::put('message', 'Không tìm thấy danh mục');
            return Redirect::to('/all-category-product');
        }

        return view('admin.edit_category_product')
            ->with('edit_category_product', $edit_category_product);
    }

    // Cập nhật danh mục
    public function update_category_product(Request $request, $category_id)
    {
        if ($redirect = $this->AuthLogin()) {
            return $redirect;
        }

        $data = array();

        $data['category_name'] = $request->category_product_name;
        $data['category_product_keywords'] = $request->category_product_keywords ?? '';
        $data['slug_category_product'] = $request->slug_category_product;
        $data['category_desc'] = $request->category_product_desc ?? '';
        $data['category_status'] = $request->category_product_status;

        DB::table('tbl_category_product')
            ->where('category_id', $category_id)
            ->update($data);

        Session::put('message', 'Cập nhật danh mục thành công');

        return Redirect::to('/all-category-product');
    }

    // Xóa danh mục
    public function delete_category_product($category_id)
    {
        if ($redirect = $this->AuthLogin()) {
            return $redirect;
        }

        DB::table('tbl_category_product')
            ->where('category_id', $category_id)
            ->delete();

        Session::put('message', 'Xóa danh mục thành công');

        return Redirect::to('/all-category-product');
    }

}
