<?php

namespace Softbits\SeoHelper\Listeners;

use Softbits\Base\Events\DeletedContentEvent;
use Softbits\Base\Facades\BaseHelper;
use Softbits\SeoHelper\Facades\SeoHelper;
use Exception;

class DeletedContentListener
{
    public function handle(DeletedContentEvent $event): void
    {
        try {
            SeoHelper::deleteMetaData($event->screen, $event->data);
        } catch (Exception $exception) {
            BaseHelper::logError($exception);
        }
    }
}
