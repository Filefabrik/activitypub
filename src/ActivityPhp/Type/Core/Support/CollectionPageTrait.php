<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Core\Support;

use ActivityPhp\Type\Core\Collection;
use ActivityPhp\Type\Core\CollectionPage;
use ActivityPhp\Type\Core\Link;

trait CollectionPageTrait
{
    use CollectionTrait;

    /**
     * Identifies the Collection to which CollectionPage objects items
     * belong.
     *
     * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-partof
     *
     * @var string|Link|Collection|null
     */
    protected Link|string|Collection|null $partOf = null;
    /**
     * Indicates the next page of items.
     *
     * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-next
     *
     * @var string|Link|CollectionPage|null
     */
    protected Link|string|CollectionPage|null $next = null;

    /**
     * Identifies the previous page of items.
     *
     * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-prev
     *
     * @var string|Link|CollectionPage|null
     */
    protected Link|string|CollectionPage|null $prev = null;
}
