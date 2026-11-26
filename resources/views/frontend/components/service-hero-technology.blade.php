    @include('frontend.components.hero', [
        'hero' => \App\Services\FrontendHero::merge(
            [
                'variant' => 'split',
                'section_class' => 'company-hero text-white',
                'container_class' => 'container pb-20 pt-10',
                'grid_class' => 'grid items-center gap-12 lg:grid-cols-[1.2fr_1fr] lg:gap-24',
                'heading_class' => 'mt-6 text-[40px] font-bold leading-[1.12] tracking-[-1px] sm:text-[56px]',
                'heading' => [
                    ['text' => 'CCTV & Video,', 'break_class' => ''],
                    ['text' => 'Surveillance,', 'break_class' => ''],
                ],
                'description' =>
                    'High-definition surveillance with recording, remote viewing and smart detection — designed, installed and supported by GAGE Technology for resorts, businesses and institutions.',
                'description_class' => 'mt-6 max-w-[620px] text-lg leading-[1.7] text-white/80',
                'logo' => ['src' => 'assets/technology-hero-logo.png', 'alt' => 'GAGE Technology'],
                'image' => [
                    'src' => 'assets/cctv-page-0.jpg',
                    'width' => 811,
                    'height' => 1086,
                    'alt' => 'GAGE engineer maintaining a network server rack',
                    'class' => 'aspect-[.86] w-full rounded-[16px] object-cover',
                ],
                'buttons' => [
                    [
                        'label' => 'Plan your system',
                        'url' => '/contact#enquiry',
                        'class' => 'button button-light !text-[#197379]',
                        'arrow' => 'yes',
                    ],
                    [
                        'label' => 'View services',
                        'url' => '#services',
                        'class' => 'button button-outline',
                        'arrow' => 'yes',
                    ],
                ],
                'breadcrumb' => [
                    'title' => 'GAGE Technology',
                    'class' => 'mb-10 flex flex-wrap gap-2 text-xs leading-6 text-white/70',
                    'parents' => [['label' => 'Our Companies', 'url' => route('frontend.home') . '#companies']],
                ],
            ],
            $heroContent),
    ])
