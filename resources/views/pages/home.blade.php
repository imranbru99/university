@extends('layouts.app')

@section('title', 'Lanternwell University')
@section('meta_description', 'Lanternwell connects undergraduate admissions, program planning, graduate research intake, student services, housing, and continuing ed on one campus ERP — so transcripts, invoices, and adviser notes stop living in separate silos.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Lanternwell<br>University</h1>
        <p>Lanternwell connects undergraduate admissions, program planning, graduate research intake, student services, housing, and continuing ed on one campus ERP — so transcripts, invoices, and adviser notes stop living in separate silos.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule an admissions consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore university programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Lanternwell offers undergraduate admissions, degree programs, graduate research intake, student services desks, housing and registrar workflows, and continuing education pathways across Ann Arbor, Ypsilanti, Dearborn, Livonia & Southeast Michigan.</p>
        <div class="grid-3">
            @foreach([
                ['undergraduate-admissions','Undergraduate Admissions','Checklists committees can audit.','https://images.unsplash.com/photo-1562774053-76a701b92552?auto=format&fit=crop&w=1600&q=80'],
                ['undergraduate-programs','Undergraduate Programs','Majors with shared degree maps.','https://images.unsplash.com/photo-1523240791311-760e063f6116?auto=format&fit=crop&w=1600&q=80'],
                ['student-services','Student Services','Aid, wellness, and career desks.','https://images.unsplash.com/photo-1541337867411-e94e4f55b4b6?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Southeast Michigan students choose Lanternwell</h2>
        <p class="lede">A university that treats admissions, programs, research, student life, housing, and lifelong learning as one student record — not six disconnected offices.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Admissions with visible milestones</h3>
                <p>Application checklists and document queues post to the student portal before committee review.</p>
            </div>
            <div class="panel">
                <h3>Programs tied to degree audits</h3>
                <p>Undergraduate and graduate advisers share the same program map registrars use for clearance.</p>
            </div>
            <div class="panel">
                <h3>ERP-ready student services</h3>
                <p>Financial aid, wellness referrals, and housing assignments reference one identity timeline.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Lanternwell ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>18,420</strong> Enrolled students</div>
                    <div class="metric"><strong>$42.1M</strong> Tuition pipeline</div>
                    <div class="metric"><strong>940</strong> Admissions in review</div>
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
