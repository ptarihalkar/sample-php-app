<?php

declare(strict_types=1);

namespace SampleApp;

/**
 * Simple greeting helper for the sample app.
 */
class Hello
{
    /**
     * Build a greeting message for the given name.
     */
    public function greet(string $name): string
    {
        return sprintf('Hello, %s!', $name);
    }
}
