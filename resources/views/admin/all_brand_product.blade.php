
@extends('admin_layout')

@section('admin_content')

<div class="table-agile-info">
    <div class="panel panel-default">

        <div class="panel-heading">
            Liệt kê thương hiệu sản phẩm
        </div>

        <div class="table-responsive">

            @if(Session::get('message'))
                <p class="text-success">
                    {{ Session::get('message') }}
                </p>
                {{ Session::forget('message') }}
            @endif

            <table class="table table-striped b-t b-light">

                <thead>
                    <tr>
                        <th>Mã thương hiệu</th>
                        <th>Tên thương hiệu</th>
                        <th>Brand Slug</th>
                          <th>Hiển thị</th>
                       <th>Quản lý</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($all_brand_product as $brand_pro)
                    <tr>

                        <td>{{ $brand_pro->brand_id }}</td>

                        <td>{{ $brand_pro->brand_name }}</td>

                        <td>{{ $brand_pro->brand_slug }}</td>

                        <td>
                            @if($brand_pro->brand_status == 0)

                                <a href="{{ URL::to('/active-brand-product/'.$brand_pro->brand_id) }}"
                                   title="Bấm để hiển thị">
                                    <i class="fa fa-thumbs-down"></i>
                                    Ẩn
                                </a>

                            @else

                                <a href="{{ URL::to('/unactive-brand-product/'.$brand_pro->brand_id) }}"
                                   title="Bấm để ẩn">
                                    <i class="fa fa-thumbs-up"></i>
                                    Hiển thị
                                </a>

                            @endif
                        </td>

<td>
    <a href="{{ URL::to('/edit-brandproduct/'.$brand_pro->brand_id) }}"
       class="active styling-edit"
       title="Sửa thương hiệu">
        <i class="fa fa-pencil-square-o text-success"></i>
    </a>

    <a onclick="return confirm('Bạn có chắc là muốn xóa thương hiệu này không?')"
       href="{{ URL::to('/delete-brand-product/'.$brand_pro->brand_id) }}"
       class="active styling-edit"
       title="Xóa thương hiệu">
        <i class="fa fa-times text-danger"></i>
    </a>
</td>


                    </tr>
                    @endforeach
                </tbody>

            </table>

            @if($all_brand_product->isEmpty())
                <p class="text-center">
                    Chưa có thương hiệu sản phẩm nào.
                </p>
            @endif

        </div>
    </div>
</div>

@endsection
