@extends('frontend.layouts.app')
@section('content')
    @include('frontend.components.hero', [
        'hero' => \App\Services\FrontendHero::merge(
            [
                'variant' => 'split',
                'section_class' => 'about-hero bg-black text-white ZoomOutAnimation',
                'container_class' => 'container pb-20 pt-10',
                'grid_class' => 'grid items-center gap-14 lg:grid-cols-[1.2fr_1fr] lg:gap-24',
                'heading_class' => 'mt-7 text-[38px] font-bold leading-[1.1] tracking-[-1px] sm:text-[56px]',
                'heading' => [
                    ['text' => 'The Maldives’ leading', 'break_class' => 'hidden lg:block'],
                    ['text' => 'client protection', 'break_class' => 'hidden lg:block'],
                    ['text' => 'service provider.'],
                ],
                'description' =>
                    'Founded in 2010 by former Commissioner of Police Abdulla Riyaz, GAGE delivers complete safety and security solutions — trusted by top resorts, banks and diplomatic missions nationwide.',
                'description_class' => 'mt-6 max-w-[680px] text-lg leading-[1.7] text-[#b9bec4]',
                'eyebrow' => 'ABOUT GAGE',
                'eyebrow_class' => 'eyebrow',
                'image' => [
                    'src' => 'assets/about-0.jpg',
                    'width' => 722,
                    'height' => 1130,
                    'alt' => 'A protective GAGE shield over a Maldives island resort',
                    'class' => 'aspect-[1.45] w-full rounded-[16px] object-cover object-[50%_42%]',
                ],
                'breadcrumb' => ['title' => 'About', 'class' => 'mb-10 flex gap-3 text-xs text-[#b9bec4]'],
            ],
            $heroContent),
    ])
      <section class="section container pb-0">
        <div class="grid items-start gap-12 lg:grid-cols-[.6fr_1.1fr] lg:gap-24"><img
                src="{{ asset('assets/Chairman.jpeg') }}" alt="Dr. Aishath Shina in academic graduation dress"
                class="aspect-[.9] w-full rounded-[16px] object-cover" loading="lazy">
            <div>
                {{-- <p class="eyebrow text-[#2430ce]"><span></span>TRAINER HIGHLIGHTS</p> --}}
                <h2>Mr. Abdulla Riyaz</h2>
                <p class="mt-3 text-base font-bold leading-7 text-[#2430ce]">Founder and Chairman</p>
                <div class="mt-6 space-y-5 text-sm leading-[1.8] text-muted">

                        <p>Mr. Abdulla Riyaz is the founder and Chairman of GAGE, bringing extensive experience in law enforcement, national security and public service.
                        A former Commissioner of Police, he served nearly 25 years in the Maldives Police Service, followed by 10 years as a Member of Parliament.</p>

                        <p> He founded GAGE in 2010 with a vision to elevate professional standards within the Maldives' security and safety industry.
                        Under his leadership, GAGE has evolved into a diversified organisation delivering integrated security, fire safety, training and technology solutions.</p>

                </div>
            </div>
        </div>
    </section>
    <section class="section container grid items-start gap-14 lg:grid-cols-2 lg:gap-24">
        <div>
            <p class="eyebrow"><span></span>OUR STORY</p>
            <h2>A legacy of growth. a commitment to excellence</h2>

            <div class="mt-6 space-y-6 text-base leading-[1.8] text-muted">
                <p>GAGE was established on 21 July 2010 with a vision to raise the standards of private security services in
                    the Maldives. Built on professionalism, reliability and a strong understanding of client requirements,
                    the company has continued to expand its expertise and service capabilities over the years.</p>
                <p>Our growth has been shaped by the evolving needs of the industry. GAGE Fire Safety was established in
                    2015, followed by the GAGE Training Institute to support professional development and industry
                    standards. GAGE Store further expanded our offering with accessible safety and security products.</p>
                <p>GAGE continued to expand its capabilities with the introduction of GAGE Technology in 2026, extending its
                    services into IT, networking and integrated security systems.</p>
                <p>Today, our services span five specialised areas, bringing together a broad range of expertise to meet the
                    safety, security and technology needs of our clients.</p>
                <p>We remain committed to delivering reliable solutions, maintaining high professional standards and
                    supporting the safety and security needs of clients throughout the Maldives.</p>
            </div>
        </div><img width="842" height="1521" decoding="async" src="{{ asset('assets/about-1.jpg') }}"
            alt="GAGE team completing practical safety training on a resort jetty"
            class="ZoomOutAnimation about-story-image w-full rounded-[16px] object-cover object-[50%_48%]" loading="lazy">
    </section>
    <section class="bg-black text-white">
        <div class="section container">
            <p class="eyebrow"><span></span>MILESTONES</p>
            <h2 style="font-size: 38px">A JOURNEY OF EVOLUTION</h2>
            <p class="font-mono text-sm tracking-wide text-gray-600 py-3">Built on Trust. Driven by Expertise. Committed to Innovation</p>
            <ol class="mt-16 grid gap-10 sm:grid-cols-2 lg:grid-cols-5 lg:gap-0">
                <li class="milestone relative border-t border-white/40 pr-6 pt-8"><span
                        class="absolute -top-[7px] left-0 h-3 w-3 rounded-full bg-white"></span>
                    <p class="text-[38px] font-bold">2010</p>
                    <h3 class="mt-3 text-lg font-bold">GAGE Security</h3>
                    <p class="mt-3 text-sm leading-6 text-[#9aa0a7]">Established GAGE Security, expanding our commitment to professional security services.</p>
                </li>
                <li class="milestone relative border-t border-white/40 pr-6 pt-8"><span
                        class="absolute -top-[7px] left-0 h-3 w-3 rounded-full bg-white"></span>
                    <p class="text-[38px] font-bold">2015</p>
                    <h3 class="mt-3 text-lg font-bold">GAGE Fire Safety</h3>
                    <p class="mt-3 text-sm leading-6 text-[#9aa0a7]">Expanded into fire safety, delivering specialised fire protection solutions.</p>
                </li>
                <li class="milestone relative border-t border-white/40 pr-6 pt-8"><span
                        class="absolute -top-[7px] left-0 h-3 w-3 rounded-full bg-white"></span>
                    <p class="text-[38px] font-bold">2017</p>
                    <h3 class="mt-3 text-lg font-bold">GAGE Store</h3>
                    <p class="mt-3 text-sm leading-6 text-[#9aa0a7]">Launched GAGE Store, bringing security and safety products closer to customers.</p>
                </li>
                <li class="milestone relative border-t border-white/40 pr-6 pt-8"><span
                        class="absolute -top-[7px] left-0 h-3 w-3 rounded-full bg-white"></span>
                    <p class="text-[38px] font-bold">2022</p>
                    <h3 class="mt-3 text-lg font-bold">GAGE Training Institute</h3>
                    <p class="mt-3 text-sm leading-6 text-[#9aa0a7]">Established the Training Institute to develop skills and strengthen industry standards through professional training.</p>
                </li>
                <li class="milestone relative border-t border-white/40 pr-6 pt-8"><span
                        class="absolute -top-[7px] left-0 h-3 w-3 rounded-full bg-white"></span>
                    <p class="text-[38px] font-bold">2026</p>
                    <h3 class="mt-3 text-lg font-bold">GAGE Technology</h3>
                    <p class="mt-3 text-sm leading-6 text-[#9aa0a7]">Expanding our expertise into technology-driven integrated security systems and solutions.</p>
                </li>
            </ol>
        </div>
    </section>
    <section class="section container">
        <p class="eyebrow"><span></span>WHAT DRIVES US</p>
        <h2>Vision, mission and value</h2>
        <div class="mt-12 grid gap-6 md:grid-cols-3">
            <article class="rounded-[16px] border border-[#dfe2e7] p-8"><span class="icon-box"><svg aria-hidden="true"
                        focusable="false" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                        <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12Z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg></span>
                <h3 class="mt-7 text-xl font-bold">Vision</h3>
                <p class="mt-3 text-base leading-7 text-muted">To be the leading provider of professional security and
                    protective services, recognised for quality, reliability and trust.</p>
            </article>
            <article class="rounded-[16px] border border-[#dfe2e7] p-8"><span class="icon-box"><svg aria-hidden="true"
                        focusable="false" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <circle cx="12" cy="12" r="5" />
                        <circle cx="12" cy="12" r="1" />
                    </svg></span>
                <h3 class="mt-7 text-xl font-bold">Mission</h3>
                <p class="mt-3 text-base leading-7 text-muted">To deliver high-quality security solutions through skilled
                    professionals, strong client partnerships and a commitment to continuous improvement.</p>
            </article>
            <article class="rounded-[16px] border border-[#dfe2e7] p-8"><span class="icon-box"><svg aria-hidden="true"
                        focusable="false" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                        <path d="M20 5a5 5 0 0 0-8 2 5 5 0 0 0-8-2c-6 6 8 15 8 15S26 11 20 5Z" />
                    </svg></span>
                <h3 class="mt-7 text-xl font-bold">Value</h3>
                <p class="mt-3 text-base leading-7 text-muted">Integrity, professionalism and quality are at the heart of
                    everything we do. We are committed to delivering dependable services and building lasting relationships
                    with our clients.</p>
            </article>
        </div>
    </section>
    <section id="about" class="bg-[#f4f5f7] ZoomOutAnimation">
        <div class="container section">
            <p class="eyebrow">
                <span>
                </span>WHY CHOOSE US
            </p>
            <h2>Why Businesses Trust GAGE</h2>
            <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <article class="rounded-[16px] border border-[#ebedf0] bg-white p-8 ZoomOutAnimation">
                    <span class="icon-box">
                        <svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                            stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2">
                            </path>
                            <circle cx="9" cy="7" r="4">
                            </circle>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87">
                            </path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75">
                            </path>
                        </svg>
                    </span>
                    <h3 class="mt-6 text-lg font-bold">Skilled and Trained Professionals</h3>
                    <p class="mt-2 text-sm leading-[1.65] text-muted">Our people are our strength. Through continuous
                        development and the GAGE Training Institute, we maintain the knowledge and skills required to
                        deliver professional services.</p>
                </article>
                <article class="rounded-[16px] border border-[#ebedf0] bg-white p-8 ZoomOutAnimation">
                    <span class="icon-box">
                        <svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                            stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-handshake">
                            <path d="m11 17 2 2a1 1 0 1 0 3-3">
                            </path>
                            <path
                                d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4">
                            </path>
                            <path d="m21 3 1 11h-2">
                            </path>
                            <path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3">
                            </path>
                            <path d="M3 4h8">
                            </path>
                        </svg>
                    </span>
                    <h3 class="mt-6 text-lg font-bold">Client-Focused Partnerships</h3>
                    <p class="mt-2 text-sm leading-[1.65] text-muted">We take the time to understand each client's
                        requirements and tailor our services to their property, operational needs and expectations.</p>
                </article>
                <article class="rounded-[16px] border border-[#ebedf0] bg-white p-8 ZoomOutAnimation">
                    <span class="icon-box">
                        <svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                            stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-award">
                            <path
                                d="m15.477 12.89 1.515 8.526a.5.5 0 0 1-.81.47l-3.58-2.687a1 1 0 0 0-1.197 0l-3.586 2.686a.5.5 0 0 1-.81-.469l1.514-8.526">
                            </path>
                            <circle cx="12" cy="8" r="6">
                            </circle>
                        </svg>
                    </span>
                    <h3 class="mt-6 text-lg font-bold">Proven Service Excellence</h3>
                    <p class="mt-2 text-sm leading-[1.65] text-muted">Our commitment to quality and performance is
                        reflected in industry recognition, including the prestigious GOLD100 Award.</p>
                </article>
                <article class="rounded-[16px] border border-[#ebedf0] bg-white p-8 ZoomOutAnimation">
                    <span class="icon-box">
                        <svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                            stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock">
                            <circle cx="12" cy="12" r="10">
                            </circle>
                            <polyline points="12 6 12 12 16 14">
                            </polyline>
                        </svg>
                    </span>
                    <h3 class="mt-6 text-lg font-bold">Reliable 24/7 Support</h3>
                    <p class="mt-2 text-sm leading-[1.65] text-muted">Our teams provide continuous protection and
                        operational support, ensuring our clients have dependable assistance whenever needed.</p>
                </article>
                <article class="rounded-[16px] border border-[#ebedf0] bg-white p-8 ZoomOutAnimation">
                    <span class="icon-box">
                        <svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                            stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clipboard-check">
                            <rect width="8" height="4" x="8" y="2" rx="1" ry="1">
                            </rect>
                            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2">
                            </path>
                            <path d="m9 14 2 2 4-4">
                            </path>
                        </svg>
                    </span>
                    <h3 class="mt-6 text-lg font-bold">Professional Service Management</h3>
                    <p class="mt-2 text-sm leading-[1.65] text-muted">From initial assessment to daily operations, our
                        experienced teams oversee service delivery to ensure consistency, accountability and efficiency.</p>
                </article>
                <article class="rounded-[16px] border border-[#ebedf0] bg-white p-8 ZoomOutAnimation">
                    <span class="icon-box">
                        <svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                            stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-badge-check">
                            <path
                                d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z">
                            </path>
                            <path d="m9 12_2_2_4-4">
                            </path>
                        </svg>
                    </span>
                    <h3 class="mt-6 text-lg font-bold">Commitment to Quality Standards</h3>
                    <p class="mt-2 text-sm leading-[1.65] text-muted">We maintain a structured approach to quality
                        management, supported by our ISO 9001:2015 certification.</p>
                </article>
            </div>
        </div>
    </section>
    <section class="section container pb-0">
        <p class="eyebrow"><span></span>RECOGNITION</p>
        <h2>Awards and Certifications.</h2>
        <div class="mt-12 grid gap-6 md:grid-cols-2">
            <article class="flex items-start gap-6 rounded-[16px] border border-[#dfe2e7] p-7"><img
                    src="{{ asset('assets/award-gold.png') }}" class="w-20 shrink-0 rounded-xl sm:w-28"
                    alt="GOLD100 — three consecutive years" loading="lazy">
                <div>
                    <h3 class="text-lg font-bold">GOLD100</h3>
                    <p class="mt-3 text-base leading-7 text-muted">Recognised three times in a row with the
                        Maldives’ most prestigious business award.</p>
                </div>
            </article>
            <article class="flex items-start gap-6 rounded-[16px] border border-[#dfe2e7] p-7"><img
                    src="{{ asset('assets/award-iso.png') }}" class="w-20 shrink-0 rounded-xl sm:w-28"
                    alt="ISO 9001:2015" loading="lazy">
                <div>
                    <h3 class="text-lg font-bold">ISO 9001:2015</h3>
                    <p class="mt-3 text-base leading-7 text-muted">GAGE’s quality management system is certified to
                        ISO 9001:2015 — the only ISO-certified company in the Maldives’ security and safety
                        industry.</p>
                </div>
            </article>
            <article class="flex items-start gap-6 rounded-[16px] border border-[#dfe2e7] p-7"><img
                    src="{{ asset('assets/award-defence.png') }}" class="w-20 shrink-0 rounded-xl sm:w-28"
                    alt="Authorised fire safety provider" loading="lazy">
                <div>
                    <h3 class="text-lg font-bold">MDNS Licensed</h3>
                    <p class="mt-3 text-base leading-7 text-muted">Approved by the Ministry of Defence and National Security and operating in accordance with applicable BS and NFPA standards.
                    </p>
                </div>
            </article>
            <article class="flex items-start gap-6 rounded-[16px] border border-[#dfe2e7] p-7"><img
                    src="{{ asset('assets/award-mqa.png') }}" class="w-20 shrink-0 rounded-xl sm:w-28"
                    alt="MQA-approved training" loading="lazy">
                <div>
                    <h3 class="text-lg font-bold">MQA Approved</h3>
                    <p class="mt-3 text-base leading-7 text-muted">Our Certificate I in Security Officer Training is
                        approved by the Maldives Qualifications Authority.</p>
                </div>
            </article>
        </div>
    </section>
    <section class="section container pb-0" aria-labelledby="mafssi-heading">
        <div class="mafssi-membership">
            <img src="{{ asset('assets/mafssi.png') }}" alt="MAFSSI" width="1024" height="1024" loading="lazy">
            <div>
                <h2 id="mafssi-heading">Founding Member <span style="color: #FA0007; font-weight: 700;">– MAFSSI</span></h2>
                <p>GAGE is a proud founding member of the Maldives Association of Fire, Safety &amp; Security Industry (MAFSSI), reflecting our commitment to advancing industry standards, promoting professional excellence and strengthening collaboration towards a safer and more secure Maldives.</p>
            </div>
        </div>
    </section>

    {{-- @include('frontend.components.team', [
        'members' => $teamMembers ?? [
            ['name' => 'Abdulla Riyaz', 'role' => 'Chairman & Founder', 'color' => '#000000'],
            ['name' => 'Ameer Shaah', 'role' => 'Managing Director', 'color' => '#000000'],
            ['name' => 'Raya Riyaz', 'role' => 'Deputy Managing Director', 'color' => '#000000'],
            ['name' => 'Imran Ahmed Waheed', 'role' => 'Chief Operating Officer, GAGE Security', 'color' => '#000000'],
            ['name' => 'Umair Ahmed', 'role' => 'Chief Operating Officer, GAGE Fire Safety', 'color' => '#c61026'],
            ['name' => 'Ahmed Nasir', 'role' => 'Head of GAGE Training Institute', 'color' => '#2430ce'],
            ['name' => 'Arif Thowfeek', 'role' => 'Director, GAGE Technology', 'color' => '#197379']
        ],
        'heading' => 'Leadership you can reach.',
        'eyebrow' => 'LEADERSHIP',
        'description' => 'Every contract we sign is owned at the top. Our leaders stay close to the work — from system design and approvals through to annual maintenance — and are directly contactable by the clients we serve.',
    ]) --}}
    
    
    <section class="section container">
        <p class="eyebrow"><span></span>OUR COMPANIES</p>
        <h2>Different expertise, one shared vision</h2>
        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-5"><a href="{{ route('frontend.gage-security') }}"
                class="overflow-hidden rounded-[14px] text-white" style="background:#000"><img
                    src="{{ asset('assets/security1.png') }}" alt="GAGE Security"
                    class="aspect-[1.64] w-full object-cover"><span
                    class="flex items-center gap-2 px-6 pb-6 text-sm font-bold">Explore<svg aria-hidden="true"
                        focusable="false" width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M5 12h14m-6-6 6 6-6 6" />
                    </svg></span></a>

            <a href="{{ route('frontend.gage-fire-safety') }}" class="overflow-hidden rounded-[14px] text-white"
                style="background:#c61026"><img src="{{ asset('assets/fire1.png') }}" alt="GAGE Fire Safety"
                    class="aspect-[1.64] w-full object-cover"><span
                    class="flex items-center gap-2 px-6 pb-6 text-sm font-bold">Explore<svg aria-hidden="true"
                        focusable="false" width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M5 12h14m-6-6 6 6-6 6" />
                    </svg></span></a><a href="{{ route('frontend.gage-training-instruction') }}"
                class="overflow-hidden rounded-[14px] text-white" style="background:#2430ce"><img
                    src="{{ asset('assets/institute1.png') }}" alt="GAGE Training Institute"
                    class="aspect-[1.64] w-full object-cover"><span
                    class="flex items-center gap-2 px-6 pb-6 text-sm font-bold">Explore<svg aria-hidden="true"
                        focusable="false" width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M5 12h14m-6-6 6 6-6 6" />
                    </svg></span></a><a href="{{ route('frontend.gage-technology') }}"
                class="overflow-hidden rounded-[14px] text-white" style="background:#197379"><img
                    src="{{ asset('assets/technology1.png') }}" alt="GAGE Technology"
                    class="aspect-[1.64] w-full object-cover"><span
                    class="flex items-center gap-2 px-6 pb-6 text-sm font-bold">Explore<svg aria-hidden="true"
                        focusable="false" width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M5 12h14m-6-6 6 6-6 6" />
                    </svg></span></a><a href="https://shop.gage.com.mv" class="overflow-hidden rounded-[14px] text-white"
                style="background:#442424">
                <div class="flex aspect-[1.64] flex-col items-center justify-center"><img
                        src="{{ asset('assets/GAGE Store White.png') }}" alt="GAGE Store"
                        class="h-26 w-32 object-cover mix-blend-screen">
                        {{-- <span class="text-xs tracking-[5px]">STORE</span> --}}
                </div>
                <span class="flex items-center gap-2 px-6 pb-6 text-sm font-bold">Visit site<svg aria-hidden="true"
                        focusable="false" width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M5 12h14m-6-6 6 6-6 6" />
                    </svg></span>
            </a>
        </div>
    </section>

        @include('frontend.components.partners', [
            'partners' => $partners,
            'eyebrow' => 'BRANDS WE WORK WITH',
            'heading' => 'Trusted Brand Partners',
        ])
    
    <section id="contact" class="container pb-[120px] ZoomOutAnimation show">
        <div class="flex flex-col justify-between gap-9 rounded-[24px] bg-black px-9 py-16 text-white lg:flex-row lg:items-center lg:px-16">
            <div>
                <h2 class="!mt-0">Talk to our experts</h2>
                <p class="mt-4 max-w-[740px] text-base leading-7 text-[#b9bec4]">Tell us what you need to protect.
                    Our team will recommend the right mix of security,<br class="hidden xl:block"> fire safety,
                    training and technology and give you a clear proposal.</p>
            </div>
            <div class="flex min-w-[290px] flex-col gap-3">
                <a href="mailto:info@gage.com.mv?subject=Request%20a%20quote" class="button button-light">Request a
                    quote<svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right">
                        <path d="M5 12h14">
                        </path>
                        <path d="m12 5 7 7-7 7">
                        </path>
                    </svg>
                </a>
                <a class="button button-outline justify-between" href="tel:+9603304055">Call +960 4009 119<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-phone">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
                        </path>
                    </svg>
                </a>
            </div>
        </div>
    </section>
@endsection
