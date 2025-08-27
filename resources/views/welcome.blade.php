@extends('layouts.app')

@section('content')
<style>
    .btn-brown {
        background-color: #5D4037;
        border-color: #5D4037;
        color: white;
    }
    .btn-brown:hover {
        background-color: #4A2C20;
        border-color: #4A2C20;
        color: white;
    }
    .bg-brown {
        background-color: #5D4037 !important;
    }
    .btn-light-brown {
        background-color: #F5F5DC;
        border-color: #F5F5DC;
        color: #5D4037;
    }
    .btn-light-brown:hover {
        background-color: #EEEEDC;
        border-color: #EEEEDC;
        color: #4A2C20;
    }
</style>

<div class="container">
    <!-- Hero Section -->
    <div class="row mb-5">
        <div class="col-12 text-center">
            <div class="jumbotron bg-light p-5 rounded">
                <h1 class="display-4">Welcome to Madhavs Organic Bakery</h1>
                <img src="{{ asset('Image/bimg.jpg') }}" alt="Fresh German Bread and Pastries" class="img-fluid rounded my-4" style="max-height: 400px; width: auto;">
                <p class="lead">Authentic German baking traditions meet organic excellence</p>
                <p class="text-muted">Crafted by a German-trained master baker with decades of European expertise</p>
                <a class="btn btn-brown btn-lg" href="{{ route('products') }}" role="button">View Our Products</a>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">German Craftsmanship</h5>
                    <p class="card-text">Authentic German baking techniques perfected through professional training in Germany and years of expertise.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">100% Organic</h5>
                    <p class="card-text">We use only the finest organic ingredients, sourced locally when possible, ensuring pure quality in every bite.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Traditional Methods</h5>
                    <p class="card-text">Time-honored European fermentation and baking processes create the authentic flavors of traditional German bakery.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Features Row -->
    <div class="row mt-4">
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Fresh Daily</h5>
                    <p class="card-text">Everything baked fresh each morning using traditional European methods and the highest quality organic ingredients.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">German Specialties</h5>
                    <p class="card-text">Authentic German breads, pastries, and seasonal specialties crafted with recipes from the heart of Europe.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Custom Orders</h5>
                    <p class="card-text">Special occasion cakes, traditional German celebration breads, and custom orders made to perfection.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Heritage Section -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card bg-brown text-white text-center">
                <div class="card-body py-4">
                    <h3 class="card-title">Experience Authentic German Baking</h3>
                    <p class="card-text">
                        From traditional sourdough breads to delicate pastries, every creation honors the rich heritage 
                        of German baking while embracing modern organic standards.
                    </p>
                    <a href="{{ route('about') }}" class="btn btn-light-brown btn-lg">Learn Our Story</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection