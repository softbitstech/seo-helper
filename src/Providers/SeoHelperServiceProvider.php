<?php

namespace Softbits\SeoHelper\Providers;

use Softbits\Base\Supports\ServiceProvider;
use Softbits\Base\Traits\LoadAndPublishDataTrait;
use Softbits\SeoHelper\Contracts\SeoHelperContract;
use Softbits\SeoHelper\Contracts\SeoMetaContract;
use Softbits\SeoHelper\Contracts\SeoOpenGraphContract;
use Softbits\SeoHelper\Contracts\SeoTwitterContract;
use Softbits\SeoHelper\SeoHelper;
use Softbits\SeoHelper\SeoMeta;
use Softbits\SeoHelper\SeoOpenGraph;
use Softbits\SeoHelper\SeoTwitter;

/**
 * @since 02/12/2015 14:09 PM
 */
class SeoHelperServiceProvider extends ServiceProvider
{
    use LoadAndPublishDataTrait;

    public function register(): void
    {
        $this->app->bind(SeoMetaContract::class, SeoMeta::class);
        $this->app->bind(SeoHelperContract::class, SeoHelper::class);
        $this->app->bind(SeoOpenGraphContract::class, SeoOpenGraph::class);
        $this->app->bind(SeoTwitterContract::class, SeoTwitter::class);
    }

    public function boot(): void
    {
        $this
            ->setNamespace('packages/seo-helper')
            ->loadHelpers()
            ->loadAndPublishConfigurations(['general'])
            ->loadAndPublishViews()
            ->loadAndPublishTranslations()
            ->publishAssets();

        $this->app->register(EventServiceProvider::class);
        $this->app->register(HookServiceProvider::class);
    }
}
