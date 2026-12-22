<?php

namespace Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    // Here and not in Pest.php, where the PHPStan extension cannot follow a trait (P4-01).
    use RefreshDatabase;
}
