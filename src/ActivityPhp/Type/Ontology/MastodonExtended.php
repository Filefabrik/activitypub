<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Ontology;

use ActivityPhp\Type\OntologyBase;

abstract class MastodonExtended extends OntologyBase
{
    /**
     * A definition of Bizzfed's dialect to overload Activity Streams
     * vocabulary.
     * todo: seit 6.06.2026 wird über webfinger mehr ausgegeben
     *
     * @var array<string,array<int,string>>
     */
    protected static array $definitions = [
        'Organization' => [
            // erweitertes mastodon
            'webfinger',
            'showFeatured',
            'showMedia',
            'showRepliesInMedia',
            'interactionPolicy',
            'featuredCollections',
        ],
        'Person'       => [

            // erweitertes mastodon
            'webfinger',
            'showFeatured',
            'showMedia',
            'showRepliesInMedia',
            'interactionPolicy',
            'featuredCollections',
        ],
    ];
}
