@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">LumaFlow provides lymphedema evaluations, complete decongestive therapy, manual lymphatic drainage, compression garment fitting, post-surgical swelling support, and self-management coaching across Metro Charlotte.</p>
        <div class="grid-3">
            @foreach([
                ['lymphedema-evaluation','Lymphedema Evaluation','https://images.unsplash.com/photo-1579684453423-f84349ba63b8?auto=format&fit=crop&w=1600&q=80'],
                ['complete-decongestive-therapy','Complete Decongestive Therapy','https://images.unsplash.com/photo-1551601651-bc60f2541889?auto=format&fit=crop&w=1600&q=80'],
                ['manual-lymphatic-drainage','Manual Lymphatic Drainage','https://images.unsplash.com/photo-1581594693702-4ad1b7e0c0bb?auto=format&fit=crop&w=1600&q=80'],
                ['compression-fitting','Compression Fitting','https://images.unsplash.com/photo-1588776813677-8976f7c47a2b?auto=format&fit=crop&w=1600&q=80'],
                ['post-surgical-swelling-support','Post-Surgical Swelling Support','https://images.unsplash.com/photo-1579684385127-1ef1d2e5e8c8?auto=format&fit=crop&w=1600&q=80'],
                ['self-management-coaching','Self-Management Coaching','https://images.unsplash.com/photo-1582213782179-e0d53f98f2ca?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
