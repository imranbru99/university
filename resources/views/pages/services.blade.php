@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Lanternwell offers undergraduate admissions, degree programs, graduate research intake, student services desks, housing and registrar workflows, and continuing education pathways across Ann Arbor, Ypsilanti, Dearborn, Livonia & Southeast Michigan.</p>
        <div class="grid-3">
            @foreach([
                ['undergraduate-admissions','Undergraduate Admissions','https://images.unsplash.com/photo-1562774053-76a701b92552?auto=format&fit=crop&w=1600&q=80'],
                ['undergraduate-programs','Undergraduate Programs','https://images.unsplash.com/photo-1523240791311-760e063f6116?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-research','Graduate Research','https://images.unsplash.com/photo-1541337867411-e94e4f55b4b6?auto=format&fit=crop&w=1600&q=80'],
                ['student-services','Student Services','https://images.unsplash.com/photo-1523050854058-704cddac0c0e?auto=format&fit=crop&w=1600&q=80'],
                ['housing-registrar','Housing & Registrar','https://images.unsplash.com/photo-1498243693201-029b51116855?auto=format&fit=crop&w=1600&q=80'],
                ['continuing-education','Continuing Education','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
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
