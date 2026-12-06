
@extends('admin_layout')

@section('admin_content')

<div class="row">
    <div class="col-lg-12">
        <section class="panel">
            <header class="panel-heading">
                Thêm danh mục sản phẩm
            </header>
            @if(Session::get('message'))
    <p class="text-success">
        {{ Session::get('message') }}
    </p>
    {{ Session::forget('message') }}
@endif

            <div class="panel-body">
                <div class="position-center">

                    <form role="form"
                          action="{{ URL::to('/save-category-product') }}"
                          method="post">

                        @csrf

                        <div class="form-group">
                            <label>Tên danh mục</label>
                            <input type="text"
                                   name="category_product_name"
                                   class="form-control"
                                   placeholder="Tên danh mục"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Slug</label>
                            <input type="text"
                                   name="slug_category_product"
                                   class="form-control"
                                   placeholder="Slug"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Mô tả danh mục</label>
                            <textarea
                                style="resize:none"
                                rows="5"
                                class="form-control"
                                name="category_product_desc"
                                placeholder="Mô tả danh mục"></textarea>
                        </div>

                        <div class="form-group">
    <label>Từ khóa danh mục</label>
    <textarea
        style="resize:none"
        rows="5"
        class="form-control"
        name="category_product_keywords"
        placeholder="Từ khóa danh mục"></textarea>
</div>

                        <div class="form-group">
                            <label>Hiển thị</label>
                            <select name="category_product_status"
                                    class="form-control">
                                <option value="0">Ẩn</option>
                                <option value="1">Hiển thị</option>
                            </select>
                        </div>

                        <button type="submit"
                                class="btn btn-info">
                            Thêm danh mục
                        </button>

                    </form>

                </div>
            </div>
        </section>
    </div>
</div>

@endsection
