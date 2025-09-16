<?php

namespace Softbits\SeoHelper\Providers;

use Softbits\Base\Events\CreatedContentEvent;
use Softbits\Base\Events\DeletedContentEvent;
use Softbits\Base\Events\UpdatedContentEvent;
use Softbits\SeoHelper\Listeners\CreatedContentListener;
use Softbits\SeoHelper\Listeners\DeletedContentListener;
use Softbits\SeoHelper\Listeners\UpdatedContentListener;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        UpdatedContentEvent::class => [
            UpdatedContentListener::class,
        ],
        CreatedContentEvent::class => [
            CreatedContentListener::class,
        ],
        DeletedContentEvent::class => [
            DeletedContentListener::class,
        ],
    ];
}
