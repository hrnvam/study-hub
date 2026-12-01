<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Тестам не потрібні зібрані CSS/JS, тож не шукаємо manifest від Vite
        $this->withoutVite();
    }
}
