<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/*
 * Uji fitur memakai basis data uji yang dimigrasi ulang untuk setiap
 * proses, dan tidak memerlukan aset Vite yang sudah dibangun.
 */
pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->beforeEach(fn () => $this->withoutVite())
    ->in('Feature');
