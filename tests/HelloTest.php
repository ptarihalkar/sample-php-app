<?php

declare(strict_types=1);

namespace SampleApp\Tests;

use PHPUnit\Framework\TestCase;
use SampleApp\Hello;

class HelloTest extends TestCase
{
    public function testGreetReturnsExpectedMessage(): void
    {
        $hello = new Hello();

        $this->assertSame('Hello, PHP!', $hello->greet('PHP'));
    }
}
