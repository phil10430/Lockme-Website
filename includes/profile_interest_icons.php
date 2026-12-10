<?php

/** Define each interest icon using either trusted SVG paths or a same-origin SVG image path. */
function profileInterestIconDefinitions(): array
{
    return [
        'chastity' => ['image' => '/assets/images/ic_interest_chastity.svg'],
        'long_term' => ['paths' => '<circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path>'],
        'tasks' => ['paths' => '<path d="M9 6h11M9 12h11M9 18h11"></path><path d="m3 6 1 1 2-2m-3 7 1 1 2-2m-3 7 1 1 2-2"></path>'],
        'humiliation' => ['image' => '/assets/images/ic_interest_humiliation.svg'],
        'sm' => ['paths' => '<path d="m13 2-3 8h6l-5 12 1-9H6l7-11Z"></path>'],
        'bondage' => ['image' => '/assets/images/ic_interest_bondage.svg'],
        'public' => ['paths' => '<circle cx="12" cy="5.5" r="2.2"></circle><circle cx="5.5" cy="8" r="1.7"></circle><circle cx="18.5" cy="8" r="1.7"></circle><path d="M6.5 21v-1.5a5.5 5.5 0 0 1 11 0V21M2.5 20v-1.2a3.5 3.5 0 0 1 4-3.4m11 0a3.5 3.5 0 0 1 4 3.4V20"></path>'],
        'puppy' => ['paths' => '<ellipse cx="12" cy="16" rx="4" ry="3.5"></ellipse><circle cx="6.5" cy="10" r="1.5"></circle><circle cx="10.5" cy="7" r="1.5"></circle><circle cx="15.5" cy="7" r="1.5"></circle><circle cx="18" cy="10" r="1.5"></circle>'],
        'online_only' => ['paths' => '<rect x="3" y="4" width="18" height="13" rx="2"></rect><path d="M8 21h8m-4-4v4"></path>'],
        'piss' => ['paths' => '<path d="M12 22a7 7 0 0 0 7-7c0-4-7-13-7-13S5 11 5 15a7 7 0 0 0 7 7Z"></path>'],
    ];
}
