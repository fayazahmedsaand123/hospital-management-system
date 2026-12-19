<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Hospital Management System') }} — Your Partner in Health &amp; Wellness</title>
    <meta name="description" content="Compassionate, modern healthcare. Book appointments, meet our specialists and explore our departments.">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">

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
    $femaleNames = ['sarah', 'ayesha', 'rabia', 'hina', 'sana', 'fatima', 'maryam', 'zainab', 'amina', 'nadia', 'emma', 'polly'];
    $portraitFor = function ($name, $index = 0) use ($femaleNames) {
        $clean = trim(preg_replace('/^dr\.?\s*/i', '', $name));
        $first = strtolower(explode(' ', $clean)[0] ?? '');
        $isFemale = in_array($first, $femaleNames, true) || str_ends_with($first, 'a');
        $gender = $isFemale ? 'women' : 'men';
        $num = (($index * 7 + strlen($name)) % 90) + 1;
        return "https://randomuser.me/api/portraits/{$gender}/{$num}.jpg";
    };
    $fallbackDoctors = [
        ['doctor_name' => 'Dr. Ayesha Malik', 'specialization' => 'Internal Medicine', 'department' => 'General Medicine', 'consultation_fee' => 3000, 'availability_status' => 'available'],
        ['doctor_name' => 'Dr. Hamza Khan', 'specialization' => 'Cardiology', 'department' => 'Cardiology', 'consultation_fee' => 3500, 'availability_status' => 'available'],
        ['doctor_name' => 'Dr. Sara Ahmed', 'specialization' => 'Pediatrics', 'department' => 'Pediatrics', 'consultation_fee' => 2500, 'availability_status' => 'available'],
        ['doctor_name' => 'Dr. Bilal Raza', 'specialization' => 'Neurology', 'department' => 'Neurology', 'consultation_fee' => 3200, 'availability_status' => 'available'],
    ];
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
            <span class="brand-mark brand-mark-logo"><img src="{{ asset('images/logo.svg') }}" alt="Hospital Management logo"></span>
            <span>Hospital <b>Management</b></span>
        </a>

        <nav class="nav-links" id="navLinks">
            <a href="#home" class="active">Home</a>
            <a href="#services">Services</a>
            <a href="#about">About</a>
            <a href="#doctors">Doctors</a>
            <a href="#blog">Health Tips</a>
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
    {{-- ============ HERO ============ --}}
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
                        <img src="https://randomuser.me/api/portraits/women/44.jpg"
                             alt="Dr. Ayesha Malik"
                             style="width:100%;height:100%;object-fit:cover;">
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

    {{-- ============ FEATURES STRIP ============ --}}
    <div class="container features-wrap">
        <div class="features-strip">
            <div class="feature-tile">
                <span class="ft-icon"><i class="bi bi-truck-front-fill"></i></span>
                <div>
                    <h4>24/7 Emergency</h4>
                    <p>Always open for urgent medical needs.</p>
                </div>
            </div>
            <div class="feature-tile">
                <span class="ft-icon"><i class="bi bi-person-badge-fill"></i></span>
                <div>
                    <h4>Expert Specialists</h4>
                    <p>Board-certified doctors across every field.</p>
                </div>
            </div>
            <div class="feature-tile">
                <span class="ft-icon"><i class="bi bi-clipboard2-pulse-fill"></i></span>
                <div>
                    <h4>Modern Diagnostics</h4>
                    <p>Accurate lab tests and digital imaging.</p>
                </div>
            </div>
            <div class="feature-tile">
                <span class="ft-icon"><i class="bi bi-shield-check"></i></span>
                <div>
                    <h4>Secure Records</h4>
                    <p>Safe digital health records and billing.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ============ SERVICES ============ --}}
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
                        @if ($department->image_url ?? null)
                            <img src="{{ $department->image_url }}" alt="{{ $department->department_name }}" class="service-img" loading="lazy">
                        @endif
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

    {{-- ============ STATS ============ --}}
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

    {{-- ============ ABOUT ============ --}}
    <section class="section about" id="about">
        <div class="container about-inner">
            <div class="about-visual">
                <div class="about-photo">
                    <img src="{{ asset('images/doctor-care.jpg') }}?v={{ filemtime(public_path('images/doctor-care.jpg')) }}" alt="Doctor writing patient notes at a hospital desk" class="about-img">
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

    {{-- ============ WHY CHOOSE US ============ --}}
    <section class="section why">
        <div class="container">
            <div class="section-head">
                <span class="kicker">Why choose us</span>
                <h2>Care You Can Count On</h2>
                <p>Everything we do is designed around your comfort, safety and recovery.</p>
            </div>
            <div class="why-grid">
                <div class="why-card">
                    <div class="wc-icon"><i class="bi bi-heart-pulse-fill"></i></div>
                    <h3>Patient-First Approach</h3>
                    <p>Every treatment plan is tailored to your unique needs and long-term wellbeing.</p>
                </div>
                <div class="why-card">
                    <div class="wc-icon"><i class="bi bi-microscope"></i></div>
                    <h3>Advanced Technology</h3>
                    <p>Modern diagnostic and treatment equipment for faster, more accurate results.</p>
                </div>
                <div class="why-card">
                    <div class="wc-icon"><i class="bi bi-people-fill"></i></div>
                    <h3>Experienced Team</h3>
                    <p>Skilled specialists, nurses and support staff working together for you.</p>
                </div>
                <div class="why-card">
                    <div class="wc-icon"><i class="bi bi-clock-fill"></i></div>
                    <h3>Short Waiting Times</h3>
                    <p>Smart scheduling keeps appointments on time and your visits stress-free.</p>
                </div>
                <div class="why-card">
                    <div class="wc-icon"><i class="bi bi-file-earmark-medical-fill"></i></div>
                    <h3>Digital Health Records</h3>
                    <p>Your history, prescriptions and reports are stored securely and always available.</p>
                </div>
                <div class="why-card">
                    <div class="wc-icon"><i class="bi bi-cash-coin"></i></div>
                    <h3>Transparent Billing</h3>
                    <p>Clear pricing, itemised bills and simple payment tracking with no surprises.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ DOCTORS ============ --}}
    <section class="section" id="doctors">
        <div class="container">
            <div class="section-head">
                <span class="kicker">Meet the team</span>
                <h2>Our Specialist Doctors</h2>
                <p>Dedicated professionals ready to give you the care you deserve.</p>
            </div>

            <div class="doctors-grid">
                @if ($doctors->isNotEmpty())
                    @foreach ($doctors as $index => $doctor)
                        <article class="doctor-card">
                            <div class="doctor-photo">
                                <span class="doctor-avail {{ $doctor->availability_status === 'available' ? '' : 'busy' }}">
                                    {{ ucfirst($doctor->availability_status ?: 'available') }}
                                </span>
                                <img class="doctor-img" loading="lazy"
                                     src="{{ $doctor->portrait_url }}"
                                     alt="{{ $doctor->doctor_name }}"
                                     onerror="this.remove();this.parentElement.querySelector('.initials').style.display='grid';">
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
                    @endforeach
                @else
                    @foreach ($fallbackDoctors as $index => $doctor)
                        <article class="doctor-card">
                            <div class="doctor-photo">
                                <span class="doctor-avail">Available</span>
                                <img class="doctor-img" loading="lazy"
                                     src="{{ $portraitFor($doctor['doctor_name'], $index) }}"
                                     alt="{{ $doctor['doctor_name'] }}"
                                     onerror="this.remove();this.parentElement.querySelector('.initials').style.display='grid';">
                                <span class="initials">{{ strtoupper($party($doctor['doctor_name'])) }}</span>
                            </div>
                            <div class="doctor-body">
                                <h3>{{ $doctor['doctor_name'] }}</h3>
                                <div class="doctor-spec">{{ $doctor['specialization'] }}</div>
                                <div class="doctor-dept"><i class="bi bi-diagram-3"></i> {{ $doctor['department'] }}</div>
                                <span class="doctor-fee">Rs {{ number_format($doctor['consultation_fee'], 0) }} consultation</span>
                            </div>
                        </article>
                    @endforeach
                @endif
            </div>
        </div>
    </section>

    {{-- ============ HOW IT WORKS ============ --}}
    <section class="section" style="padding-top:0;">
        <div class="container">
            <div class="section-head">
                <span class="kicker">Simple process</span>
                <h2>How It Works</h2>
                <p>Book, visit and recover — healthcare made simple in three easy steps.</p>
            </div>
            <div class="steps-grid">
                <div class="step-card">
                    <div class="step-num">01</div>
                    <h3>Book an Appointment</h3>
                    <p>Choose your doctor and preferred time online or through our front desk team.</p>
                </div>
                <div class="step-card">
                    <div class="step-num">02</div>
                    <h3>Consult a Specialist</h3>
                    <p>Meet your doctor for an assessment, diagnosis and a personalised care plan.</p>
                </div>
                <div class="step-card">
                    <div class="step-num">03</div>
                    <h3>Get Treated &amp; Follow Up</h3>
                    <p>Receive prescriptions, lab tests and ongoing support for a full recovery.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ TESTIMONIALS ============ --}}
    <section class="section testimonials">
        <div class="container">
            <div class="section-head">
                <span class="kicker">Patient stories</span>
                <h2>What Our Patients Say</h2>
                <p>Real experiences from the people we care for every day.</p>
            </div>
            <div class="testimonial-grid">
                <div class="testimonial-card">
                    <div class="testimonial-stars">★★★★★</div>
                    <blockquote>"Excellent care experience from consultation to recovery monitoring. Highly satisfied with the hospital service and staff."</blockquote>
                    <div class="testimonial-person">
                        <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Emma Wilson" loading="lazy">
                        <div><strong>Emma Wilson</strong><span>Cardiology Patient</span></div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-stars">★★★★★</div>
                    <blockquote>"The doctors listened carefully and explained everything clearly. Booking was quick and the staff were very kind."</blockquote>
                    <div class="testimonial-person">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Ali Raza" loading="lazy">
                        <div><strong>Ali Raza</strong><span>General Medicine Patient</span></div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-stars">★★★★★</div>
                    <blockquote>"My child received wonderful care in the pediatrics department. Clean facility and a very supportive team."</blockquote>
                    <div class="testimonial-person">
                        <img src="https://randomuser.me/api/portraits/women/65.jpg" alt="Fatima Noor" loading="lazy">
                        <div><strong>Fatima Noor</strong><span>Pediatrics Parent</span></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ HEALTH TIPS / BLOG ============ --}}
    <section class="section" id="blog">
        <div class="container">
            <div class="section-head">
                <span class="kicker">Health tips</span>
                <h2>Latest Health Articles</h2>
                <p>Simple, practical advice to help you and your family stay well.</p>
            </div>
            <div class="blog-grid">
                <article class="blog-card">
                    <div class="blog-thumb" style="background: linear-gradient(135deg, #4aa3ff, #1877f2);">
                        <i class="bi bi-heart-pulse-fill"></i>
                    </div>
                    <div class="blog-body">
                        <div class="blog-meta">
                            <span><i class="bi bi-calendar3"></i> 12 May 2026</span>
                            <span><i class="bi bi-tag"></i> Heart Health</span>
                        </div>
                        <h3>5 Everyday Habits That Protect Your Heart</h3>
                        <p>Small changes in movement, diet and sleep can make a big difference to your cardiovascular health.</p>
                        <a href="#" class="blog-link">Read more <i class="bi bi-arrow-right"></i></a>
                    </div>
                </article>
                <article class="blog-card">
                    <div class="blog-thumb" style="background: linear-gradient(135deg, #22c55e, #0d9488);">
                        <i class="bi bi-capsule-pill"></i>
                    </div>
                    <div class="blog-body">
                        <div class="blog-meta">
                            <span><i class="bi bi-calendar3"></i> 28 Apr 2026</span>
                            <span><i class="bi bi-tag"></i> Wellness</span>
                        </div>
                        <h3>When Should You See a Doctor for a Fever?</h3>
                        <p>Learn the warning signs that mean it is time to seek medical attention for a fever.</p>
                        <a href="#" class="blog-link">Read more <i class="bi bi-arrow-right"></i></a>
                    </div>
                </article>
                <article class="blog-card">
                    <div class="blog-thumb" style="background: linear-gradient(135deg, #f59e0b, #f97316);">
                        <i class="bi bi-emoji-smile-fill"></i>
                    </div>
                    <div class="blog-body">
                        <div class="blog-meta">
                            <span><i class="bi bi-calendar3"></i> 08 Apr 2026</span>
                            <span><i class="bi bi-tag"></i> Child Care</span>
                        </div>
                        <h3>Building Healthy Routines for Children</h3>
                        <p>Practical tips for nutrition, screen time and sleep that support growing kids.</p>
                        <a href="#" class="blog-link">Read more <i class="bi bi-arrow-right"></i></a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    {{-- ============ FAQ ============ --}}
    <section class="section faq">
        <div class="container">
            <div class="section-head">
                <span class="kicker">Need help?</span>
                <h2>Frequently Asked Questions</h2>
                <p>Quick answers to the questions we hear most often.</p>
            </div>
            <div class="faq-list">
                <details class="faq-item" open>
                    <summary>How do I book an appointment?</summary>
                    <p>Click the "Book an Appointment" button, sign in to the portal and choose your doctor and preferred date and time.</p>
                </details>
                <details class="faq-item">
                    <summary>Is the emergency department open 24/7?</summary>
                    <p>Yes. Our emergency department operates around the clock, including weekends and public holidays.</p>
                </details>
                <details class="faq-item">
                    <summary>Do you offer digital prescriptions and reports?</summary>
                    <p>Yes. Prescriptions, bills and reports are generated digitally and can be printed or viewed from the patient portal.</p>
                </details>
                <details class="faq-item">
                    <summary>What should I bring to my first visit?</summary>
                    <p>Please bring a valid ID, any previous medical reports and a list of current medications.</p>
                </details>
            </div>
        </div>
    </section>

    {{-- ============ CTA ============ --}}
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
                    <span class="brand-mark brand-mark-logo"><img src="{{ asset('images/logo.svg') }}" alt="Hospital Management logo"></span>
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
                    @foreach ($departmentsToShow->take(4) as $department)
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
