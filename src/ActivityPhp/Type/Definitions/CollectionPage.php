<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Definitions;

final class CollectionPage extends AbstractDefinitions
{
    /**
     * @var array|string[]
     */
    protected static array $definitions = [
        /*
         * Identifies the Collection to which CollectionPage objects items
         * belong.
         *
         * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-partof
         *
         * @/var string|Link|Collection|null
         */
        'partOf',
        /*
         * Indicates the next page of items.
         *
         * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-next
         *
         * @/var string|Link|\ActivityPhp\Type\Core\CollectionPage|null
         */
        'next',

        /*
         * Identifies the previous page of items.
         *
         * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-prev
         *
         * @/var string|Link|CollectionPage|null
         */
        'prev',
    ];
}
