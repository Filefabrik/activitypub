<?php

declare(strict_types=1);

/*
 * This file is part of the ActivityPhp package.
 *
 * Copyright (c) landrok at github.com/landrok
 *
 * For the full copyright and license information, please see
 * <https://github.com/landrok/activitypub/blob/master/LICENSE>.
 */

namespace ActivityPhp\Type\Extended\Activity;

use ActivityPhp\Type\Core\AbstractObjectType;
use ActivityPhp\Type\Core\Interfaces\ActivityInterface;
use ActivityPhp\Type\Core\Link;
use ActivityPhp\Type\Extended\Activity\Support\ActivityTrait;
use DateTime;

/**
 * \ActivityPhp\Type\Extended\Activity\Question is an implementation of
 * one of the Activity Streams Extended Types.
 *
 * Represents a question being asked. Question objects are an extension
 * of IntransitiveActivity. That is, the Question object is an Activity,
 * but the direct object is the question itself and therefore it would
 * not contain an object property.
 *
 * Either of the anyOf and oneOf properties MAY be used to express
 * possible answers, but a Question object MUST NOT have both properties
 *
 * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-move
 *      // AbstractIntransitiveActivity
 */
final class Question extends AbstractObjectType implements ActivityInterface
{
    use ActivityTrait;
    /**
     * @var string
     */
    protected string $type = 'Question';

    /**
     * An exclusive option for a Question
     * Use of oneOf implies that the Question can have only a
     * single answer.
     *
     * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-oneof
     *
     * @var  array<\ActivityPhp\Type\Core\AbstractObjectType>    |array<\ActivityPhp\Type\Core\Link>  |null
     */
    protected ?array $oneOf = null;

    /**
     * An inclusive option for a Question.
     * Use of anyOf implies that the Question can have multiple answers.
     *
     * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-anyof
     *
     * @var  array<\ActivityPhp\Type\Core\AbstractObjectType>|array<\ActivityPhp\Type\Core\Link> |null
     */
    protected ?array $anyOf = null;

    /**
     * Indicates that a question has been closed, and answers are no
     * longer accepted.
     *
     * @see https://www.w3.org/TR/activitystreams-vocabulary/#dfn-closed
     *
     * @var  \ActivityPhp\Type\Core\AbstractObjectType    |\ActivityPhp\Type\Core\Link|\DateTime |bool  |null
     */
    protected AbstractObjectType|Link|bool|null|DateTime $closed = null;
}
