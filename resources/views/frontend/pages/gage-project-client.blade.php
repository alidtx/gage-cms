@extends('frontend.layouts.app')
@section('content')
    @include('frontend.components.hero', [
        'hero' => \App\Services\FrontendHero::merge([
            'variant' => 'text',
            'section_class' => 'bg-black text-white',
            'container_class' => 'container pb-20 pt-10',
            'heading_class' =>
                'mt-6 max-w-[1100px] text-[38px] font-extrabold leading-[1.15] tracking-[-1px] sm:text-[56px]',
            'heading' => [
                ['text' => 'Protecting the Maldives, atoll by', 'break_class' => 'hidden lg:block'],
                ['text' => 'atoll.'],
            ],
            'description' =>
                'From private islands in Noonu to banks and hospitals in Hulhumalé, GAGE companies protect some of the country’s most important places. Explore where we work and who we work with.',
            'description_class' => 'mt-6 max-w-[1080px] text-lg leading-[1.7] text-white/80',
            'eyebrow' => 'PROJECTS & CLIENTS',
            'eyebrow_class' => 'eyebrow mt-12',
            'breadcrumb' => ['title' => 'Projects & Clients', 'class' => 'flex gap-2 text-xs text-white/70'],
        ], $heroContent),
    ])
    <section class="section container projects-browser">
        <div class="projects-map-layout mt-8">
            <div class="project-map relative self-start overflow-hidden rounded-[16px] bg-[#002e40]" tabindex="0"
                role="region" aria-label="Project locations map">
                <div class="relative project-map-art"><img src="{{ asset('assets/projects-atoll-map-clean.png') }}"
                        alt="Illustrated Maldives atoll map with approximate fire safety project locations"
                        class="block w-full">
                    <span data-project-marker="project-0" class="project-pin project-pin-0" style="left:45.055%;top:7.697%" aria-hidden="true"></span>
                    <span data-project-marker="coverage-0" class="project-pin" style="left:43.956%;top:6.771%" aria-hidden="true"></span>
                    <span data-project-marker="project-1" class="project-pin project-pin-1" style="left:41.209%;top:16.609%" aria-hidden="true"></span>
                    <span data-project-marker="coverage-1" class="project-pin" style="left:41.978%;top:15.799%" aria-hidden="true"></span>
                    <span data-project-marker="project-2" class="project-pin project-pin-2" style="left:50.000%;top:16.782%" aria-hidden="true"></span>
                    <span data-project-marker="project-3" class="project-pin project-pin-3" style="left:52.198%;top:19.387%" aria-hidden="true"></span>
                    <span data-project-marker="project-4" class="project-pin project-pin-4" style="left:54.725%;top:22.569%" aria-hidden="true"></span>
                    <span data-project-marker="project-5" class="project-pin project-pin-5" style="left:46.484%;top:22.743%" aria-hidden="true"></span>
                    <span data-project-marker="project-6" class="project-pin project-pin-6" style="left:45.604%;top:25.752%" aria-hidden="true"></span>
                    <span data-project-marker="project-7" class="project-pin project-pin-7" style="left:47.143%;top:28.935%" aria-hidden="true"></span>
                    <span data-project-marker="project-8" class="project-pin project-pin-8" style="left:47.802%;top:30.961%" aria-hidden="true"></span>
                    <span data-project-marker="project-9" class="project-pin project-pin-9" style="left:56.923%;top:33.565%" aria-hidden="true"></span>
                    <span data-project-marker="project-10" class="project-pin project-pin-10" style="left:56.703%;top:35.012%" aria-hidden="true"></span>
                    <span data-project-marker="project-11" class="project-pin project-pin-11" style="left:59.231%;top:35.012%" aria-hidden="true"></span>
                    <span data-project-marker="project-12" class="project-pin project-pin-12" style="left:56.044%;top:36.458%" aria-hidden="true"></span>
                    <span data-project-marker="project-13" class="project-pin project-pin-13" style="left:59.011%;top:36.458%" aria-hidden="true"></span>
                    <span data-project-marker="project-14" class="project-pin project-pin-14" style="left:60.989%;top:36.748%" aria-hidden="true"></span>
                    <span data-project-marker="project-15" class="project-pin project-pin-15" style="left:55.824%;top:37.905%" aria-hidden="true"></span>
                    <span data-project-marker="project-16" class="project-pin project-pin-16" style="left:58.571%;top:37.905%" aria-hidden="true"></span>
                    <span data-project-marker="project-17" class="project-pin project-pin-17" style="left:57.253%;top:39.352%" aria-hidden="true"></span>
                    <span data-project-marker="project-18" class="project-pin project-pin-18" style="left:60.440%;top:38.194%" aria-hidden="true"></span>
                    <span data-project-marker="project-19" class="project-pin project-pin-19" style="left:54.945%;top:46.470%" aria-hidden="true"></span>
                    <span data-project-marker="project-20" class="project-pin project-pin-20" style="left:54.615%;top:47.801%" aria-hidden="true"></span>
                    <span data-project-marker="project-21" class="project-pin project-pin-21" style="left:56.703%;top:48.669%" aria-hidden="true"></span>
                    <span data-project-marker="project-22" class="project-pin project-pin-22" style="left:59.231%;top:48.206%" aria-hidden="true"></span>
                    <span data-project-marker="project-23" class="project-pin project-pin-23" style="left:60.659%;top:48.090%" aria-hidden="true"></span>
                    <span data-project-marker="project-24" class="project-pin project-pin-24" style="left:45.165%;top:39.236%" aria-hidden="true"></span>
                    <span data-project-marker="coverage-24" class="project-pin" style="left:46.154%;top:40.914%" aria-hidden="true"></span>
                    <span data-project-marker="project-25" class="project-pin project-pin-25" style="left:43.736%;top:42.824%" aria-hidden="true"></span>
                    <span data-project-marker="project-26" class="project-pin project-pin-26" style="left:45.934%;top:44.271%" aria-hidden="true"></span>
                    <span data-project-marker="project-27" class="project-pin project-pin-27" style="left:44.176%;top:46.181%" aria-hidden="true"></span>
                    <span data-project-marker="project-28" class="project-pin project-pin-28" style="left:56.264%;top:43.056%" aria-hidden="true"></span>
                    <span data-project-marker="coverage-28" class="project-pin" style="left:56.044%;top:44.097%" aria-hidden="true"></span>
                    <span data-project-marker="project-29" class="project-pin project-pin-29" style="left:43.407%;top:50.289%" aria-hidden="true"></span>
                    <span data-project-marker="coverage-29" class="project-pin" style="left:44.615%;top:51.157%" aria-hidden="true"></span>
                    <span data-project-marker="project-30" class="project-pin project-pin-30" style="left:47.912%;top:59.780%" aria-hidden="true"></span>
                    <span data-project-marker="coverage-30" class="project-pin" style="left:50.549%;top:60.475%" aria-hidden="true"></span>
                    <span data-project-marker="project-31" class="project-pin project-pin-31" style="left:52.198%;top:79.861%" aria-hidden="true"></span>
                    <span data-project-marker="coverage-31" class="project-pin" style="left:54.176%;top:81.308%" aria-hidden="true"></span>
                </div>
            </div>
            <div class="project-list rounded-[16px] border border-[#dfe2e7] p-7" tabindex="0" role="region"
                aria-label="Select an atoll">
                <h2 class="!mt-0 !text-[22px] !tracking-normal">Our Presence Across Maldives</h2>
                {{-- <p class="mt-3 text-sm leading-6 text-muted">Explore the resorts across the Maldives where GAGE has delivered services and solutions in Security, Fire & Safety, Training, and Technology.</p> --}}
                <p class="text-xs mt-2 text-muted"><em style="font-style: italic;">Locations are approximate</em></p>
                <div class="mt-7 border-t border-[#dfe2e7]">
                    <button type="button" class="project-atoll" data-project-markers="project-0 coverage-0" aria-pressed="false">Haa Alifu Atoll</button>
                    <button type="button" class="project-atoll" data-project-markers="project-1 coverage-1" aria-pressed="false">Shaviyani Atoll</button>
                    <button type="button" class="project-atoll" data-project-markers="project-2 project-3 project-4" aria-pressed="false">Noonu Atoll</button>
                    <button type="button" class="project-atoll" data-project-markers="project-5 project-6 project-7 project-8" aria-pressed="false">Baa Atoll</button>
                    <button type="button" class="project-atoll" data-project-markers="project-9 project-10 project-11 project-12 project-13 project-14 project-15 project-16 project-17 project-18" aria-pressed="false">Kaafu Atoll (North Malé)</button>
                    <button type="button" class="project-atoll" data-project-markers="project-19 project-20 project-21 project-22 project-23" aria-pressed="false">Kaafu Atoll (South Malé)</button>
                    <button type="button" class="project-atoll" data-project-markers="project-24 coverage-24" aria-pressed="false">Alifu Alifu Atoll (North Ari)</button>
                    <button type="button" class="project-atoll" data-project-markers="project-25 project-26 project-27" aria-pressed="false">Alifu Dhaalu Atoll (South Ari)</button>
                    <button type="button" class="project-atoll" data-project-markers="project-28 coverage-28" aria-pressed="false">Vaavu Atoll</button>
                    <button type="button" class="project-atoll" data-project-markers="project-29 coverage-29" aria-pressed="false">Dhaalu Atoll</button>
                    <button type="button" class="project-atoll" data-project-markers="project-30 coverage-30" aria-pressed="false">Laamu Atoll</button>
                    <button type="button" class="project-atoll" data-project-markers="project-31 coverage-31" aria-pressed="false">Gaafu Alifu Atoll</button>
                </div>
            </div>
        </div>
    </section>
    <section class="container pb-[120px]">
        <p class="eyebrow"><span></span>OUR CLIENTS</p>
        <h2>Trusted by Leading Organisations.</h2>
        <p class="section-intro">Leading resorts, hotels, banks and institutions across the Maldives trust GAGE with
            their protection.</p>
        <div class="mt-12 grid grid-cols-2 gap-5 sm:grid-cols-3 lg:grid-cols-6" aria-label="Client logos">
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-3.png') }}" alt="Vakkaru Maldives"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-74.png') }}" alt="Finolhu Villas"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-2.jpg') }}" alt="Fari Campus"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-78.png') }}" alt="NOOE Maldives"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-4.jpg') }}" alt="Outrigger"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-6.jpg') }}" alt="Meliá Whale Lagoon"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-7.png') }}" alt="JA Manafaru"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-79.png') }}" alt="Cinnamon Velifushi"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-67.jpg') }}" alt="W Maldives"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-5.jpg') }}" alt="Club Med Kani"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-10.png') }}" alt="La Vie"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-8.jpg') }}" alt="You & Me Maldives"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-9.png') }}" alt="Maxx Royal"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-11.png') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-56.png') }}" alt="Baglioni"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-47.jpg') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-13.jpg') }}" alt="Robinson"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-14.png') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-15.jpg') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-16.jpg') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-17.jpg') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-19.png') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-45.jpg') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-20.png') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-21.jpg') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-22.jpg') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-24.png') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-25.png') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-26.jpg') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-18.jpg') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-27.png') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-28.jpg') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-75.jpg') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-23.png') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-34.jpg') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-48.jpg') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-76.png') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-30.jpg') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-31.png') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-29.png') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-32.png') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-33.jpg') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-35.jpg') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-36.png') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-37.png') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-38.png') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-39.jpg') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-40.jpg') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-1.jpg') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-12.jpg') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-41.jpg') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-0.jpg') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-42.jpg') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-43.jpg') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-44.png') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-46.png') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-64.jpg') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-65.png') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-66.png') }}" alt="DBM"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-68.png') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-69.png') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-70.png') }}" alt="Ooredoo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-71.png') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-50.png') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-72.jpg') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-63.jpg') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-62.jpg') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-77.jpg') }}" alt="Maldives Islamic Bank"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-61.png') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-60.png') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-59.jpg') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-58.jpg') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-57.jpg') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-55.jpg') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-54.jpg') }}" alt="MCB"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-53.jpg') }}" alt="Habib Bank"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-52.jpg') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-73.jpg') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-49.png') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
            <div class="flex h-[88px] items-center justify-center rounded-xl border border-[#dfe2e7] bg-white px-5 py-3">
                <img src="{{ asset('assets/projects-page-51.png') }}" alt="GAGE client logo"
                    class="max-h-full max-w-full object-contain" loading="lazy">
            </div>
        </div>
        <div
            class="mt-[120px] flex flex-col justify-between gap-9 rounded-[24px] bg-black px-9 py-16 text-white lg:flex-row lg:items-center lg:px-16">
            <div>
                <h2 class="!mt-0">Let's Build a Safer Future Together.</h2>
                <p class="mt-5 max-w-[740px] text-base leading-7 text-white/70">Tell us what you need to protect.
                    Our team will recommend the right mix of security,<br class="hidden xl:block"> fire safety,
                    training and technology and give you a clear proposal.</p>
            </div>
            <div class="flex flex-col gap-3 lg:min-w-[320px]"><a href="./conact.html#enquiry"
                    class="button button-light">Talk to our experts<svg width="17" height="17" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M5 12h14m-6-6 6 6-6 6" />
                    </svg></a><a href="tel:+9603304055" class="button button-outline">Call +960 330 4055<svg
                        width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" aria-hidden="true">
                        <path d="M5 12h14m-6-6 6 6-6 6" />
                    </svg></a></div>
        </div>
    </section>
@endsection
