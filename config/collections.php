<?php

/**
 * Collections for the CECAM site. The shape mirrors BRIEF.md § 3 · Plan:
 *
 *   - `pages`      — About, Contact and other long-form static pages (kept default).
 *   - `posts`      — News items. Listed at /news, detail at /news/{slug}.
 *   - `events`     — Workshops, schools, conferences. /program list + /program/{slug}.
 *   - `activities` — Standing series and the Berni J. Alder prize. /activities + /activities/{slug}.
 *   - `contact`    — The default contact form is left in for the admin's records,
 *                    although the public Contact page itself uses mailto: per BRIEF.
 */

return [

    'pages' => [
        'label'          => 'Pages',
        'label_singular' => 'Page',
        'icon'           => 'file',
        'route'          => '/{slug}',
        'template'       => 'page.twig',
        'order_by'       => 'updated_at DESC',
        'fields' => [
            'title'            => ['type' => 'text', 'required' => true, 'label' => 'Title'],
            'slug'             => ['type' => 'slug', 'required' => true, 'label' => 'Slug'],
            'eyebrow'          => ['type' => 'text', 'label' => 'Eyebrow (mono caps)'],
            'lede'             => ['type' => 'textarea', 'label' => 'Lede / one-line subhead'],
            'body'             => ['type' => 'markdown', 'label' => 'Body'],
            'meta_description' => ['type' => 'textarea', 'label' => 'Meta description'],
        ],
    ],

    'posts' => [
        'label'          => 'News',
        'label_singular' => 'News item',
        'icon'           => 'edit',
        'route'          => '/news/{slug}',
        'template'       => 'post.twig',
        'list_template'  => 'post-list.twig',
        'order_by'       => 'publish_at DESC',
        'list_limit'     => 50,
        'fields' => [
            'title'   => ['type' => 'text', 'required' => true, 'label' => 'Title'],
            'slug'    => ['type' => 'slug', 'required' => true, 'label' => 'Slug'],
            'kicker'  => ['type' => 'text', 'label' => 'Kicker (e.g. ANNOUNCEMENT, PRIZE)'],
            'excerpt' => ['type' => 'textarea', 'label' => 'Excerpt'],
            'body'    => ['type' => 'markdown', 'required' => true, 'label' => 'Body'],
            'author'  => ['type' => 'text', 'label' => 'Author'],
            'hero_image_url' => ['type' => 'url', 'label' => 'Hero image URL'],
        ],
    ],

    'events' => [
        'label'          => 'Events',
        'label_singular' => 'Event',
        'icon'           => 'calendar',
        'route'          => '/program/{slug}',
        'template'       => 'event.twig',
        'list_template'  => 'program.twig',
        // Sort by created_at (we set it to date_start at seed-time) so the
        // list is chronological regardless of when entries were added.
        'order_by'       => 'created_at ASC',
        'list_limit'     => 100,
        'fields' => [
            'title'            => ['type' => 'text', 'required' => true, 'label' => 'Title'],
            'slug'             => ['type' => 'slug', 'required' => true, 'label' => 'Slug'],
            'kind'             => ['type' => 'select', 'required' => true, 'label' => 'Type',
                                   'options' => ['workshop', 'school', 'conference', 'other']],
            'date_start'       => ['type' => 'datetime', 'required' => true, 'label' => 'Start date'],
            'date_end'         => ['type' => 'datetime', 'required' => true, 'label' => 'End date'],
            'location'         => ['type' => 'text', 'required' => true, 'label' => 'Location'],
            'organisers'       => ['type' => 'text', 'required' => true, 'label' => 'Organisers (comma-separated)'],
            'summary'          => ['type' => 'textarea', 'required' => true, 'label' => 'Summary (2–3 sentences)'],
            'description'      => ['type' => 'markdown', 'required' => true, 'label' => 'Full description'],
            'registration_url' => ['type' => 'url', 'label' => 'Registration URL'],
            'status'           => ['type' => 'select', 'required' => true, 'label' => 'Status',
                                   'options' => ['open', 'closed', 'selected', 'past']],
            'featured'         => ['type' => 'boolean', 'label' => 'Surface on homepage'],
            'hero_image_url'   => ['type' => 'url', 'label' => 'Header image URL'],
        ],
    ],

    'activities' => [
        'label'          => 'Activities',
        'label_singular' => 'Activity',
        'icon'           => 'star',
        'route'          => '/activities/{slug}',
        'template'       => 'activity.twig',
        'list_template'  => 'activities.twig',
        'order_by'       => 'slug ASC',
        'list_limit'     => 50,
        'fields' => [
            'title'        => ['type' => 'text', 'required' => true, 'label' => 'Title'],
            'slug'         => ['type' => 'slug', 'required' => true, 'label' => 'Slug'],
            'kind'         => ['type' => 'select', 'required' => true, 'label' => 'Kind',
                               'options' => ['series', 'prize']],
            'summary'      => ['type' => 'textarea', 'required' => true, 'label' => 'Summary'],
            'description'  => ['type' => 'markdown', 'required' => true, 'label' => 'Full description'],
            'external_url' => ['type' => 'url', 'label' => 'External archive / microsite'],
            'order'        => ['type' => 'number', 'required' => true, 'label' => 'Display order'],
        ],
    ],

    // Default contact form retained for admin records; the public Contact page
    // uses mailto: links per BRIEF § 3 · Plan / Forms.
    'contact' => [
        'label'          => 'Contact form',
        'label_singular' => 'Submission',
        'is_form'        => true,
        'fields' => [
            'name'    => ['type' => 'text', 'required' => true, 'label' => 'Name'],
            'email'   => ['type' => 'text', 'required' => true, 'label' => 'Email'],
            'message' => ['type' => 'textarea', 'required' => true, 'label' => 'Message'],
        ],
    ],

];
