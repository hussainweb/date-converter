<?php

namespace Hussainweb\DateConverter;

class InvalidDateException extends \RuntimeException
{
    /**
     * @var array
     */
    protected $errors;

    public function __construct(array $errors, $code = 0, ?\Throwable $previous = null)
    {
        $this->errors = $errors;

        // Construct a message.
        $message = "";
        foreach ($errors['warnings'] as $warning_code => $warning) {
            $message .= sprintf("WARNING: %s: %s\n", $warning_code, $warning);
        }
        foreach ($errors['errors'] as $error_code => $error) {
            $message .= sprintf("ERROR: %s: %s\n", $error_code, $error);
        }

        parent::__construct($message, $code, $previous);
    }

    /**
     * @return array Error information as returned by DateTime objects.
     */
    public function getErrors()
    {
        return $this->errors;
    }
}
