<?php

use Botble\Base\Forms\FieldOptions\SelectFieldOption;
use Botble\Base\Forms\Fields\MediaImageField;
use Botble\Base\Forms\Fields\NumberField;
use Botble\Base\Forms\Fields\SelectField;
use Botble\Base\Forms\Fields\TextareaField;
use Botble\Base\Forms\Fields\TextField;
use Botble\Shortcode\Forms\ShortcodeForm;
use Botble\Theme\Facades\Theme;
use Illuminate\Routing\Events\RouteMatched;

app('events')->listen(RouteMatched::class, function (): void {
    $textField = fn (string $label) => [
        'label' => $label,
        'attr' => ['placeholder' => $label],
    ];

    $textareaField = fn (string $label) => [
        'label' => $label,
        'attr' => ['placeholder' => $label, 'rows' => 3],
    ];

    // ------------------------------------------------------------------
    // 1. Hero
    // ------------------------------------------------------------------
    add_shortcode('torns-hero', __('Torns: Hero'), __('Main hero: multi-centre calendar on a phone, store badges and web app link'), function ($shortcode) {
        return Theme::partial('shortcodes.hero', ['shortcode' => $shortcode]);
    });

    shortcode()->setAdminConfig('torns-hero', function (array $attributes) use ($textField, $textareaField) {
        return ShortcodeForm::createFromArray($attributes)
            ->add('title', TextField::class, $textField(__('Title (H1)')))
            ->add('subtitle', TextareaField::class, $textareaField(__('Subtitle')))
            ->add('image', MediaImageField::class, ['label' => __('Phone mockup image')]);
    });

    // ------------------------------------------------------------------
    // 2. Presentation video
    // ------------------------------------------------------------------
    add_shortcode('torns-video', __('Torns: Video'), __('Presentation video with poster and lazy load'), function ($shortcode) {
        return Theme::partial('shortcodes.video', ['shortcode' => $shortcode]);
    });

    shortcode()->setAdminConfig('torns-video', function (array $attributes) use ($textField) {
        return ShortcodeForm::createFromArray($attributes)
            ->add('title', TextField::class, $textField(__('Title')))
            ->add('video_url', TextField::class, $textField(__('Video URL (mp4)')))
            ->add('poster', MediaImageField::class, ['label' => __('Poster image')]);
    });

    // ------------------------------------------------------------------
    // 3. What is Torns
    // ------------------------------------------------------------------
    add_shortcode('torns-about', __('Torns: What is Torns'), __('Three cards: work calendar, shift swaps and the AI assistant'), function ($shortcode) {
        return Theme::partial('shortcodes.about', ['shortcode' => $shortcode]);
    });

    shortcode()->setAdminConfig('torns-about', function (array $attributes) use ($textField) {
        $form = ShortcodeForm::createFromArray($attributes)
            ->add('title', TextField::class, $textField(__('Title')));

        for ($i = 1; $i <= 3; $i++) {
            $form->add('bullet_' . $i, TextField::class, $textField(__('Card :number title', ['number' => $i])));
        }

        return $form;
    });

    // ------------------------------------------------------------------
    // 4. Unified calendar spotlight
    // ------------------------------------------------------------------
    add_shortcode('torns-unified-calendar', __('Torns: Unified calendar'), __('Calendar spotlight: three screenshots and the calendar features with their plan'), function ($shortcode) {
        return Theme::partial('shortcodes.unified-calendar', ['shortcode' => $shortcode]);
    });

    shortcode()->setAdminConfig('torns-unified-calendar', function (array $attributes) use ($textField, $textareaField) {
        return ShortcodeForm::createFromArray($attributes)
            ->add('title', TextField::class, $textField(__('Title')))
            ->add('subtitle', TextareaField::class, $textareaField(__('Subtitle')))
            ->add('closing', TextField::class, $textField(__('Closing highlight')))
            ->add('image', MediaImageField::class, ['label' => __('Calendar mockup image')]);
    });

    // ------------------------------------------------------------------
    // 4a. Share the calendar and export it to PDF (Pro)
    // ------------------------------------------------------------------
    add_shortcode('torns-share-export', __('Torns: Share and export'), __('Public calendar link and PDF export, with screenshots'), function ($shortcode) {
        return Theme::partial('shortcodes.share-export', ['shortcode' => $shortcode]);
    });

    shortcode()->setAdminConfig('torns-share-export', function (array $attributes) use ($textField) {
        return ShortcodeForm::createFromArray($attributes)
            ->add('title', TextField::class, $textField(__('Title')));
    });

    // ------------------------------------------------------------------
    // 4b. Import your roster (photo of the roster → reviewed shifts)
    // ------------------------------------------------------------------
    add_shortcode('torns-import-roster', __('Torns: Import roster'), __('Roster photo turning into shifts, with two paragraphs'), function ($shortcode) {
        return Theme::partial('shortcodes.import-roster', ['shortcode' => $shortcode]);
    });

    shortcode()->setAdminConfig('torns-import-roster', function (array $attributes) use ($textField, $textareaField) {
        return ShortcodeForm::createFromArray($attributes)
            ->add('title', TextField::class, $textField(__('Title')))
            ->add('content_1', TextareaField::class, $textareaField(__('First paragraph')))
            ->add('content_2', TextareaField::class, $textareaField(__('Second paragraph')));
    });

    // ------------------------------------------------------------------
    // 4c. Shift swaps (wall, chains, SOS, chat) with two screenshots each
    // ------------------------------------------------------------------
    add_shortcode('torns-swaps', __('Torns: Shift swaps'), __('Four alternating rows with two app screenshots each'), function ($shortcode) {
        return Theme::partial('shortcodes.swaps', ['shortcode' => $shortcode]);
    });

    shortcode()->setAdminConfig('torns-swaps', function (array $attributes) use ($textField) {
        return ShortcodeForm::createFromArray($attributes)
            ->add('title', TextField::class, $textField(__('Title')));
    });

    // ------------------------------------------------------------------
    // 4d. AI: Copilot and legal consultant
    // ------------------------------------------------------------------
    add_shortcode('torns-ai', __('Torns: AI'), __('Copilot and legal consultant cards'), function ($shortcode) {
        return Theme::partial('shortcodes.ai', ['shortcode' => $shortcode]);
    });

    shortcode()->setAdminConfig('torns-ai', function (array $attributes) use ($textField, $textareaField) {
        return ShortcodeForm::createFromArray($attributes)
            ->add('title', TextField::class, $textField(__('Title')))
            ->add('subtitle', TextareaField::class, $textareaField(__('Subtitle')));
    });

    // ------------------------------------------------------------------
    // 5. Features grid (10 cards)
    // ------------------------------------------------------------------
    add_shortcode('torns-features', __('Torns: Features grid'), __('Grid with the 10 main features'), function ($shortcode) {
        return Theme::partial('shortcodes.features', ['shortcode' => $shortcode]);
    });

    shortcode()->setAdminConfig('torns-features', function (array $attributes) use ($textField, $textareaField) {
        return ShortcodeForm::createFromArray($attributes)
            ->add('title', TextField::class, $textField(__('Title')))
            ->add('subtitle', TextareaField::class, $textareaField(__('Subtitle')));
    });

    // ------------------------------------------------------------------
    // 6. Alternating feature row (used once per row)
    // ------------------------------------------------------------------
    add_shortcode('torns-feature-row', __('Torns: Feature row'), __('Alternating image/text row (messaging, SOS, languages, Copilot)'), function ($shortcode) {
        return Theme::partial('shortcodes.feature-row', ['shortcode' => $shortcode]);
    });

    shortcode()->setAdminConfig('torns-feature-row', function (array $attributes) use ($textField, $textareaField) {
        return ShortcodeForm::createFromArray($attributes)
            ->add('title', TextField::class, $textField(__('Title')))
            ->add('content_1', TextareaField::class, $textareaField(__('First paragraph')))
            ->add('content_2', TextareaField::class, $textareaField(__('Second paragraph')))
            ->add('image', MediaImageField::class, ['label' => __('Image')])
            ->add('screens', TextField::class, $textField(__('Two app screens instead of the image (file names, comma-separated)')))
            ->add('screen_1_title', TextField::class, $textField(__('First screen: title')))
            ->add('screen_1_text', TextField::class, $textField(__('First screen: text')))
            ->add('screen_2_title', TextField::class, $textField(__('Second screen: title')))
            ->add('screen_2_text', TextField::class, $textField(__('Second screen: text')))
            ->add('tags', TextField::class, $textField(__('Tags under the text, separated by |')))
            ->add(
                'side',
                SelectField::class,
                SelectFieldOption::make()
                    ->label(__('Image side'))
                    ->choices(['left' => __('Left'), 'right' => __('Right')])
                    ->defaultValue('left')
            );
    });

    // ------------------------------------------------------------------
    // 7. Screens gallery (13 screenshots)
    // ------------------------------------------------------------------
    add_shortcode('torns-gallery', __('Torns: Screens gallery'), __('App screenshots: horizontal scroll on mobile, grid + lightbox on desktop'), function ($shortcode) {
        return Theme::partial('shortcodes.gallery', ['shortcode' => $shortcode]);
    });

    shortcode()->setAdminConfig('torns-gallery', function (array $attributes) use ($textField, $textareaField) {
        return ShortcodeForm::createFromArray($attributes)
            ->add('title', TextField::class, $textField(__('Title')))
            ->add('subtitle', TextareaField::class, $textareaField(__('Subtitle')));
    });

    // ------------------------------------------------------------------
    // 8. Comparison table (reads rows from theme options)
    // ------------------------------------------------------------------
    add_shortcode('torns-comparison', __('Torns: Comparison table'), __('Objective comparison vs other shift apps. Content managed in Theme options'), function ($shortcode) {
        return Theme::partial('shortcodes.comparison', ['shortcode' => $shortcode]);
    });

    shortcode()->setAdminConfig('torns-comparison', function (array $attributes) use ($textField, $textareaField) {
        return ShortcodeForm::createFromArray($attributes)
            ->add('title', TextField::class, $textField(__('Title')))
            ->add('subtitle', TextareaField::class, $textareaField(__('Subtitle')));
    });

    // ------------------------------------------------------------------
    // 9. Center code CTA
    // ------------------------------------------------------------------
    add_shortcode('torns-center-code', __('Torns: Center code'), __('CTA for users with a workplace center code'), function ($shortcode) {
        return Theme::partial('shortcodes.center-code', ['shortcode' => $shortcode]);
    });

    shortcode()->setAdminConfig('torns-center-code', function (array $attributes) use ($textField, $textareaField) {
        return ShortcodeForm::createFromArray($attributes)
            ->add('title', TextField::class, $textField(__('Title')))
            ->add('description', TextareaField::class, $textareaField(__('Description')))
            ->add('image', MediaImageField::class, ['label' => __('Image')]);
    });

    // ------------------------------------------------------------------
    // 10. Pricing (reads plans from theme options)
    // ------------------------------------------------------------------
    add_shortcode('torns-pricing', __('Torns: Pricing'), __('Pricing cards. Plans and features managed in Theme options'), function ($shortcode) {
        return Theme::partial('shortcodes.pricing', ['shortcode' => $shortcode]);
    });

    shortcode()->setAdminConfig('torns-pricing', function (array $attributes) use ($textField, $textareaField) {
        return ShortcodeForm::createFromArray($attributes)
            ->add('title', TextField::class, $textField(__('Title')))
            ->add('subtitle', TextareaField::class, $textareaField(__('Subtitle')));
    });

    // ------------------------------------------------------------------
    // 11. Register CTA
    // ------------------------------------------------------------------
    add_shortcode('torns-comparison-page', __('Torns: Comparison with an app'), __('Full comparison page between Torns and one app (content/site/comparisons/<app>.json)'), function ($shortcode) {
        return Theme::partial('shortcodes.comparison-page', ['shortcode' => $shortcode]);
    });

    shortcode()->setAdminConfig('torns-comparison-page', function (array $attributes) use ($textField) {
        return ShortcodeForm::createFromArray($attributes)
            ->add('competitor', TextField::class, $textField(__('App (aturnos, shiftool, supershift, turnoclip)')));
    });

    add_shortcode('torns-related-pages', __('Torns: Related pages'), __('Cards linking to other pages of the site, with their name and SEO description'), function ($shortcode) {
        return Theme::partial('shortcodes.related-pages', ['shortcode' => $shortcode]);
    });

    shortcode()->setAdminConfig('torns-related-pages', function (array $attributes) use ($textField) {
        return ShortcodeForm::createFromArray($attributes)
            ->add('title', TextField::class, $textField(__('Title')))
            ->add('pages', TextField::class, $textField(__('Page keys, comma-separated (e.g. app-calendario-turnos,funcionalidades)')));
    });

    add_shortcode('torns-comparison-hub', __('Torns: Comparisons index'), __('List of the comparison pages'), function ($shortcode) {
        return Theme::partial('shortcodes.comparison-hub', ['shortcode' => $shortcode]);
    });

    add_shortcode('torns-centers-signup', __('Torns: Centers sign-up'), __('Banner to create a centre account in the management panel'), function ($shortcode) {
        return Theme::partial('shortcodes.centers-signup', ['shortcode' => $shortcode]);
    });

    shortcode()->setAdminConfig('torns-centers-signup', function (array $attributes) use ($textField, $textareaField) {
        return ShortcodeForm::createFromArray($attributes)
            ->add('title', TextField::class, $textField(__('Title')))
            ->add('subtitle', TextareaField::class, $textareaField(__('Subtitle')))
            ->add('url', TextField::class, $textField(__('Button URL')));
    });

    add_shortcode('torns-register-cta', __('Torns: Register CTA'), __('Create account call to action with store badges'), function ($shortcode) {
        return Theme::partial('shortcodes.register-cta', ['shortcode' => $shortcode]);
    });

    shortcode()->setAdminConfig('torns-register-cta', function (array $attributes) use ($textField, $textareaField) {
        return ShortcodeForm::createFromArray($attributes)
            ->add('title', TextField::class, $textField(__('Title')))
            ->add('subtitle', TextareaField::class, $textareaField(__('Subtitle')));
    });

    // ------------------------------------------------------------------
    // 12. Centers teaser (B2B)
    // ------------------------------------------------------------------
    add_shortcode('torns-centers-teaser', __('Torns: Centers teaser'), __('B2B teaser linking to the centers landing page'), function ($shortcode) {
        return Theme::partial('shortcodes.centers-teaser', ['shortcode' => $shortcode]);
    });

    shortcode()->setAdminConfig('torns-centers-teaser', function (array $attributes) use ($textField, $textareaField) {
        return ShortcodeForm::createFromArray($attributes)
            ->add('title', TextField::class, $textField(__('Title')))
            ->add('description', TextareaField::class, $textareaField(__('Description')))
            ->add('url', TextField::class, $textField(__('Landing URL')))
            ->add('image', MediaImageField::class, ['label' => __('Image')]);
    });

    // ------------------------------------------------------------------
    // 13. FAQ
    // ------------------------------------------------------------------
    add_shortcode('torns-faq', __('Torns: FAQ'), __('Frequently asked questions accordion'), function ($shortcode) {
        return Theme::partial('shortcodes.faq', ['shortcode' => $shortcode]);
    });

    shortcode()->setAdminConfig('torns-faq', function (array $attributes) use ($textField) {
        $form = ShortcodeForm::createFromArray($attributes)
            ->add('title', TextField::class, $textField(__('Title')));

        for ($i = 1; $i <= 10; $i++) {
            $form
                ->add('question_' . $i, TextField::class, $textField(__('Question :number', ['number' => $i])))
                ->add('answer_' . $i, TextareaField::class, [
                    'label' => __('Answer :number', ['number' => $i]),
                    'attr' => ['rows' => 2],
                ]);
        }

        return $form;
    });

    // ------------------------------------------------------------------
    // 14. Center logos
    // ------------------------------------------------------------------
    add_shortcode('torns-center-logos', __('Torns: Center logos'), __('Row of logos of centers already using Torns'), function ($shortcode) {
        return Theme::partial('shortcodes.center-logos', ['shortcode' => $shortcode]);
    });

    shortcode()->setAdminConfig('torns-center-logos', function (array $attributes) use ($textField) {
        $form = ShortcodeForm::createFromArray($attributes)
            ->add('title', TextField::class, $textField(__('Title')));

        for ($i = 1; $i <= 6; $i++) {
            $form->add('logo_' . $i, MediaImageField::class, ['label' => __('Logo :number', ['number' => $i])]);
        }

        return $form;
    });

    // ------------------------------------------------------------------
    // 14b. Centre finder: «¿Tu centro ya está en Torns?»
    // ------------------------------------------------------------------
    add_shortcode('torns-center-finder', __('Torns: Center finder'), __('Search box that tells a visitor whether colleagues at their centre already use Torns'), function ($shortcode) {
        return Theme::partial('shortcodes.center-finder', ['shortcode' => $shortcode]);
    });

    shortcode()->setAdminConfig('torns-center-finder', function (array $attributes) use ($textField) {
        return ShortcodeForm::createFromArray($attributes)
            ->add('eyebrow', TextField::class, $textField(__('Label')))
            ->add('title', TextField::class, $textField(__('Title')))
            ->add('subtitle', TextField::class, $textField(__('Subtitle')));
    });

    // ------------------------------------------------------------------
    // Generic page hero (interior pages)
    // ------------------------------------------------------------------
    add_shortcode('torns-page-hero', __('Torns: Page hero'), __('Generic hero for interior pages'), function ($shortcode) {
        return Theme::partial('shortcodes.page-hero', ['shortcode' => $shortcode]);
    });

    shortcode()->setAdminConfig('torns-page-hero', function (array $attributes) use ($textField, $textareaField) {
        return ShortcodeForm::createFromArray($attributes)
            ->add('title', TextField::class, $textField(__('Title (H1)')))
            ->add('subtitle', TextareaField::class, $textareaField(__('Subtitle')))
            ->add('image_asset', TextField::class, $textField(__('Theme image (e.g. centers-hero)')))
            ->add(
                'align',
                SelectField::class,
                SelectFieldOption::make()
                    ->label(__('Alignment'))
                    ->choices(['center' => __('Centered'), 'left' => __('Left')])
                    ->defaultValue('center')
            );
    });

    // ------------------------------------------------------------------
    // Centers landing (B2B)
    // ------------------------------------------------------------------
    add_shortcode('torns-centers-landing', __('Torns: Centers landing'), __('Full B2B landing content for the centers page'), function ($shortcode) {
        return Theme::partial('shortcodes.centers-landing', ['shortcode' => $shortcode]);
    });

    shortcode()->setAdminConfig('torns-centers-landing', function (array $attributes) use ($textField) {
        return ShortcodeForm::createFromArray($attributes)
            ->add('problem_title', TextField::class, $textField(__('Problem section title')))
            ->add('benefits_title', TextField::class, $textField(__('Benefits section title')))
            ->add('panel_title', TextField::class, $textField(__('Panel section title')));
    });

    add_shortcode('torns-associations-landing', __('Torns: Associations landing'), __('Full landing content for the professional associations page'), function ($shortcode) {
        return Theme::partial('shortcodes.associations-landing', ['shortcode' => $shortcode]);
    });

    // ------------------------------------------------------------------
    // Contact section (info + form with honeypot)
    // ------------------------------------------------------------------
    if (is_plugin_active('contact')) {
        add_shortcode('torns-contact', __('Torns: Contact section'), __('Contact info and form'), function ($shortcode) {
            return Theme::partial('shortcodes.contact-section', ['shortcode' => $shortcode]);
        });

        shortcode()->setAdminConfig('torns-contact', function (array $attributes) use ($textField, $textareaField) {
            return ShortcodeForm::createFromArray($attributes)
                ->add('title', TextField::class, $textField(__('Title')))
                ->add('subtitle', TextareaField::class, $textareaField(__('Subtitle')));
        });
    }

    // ------------------------------------------------------------------
    // 15. Latest blog posts
    // ------------------------------------------------------------------
    add_shortcode('torns-blog-posts', __('Torns: Blog posts'), __('Latest blog posts with an elegant empty state'), function ($shortcode) {
        $posts = collect();

        if (is_plugin_active('blog')) {
            $posts = get_latest_posts((int) ($shortcode->limit ?: 3), [], ['slugable', 'categories']);
        }

        return Theme::partial('shortcodes.blog-posts', ['shortcode' => $shortcode, 'posts' => $posts]);
    });

    shortcode()->setAdminConfig('torns-blog-posts', function (array $attributes) use ($textField) {
        return ShortcodeForm::createFromArray($attributes)
            ->add('title', TextField::class, $textField(__('Title')))
            ->add('limit', NumberField::class, [
                'label' => __('Number of posts'),
                'default_value' => 3,
            ]);
    });
});
