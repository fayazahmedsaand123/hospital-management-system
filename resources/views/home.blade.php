<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Hospital Management System') }} — Your Partner in Health &amp; Wellness</title>
    <meta name="description" content="Compassionate, modern healthcare. Book appointments, meet our specialists and explore our departments.">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/home.css') }}" rel="stylesheet">
</head>
<body>

@php
    $departmentIcons = [
        'emergency' => 'bi-truck-front-fill',
        'pediatric' => 'bi-emoji-smile-fill',
        'cardio' => 'bi-heart-pulse-fill',
        'neuro' => 'bi-lightning-charge-fill',
        'ortho' => 'bi-bandaid-fill',
        'derma' => 'bi-droplet-fill',
        'gyn' => 'bi-gender-female',
        'ent' => 'bi-ear-fill',
        'eye' => 'bi-eye-fill',
        'ophth' => 'bi-eye-fill',
        'general' => 'bi-hospital-fill',
        'medicine' => 'bi-capsule-pill',
        'surgery' => 'bi-scissors',
        'dental' => 'bi-emoji-smile',
        'lab' => 'bi-clipboard2-pulse-fill',
        'radio' => 'bi-radioactive',
    ];
    $iconForDepartment = function ($name) use ($departmentIcons) {
        $key = strtolower($name);
        foreach ($departmentIcons as $needle => $icon) {
            if (str_contains($key, $needle)) {
                return $icon;
            }
        }
        return 'bi-heart-pulse-fill';
    };
    $fallbackDepartments = [
        ['department_name' => 'Emergency Department', 'description' => 'Round-the-clock urgent care.', 'doctors_count' => 0],
        ['department_name' => 'Pediatric Department', 'description' => 'Gentle care for children.', 'doctors_count' => 0],
        ['department_name' => 'Cardiology Department', 'description' => 'Advanced heart care.', 'doctors_count' => 0],
    ];
    $departmentsToShow = $departments->isNotEmpty() ? $departments : collect($fallbackDepartments);
    $party = fn ($name) => \Illuminate\Support\Str::of($name)->explode(' ')->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('');
@endphp

<div class="topbar">
    <div class="container topbar-inner">
        <div class="topbar-social">
            <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
            <a href="#" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
            <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
            <a href="#" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
        </div>
        <div class="topbar-contact">
            <a href="tel:+11235565523"><i class="bi bi-telephone-fill"></i> +1-123-556-5523</a>
            <a href="mailto:support@hospital.com"><i class="bi bi-envelope-fill"></i> support@hospital.com</a>
        </div>
    </div>
</div>

<header class="site-header" id="siteHeader">
    <div class="container nav-inner">
        <a href="{{ route('home') }}" class="brand">
            <span class="brand-mark"><i class="bi bi-hospital-fill"></i></span>
            <span>Hospital <b>Management</b></span>
        </a>

        <nav class="nav-links" id="navLinks">
            <a href="#home" class="active">Home</a>
            <a href="#services">Services</a>
            <a href="#about">About</a>
            <a href="#doctors">Doctors</a>
            <a href="#contact">Contact</a>
        </nav>

        <div class="nav-actions">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-box-arrow-in-right"></i> Book an Appointment
                </a>
            @endauth
            <button type="button" class="menu-toggle" id="menuToggle" aria-label="Toggle menu">
                <i class="bi bi-list"></i>
            </button>
        </div>
    </div>
</header>

