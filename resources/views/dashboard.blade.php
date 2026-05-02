@extends('layouts.app')

@section('content')
<div class="site-section">
    <div class="container">
        <div class="row mb-5 justify-content-center">
            <div class="col-md-8 text-center">
                <h2 class="section-title mb-3">User Dashboard</h2>
                <p class="lead">Welcome back, {{ Auth::user()->name }}! You are successfully logged in.</p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="p-4 bg-white border">
                    <h3 class="h5 text-black mb-3">Your Profile</h3>
                    <p><strong>Name:</strong> {{ Auth::user()->name }}</p>
                    <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="p-4 bg-white border">
                    <h3 class="h5 text-black mb-3">Quick Actions</h3>
                    <form action="{{ route('logout') }}" method="post">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
