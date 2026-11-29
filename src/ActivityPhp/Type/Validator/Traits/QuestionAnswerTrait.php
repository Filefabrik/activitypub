<?php

declare(strict_types=1);

namespace ActivityPhp\Type\Validator\Traits;

use ActivityPhp\Type\Util;

trait QuestionAnswerTrait
{
    /**
     * Validate that a Question answer is a Note
     */
    private function getQuestionAnswerValidator(): callable
    {
        return static function ($item): bool {
            if (is_array($item)) {
                $item = Util::arrayToType($item);
            }

            if (!is_object($item)) {
                return false;
            }

            Util::hasProperties($item, ['type', 'name'], true);

            return 'Note' === $item->type
                && is_scalar($item->name);
        };
    }
}
