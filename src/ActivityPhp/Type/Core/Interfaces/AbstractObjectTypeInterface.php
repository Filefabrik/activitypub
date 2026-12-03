<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Core\Interfaces;

/**
 * @method string|null getId()
 * @method setId(string $id)
 * @property string|null                                                                                                   $id
 * @property string|AbstractObjectTypeInterface|LinkInterface|array<AbstractObjectTypeInterface>|array<LinkInterface>|null $to
 * @method   string|AbstractObjectTypeInterface|LinkInterface|array<AbstractObjectTypeInterface>|array<LinkInterface>|null getTo()
 * @method setTo(string|AbstractObjectTypeInterface|LinkInterface|array<AbstractObjectTypeInterface>|array<LinkInterface>|null $to)
 */
interface AbstractObjectTypeInterface extends AbstractObjectInterface
{
}