<main>
    <section class="hero" id="home">
        <div class="container hero-inner">
            <div class="hero-copy">
                <span class="eyebrow"><i class="bi bi-heart-pulse-fill"></i> Trusted Care · Modern Medicine</span>
                <h1>Your Partner in <em>Health</em> and Wellness</h1>
                <p class="lead">
                    We combine compassionate care with advanced technology to keep you and your family
                    healthy. From routine check-ups to specialist treatment, our team is here for you.
                </p>
                <div class="hero-cta">
                    <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="btn btn-primary">
                        <i class="bi bi-calendar2-check-fill"></i> Book an Appointment
                    </a>
                    <a href="#services" class="btn btn-ghost">
                        Explore Services <i class="bi bi-arrow-down-circle"></i>
                    </a>
                </div>

                <div class="hero-trust">
                    <div class="avatar-stack">
                        <span>AM</span><span>SR</span><span>JK</span><span>HN</span>
                    </div>
                    <div class="hero-trust-text">
                        <strong>{{ number_format($stats['patients'] + 1200) }}+ patients cared for</strong>
                        Rated 4.9/5 by our community
                    </div>
                </div>
            </div>

            <div class="hero-visual">
                <div class="hero-blob"></div>
                <div class="hero-blob second"></div>

                <div class="hero-card">
                    <div class="doc-avatar" aria-hidden="true">
                        <svg viewBox="0 0 160 160" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="80" cy="80" r="80" fill="#e8f2ff"/>
                            <path d="M28 160c0-30 23-52 52-52s52 22 52 52" fill="#ffffff"/>
                            <path d="M40 160c0-24 18-42 40-42s40 18 40 42" fill="#1877f2" opacity=".9"/>
                            <path d="M80 118c-12 0-22 10-22 42h44c0-32-10-42-22-42z" fill="#7fb4ff"/>
                            <circle cx="80" cy="64" r="30" fill="#f7d6bd"/>
                            <path d="M50 62c0-20 12-34 30-34s30 14 30 34c0-8-10-14-30-14s-30 6-30 14z" fill="#3b4a63"/>
                            <path d="M70 118v18M90 118v18" stroke="#0a1f44" stroke-width="3" stroke-linecap="round"/>
                            <circle cx="80" cy="138" r="7" fill="none" stroke="#0a1f44" stroke-width="3"/>
                            <path d="M62 138h-8M98 138h8" stroke="#0a1f44" stroke-width="3" stroke-linecap="round"/>
                            <path d="M72 72c2 3 5 3 8 0s6-3 8 0" stroke="#b0664a" stroke-width="2.5" stroke-linecap="round" fill="none"/>
                        </svg>
                    </div>
                    <h3>Dr. Ayesha Malik</h3>
                    <p>Head of Internal Medicine</p>
                    <span class="doctor-fee" style="display:inline-block;">Available Today</span>
                </div>

                <div class="hero-pill p1">
                    <span class="pill-icon"><i class="bi bi-heart-pulse-fill"></i></span>
                    <span>98%<small>Patient satisfaction</small></span>
                </div>
                <div class="hero-pill p2">
                    <span class="pill-icon"><i class="bi bi-clock-history"></i></span>
                    <span>24/7<small>Emergency support</small></span>
                </div>
            </div>
        </div>
    </section>

    <section class="section services" id="services">
        <div class="container">
            <div class="section-head">
                <span class="kicker">What we offer</span>
                <h2>Our Healthcare Services</h2>
                <p>Comprehensive medical departments staffed by experienced specialists, all under one roof.</p>
            </div>

            <div class="services-grid">
                @foreach ($departmentsToShow as $department)
                    <article class="service-card">
                        <div class="service-icon">
                            <i class="bi {{ $iconForDepartment($department->department_name ?? $department['department_name']) }}"></i>
                        </div>
                        <h3>{{ $department->department_name ?? $department['department_name'] }}</h3>
                        <p>{{ \Illuminate\Support\Str::limit($department->description ?? $department['description'], 110) }}</p>
                        <div class="service-meta">
                            <span><i class="bi bi-person-badge"></i> {{ $department->doctors_count ?? $department['doctors_count'] ?? 0 }} specialists</span>
                            <span>Learn more <i class="bi bi-arrow-right"></i></span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section" style="padding-top:0;">
        <div class="container">
            <div class="stats-band">
                <div class="stat">
                    <i class="bi bi-people-fill"></i>
                    <strong>{{ number_format($stats['patients'] + 1200) }}+</strong>
                    <span>Happy Patients</span>
                </div>
                <div class="stat">
                    <i class="bi bi-person-badge-fill"></i>
                    <strong>{{ number_format(max($stats['doctors'], 25)) }}+</strong>
                    <span>Expert Doctors</span>
                </div>
                <div class="stat">
                    <i class="bi bi-diagram-3-fill"></i>
                    <strong>{{ number_format(max($stats['departments'], 10)) }}+</strong>
                    <span>Departments</span>
                </div>
                <div class="stat">
                    <i class="bi bi-calendar2-check-fill"></i>
                    <strong>{{ number_format($stats['appointments'] + 5000) }}+</strong>
                    <span>Appointments Handled</span>
                </div>
            </div>
        </div>
    </section>

    <section class="section about" id="about">
        <div class="container about-inner">
            <div class="about-visual">
                <div class="about-photo">
                    <i class="bi bi-hospital-fill"></i>
                </div>
                <div class="about-badge">
                    <strong>25+</strong>
                    <span>Years of combined clinical excellence</span>
                </div>
            </div>

            <div>
                <span class="kicker" style="color:var(--blue);font-size:.76rem;font-weight:800;letter-spacing:.16em;text-transform:uppercase;">About our hospital</span>
                <h2>Trusted medical professionals united by one purpose</h2>
                <p>
                    We are committed to delivering advanced medical care that prioritises your health,
                    comfort and long-term wellbeing. Our specialists work together to provide accurate
                    diagnosis, personalised treatment and continuous support.
                </p>
                <ul class="about-list">
                    <li><i class="bi bi-check-circle-fill"></i> Modern diagnostic labs and imaging equipment</li>
                    <li><i class="bi bi-check-circle-fill"></i> Experienced specialists across every department</li>
                    <li><i class="bi bi-check-circle-fill"></i> Digital records, billing and e-prescriptions</li>
                    <li><i class="bi bi-check-circle-fill"></i> 24/7 emergency and inpatient care</li>
                </ul>
                <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="btn btn-primary">
                    <i class="bi bi-box-arrow-in-right"></i> Staff &amp; Patient Portal
                </a>
            </div>
        </div>
    </section>

    <section class="section" id="doctors">
        <div class="container">
            <div class="section-head">
                <span class="kicker">Meet the team</span>
                <h2>Our Specialist Doctors</h2>
                <p>Dedicated professionals ready to give you the care you deserve.</p>
            </div>

            <div class="doctors-grid">
                @forelse ($doctors as $doctor)
                    <article class="doctor-card">
                        <div class="doctor-photo">
                            <span class="doctor-avail {{ $doctor->availability_status === 'available' ? '' : 'busy' }}">
                                {{ ucfirst($doctor->availability_status ?: 'available') }}
                            </span>
                            <span class="initials">{{ strtoupper($party($doctor->doctor_name)) }}</span>
                        </div>
                        <div class="doctor-body">
                            <h3>{{ $doctor->doctor_name }}</h3>
                            <div class="doctor-spec">{{ $doctor->specialization }}</div>
                            <div class="doctor-dept">
                                <i class="bi bi-diagram-3"></i> {{ $doctor->department?->department_name ?? 'General' }}
                            </div>
                            <span class="doctor-fee">Rs {{ number_format($doctor->consultation_fee, 0) }} consultation</span>
                        </div>
                    </article>
                @empty
                    @foreach ([['Dr. Ayesha Malik', 'Internal Medicine'], ['Dr. Hamza Khan', 'Cardiology'], ['Dr. Sara Ahmed', 'Pediatrics'], ['Dr. Bilal Raza', 'Neurology']] as [$name, $spec])
                        <article class="doctor-card">
                            <div class="doctor-photo">
                                <span class="doctor-avail">Available</span>
                                <span class="initials">{{ strtoupper($party($name)) }}</span>
                            </div>
                            <div class="doctor-body">
                                <h3>{{ $name }}</h3>
                                <div class="doctor-spec">{{ $spec }}</div>
                                <div class="doctor-dept"><i class="bi bi-diagram-3"></i> Specialist Clinic</div>
                                <span class="doctor-fee">Consultation available</span>
                            </div>
                        </article>
                    @endforeach
                @endforelse
            </div>
        </div>
    </section>

    <section class="section" style="padding-top:0;" id="contact">
        <div class="container">
            <div class="cta-band">
                <div>
                    <h2>Ready to book your visit?</h2>
                    <p>Sign in to the patient &amp; staff portal to schedule an appointment in seconds.</p>
                </div>
                <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="btn">
                    <i class="bi bi-calendar2-plus-fill"></i> Book an Appointment
                </a>
            </div>
        </div>
    </section>
