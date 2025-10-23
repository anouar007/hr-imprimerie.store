@extends('layouts.guest')

@section('title', 'Welcome')
@section('subtitle', '')

@section('content')
<div class="container">
    <!-- Hero -->
    <div class="hero">
        <div class="hero-logo">
            <i class="fas fa-book-open"></i>
        </div>
        <h1>Curated Supplies for Learning & Life</h1>
        <p>
            Discover premium books, school essentials, stylish wallets, and thoughtfully selected stationery — all in one trusted place.
        </p>
        @if (Route::has('login'))
            <a href="{{ route('login') }}" class="btn btn-signin">
                <i class="fas fa-arrow-right me-2"></i>Access Your Account
            </a>
        @endif
    </div>

    <!-- Categories -->
    <h2 class="section-title">Our Collections</h2>
    <div class="row g-4">
        <div class="col-md-6 col-lg-4">
            <div class="category-card">
                <div class="category-icon">
                    <i class="fas fa-book"></i>
                </div>
                <h3>Books</h3>
                <p>Textbooks, literature, reference, and reading essentials for every grade and interest.</p>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="category-card">
                <div class="category-icon">
                    <i class="fas fa-pencil-ruler"></i>
                </div>
                <h3>School Supplies</h3>
                <p>Notebooks, pens, rulers, erasers, and classroom-ready kits for students of all ages.</p>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="category-card">
                <div class="category-icon">
                    <i class="fas fa-briefcase"></i>
                </div>
                <h3>Wallets & Bags</h3>
                <p>Elegant wallets, durable pencil cases, and functional school bags built to last.</p>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="category-card">
                <div class="category-icon">
                    <i class="fas fa-highlighter"></i>
                </div>
                <h3>Stationery</h3>
                <p>Markers, highlighters, glue sticks, scissors, and creative tools for study and art.</p>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="category-card">
                <div class="category-icon">
                    <i class="fas fa-palette"></i>
                </div>
                <h3>Art Supplies</h3>
                <p>Watercolors, sketchbooks, brushes, and craft materials to inspire young artists.</p>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="category-card">
                <div class="category-icon">
                    <i class="fas fa-box-open"></i>
                </div>
                <h3>More Essentials</h3>
                <p>Calendars, folders, labels, and organizational tools for school and home.</p>
            </div>
        </div>
    </div>

</div>
@endsection