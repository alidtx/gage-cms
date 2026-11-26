    @include('frontend.components.hero', [
        'hero' => \App\Services\FrontendHero::merge(
            [
                'variant' => 'split',
                'section_class' => 'bg-black text-white ZoomOutAnimation',
                'container_class' => 'container pb-20 pt-10',
                'grid_class' => 'grid items-center gap-14 lg:grid-cols-[1.2fr_1fr] lg:gap-24',
                'heading_class' => 'mt-7 text-[38px] font-bold leading-[1.1] tracking-[-1px] sm:text-[56px]',
                'heading' => [
                    [
                        'text' => 'Physical Security
                         ',
                        'break_class' => 'hidden lg:block',
                    ],
                ],
                'description' =>
                    'Trained, uniformed security officers protecting your people, guests and property around the clock — at resorts, offices, industrial sites, banks and residences across the Maldives.',
                'description_class' => 'mt-6 max-w-[680px] text-lg leading-[1.7] text-[#b9bec4]',
                'eyebrow' => 'GAGE SECURITY · SERVICE',
                'eyebrow_class' => 'eyebrow',
                'image' => [
                    'src' => 'assets/about-0.jpg',
                    'width' => 722,
                    'height' => 1130,
                    'alt' => 'A protective GAGE shield over a Maldives island resort',
                    'class' => 'aspect-[1.45] w-full rounded-[16px] object-cover object-[50%_42%]',
                ],
                'buttons' => [
                    [
                        'label' => 'Request Security Assessment',
                        'url' => route('contact.create'),
                        'class' => 'button button-light',
                    ],
                    [
                        'label' => 'Talk To our Team',
                        'url' => route('contact.create') . '#companies',
                        'class' => 'button button-outline',
                        'arrow' => 'no',
                    ],
                ],
                'breadcrumb' => ['title' => 'Service', 'class' => 'mb-10 flex gap-3 text-xs text-[#b9bec4]'],
            ],
            $heroContent),
    ])
