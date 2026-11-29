@extends('layouts.app')

@section('title', 'Nestlight Fertility Clinic')
@section('meta_description', 'Boston fertility care with cycle calendars, embryology lots, and consult follow-ups in one ERP — monitoring days stop living in five inboxes.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Nestlight<br>Fertility Clinic</h1>
        <p>Boston fertility care with cycle calendars, embryology lots, and consult follow-ups in one ERP — monitoring days stop living in five inboxes.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a fertility consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View IVF & fertility services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Nestlight offers fertility consults, IVF cycles, IUI, egg freezing, diagnostic workups, and embryo transfer planning across Metro Boston.</p>
        <div class="grid-3">
            @foreach([
                ['ivf-cycle','IVF Cycle','Stim to retrieval on one calendar.','https://images.unsplash.com/photo-1581093588401-fbb62c8f1e95?auto=format&fit=crop&w=1600&q=80'],
                ['egg-freezing','Egg Freezing','Cryo status on the record.','https://images.unsplash.com/photo-1631217868264-e07e75cd5266?auto=format&fit=crop&w=1600&q=80'],
                ['fertility-consult','Fertility Consult','Plans patients can follow.','https://images.unsplash.com/photo-1587854693411-b2796e3e3e1b?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Greater Boston chooses Nestlight</h2>
        <p class="lede">A clinic that treats stimulation calendars, lab inventory, and patient messaging as one system — not a spreadsheet maze.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Cycle calendar clarity</h3>
                <p>Monitoring, triggers, and retrievals share one visible timeline.</p>
            </div>
            <div class="panel">
                <h3>Lab lots on the case</h3>
                <p>Media and cryo inventory decrement against the cycle file.</p>
            </div>
            <div class="panel">
                <h3>Consult notes that stick</h3>
                <p>Plans and next steps attach before patients leave the portal.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Nestlight ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>28</strong> Active cycles</div>
                    <div class="metric"><strong>$512k</strong> Month pipeline</div>
                    <div class="metric"><strong>9</strong> Retrievals week</div>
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
