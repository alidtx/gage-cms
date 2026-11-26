    @include('frontend.components.hero', [
        'hero' => \App\Services\FrontendHero::merge([
            'variant' => 'split',
            'section_class' => 'company-hero text-white',
            'container_class' => 'container pb-20 pt-10',
            'grid_class' => 'grid items-center gap-12 lg:grid-cols-[1.2fr_1fr] lg:gap-24',
            'heading_class' => 'mt-6 text-[40px] font-bold leading-[1.12] tracking-[-1px] sm:text-[56px]',
            'heading' => [
                ['text' => 'Kitchen Hood Cleaning', 'break_class' => ''],
                ['text' => '& Annual Maintenance'],
            ],
            'description' =>
                'Keep your kitchen safe, clean and efficient. We professionally clean your entire kitchen exhaust system using industry-approved tools and techniques — boosting safety, hygiene and system performance.',
            'description_class' => 'mt-6 max-w-[620px] text-lg leading-[1.7] text-white/80',
            'logo' => ['src' => 'assets/fire-hero-logo.png', 'alt' => 'GAGE Fire Safety'],
            'image' => [
                'src' => 'assets/fire-page-0.jpg',
                'width' => 763,
                'height' => 763,
                'alt' => 'GAGE Fire Safety technicians inspecting a fire protection control panel',
                'class' => 'aspect-[.97] w-full rounded-[16px] object-cover',
            ],
            'buttons' => [
                [
                    'label' => 'Request a fire safety quote',
                    'url' => '/contact#enquiry',
                    'class' => 'button button-light !text-[#c61026]',
                    'arrow' => 'yes',
                ],
                [
                    'label' => 'Book extinguisher servicing',
                    'url' => '#servicing',
                    'class' => 'button button-outline',
                    'arrow' => 'no',
                ],
            ],
            'breadcrumb' => [
                'title' => 'GAGE Fire Safety',
                'class' => 'mb-10 flex flex-wrap gap-2 text-xs leading-6 text-white/70',
                'parents' => [['label' => 'Our Companies', 'url' => route('frontend.home') . '#companies']],
            ],
        ], $heroContent),
    ])
