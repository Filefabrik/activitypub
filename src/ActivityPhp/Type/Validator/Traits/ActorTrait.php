<?php declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

use ActivityPhp\APObjectInterface;
use ActivityPhp\Type\AbstractObject;
use ActivityPhp\Type\Core\Collection;
use ActivityPhp\Type\Core\Link;
use ActivityPhp\Type\Extended\AbstractActor;
use ActivityPhp\Type\Util;

trait ActorTrait
{
    /**
     * Validate an ACTOR attribute value
     *
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     */
    public function validate(mixed $value, APObjectInterface $container): bool
    {
        // Can be an indirect link
        if (is_string($value) && Util::validateUrl($value)) {
            return true;
        }

        if (is_array($value)) {
            $value = Util::arrayToType($value);
        }

        // A collection
        if (is_array($value)) {
            return $this->validateObjectCollection($value);
        }

        // Must be an object
        if (!$value instanceof AbstractObject) {
            return false;
        }

        // A single actor
        return $this->validateObject($value);
    }

    /**
     * Validate a list of object
     * Collection can contain:
     * - Indirect URL
     * - An actor object
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     */
    protected function validateObjectCollection(array $collection): bool
    {
        foreach ($collection as $item) {
            if ((is_array($item) || $item instanceof APObjectInterface) && $this->validateObject($item)) {
                continue;
            }
            
            if (is_string($item) && Util::validateUrl($item)) {
                continue;
            }

            return false;
        }

        return count($collection) > 0;
    }

    /**
     *
     * Validate an Actor object type
     *
     * @param \ActivityPhp\APObjectInterface|array<APObjectInterface> $item
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     * @throws \ActivityPhp\Exceptions\ValueExceptionActivityPub
     * @return bool
     */
    protected function validateObject(APObjectInterface|array $item): bool
    {
        $item = Util::toAbstractObject($item);

        Util::subclassOfStrict(
            $item,
            [
                AbstractActor::class,
                Link::class,
                Collection::class,
            ],
        );

        return true;
    }
}
