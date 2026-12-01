@extends('layouts.app')

@section('title', 'Boardroom Corporate Training')
@section('meta_description', 'Boardroom connects corporate training intake, enterprise learning tracks, facilitator practice labs, kpi review desk, training registrar, and continuing enterprise programs on one ERP — so progress notes, placements, and adviser updates stop living in separate silos.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Boardroom<br>Corporate Training Center</h1>
        <p>Boardroom connects corporate training intake, enterprise learning tracks, facilitator practice labs, kpi review desk, training registrar, and continuing enterprise programs on one ERP — so progress notes, placements, and adviser updates stop living in separate silos.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule a corporate training center admissions consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore corporate training center programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Boardroom offers Corporate Training Intake, Enterprise Learning Tracks, Facilitator Practice Labs, KPI Review Desk, Training Registrar, and Continuing Enterprise Programs pathways across Chicago, Evanston, Oak Park, Naperville & Chicagoland.</p>
        <div class="grid-3">
            @foreach([
                ['corporate-training-intake','Corporate Training Intake','Checklists committees can audit.','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80'],
                ['enterprise-learning-tracks','Enterprise Learning Tracks','Degree maps advisers share.','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
                ['facilitator-practice-labs','Facilitator Practice Labs','Facilitator Practice Labs linked to one timeline.','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Chicago learners choose Boardroom</h2>
        <p class="lede">A corporate training center that treats admissions, career tracks, specialty labs, learner services, and lifelong learning as one learner record — not six disconnected offices.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Admissions with visible milestones</h3>
                <p>Application checklists and document queues post to the learner portal before orientation.</p>
            </div>
            <div class="panel">
                <h3>Programs tied to skills audits</h3>
                <p>Instructors and advisers share the same skills map registrars use for completion.</p>
            </div>
            <div class="panel">
                <h3>ERP-ready learner services</h3>
                <p>Career, wellness, and specialty desk notes reference one identity timeline.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Boardroom ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>1,240</strong> Active learners</div>
                    <div class="metric"><strong>$2.4M</strong> Tuition pipeline</div>
                    <div class="metric"><strong>86</strong> Admissions in review</div>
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
