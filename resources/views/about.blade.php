@extends('layouts.app')

@section('title', 'History & About Us — Istanbul University Alumni Portal')
@section('meta_description', 'About the Istanbul University Alumni Portal: our heritage since 1453, institutional vision, core values, and technical architecture.')

@push('styles')
<style>
    .about-hero {
        text-align: center;
        padding: 40px 0 50px 0;
        max-width: 860px;
        margin: 0 auto;
    }

    .about-hero h1 {
        font-size: 42px;
        line-height: 1.2;
        margin-bottom: 20px;
    }

    .about-hero p {
        font-size: 17px;
        color: var(--ink-secondary);
        line-height: 1.7;
    }

    /* Core Values Grid */
    .values-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
        margin-bottom: 60px;
    }

    @media (max-width: 992px) {
        .values-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .values-grid {
            grid-template-columns: 1fr;
        }
    }

    .value-card {
        background: #FFFFFF;
        border: 1px solid var(--border-cream);
        border-radius: var(--radius-card);
        padding: 28px;
        box-shadow: var(--shadow-subtle);
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .value-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-card);
    }

    .value-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 16px;
    }

    .value-card h3 {
        font-family: var(--font-serif);
        font-size: 18px;
        color: var(--iu-navy);
        margin-bottom: 8px;
    }

    .value-card p {
        font-size: 13.5px;
        color: var(--ink-secondary);
        line-height: 1.6;
    }

    /* Historical Timeline */
    .timeline-container {
        position: relative;
        max-width: 860px;
        margin: 0 auto 70px auto;
        padding-left: 32px;
    }

    .timeline-container::before {
        content: '';
        position: absolute;
        left: 10px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: linear-gradient(to bottom, var(--iu-crimson), var(--iu-gold));
    }

    .timeline-item {
        position: relative;
        margin-bottom: 40px;
    }

    .timeline-dot {
        position: absolute;
        left: -32px;
        top: 6px;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #FFFFFF;
        border: 4px solid var(--iu-crimson);
        box-shadow: 0 0 0 3px var(--iu-crimson-soft);
    }

    .timeline-content {
        background: #FFFFFF;
        border: 1px solid var(--border-cream);
        border-radius: var(--radius-card);
        padding: 24px;
        box-shadow: var(--shadow-subtle);
    }

    .timeline-year {
        display: inline-block;
        font-family: var(--font-serif);
        font-size: 14px;
        font-weight: 700;
        color: var(--iu-crimson);
        margin-bottom: 6px;
    }

    .timeline-title {
        font-family: var(--font-serif);
        font-size: 19px;
        color: var(--iu-navy);
        margin-bottom: 8px;
    }

    .timeline-text {
        font-size: 14px;
        color: var(--ink-secondary);
        line-height: 1.6;
    }
</style>
@endpush

