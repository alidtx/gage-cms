<nav id="main-navigation" aria-label="Main navigation" class="main-nav flex">
                <a href="{{ route('frontend.about') }}" @if(request()->routeIs('frontend.about')) aria-current="page" @endif>About Us</a>
                <div class="nav-dropdown">
                    <a @if(request()->routeIs('frontend.gage-security*', 'frontend.gage-fire-safety*', 'frontend.gage-training-instruction', 'frontend.gage-technology*', 'frontend.programmes.*')) class="company-menu-active" @endif href="{{ route('frontend.home') }}#companies">Our Businesses <svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="13" height="13"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-down">
                            <path d="m6 9 6 6 6-6">
                            </path>
                        </svg>
                    </a>
                    <div class="dropdown-panel">
                        <a href="{{ route('frontend.gage-security') }}" @if(request()->routeIs('frontend.gage-security')) aria-current="page" @endif>GAGE Security</a>
                        <a href="{{ route('frontend.gage-fire-safety') }}" @if(request()->routeIs('frontend.gage-fire-safety')) aria-current="page" @endif>GAGE Fire Safety</a>
                        <a href="{{ route('frontend.gage-training-instruction') }}" @if(request()->routeIs('frontend.gage-training-instruction')) aria-current="page" @endif>GAGE Training Institute</a>
                        <a href="{{ route('frontend.gage-technology') }}" @if(request()->routeIs('frontend.gage-technology')) aria-current="page" @endif>GAGE Technology</a>
                        <a href="https://shop.gage.com.mv">GAGE Store ↗</a>
                    </div>
                </div>
                <div class="nav-dropdown">
                    <a @if(request()->routeIs('frontend.solutions*')) class="company-menu-active" @endif href="{{ route('frontend.solutions') }}">Solutions <svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="13" height="13"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-down">
                            <path d="m6 9 6 6 6-6">
                            </path>
                        </svg>
                    </a>
                    <div class="dropdown-panel">
                        @foreach($navigationSolutions as $navigationSolution)
                            <a href="{{ $navigationSolution->detailPath() }}">{{ $navigationSolution->title }}</a>
                        @endforeach
                    </div>
                </div>
                @if($navigationIndustries->isNotEmpty())
                <div class="nav-dropdown">
                    <a @if(request()->routeIs('frontend.industries*')) class="company-menu-active" @endif href="{{ route('frontend.industries') }}">Industries <svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="13" height="13"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-down">
                            <path d="m6 9 6 6 6-6">
                            </path>
                        </svg>
                    </a>
                    <div class="dropdown-panel">
                        @foreach($navigationIndustries as $navigationIndustry)
                            <a href="{{ $navigationIndustry->detailPath() }}" @if(request()->routeIs('frontend.industries.show') && request()->route('slug') === $navigationIndustry->slug) aria-current="page" @endif>{{ $navigationIndustry->title }}</a>
                        @endforeach
                    </div>
                </div>
                @else
                    <a href="{{ route('frontend.industries') }}" @if(request()->routeIs('frontend.industries')) aria-current="page" @endif>Industries</a>
                @endif
                <a href="{{ route('frontend.gage-project-client')}}" @if(request()->routeIs('frontend.gage-project-client')) aria-current="page" @endif>Projects &amp; Clients</a>
                <a href="{{ route('frontend.news') }}" @if(request()->routeIs('frontend.news*')) aria-current="page" @endif>News</a>
                <!-- <a href="mailto:info@gage.com.mv?subject=Careers%20at%20GAGE">Careers</a> -->
                <a href="{{ route('contact.create') }}" @if(request()->routeIs('contact.create')) aria-current="page" @endif>Contact</a>
                <a class="header-cta rounded-md bg-black px-6 py-2 text-white" href="{{ route('contact.create') }}">Talk to Our Experts</a>
            </nav>
