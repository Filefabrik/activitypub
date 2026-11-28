<?php declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

use ActivityPhp\Type\Extended\Activity\Question;
use ActivityPhp\Type\Util;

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
     * @return bool
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     * @todo Choices can contain Indirect references.
     *       This validation should validate this kind of usage.
     */
    private function _validate($value, $container): bool
    {
        // Validate that container is a Question type
        Util::subclassOf($container, Question::class, true);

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
