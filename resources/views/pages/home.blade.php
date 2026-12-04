
@extends('layouts.layout')

@section('title', 'Trang chủ')

@section('content')

<div class="features_items">
    <h2 class="title text-center">Features Items</h2>

    <!-- Sản phẩm 1 -->
    <div class="col-sm-4">
        <div class="product-image-wrapper">
            <div class="single-products">
                <div class="productinfo text-center">
                    <img src="{{ asset('frontend/images/home/product1.jpg') }}" alt="Product 1">
                    <h2>$56</h2>
                    <p>Easy Polo Black Edition</p>
                    <a href="#" class="btn btn-default add-to-cart">
                        <i class="fa fa-shopping-cart"></i> Add to cart
                    </a>
                </div>
                <div class="product-overlay">
                    <div class="overlay-content">
                        <h2>$56</h2>
                        <p>Easy Polo Black Edition</p>
                        <a href="#" class="btn btn-default add-to-cart">
                            <i class="fa fa-shopping-cart"></i> Add to cart
                        </a>
                    </div>
                </div>
            </div>
            <div class="choose">
                <ul class="nav nav-pills nav-justified">
                    <li><a href="#"><i class="fa fa-plus-square"></i> Add to wishlist</a></li>
                    <li><a href="#"><i class="fa fa-plus-square"></i> Add to compare</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Sản phẩm 2 -->
    <div class="col-sm-4">
        <div class="product-image-wrapper">
            <div class="single-products">
                <div class="productinfo text-center">
                    <img src="{{ asset('frontend/images/home/product2.jpg') }}" alt="Product 2">
                    <h2>$56</h2>
                    <p>Easy Polo Black Edition</p>
                    <a href="#" class="btn btn-default add-to-cart">
                        <i class="fa fa-shopping-cart"></i> Add to cart
                    </a>
                </div>
                <div class="product-overlay">
                    <div class="overlay-content">
                        <h2>$56</h2>
                        <p>Easy Polo Black Edition</p>
                        <a href="#" class="btn btn-default add-to-cart">
                            <i class="fa fa-shopping-cart"></i> Add to cart
                        </a>
                    </div>
                </div>
            </div>
            <div class="choose">
                <ul class="nav nav-pills nav-justified">
                    <li><a href="#"><i class="fa fa-plus-square"></i> Add to wishlist</a></li>
                    <li><a href="#"><i class="fa fa-plus-square"></i> Add to compare</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Sản phẩm 3 -->
    <div class="col-sm-4">
        <div class="product-image-wrapper">
            <div class="single-products">
                <div class="productinfo text-center">
                    <img src="{{ asset('frontend/images/home/product3.jpg') }}" alt="Product 3">
                    <h2>$56</h2>
                    <p>Easy Polo Black Edition</p>
                    <a href="#" class="btn btn-default add-to-cart">
                        <i class="fa fa-shopping-cart"></i> Add to cart
                    </a>
                </div>
                <div class="product-overlay">
                    <div class="overlay-content">
                        <h2>$56</h2>
                        <p>Easy Polo Black Edition</p>
                        <a href="#" class="btn btn-default add-to-cart">
                            <i class="fa fa-shopping-cart"></i> Add to cart
                        </a>
                    </div>
                </div>
            </div>
            <div class="choose">
                <ul class="nav nav-pills nav-justified">
                    <li><a href="#"><i class="fa fa-plus-square"></i> Add to wishlist</a></li>
                    <li><a href="#"><i class="fa fa-plus-square"></i> Add to compare</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Sản phẩm 4 -->
    <div class="col-sm-4">
        <div class="product-image-wrapper">
            <div class="single-products">
                <div class="productinfo text-center">
                    <img src="{{ asset('frontend/images/home/product4.jpg') }}" alt="Product 4">
                    <h2>$56</h2>
                    <p>Easy Polo Black Edition</p>
                    <a href="#" class="btn btn-default add-to-cart">
                        <i class="fa fa-shopping-cart"></i> Add to cart
                    </a>
                </div>
                <div class="product-overlay">
                    <div class="overlay-content">
                        <h2>$56</h2>
                        <p>Easy Polo Black Edition</p>
                        <a href="#" class="btn btn-default add-to-cart">
                            <i class="fa fa-shopping-cart"></i> Add to cart
                        </a>
                    </div>
                </div>
                <img src="{{ asset('frontend/images/home/new.png') }}" class="new" alt="New">
            </div>
            <div class="choose">
                <ul class="nav nav-pills nav-justified">
                    <li><a href="#"><i class="fa fa-plus-square"></i> Add to wishlist</a></li>
                    <li><a href="#"><i class="fa fa-plus-square"></i> Add to compare</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Sản phẩm 5 -->
    <div class="col-sm-4">
        <div class="product-image-wrapper">
            <div class="single-products">
                <div class="productinfo text-center">
                    <img src="{{ asset('frontend/images/home/product5.jpg') }}" alt="Product 5">
                    <h2>$56</h2>
                    <p>Easy Polo Black Edition</p>
                    <a href="#" class="btn btn-default add-to-cart">
                        <i class="fa fa-shopping-cart"></i> Add to cart
                    </a>
                </div>
                <div class="product-overlay">
                    <div class="overlay-content">
                        <h2>$56</h2>
                        <p>Easy Polo Black Edition</p>
                        <a href="#" class="btn btn-default add-to-cart">
                            <i class="fa fa-shopping-cart"></i> Add to cart
                        </a>
                    </div>
                </div>
                <img src="{{ asset('frontend/images/home/sale.png') }}" class="new" alt="Sale">
            </div>
            <div class="choose">
                <ul class="nav nav-pills nav-justified">
                    <li><a href="#"><i class="fa fa-plus-square"></i> Add to wishlist</a></li>
                    <li><a href="#"><i class="fa fa-plus-square"></i> Add to compare</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Sản phẩm 6 -->
    <div class="col-sm-4">
        <div class="product-image-wrapper">
            <div class="single-products">
                <div class="productinfo text-center">
                    <img src="{{ asset('frontend/images/home/product6.jpg') }}" alt="Product 6">
                    <h2>$56</h2>
                    <p>Easy Polo Black Edition</p>
                    <a href="#" class="btn btn-default add-to-cart">
                        <i class="fa fa-shopping-cart"></i> Add to cart
                    </a>
                </div>
                <div class="product-overlay">
                    <div class="overlay-content">
                        <h2>$56</h2>
                        <p>Easy Polo Black Edition</p>
                        <a href="#" class="btn btn-default add-to-cart">
                            <i class="fa fa-shopping-cart"></i> Add to cart
                        </a>
                    </div>
                </div>
            </div>
            <div class="choose">
                <ul class="nav nav-pills nav-justified">
                    <li><a href="#"><i class="fa fa-plus-square"></i> Add to wishlist</a></li>
                    <li><a href="#"><i class="fa fa-plus-square"></i> Add to compare</a></li>
                </ul>
            </div>
        </div>
    </div>

</div><!--features_items-->

@endsection
