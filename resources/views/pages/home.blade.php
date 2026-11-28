@extends('layouts.app')

@section('title', 'Formwell Pilates')
@section('meta_description', 'Seattle reformer and mat sessions with apparatus booked against real spring inventories — packages, duets, and postpartum series tracked from intro to renewal.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Formwell<br>Pilates</h1>
        <p>Seattle reformer and mat sessions with apparatus booked against real spring inventories — packages, duets, and postpartum series tracked from intro to renewal.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a reformer intro</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View Pilates services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Formwell delivers reformer 1:1, duet sessions, mat classes, postpartum return-to-core, tower work, and corporate desk-mobility blocks across Seattle and the Eastside.</p>
        <div class="grid-3">
            @foreach([
                ['reformer-one-on-one','Reformer 1:1','Private sessions with spring notes every visit.','https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1600&q=80'],
                ['duet-sessions','Duet Sessions','Two-client reformers with honest ratios.','https://images.unsplash.com/photo-1518310383802-640c2de311b2?auto=format&fit=crop&w=1600&q=80'],
                ['postpartum-return','Postpartum Return-to-Core','Gradual series with clearance intake.','https://images.unsplash.com/photo-1571902943202-507ec2618e8f?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Seattle chooses Formwell</h2>
        <p class="lede">Instructors who assign reformers by spring tension and client history — not whoever grabs a machine first.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Apparatus tracking</h3>
                <p>Reformers, towers, and chairs are inventory — sessions book against available gear.</p>
            </div>
            <div class="panel">
                <h3>Progress notes</h3>
                <p>Every session logs springs, cues, and next focus on the client file.</p>
            </div>
            <div class="panel">
                <h3>ERP-run packages</h3>
                <p>Session packs, duets, and invoices live next to the schedule.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Formwell ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>72</strong> Active clients</div>
                    <div class="metric"><strong>$118k</strong> Pipeline</div>
                    <div class="metric"><strong>14</strong> Reformers free</div>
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
