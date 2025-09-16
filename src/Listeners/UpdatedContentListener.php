<?php

namespace Softbits\SeoHelper\Listeners;

use Softbits\Base\Events\UpdatedContentEvent;
use Softbits\Base\Facades\BaseHelper;
use Softbits\SeoHelper\Facades\SeoHelper;
use Exception;

class UpdatedContentListener
{
    public function handle(UpdatedContentEvent $event): void
    {
        try {
            SeoHelper::saveMetaData($event->screen, $event->request, $event->data);
        } catch (Exception $exception) {
            BaseHelper::logError($exception);
        }
    }
}
