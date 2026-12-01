@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Karolridge offers Clinical Skills Diagnostic, Epidemiology Coaching, Trial Review Block, Bench Lab Studio, Graduate Clinical Cohort, and PI Progress Review across Stockholm, Solna, Huddinge, Södertälje & Mälardalen.</p>
        <div class="grid-3">
            @foreach([
                ['clinical-skills-diagnostic','Clinical Skills Diagnostic','https://images.unsplash.com/photo-153261904302-ba1644220b75?auto=format&fit=crop&w=1600&q=80'],
                ['epidemiology-coaching','Epidemiology Coaching','https://images.unsplash.com/photo-1567427017940-514a48278001?auto=format&fit=crop&w=1600&q=80'],
                ['trial-review-block','Trial Review Block','https://images.unsplash.com/photo-1577966543297-9c5a3d0a5c0e?auto=format&fit=crop&w=1600&q=80'],
                ['bench-lab-studio','Bench Lab Studio','https://images.unsplash.com/photo-1560868782122-28d2b8a9f1e1?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-clinical-cohort','Graduate Clinical Cohort','https://images.unsplash.com/photo-1556761175-5973dc3718d1?auto=format&fit=crop&w=1600&q=80'],
                ['pi-progress-review','PI Progress Review','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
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
