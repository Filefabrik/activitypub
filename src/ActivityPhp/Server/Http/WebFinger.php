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

use Exception;
use RuntimeException;

/**
 * A simple WebFinger container of data.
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

    protected array $links = [];

    /**
     * Construct WebFinger instance
     *
     * @param array $data A WebFinger response
     */
    public function __construct(array $data)
    {
        foreach (['subject', 'aliases', 'links'] as $key) {
            $value  = $data[$key] ?? $this->$key;
            $method = 'set'.ucfirst($key);
            $this->$method($value);
        }
    }

    /**
     * Get ActivityPhp profile id URL
     *
     */
    public function getProfileId(): ?string
    {
        foreach ($this->links as $link) {
            if (isset($link['rel'], $link['type'], $link['href']) && 'self' === $link['rel'] && 'application/activity+json' === $link['type']) {
                return $link['href'];
            }
        }

        return null;
    }

    /**
     * Get WebFinger response as an array
     */
    public function toArray(): array
    {
        return [
            'subject' => $this->subject,
            'aliases' => $this->aliases,
            'links'   => $this->links,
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
     * Get links
     *
     */
    public function getLinks(): array
    {
        return $this->links;
    }

    /**
     * Set links property
     *
     *
     * @throws Exception
     * @throws Exception
     */
    protected function setLinks(array $links): void
    {
        foreach ($links as $link) {
            if (!is_array($link)) {
                throw new RuntimeException(
                    'WebFinger links must be an array of objects',
                );
            }

            if (!isset($link['rel'])) {
                throw new RuntimeException(
                    "WebFinger links object must contain 'rel' property",
                );
            }

            $tmp        = [];
            $tmp['rel'] = $link['rel'];

            foreach (['type', 'href', 'template'] as $key) {
                if (isset($link[$key]) && is_string($link[$key])) {
                    $tmp[$key] = $link[$key];
                }
            }

            $this->links[] = $tmp;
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
