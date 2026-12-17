<?php

namespace Hussainweb\DateConverter\Tests;

use Hussainweb\DateConverter\InvalidDateException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(InvalidDateException::class)]
class InvalidDateExceptionTest extends TestCase
{
    public function testConstructorPreservesCodePreviousAndMessage()
    {
        $errors = [
            'warnings' => [10 => 'The parsed date was invalid'],
            'errors' => [20 => 'Unexpected data found'],
        ];
        $previous = new \RuntimeException('previous');
        $exception = new InvalidDateException($errors, 42, $previous);

        $this->assertSame($errors, $exception->getErrors());
        $this->assertSame(42, $exception->getCode());
        $this->assertSame($previous, $exception->getPrevious());
        $this->assertSame(
            "WARNING: 10: The parsed date was invalid\nERROR: 20: Unexpected data found\n",
            $exception->getMessage()
        );
    }

    public function testConstructorDefaults()
    {
        $errors = [
            'warnings' => [],
            'errors' => [5 => 'Invalid month specified'],
        ];
        $exception = new InvalidDateException($errors);

        $this->assertSame(0, $exception->getCode());
        $this->assertNull($exception->getPrevious());
        $this->assertSame("ERROR: 5: Invalid month specified\n", $exception->getMessage());
    }
}
