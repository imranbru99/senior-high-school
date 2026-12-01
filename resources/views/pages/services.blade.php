@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Summitridge Senior High offers senior admissions visits, capstone academics, athletics registration, college counseling, transcript processing, and commencement events across Ada County.</p>
        <div class="grid-3">
            @foreach([
                ['senior-admissions','Senior Admissions Visit','https://images.unsplash.com/photo-1541332197800-0d67ad48114c?auto=format&fit=crop&w=1600&q=80'],
                ['capstone-academics','Capstone Academics','https://images.unsplash.com/photo-1517486807200-07955b1abb9f?auto=format&fit=crop&w=1600&q=80'],
                ['varsity-athletics','Varsity Athletics','https://images.unsplash.com/photo-1523050854058-704cddac0c0e?auto=format&fit=crop&w=1600&q=80'],
                ['college-counseling','College Counseling','https://images.unsplash.com/photo-1571268908658-916d646f8f63?auto=format&fit=crop&w=1600&q=80'],
                ['graduation-transcripts','Graduation Transcripts','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['senior-year-events','Senior Year Events','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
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
