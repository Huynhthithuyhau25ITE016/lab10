
@extends('admin_layout')

@section('admin_content')

<div class="row">
    <div class="col-lg-12">
        <section class="panel">

            <header class="panel-heading">
                CẬP NHẬT THƯƠNG HIỆU SẢN PHẨM
            </header>

            <div class="panel-body">

                @if(Session::get('message'))
                    <p class="text-success">
                        {{ Session::get('message') }}
                    </p>
                @endif

                @if($errors->any())
                    <div class="text-danger">
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @foreach($edit_brand_product as $edit_value)

                    <div class="position-center">

                        <form role="form"
                              action="{{ URL::to('/update-brand-product/'.$edit_value->brand_id) }}"
                              method="post">

                            @csrf

                            <div class="form-group">
                                <label>Tên thương hiệu</label>
                                <input type="text"
                                       value="{{ $edit_value->brand_name }}"
                                       name="brand_product_name"
                                       class="form-control"
                                       required>
                            </div>

                            <div class="form-group">
                                <label>Slug</label>
                                <input type="text"
                                       value="{{ $edit_value->brand_slug }}"
                                       name="brand_product_slug"
                                       class="form-control"
                                       required>
                            </div>

                            <div class="form-group">
                                <label>Mô tả thương hiệu</label>
                                <textarea
                                    rows="8"
                                    class="form-control"
                                    name="brand_product_desc"
                                    style="resize: none"
                                    required>{{ $edit_value->brand_desc }}</textarea>
                            </div>

                            <div class="form-group">
                                <label>Hiển thị</label>
                                <select name="brand_product_status"
                                        class="form-control">

                                    <option value="1"
                                        {{ $edit_value->brand_status == 1 ? 'selected' : '' }}>
                                        Hiển thị
                                    </option>

                                    <option value="0"
                                        {{ $edit_value->brand_status == 0 ? 'selected' : '' }}>
                                        Ẩn
                                    </option>

                                </select>
                            </div>

                            <button type="submit" class="btn btn-info">
                                Cập nhật thương hiệu
                            </button>

                        </form>

                    </div>

                @endforeach

            </div>
        </section>
    </div>
</div>

@endsection
