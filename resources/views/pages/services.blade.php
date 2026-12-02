@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Civilservicecrest offers UPSC Readiness Skills Diagnostic, CSAT Quant Coaching, Essay GS Writing Block, LBSNAA Study Lab, Civil Service Cohort, and Director Progress Review across Mussoorie, Dehradun, Rishikesh, Haridwar & Uttarakhand.</p>
        <div class="grid-3">
            @foreach([
                ['upsc-readiness-skills-diagnostic','UPSC Readiness Skills Diagnostic','https://images.unsplash.com/photo-1524177813758-c1d9f3b70437?auto=format&fit=crop&w=1600&q=80'],
                ['csat-quant-coaching','CSAT Quant Coaching','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
                ['essay-gs-writing-block','Essay GS Writing Block','https://images.unsplash.com/photo-1573164713714-d95e436ab8d6?auto=format&fit=crop&w=1600&q=80'],
                ['lbsnaa-study-lab','LBSNAA Study Lab','https://images.unsplash.com/photo-1517076153301-b8edb1433088?auto=format&fit=crop&w=1600&q=80'],
                ['civil-service-cohort','Civil Service Cohort','https://images.unsplash.com/photo-1556760544-740468a21836?auto=format&fit=crop&w=1600&q=80'],
                ['director-progress-review','Director Progress Review','https://images.unsplash.com/photo-153261904302-ba1644220b75?auto=format&fit=crop&w=1600&q=80'],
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