@section('content')
<div class="container">

    <!-- Hero Header -->
    <section class="about-hero">
        <span class="badge-pill badge-crimson" style="margin-bottom: 16px;">
            Since 1453 • Over Half a Millennium of Heritage
        </span>
        <h1>
            Under the shade of a storied legacy, alumni <em>shaping tomorrow</em>.
        </h1>
        <p>
            The Istanbul University Alumni Portal is the official digital platform uniting the academic heritage of Turkey's first and oldest university with the professional experience of our graduates and the aspirations of future student leaders.
        </p>
    </section>

    <!-- Core Values Section -->
    <section>
        <div style="text-align: center; margin-bottom: 32px;">
            <span class="badge-pill badge-gold">Institutional Values</span>
            <h2 style="font-size: 28px; color: var(--iu-navy); margin-top: 8px;">Principles Guiding Our Community</h2>
        </div>

        <div class="values-grid">
            <div class="value-card">
                <div class="value-icon" style="background: var(--iu-crimson-soft); color: var(--iu-crimson);">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                </div>
                <h3>Heritage &amp; Prestige</h3>
                <p>
                    We uphold the institutional stature and dignity inherited since 1453 in every interaction, strengthening the lasting bond among our alumni.
                </p>
            </div>

            <div class="value-card">
                <div class="value-icon" style="background: var(--academic-sapphire-soft); color: var(--academic-sapphire);">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <h3>Career Solidarity</h3>
                <p>
                    We foster shared success by building bridges for mentorship, internships, and employment between experienced alumni, recent graduates, and students.
                </p>
            </div>

            <div class="value-card">
                <div class="value-icon" style="background: var(--mint-success-soft); color: #059669;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                </div>
                <h3>Accessibility</h3>
                <p>
                    With an interface designed to WCAG 2.1 AAA standards, we ensure effortless access to information for alumni of all ages across every device.
                </p>
            </div>

            <div class="value-card">
                <div class="value-icon" style="background: var(--iu-gold-soft); color: #B8860B;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                </div>
                <h3>Technological Transparency</h3>
                <p>
                    Built on modern MVC architecture, RESTful services, Docker infrastructure, and Guardian error safeguards, we deliver a reliable and fast digital experience.
                </p>
            </div>
        </div>
    </section>

    <!-- Historical Timeline Section -->
    <section>
        <div style="text-align: center; margin-bottom: 36px;">
            <span class="badge-pill badge-crimson">Historical Journey</span>
            <h2 style="font-size: 28px; color: var(--iu-navy); margin-top: 8px;">A Timeless Legacy from 1453 to the Digital Era</h2>
        </div>

        <div class="timeline-container">
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <span class="timeline-year">1453 • Foundation</span>
                    <h3 class="timeline-title">Mehmed the Conqueror and the Sahn-i Seman</h3>
                    <p class="timeline-text">
                        Immediately following the conquest of Istanbul, the founding madrasas established Turkey's oldest higher education tradition. The historic gate at Beyazit Square has stood for centuries as a symbol of scholarship and enlightenment.
                    </p>
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <span class="timeline-year">1933 • University Reform</span>
                    <h3 class="timeline-title">The First University of the Republic of Turkey</h3>
                    <p class="timeline-text">
                        Through the university reform led by Gazi Mustafa Kemal Ataturk, the institution took the name "Istanbul University" and assumed its pioneering role in the modern scientific world.
                    </p>
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <span class="timeline-year">2026+ • Digital Ecosystem</span>
                    <h3 class="timeline-title">Istanbul University Alumni Portal</h3>
                    <p class="timeline-text">
                        We bring together the success stories of tens of thousands of alumni around the globe on a shared platform, carrying the strength of our university into the future through career opportunities, events, and mentorship channels.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Architecture & Open Standards Section -->
    <section class="card" style="margin-bottom: 60px;">
        <div class="card-header">
            <div>
                <span class="badge-pill badge-sapphire">System Architecture</span>
                <h3 class="card-title" style="margin-top: 6px;">Software Standards &amp; Institutional Principles</h3>
                <p class="card-subtitle">This platform is engineered in accordance with international software engineering standards.</p>
            </div>
            <a href="/api/swagger" class="btn btn-sapphire btn-sm">Swagger Documentation &nearr;</a>
        </div>

        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 20px;">
            <div style="background: var(--canvas-tint); padding: 18px; border-radius: 12px; border: 1px solid var(--border-cream);">
                <div style="font-weight: 700; color: var(--iu-navy); margin-bottom: 4px;">Brand Identity (brand.md)</div>
                <p style="font-size: 13px; color: var(--ink-secondary); line-height: 1.5;">
                    Beyazit Crimson (#8A1538), Academic Navy (#0B1B3D), and Historic Gate Gold (#D4AF37) color standards.
                </p>
            </div>

            <div style="background: var(--canvas-tint); padding: 18px; border-radius: 12px; border: 1px solid var(--border-cream);">
                <div style="font-weight: 700; color: var(--iu-navy); margin-bottom: 4px;">Design System (DESIGN.md)</div>
                <p style="font-size: 13px; color: var(--ink-secondary); line-height: 1.5;">
                    A synthesis of Craft Docs, Superr, and Officevibe: warm paper canvas, Lora editorial serif, and ergonomic 100px pill buttons.
                </p>
            </div>

            <div style="background: var(--canvas-tint); padding: 18px; border-radius: 12px; border: 1px solid var(--border-cream);">
                <div style="font-weight: 700; color: var(--iu-navy); margin-bottom: 4px;">Data Architecture (ddd.md)</div>
                <p style="font-size: 13px; color: var(--ink-secondary); line-height: 1.5;">
                    MySQL 8.0 relational schema, RESTful endpoints, and Guardian 404/500 error protection layers.
                </p>
            </div>
        </div>

        <div style="margin-top: 28px; display: flex; gap: 12px; justify-content: flex-end; flex-wrap: wrap;">
            <a href="/users" class="btn btn-primary">Go to Alumni Directory</a>
            <a href="/" class="btn btn-secondary">Back to Home</a>
        </div>
    </section>

</div>
@endsection
