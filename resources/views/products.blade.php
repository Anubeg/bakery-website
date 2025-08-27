@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Our Products</h1>
    
    @if($products->isEmpty())
        <div class="alert alert-info">
            <h4>Coming Soon!</h4>
            <p>We're updating our product catalog. Please check back soon for our delicious offerings!</p>
        </div>
    @else
        <div class="row">
            @foreach($products as $product)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" 
                                 class="card-img-top" 
                                 alt="{{ $product->name }}"
                                 style="height: 200px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                                 style="height: 200px;">
                                <span class="text-muted">No Image</span>
                            </div>
                        @endif
                        
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text flex-grow-1">{{ $product->description }}</p>
                            <div class="mt-auto">
                                <p class="card-text">
                                    <small class="text-muted">Category: {{ $product->category }}</small>
                                </p>
                                <p class="card-text">
                                    <strong class="text-primary">NPR {{ number_format($product->price, 2) }}</strong>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection