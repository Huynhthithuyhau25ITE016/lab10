
@extends('admin_layout')

@section('admin_content')

<div class="row">
    <div class="col-lg-12">
        <section class="panel">

            <header class="panel-heading">
                Sửa danh mục sản phẩm
            </header>

            <div class="panel-body">
                <div class="position-center">

                    <form role="form"
                          action="{{ URL::to('/update-category-product/'.$edit_category_product->category_id) }}"
                          method="post">

                        @csrf

                        <div class="form-group">
                            <label>Tên danh mục</label>
                            <input type="text"
                                   name="category_product_name"
                                   class="form-control"
                                   value="{{ $edit_category_product->category_name }}"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Slug</label>
                            <input type="text"
                                   name="slug_category_product"
                                   class="form-control"
                                   value="{{ $edit_category_product->slug_category_product }}"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Mô tả danh mục</label>
                            <textarea name="category_product_desc"
                                      class="form-control"
                                      rows="5">{{ $edit_category_product->category_desc }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Từ khóa danh mục</label>
                            <textarea name="category_product_keywords"
                                      class="form-control"
                                      rows="5">{{ $edit_category_product->category_product_keywords }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Trạng thái</label>
                            <select name="category_product_status"
                                    class="form-control">

                                <option value="0"
                                    {{ $edit_category_product->category_status == 0 ? 'selected' : '' }}>
                                    Ẩn
                                </option>

                                <option value="1"
                                    {{ $edit_category_product->category_status == 1 ? 'selected' : '' }}>
                                    Hiển thị
                                </option>

                            </select>
                        </div>

                        <button type="submit" class="btn btn-info">
                            Cập nhật danh mục
                        </button>

                        <a href="{{ URL::to('/all-category-product') }}"
                           class="btn btn-default">
                            Quay lại
                        </a>

                    </form>

                </div>
            </div>

        </section>
    </div>
</div>

@endsection
