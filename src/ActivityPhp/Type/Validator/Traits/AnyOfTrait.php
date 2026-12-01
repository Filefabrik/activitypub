<?php declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

use ActivityPhp\Type\Core\Interfaces\AbstractObjectInterface;
use ActivityPhp\Type\Validator\Support\AbstractValidator;

trait AnyOfTrait
{
    use ObjectCollectionTrait;
    use QuestionAnswerTrait;

    /**
     * Validate an ANYOF attribute value
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     * @todo Choices can contain Indirect references.
     *       This validation should validate this kind of usage.
     */
    private function _validate(mixed $value, AbstractObjectInterface $container): bool
    {
        // Validate that container is a Question type
        AbstractValidator::isSubclass(self::class, $container);

        // A collection
        if (!is_array($value)) {
            return false;
        }

        if (!count($value)) {
            return false;
        }

        return $this->validateObjectCollection(
            $value,
            $this->getQuestionAnswerValidator(),
        );
    }
}
