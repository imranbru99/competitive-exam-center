@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Meritforge offers Merit Assessment, Foundations Cohort, Speed-Math Drills, Full Mock Paper Lab, Interview Coaching, Rank Booster Revision across Austin, Round Rock, Cedar Park, San Marcos & Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['merit-assessment','Merit Assessment','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['foundations-cohort','Foundations Cohort','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['speed-math-drills','Speed-Math Drills','https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1600&q=80'],
                ['full-mock-paper-lab','Full Mock Paper Lab','https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1600&q=80'],
                ['interview-coaching','Interview Coaching','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
                ['rank-booster-revision','Rank Booster Revision','https://images.unsplash.com/photo-1524177813758-c1d9f3b70437?auto=format&fit=crop&w=1600&q=80'],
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
