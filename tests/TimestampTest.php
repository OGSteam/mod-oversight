<?php

use PHPUnit\Framework\TestCase;

define('IN_SPYOGAME', true);
require_once __DIR__ . '/../functions/utils.php';

final class TimestampTest extends TestCase
{
    public function testRoundsDownToPreviousQuarterHour(): void
    {
        self::assertSame(1800.0, roundtimestamp(2699));
    }
}
