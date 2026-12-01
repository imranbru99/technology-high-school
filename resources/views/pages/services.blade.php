@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Techvale offers Tech Admissions Tour, CS & Engineering Pathways, Maker Lab Block, Hackathon & Demo Day, Tech Career Counseling, and Transcript & Git Portfolio across San Jose, Santa Clara, Sunnyvale, Milpitas & Silicon Valley.</p>
        <div class="grid-3">
            @foreach([
                ['tech-admissions-tour','Tech Admissions Tour','https://images.unsplash.com/photo-1518770660439-463619266798?auto=format&fit=crop&w=1600&q=80'],
                ['cs-engineering-pathways','CS & Engineering Pathways','https://images.unsplash.com/photo-1555949963-aa79da864c3a?auto=format&fit=crop&w=1600&q=80'],
                ['maker-lab-block','Maker Lab Block','https://images.unsplash.com/photo-1516321318823-688fb6bea4d6?auto=format&fit=crop&w=1600&q=80'],
                ['hackathon-demo-day','Hackathon & Demo Day','https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1600&q=80'],
                ['tech-career-counseling','Tech Career Counseling','https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1600&q=80'],
                ['transcript-git-portfolio','Transcript & Git Portfolio','https://images.unsplash.com/photo-1555066931-4366d14bab8c?auto=format&fit=crop&w=1600&q=80'],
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
