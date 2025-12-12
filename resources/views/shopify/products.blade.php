@extends('layout.main')

@section('title', 'Shopify Home')

@section('content')
   <div class="p-4 bg-white rounded shadow-sm">
        <h1>Products</h1>

      

        @php
            $list = [];
            if (is_array($products) && array_key_exists('products', $products)) {
                $list = $products['products'];
            } elseif (is_array($products)) {
                $list = $products;
            }
        @endphp

        @if(empty($list) && !$error)
            <div class="alert alert-info">No products found or the store is not connected.</div>
        @elseif(!empty($list))
            <div class="row">
                @foreach($list as $product)
                @if(isset($product['images']) && count($product['images']))
                {{--  @dd($product);  --}}
                    <div class="col-md-4 mb-3">
                        <div class="card h-100">
                                <img src="{{ $product['images'][0]['src'] }}" class="card-img-top" alt="{{ $product['title'] }}">
                            
                            <div class="card-body">
                                <h5 class="card-title">{{ $product['title'] ?? 'Untitled' }}</h5>
                                <p class="card-text">{{ Str::limit(strip_tags($product['body_html'] ?? ''), 120) }}</p>
                            </div>
                        </div>
                    </div>
                    @endif
                @endforeach
            </div>
        @endif
    </div>
@endsection
