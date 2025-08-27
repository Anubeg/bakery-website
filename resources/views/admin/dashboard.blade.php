@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <h1>Admin Dashboard</h1>
            <p class="lead">Welcome to the admin panel, {{ Auth::user()->name }}!</p>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-md-6 col-lg-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Product Management</h5>
                    <p class="card-text">Add, edit, and manage your bakery products.</p>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-primary">Manage Products</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">View Website</h5>
                    <p class="card-text">See how your website looks to customers.</p>
                    <a href="{{ route('home') }}" class="btn btn-secondary" target="_blank">View Site</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection