<?php

namespace Softbits\SeoHelper\Entities\OpenGraph;

use Softbits\SeoHelper\Bases\MetaCollection as BaseMetaCollection;

class MetaCollection extends BaseMetaCollection
{
    protected $prefix = 'og:';

    protected $nameProperty = 'property';
}
