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

namespace ActivityPhp\Server\Http;

use ActivityPhp\Exceptions\WebfingerException;
use ActivityPhp\Webfinger\Aliases;
use ActivityPhp\Webfinger\Links;
use ActivityPhp\Webfinger\Subject;
use Exception;

/**
 * A simple WebFinger container of data.
 *
 * @see https://www.rfc-editor.org/info/rfc7033
 * @see rfc7033
 */
final class WebFinger
{

    protected ?Subject $subject = null;

    protected ?Aliases $aliases = null;

    protected ?Links $links = null;

    /**
     * Construct WebFinger instance
     *
     * @param array $data A WebFinger response
     */
    public function __construct(array $data)
    {
    }

    public static function fromArray(array $data): self
    {
        return new self($data)->setDatas($data);
    }

    /**
     * @throws \ActivityPhp\Exceptions\WebfingerException
     * @throws \Exception
     */
    private function setDatas(array $datas): self
    {
        foreach (['subject', 'aliases', 'links'] as $key) {
            $value = $datas[$key] ?? $this->$key;
            match ($key) {
                'subject' => $this->setSubject($value),
                'aliases' => $this->setAliases($value),
                'links'   => $this->setLinks($value),
            };
        }

        return $this;
    }

    /**
     * Get ActivityPhp profile id URL
     *
     */
    public function getProfileId(): ?string
    {
        foreach ($this->links?->getLinks() ?? [] as $link) {
            if (null !== $link->href && 'self' === $link->rel && 'application/activity+json' === $link->type) {
                return $link->href;
            }
        }

        return null;
    }

    /**
     * Get links
     *
     */
    public function getLinks(): array
    {
        return $this->links->toArray();
    }

    /**
     * Set links property
     *
     */
    protected function setLinks(mixed $links): void
    {
        if (is_array($links)) {
            $this->links = Links::fromArray($links);
        }
    }

    /**
     * Get WebFinger response as an array
     */
    public function toArray(): array
    {
        return [
            'subject' => $this->subject->subject,
            'aliases' => $this->aliases->toArray(),
            'links'   => $this->links->toArray(),
        ];
    }

    /**
     * Get aliases
     *
     */
    public function getAliases(): array
    {
        return $this->aliases->toArray();
    }

    /**
     * Set aliases property
     *
     *
     * @throws Exception
     */
    protected function setAliases(mixed $aliases): void
    {
        if (is_array($aliases)) {
            $this->aliases = Aliases::fromArray($aliases);
        }
    }

    /**
     * Get subject fetched from profile
     *
     * @return null|string Subject
     */
    public function getSubject(): ?string
    {
        return $this->subject->subject;
    }

    /**
     * Set subject property
     *
     * @throws \ActivityPhp\Exceptions\WebfingerException
     */
    protected function setSubject(mixed $subject): void
    {
        if (is_string($subject) && str_starts_with($subject, 'acct:')) {
            $this->subject = new Subject($subject);

            return;
        }
        throw new WebfingerException('WebFinger subject must be a string');
    }

    /**
     * Get subject handle fetched from profile
     */
    public function getHandle(): string
    {
        // todo, check act was
        return substr($this->subject->subject, 5);
    }
}
