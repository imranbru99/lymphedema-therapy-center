@extends('layouts.app')

@section('title', 'LumaFlow Lymphedema Therapy')
@section('meta_description', 'Charlotte lymphedema therapy for swelling control, compression fitting, and self-management - with decongestion plans patients can actually keep up with.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>LumaFlow<br>Lymphedema Therapy</h1>
        <p>Charlotte lymphedema therapy for swelling control, compression fitting, and self-management - with decongestion plans patients can actually keep up with.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a lymphedema eval</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse therapy services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">LumaFlow provides lymphedema evaluations, complete decongestive therapy, manual lymphatic drainage, compression garment fitting, post-surgical swelling support, and self-management coaching across Metro Charlotte.</p>
        <div class="grid-3">
            @foreach([
                ['complete-decongestive-therapy','Complete Decongestive Therapy','Wrap cadence with volume checkpoints.','https://images.unsplash.com/photo-1579684453423-f84349ba63b8?auto=format&fit=crop&w=1600&q=80'],
                ['compression-fitting','Compression Fitting','Garment notes with wear guidance.','https://images.unsplash.com/photo-1551601651-bc60f2541889?auto=format&fit=crop&w=1600&q=80'],
                ['self-management-coaching','Self-Management Coaching','Long-term routines that patients can sustain.','https://images.unsplash.com/photo-1581594693702-4ad1b7e0c0bb?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Charlotte chooses LumaFlow</h2>
        <p class="lede">A lymphedema therapy center that treats drainage, garment fit, and home care as one board - not disconnected appointments that reset every week.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Decongestion plans that stick</h3>
                <p>Bandaging and volume notes live on one care plan.</p>
            </div>
            <div class="panel">
                <h3>Garment fit tracked</h3>
                <p>Sizing, tolerance, and wear schedules share one file.</p>
            </div>
            <div class="panel">
                <h3>ERP-run therapy ops</h3>
                <p>Visits, supplies, invoices, and referrals stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the LumaFlow ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>54</strong> Active plans</div>
                    <div class="metric"><strong>$148k</strong> Care pipeline</div>
                    <div class="metric"><strong>19</strong> Garment fits</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
