@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Prospan offers Professional Dev Intake, Leadership Cohort Tracks, Workshop Skills Labs, Competency Review Desk, Learning Registrar, and Continuing Pro Credentials pathways across Dallas, Plano, Irving, Fort Worth & North Texas.</p>
        <div class="grid-3">
            @foreach([
                ['professional-dev-intake','Professional Dev Intake','https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1600&q=80'],
                ['leadership-cohort-tracks','Leadership Cohort Tracks','https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1600&q=80'],
                ['workshop-skills-labs','Workshop Skills Labs','https://images.unsplash.com/photo-1517245380407-10de1393bdab?auto=format&fit=crop&w=1600&q=80'],
                ['competency-review-desk','Competency Review Desk','https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&q=80'],
                ['learning-registrar','Learning Registrar','https://images.unsplash.com/photo-1573164713704-8395c97db3c7?auto=format&fit=crop&w=1600&q=80'],
                ['continuing-pro-credentials','Continuing Pro Credentials','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80'],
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
