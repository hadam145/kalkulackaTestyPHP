<?php

require_once dirname(__DIR__) . '/Calculator.php';

use PHPUnit\Framework\TestCase;

class CalculatorTest extends TestCase
{
    public function testSecti(): void
    {
        $this->assertEquals(5, secti(2, 3));
    }
}