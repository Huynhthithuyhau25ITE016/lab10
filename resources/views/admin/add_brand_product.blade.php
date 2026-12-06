
@extends('admin_layout')

@section('admin_content')

<div class="row">
    <div class="col-lg-12">
        <section class="panel">

            <header class="panel-heading">
                Thêm thương hiệu sản phẩm
            </header>

            <div class="panel-body">

                @if(Session::get('message'))
                    <p class="text-success">
                        {{ Session::get('message') }}
                    </p>
                    {{ Session::forget('message') }}
                @endif

                @if($errors->any())
                    <div class="text-danger">
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <div class="position-center">

                    <form role="form"
                          action="{{ URL::to('/save-brand-product') }}"
                          method="post">

                        @csrf

                        <div class="form-group">
                            <label>Tên thương hiệu</label>
                            <input type="text"
                                   name="brand_product_name"
                                   class="form-control"
                                   placeholder="Nhập tên thương hiệu"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Slug</label>
                            <input type="text"
                                   name="brand_slug"
                                   class="form-control"
                                   placeholder="Nhập slug"
                                   required>
                        </div>

                        <div class="form-group">
                            <label>Mô tả thương hiệu</label>
                            <textarea
                                name="brand_product_desc"
                                class="form-control"
                                rows="5"
                                placeholder="Nhập mô tả thương hiệu"
                                required></textarea>
                        </div>

                        <div class="form-group">
                            <label>Hiển thị</label>
                            <select name="brand_product_status"
                                    class="form-control">

                                <option value="0">Ẩn</option>
                                <option value="1">Hiển thị</option>

                            </select>
                        </div>

                        <button type="submit" class="btn btn-info">
                            Thêm thương hiệu
                        </button>

                    </form>

                </div>
            </div>

        </section>
    </div>
</div>

@endsection
