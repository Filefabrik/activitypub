<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Core;

use ActivityPhp\Type\Core\Contracts\CollectionInterface;

abstract class AbstractCollection extends AbstractObjectType implements CollectionInterface
{
    /**
     * @var string
     */
    protected string $type = 'Collection';

    /**
     * A non-negative integer specifying the total number of objects
     * contained by the logical view of the collection.
     * This number might not reflect the actual number of items
     * serialized within the Collection object instance.
     *
     * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-totalitems
     *
     * @var int|null
     */
    protected int|null $totalItems = null;

    /**
     * In a paged Collection, indicates the page that contains the most
     * recently updated member items.
     *
     * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-current
     *
     * @var string | Link  | CollectionPage | null
     */
    protected Link|string|CollectionPage|null $current = null;

    /**
     * The furthest preceeding page of items in the collection.
     *
     * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-last
     *
     * @var string| Link| CollectionPage| null
     */
    protected Link|string|CollectionPage|null $first = null;

    /**
     * The furthest proceeding page of the collection.
     *
     * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-last
     *
     * @var string| Link| CollectionPage| null
     */
    protected Link|string|CollectionPage|null $last = null;

    /**
     * The items contained in a collection.
     * The items are considered as unordered.
     *
     * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-items
     *
     * @var  Link| array<Link>| array<ObjectType>
     */
    protected Link|array $items = [];

    /**
     * The items contained in a collection.
     * The items are considered as ordered.
     *
     * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-items
     *
     * @var  Link| array<Link>| array<ObjectType>
     */
    protected Link|array $orderedItems = [];

}
