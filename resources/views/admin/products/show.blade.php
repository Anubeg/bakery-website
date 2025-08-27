@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>Product Details</h1>
                <div>
                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-primary">Edit</a>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Back to Products</a>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" 
                                     alt="{{ $product->name }}" 
                                     class="img-fluid rounded">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center rounded" 
                                     style="height: 200px;">
                                    <span class="text-muted">No Image</span>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-8">
                            <h2>{{ $product->name }}</h2>
                            <p class="text-muted">{{ $product->category }}</p>
                            <p class="lead">NPR{{ number_format($product->price, 2) }}</p>
                            
                            <p>
                                <span class="badge {{ $product->is_available ? 'bg-success' : 'bg-danger' }}">
                                    {{ $product->is_available ? 'Available' : 'Unavailable' }}
                                </span>
                            </p>
                            
                            <h5>Description</h5>
                            <p>{{ $product->description }}</p>
                            
                            <div class="mt-4">
                                <small class="text-muted">
                                    Created: {{ $product->created_at->format('M d, Y g:i A') }}<br>
                                    Last Updated: {{ $product->updated_at->format('M d, Y g:i A') }}
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-3">
                <form action="{{ route('admin.products.destroy', $product) }}" 
                      method="POST" 
                      onsubmit="return confirm('Are you sure you want to delete this product? This action cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Product</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection