<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Definitions;

abstract class Link extends AbstractDefinitions
{
    /**
     * @var string[]
     */
    protected static array $definitions = [
        /**
         * @/var string
         */
        'id',

        /**
         * A simple, human-readable, plain-text name for the object.
         * HTML markup MUST NOT be included.
         *
         * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-name
         *
         * @/var string|null xsd:string
         */
        'name',

        /**
         * The name MAY be expressed using multiple language-tagged values.
         *
         * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-name
         *
         * @/var array<string,string>|null rdf:langString
         */
        'nameMap',

        /**
         * The target resource pointed to by a Link.
         *
         * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-href
         *
         * @/var string|null
         */
        'href',

        /**
         * Hints as to the language used by the target resource.
         * Value MUST be a BCP47 Language-Tag.
         *
         * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-hreflang
         *
         * @/var string|null
         */
        'hreflang',

        /**
         * The MIME media type of the referenced resource.
         *
         * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-mediatype
         *
         * @/var string|null
         */
        'mediaType',

        /**
         * A link relation associated with a Link.
         * The value MUST conform to both the HTML5
         * and RFC5988 "link relation" definitions.
         *
         * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-rel
         *
         * @/var string|array|null
         */
        'rel',

        /**
         * Specifies a hint as to the rendering height
         * in device-independentpixels of the linked resource
         *
         * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-height
         *
         * @/var int|null A non negative integer
         */
        'height',

        /**
         * An entity that provides a preview of this link.
         *
         * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-preview
         *
         * @/var string|Object|\ActivityPhp\Type\Core\Link|null
         */
        'preview',

        /**
         * On a Link, specifies a hint as to the rendering width in
         * device-independent pixels of the linked resource.
         *
         * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-width
         *
         * @/var int|null A non negative integer
         */
        'width',
    ];
}
