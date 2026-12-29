<?php

use Illuminate\Support\Facades\Route;

/*
| The package must not publish pages of its own. /media-page/{directory}/{slug}
| did, with no sign-in: it printed any column of any configured model and
| incremented any column named in the query string.
 */
it('registers no routes', function () {
    $uris = collect(Route::getRoutes()->getRoutes())
        ->map(fn ($route) => $route->uri())
        ->filter(fn (string $uri) => str_contains($uri, 'media'))
        ->values()
        ->all();

    expect($uris)->toBe([])
        ->and(Route::has('media.page'))->toBeFalse();
});

it('answers not found where the media page used to be', function () {
    $this->get('/media-page/users/1?field=password')->assertNotFound();
});
