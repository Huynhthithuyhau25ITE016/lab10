
@extends('admin_layout')

@section('admin_content')

<div class="table-agile-info">
    <div class="panel panel-default">

        <div class="panel-heading">
            Liệt kê danh mục sản phẩm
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
                        <th>Tên danh mục</th>
                        <th>Slug</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($all_category_product as $cate_pro)
                    <tr>
                        <td>{{ $cate_pro->category_name }}</td>

                        <td>{{ $cate_pro->slug_category_product }}</td>

                        <td>
                            @if($cate_pro->category_status == 0)
                                <a href="{{ URL::to('/active-category-product/'.$cate_pro->category_id) }}"
                                   title="Bấm để hiển thị">
                                    <i class="fa fa-thumbs-down"></i>
                                    Ẩn
                                </a>
                            @else
                                <a href="{{ URL::to('/unactive-category-product/'.$cate_pro->category_id) }}"
                                   title="Bấm để ẩn">
                                    <i class="fa fa-thumbs-up"></i>
                                    Hiển thị
                                </a>
                            @endif
                        </td>

                        <td>
                            <a href="{{ URL::to('/edit-category-product/'.$cate_pro->category_id) }}"
                               title="Sửa danh mục">
                                <i class="fa fa-pencil-square-o text-success"></i>
                            </a>

                            <a href="{{ URL::to('/delete-category-product/'.$cate_pro->category_id) }}"
                               onclick="return confirm('Bạn có chắc muốn xóa danh mục này không?')"
                               title="Xóa danh mục">
                                <i class="fa fa-times text-danger"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            @if($all_category_product->isEmpty())
                <p class="text-center">Chưa có danh mục sản phẩm nào.</p>
            @endif

        </div>
    </div>
</div>

@endsection
