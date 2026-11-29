<?php declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

use ActivityPhp\APObjectInterface;

trait AnyOfTrait
{
    use ObjectCollectionTrait;
    use QuestionAnswerTrait;

    /**
     * Validate an ANYOF attribute value
     *
     * @param mixed $value
     * @param mixed $container An object
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     * @return bool
     * @todo Choices can contain Indirect references.
     *       This validation should validate this kind of usage.
     */
    private function _validate(mixed $value, APObjectInterface $container): bool
    {
        // Validate that container is a Question type
        $this->isSubclass($container);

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
