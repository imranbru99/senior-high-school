@extends('layouts.app')

@section('title', 'Summitridge Senior High')
@section('meta_description', 'Boise grades 10-12 senior high with transfer admissions, capstone and dual-credit academics, varsity athletics, college counseling, transcript desks, and senior-year events tracked on one ERP profile.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Summitridge<br>Senior High</h1>
        <p>Boise grades 10-12 senior high with transfer admissions, capstone and dual-credit academics, varsity athletics, college counseling, transcript desks, and senior-year events tracked on one ERP profile.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a senior campus visit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore senior programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Summitridge Senior High offers senior admissions visits, capstone academics, athletics registration, college counseling, transcript processing, and commencement events across Ada County.</p>
        <div class="grid-3">
            @foreach([
                ['senior-admissions','Senior Admissions Visit','Credit audit and placement.','https://images.unsplash.com/photo-1541332197800-0d67ad48114c?auto=format&fit=crop&w=1600&q=80'],
                ['capstone-academics','Capstone Academics','Dual-credit and AP capstone.','https://images.unsplash.com/photo-1517486807200-07955b1abb9f?auto=format&fit=crop&w=1600&q=80'],
                ['college-counseling','College Counseling','Application and FAFSA desks.','https://images.unsplash.com/photo-1523050854058-704cddac0c0e?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Treasure Valley families choose Summitridge</h2>
        <p class="lede">A senior campus focused on graduation, college apps, and athletics eligibility — with admissions, academics, counseling, transcripts, and events on one timeline.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Senior admissions with credit audits</h3>
                <p>Transfer and late enrollments include transcript audits before schedule placement.</p>
            </div>
            <div class="panel">
                <h3>Capstone academics with college context</h3>
                <p>Dual-credit and capstone blocks log credits toward grad requirements and college applications.</p>
            </div>
            <div class="panel">
                <h3>Commencement events without registrar panic</h3>
                <p>Senior fees, gown inventory, and transcript clears share one graduation checklist.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Summitridge ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>892</strong> Enrolled students</div>
                    <div class="metric"><strong>$985k</strong> Senior fees pipeline</div>
                    <div class="metric"><strong>24</strong> Capstone seats open</div>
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
