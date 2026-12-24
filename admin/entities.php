<?php
/**
 * What the admin panel can edit. Each entry drives the generic list/edit/delete pages.
 *
 * Field types: text, textarea, number, checkbox, select (options from another table),
 * image (upload; 'dir' = products|installations), video (MP4 upload).
 */
return [
    'products' => [
        'label' => 'Products', 'singular' => 'Product', 'icon' => 'bi-box-seam',
        'table' => 'products', 'order' => 'sort_order, id',
        'list' => ['image', 'name', 'category_id', 'featured', 'active'],
        'search' => ['name', 'description', 'tag'],
        'filter' => 'category_id', 'filter_all' => 'All categories',
        'fields' => [
            'name'        => ['label' => 'Heading', 'type' => 'text', 'required' => true],
            'description' => ['label' => 'Description', 'type' => 'textarea', 'rows' => 6,
                              'help' => 'Shown in red under the heading when the product is opened. Line breaks are kept.'],
            'category_id' => ['label' => 'Category', 'type' => 'select', 'required' => true,
                              'source' => ['table' => 'product_categories', 'label' => 'name', 'order' => 'sort_order, name']],
            'image'       => ['label' => 'Photo', 'type' => 'image', 'dir' => 'products', 'required' => true],
            'tag'         => ['label' => 'Short label (optional)', 'type' => 'text', 'help' => 'Not shown on the site; helps the product search.'],
            'featured'    => ['label' => 'Show in the featured slider', 'type' => 'checkbox'],
            'active'      => ['label' => 'Visible on the website', 'type' => 'checkbox', 'default' => 1],
            'sort_order'  => ['label' => 'Sort order', 'type' => 'number', 'default' => 0, 'help' => 'Lower numbers show first.'],
        ],
    ],
    'categories' => [
        'label' => 'Product Categories', 'singular' => 'Category', 'icon' => 'bi-tags',
        'table' => 'product_categories', 'order' => 'sort_order, name',
        'list' => ['name', 'sort_order'],
        'search' => ['name'],
        'fields' => [
            'name'       => ['label' => 'Category name', 'type' => 'text', 'required' => true],
            'sort_order' => ['label' => 'Sort order', 'type' => 'number', 'default' => 0, 'help' => 'Lower numbers show first.'],
        ],
    ],
    'installations' => [
        'label' => 'Installations', 'singular' => 'Installation', 'icon' => 'bi-gear-wide-connected',
        'table' => 'installations', 'order' => 'sort_order, id',
        'list' => ['image', 'title', 'sector', 'active'],
        'search' => ['title', 'description', 'sector', 'location'],
        'fields' => [
            'title'       => ['label' => 'Heading', 'type' => 'text', 'required' => true],
            'description' => ['label' => 'Description', 'type' => 'textarea', 'rows' => 7,
                              'help' => 'Shown in red under the heading when the photo is opened. Line breaks are kept.'],
            'sector'      => ['label' => 'Sector (filter button)', 'type' => 'text', 'required' => true,
                              'help' => 'Installations with the same sector are grouped under one filter, e.g. "Vaporizers & Gas Banks".'],
            'location'    => ['label' => 'Location (optional)', 'type' => 'text'],
            'image'       => ['label' => 'Photo', 'type' => 'image', 'dir' => 'installations', 'required' => true],
            'active'      => ['label' => 'Visible on the website', 'type' => 'checkbox', 'default' => 1],
            'sort_order'  => ['label' => 'Sort order', 'type' => 'number', 'default' => 0, 'help' => 'Lower numbers show first. The first 9 appear in the top slider.'],
        ],
    ],
    'videos' => [
        'label' => 'Videos', 'singular' => 'Video', 'icon' => 'bi-camera-video',
        'table' => 'videos', 'order' => 'group_id, sort_order, id',
        'list' => ['title', 'group_id', 'portrait', 'active'],
        'search' => ['title', 'description', 'tag'],
        'filter' => 'group_id', 'filter_all' => 'All sections',
        'fields' => [
            'title'       => ['label' => 'Heading', 'type' => 'text', 'required' => true],
            'description' => ['label' => 'Description (optional)', 'type' => 'textarea', 'rows' => 3],
            'group_id'    => ['label' => 'Video section', 'type' => 'select', 'required' => true,
                              'source' => ['table' => 'video_groups', 'label' => 'heading', 'order' => 'sort_order, heading']],
            'src'         => ['label' => 'Video file (MP4)', 'type' => 'video', 'required' => true],
            'tag'         => ['label' => 'Small badge text', 'type' => 'text'],
            'portrait'    => ['label' => 'Vertical (phone) video', 'type' => 'checkbox'],
            'active'      => ['label' => 'Visible on the website', 'type' => 'checkbox', 'default' => 1],
            'sort_order'  => ['label' => 'Sort order', 'type' => 'number', 'default' => 0],
        ],
    ],
    'video_groups' => [
        'label' => 'Video Sections', 'singular' => 'Video Section', 'icon' => 'bi-collection-play',
        'table' => 'video_groups', 'order' => 'sort_order, id',
        'list' => ['heading', 'slug', 'sort_order'],
        'search' => ['heading', 'description'],
        'fields' => [
            'heading'     => ['label' => 'Section heading', 'type' => 'text', 'required' => true],
            'slug'        => ['label' => 'Short id (letters, numbers, dashes)', 'type' => 'text', 'required' => true, 'pattern' => '/^[a-z0-9-]+$/'],
            'description' => ['label' => 'Description', 'type' => 'textarea', 'rows' => 3],
            'icon'        => ['label' => 'Icon', 'type' => 'text', 'default' => 'bi-camera-video', 'help' => 'A Bootstrap icon name, e.g. bi-fire. See icons.getbootstrap.com'],
            'sort_order'  => ['label' => 'Sort order', 'type' => 'number', 'default' => 0],
        ],
    ],
    'hero' => [
        'label' => 'Home Slider', 'singular' => 'Slide', 'icon' => 'bi-images',
        'table' => 'hero_slides', 'order' => 'sort_order, id',
        'list' => ['image', 'title', 'active'],
        'search' => ['title', 'subtitle', 'badge'],
        'fields' => [
            'title'      => ['label' => 'Title', 'type' => 'text', 'required' => true],
            'subtitle'   => ['label' => 'Subtitle', 'type' => 'textarea', 'rows' => 3],
            'badge'      => ['label' => 'Badge text', 'type' => 'text'],
            'image'      => ['label' => 'Photo', 'type' => 'image', 'dir' => 'installations', 'required' => true],
            'active'     => ['label' => 'Visible on the website', 'type' => 'checkbox', 'default' => 1],
            'sort_order' => ['label' => 'Sort order', 'type' => 'number', 'default' => 0],
        ],
    ],
    'sectors' => [
        'label' => 'Industries Served', 'singular' => 'Sector', 'icon' => 'bi-buildings',
        'table' => 'installation_sectors', 'order' => 'sort_order, id',
        'list' => ['title', 'icon', 'sort_order'],
        'search' => ['title', 'description'],
        'fields' => [
            'title'       => ['label' => 'Title', 'type' => 'text', 'required' => true],
            'description' => ['label' => 'Description', 'type' => 'textarea', 'rows' => 3],
            'icon'        => ['label' => 'Icon', 'type' => 'text', 'default' => 'bi-gear', 'help' => 'A Bootstrap icon name, e.g. bi-fire.'],
            'sort_order'  => ['label' => 'Sort order', 'type' => 'number', 'default' => 0],
        ],
    ],
    'supply' => [
        'label' => 'Supply Range List', 'singular' => 'Supply Item', 'icon' => 'bi-list-check',
        'table' => 'supply_range', 'order' => 'sort_order, id',
        'list' => ['name', 'category', 'sort_order'],
        'search' => ['name', 'category'],
        'fields' => [
            'name'       => ['label' => 'Item name', 'type' => 'text', 'required' => true],
            'category'   => ['label' => 'Group', 'type' => 'text'],
            'sort_order' => ['label' => 'Sort order', 'type' => 'number', 'default' => 0],
        ],
    ],
];
