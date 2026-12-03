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

use ActivityPhp\Webfinger\Links;
use Exception;
use RuntimeException;

/**
 * A simple WebFinger container of data.
 *
 * @see https://www.rfc-editor.org/info/rfc7033
 * @see rfc7033
 */
final class WebFinger
{
    /**
     * @var null|string
     */
    protected ?string $subject = null;

    /**
     * @var string[]
     */
    protected array $aliases = [];

    protected ?Links $links = null;

    /**
     * Construct WebFinger instance
     *
     * @param array $data A WebFinger response
     *
     * @throws \Exception
     */
    public function __construct(array $data)
    {
    }

    /**
     * @throws \Exception
     */
    public static function fromArray(array $data): self
    {
        return new self($data)->setDatas($data);
    }

    /**
     * @throws \Exception
     */
    private function setDatas(array $datas): WebFinger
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
     * @noinspection PhpUnused
     */
    public function getLinks(): array
    {
        return $this->links->toArray();
    }

    /**
     * Set links property
     *
     *
     * @throws Exception
     * @throws Exception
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
            'subject' => $this->subject,
            'aliases' => $this->aliases,
            'links'   => $this->links->toArray(),
        ];
    }

    /**
     * Get aliases
     *
     */
    public function getAliases(): array
    {
        return $this->aliases;
    }

    /**
     * Set aliases property
     *
     *
     * @throws Exception
     */
    protected function setAliases(array $aliases): void
    {
        foreach ($aliases as $alias) {
            if (!is_string($alias)) {
                throw new RuntimeException(
                    'WebFinger aliases must be an array of strings',
                );
            }

            $this->aliases[] = $alias;
        }
    }

    /**
     * Get subject fetched from profile
     *
     * @return null|string Subject
     */
    public function getSubject(): ?string
    {
        return $this->subject;
    }

    /**
     * Set subject property
     *
     * @param string $subject
     *
     * @throws Exception
     */
    protected function setSubject(mixed $subject): void
    {
        if (is_string($subject)) {
            $this->subject = $subject;

            return;
        }
        throw new RuntimeException(
            'WebFinger subject must be a string',
        );
    }

    /**
     * Get subject handle fetched from profile
     */
    public function getHandle(): string
    {
        return substr($this->subject, 5);
    }
}
