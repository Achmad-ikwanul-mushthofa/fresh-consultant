<?php

// SVG shapes from Lucide. See lucide-LICENSE.txt for the upstream notices.
function fresh_consultant_icon($name, $class = '') {
    static $icons = [
        'arrow-down' => '<path d="M12 5v14" />'
            . '<path d="m19 12-7 7-7-7" />',
        'arrow-left' => '<path d="m12 19-7-7 7-7" />'
            . '<path d="M19 12H5" />',
        'arrow-right' => '<path d="M5 12h14" />'
            . '<path d="m12 5 7 7-7 7" />',
        'calendar-days' => '<path d="M8 2v3" />'
            . '<path d="M16 2v3" />'
            . '<rect x="3" y="3" width="18" height="18" rx="2" />'
            . '<path d="M3 9h18" />'
            . '<path d="M8 13h.01" />'
            . '<path d="M12 13h.01" />'
            . '<path d="M16 13h.01" />'
            . '<path d="M8 17h.01" />'
            . '<path d="M12 17h.01" />'
            . '<path d="M16 17h.01" />',
        'chevron-down' => '<path d="m6 9 6 6 6-6" />',
        'circle-alert' => '<circle cx="12" cy="12" r="10" />'
            . '<line x1="12" x2="12" y1="8" y2="12" />'
            . '<line x1="12" x2="12.01" y1="16" y2="16" />',
        'circle-check' => '<circle cx="12" cy="12" r="10" />'
            . '<path d="m16 9-5.5 5.5L8 12" />',
        'clock' => '<circle cx="12" cy="12" r="10" />'
            . '<path d="M12 6v6l4 2" />',
        'copy' => '<rect width="14" height="14" x="8" y="8" rx="2" ry="2" />'
            . '<path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2" />',
        'external-link' => '<path d="M15 3h6v6" />'
            . '<path d="M10 14 21 3" />'
            . '<path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />',
        'info' => '<circle cx="12" cy="12" r="10" />'
            . '<path d="M12 16v-4" />'
            . '<path d="M12 8h.01" />',
        'laptop' => '<path d="M18 5a2 2 0 0 1 2 2v8.526a2 2 0 0 0 .212.897l1.068 2.127a1 1 0 0 1-.9 1.45H3.62a1 1 0 0 1-.9-1.45l1.068-2.127A2 2 0 0 0 4 15.526V7a2 2 0 0 1 2-2z" />'
            . '<path d="M20.054 15.987H3.946" />',
        'mail' => '<path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7" />'
            . '<rect x="2" y="4" width="20" height="16" rx="2" />',
        'map-pin' => '<path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />'
            . '<circle cx="12" cy="10" r="3" />',
        'menu' => '<path d="M4 5h16" />'
            . '<path d="M4 12h16" />'
            . '<path d="M4 19h16" />',
        'moon' => '<path d="M20.985 12.486a9 9 0 1 1-9.473-9.472c.405-.022.617.46.402.803a6 6 0 0 0 8.268 8.268c.344-.215.825-.004.803.401" />',
        'phone' => '<path d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384" />',
        'search' => '<path d="m21 21-4.34-4.34" />'
            . '<circle cx="11" cy="11" r="8" />',
        'sliders-horizontal' => '<path d="M10 5H3" />'
            . '<path d="M12 19H3" />'
            . '<path d="M14 3v4" />'
            . '<path d="M16 17v4" />'
            . '<path d="M21 12h-9" />'
            . '<path d="M21 19h-5" />'
            . '<path d="M21 5h-7" />'
            . '<path d="M8 10v4" />'
            . '<path d="M8 12H3" />',
        'sun' => '<circle cx="12" cy="12" r="4" />'
            . '<path d="M12 2v2" />'
            . '<path d="M12 20v2" />'
            . '<path d="m4.93 4.93 1.41 1.41" />'
            . '<path d="m17.66 17.66 1.41 1.41" />'
            . '<path d="M2 12h2" />'
            . '<path d="M20 12h2" />'
            . '<path d="m6.34 17.66-1.41 1.41" />'
            . '<path d="m19.07 4.93-1.41 1.41" />',
        'x' => '<path d="M18 6 6 18" />'
            . '<path d="m6 6 12 12" />',
    ];

    if (!isset($icons[$name])) {
        return;
    }

    printf(
        '<svg class="%s" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%s</svg>',
        esc_attr(trim('site-icon ' . $class)),
        $icons[$name]
    );
}