</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <div class="brand">
                    <span class="brand-mark"><i class="bi bi-hospital-fill"></i></span>
                    <span>Hospital <b>Management</b></span>
                </div>
                <p>Compassionate, modern healthcare for every stage of life. Your health is our highest priority.</p>
            </div>
            <div>
                <h4>Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#about">About Us</a></li>
                    <li><a href="#doctors">Doctors</a></li>
                </ul>
            </div>
            <div>
                <h4>Departments</h4>
                <ul class="footer-links">
                    @foreach ($departmentsToShow->take(3) as $department)
                        <li><a href="#services">{{ $department->department_name ?? $department['department_name'] }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h4>Get in Touch</h4>
                <ul class="footer-contact">
                    <li><i class="bi bi-geo-alt-fill"></i> Hyderabad, Sindh, Pakistan</li>
                    <li><i class="bi bi-telephone-fill"></i> +1-123-556-5523</li>
                    <li><i class="bi bi-envelope-fill"></i> support@hospital.com</li>
                    <li><i class="bi bi-clock-fill"></i> Open 24 / 7 — Emergency</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} {{ config('app.name', 'Hospital Management System') }}. All rights reserved.</span>
            <span>Caring for you, every day.</span>
        </div>
    </div>
</footer>

<script>
    const header = document.getElementById('siteHeader');
    const navLinks = document.getElementById('navLinks');
    const menuToggle = document.getElementById('menuToggle');

    menuToggle.addEventListener('click', () => navLinks.classList.toggle('open'));

    navLinks.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => navLinks.classList.remove('open'));
    });

    window.addEventListener('scroll', () => {
        header.classList.toggle('scrolled', window.scrollY > 10);
    });
</script>
</body>
</html>
