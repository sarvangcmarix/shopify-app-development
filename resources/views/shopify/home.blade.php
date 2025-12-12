@extends('layout.main')

@section('title', 'Shopify Home')

@section('content')
    <div class="p-4 bg-white rounded shadow-sm">
        <h1>Welcome to the Shopify App</h1>
        {{--  @if($shopData)
            <p><strong>Shop:</strong> {{ data_get($shopData, 'body.shop.name', '—') }}</p>
            <p><strong>Email:</strong> {{ data_get($shopData, 'body.shop.email', '—') }}</p>
        @else  --}}
            {{--  <p>You're not connected to a Shopify store. Install the app to connect.</p>
            <a href="{{ url('/install') }}" class="btn btn-primary">Install</a>  --}}
        {{--  @endif  --}}
    </div>
@endsection
