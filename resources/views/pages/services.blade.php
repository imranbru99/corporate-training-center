@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Boardroom offers Corporate Training Intake, Enterprise Learning Tracks, Facilitator Practice Labs, KPI Review Desk, Training Registrar, and Continuing Enterprise Programs pathways across Chicago, Evanston, Oak Park, Naperville & Chicagoland.</p>
        <div class="grid-3">
            @foreach([
                ['corporate-training-intake','Corporate Training Intake','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80'],
                ['enterprise-learning-tracks','Enterprise Learning Tracks','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
                ['facilitator-practice-labs','Facilitator Practice Labs','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['kpi-review-desk','KPI Review Desk','https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=1600&q=80'],
                ['training-registrar','Training Registrar','https://images.unsplash.com/photo-1516321490635-4b56d5ebf1c5?auto=format&fit=crop&w=1600&q=80'],
                ['continuing-enterprise-programs','Continuing Enterprise Programs','https://images.unsplash.com/photo-1521737710464-8b9f486343f4?auto=format&fit=crop&w=1600&q=80'],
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
