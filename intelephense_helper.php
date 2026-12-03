<?php

/*
|--------------------------------------------------------------------------
| Intelephense Helper
|--------------------------------------------------------------------------
|
| Berkas ini tidak pernah dieksekusi oleh aplikasi maupun pengujian.
| Fungsinya hanya membantu Intelephense memahami bahwa Pest mengikat '$this'
| di dalam closure pengujian ke Tests\TestCase.
|
| Tanpa berkas ini, Intelephense membaca anotasi bawaan Pest pada
| vendor/pestphp/pest/src/Functions.php yang mengikat '$this' ke
| PHPUnit\Framework\TestCase. Akibatnya method Laravel seperti postJson(),
| getJson(), withToken(), dan assertDatabaseHas() dilaporkan sebagai
| "undefined method" (P1013).
|
| Intelephense mengutamakan kode workspace di atas kode vendor, sehingga
| deklarasi di bawah ini dipakai sebagai sumber tipe untuk closure Pest.
|
*/

use Pest\PendingCalls\BeforeEachCall;
use Pest\PendingCalls\TestCall;
use Pest\Support\HigherOrderTapProxy;
use Tests\TestCase;

/**
 * @param-closure-this TestCase $closure
 */
function beforeAll(Closure $closure): void {}

/**
 * @param-closure-this TestCase $closure
 *
 * @disregard P1075 Not all paths return a value.
 */
function beforeEach(?Closure $closure = null): BeforeEachCall {}

/**
 * @param-closure-this TestCase $closure
 *
 * @disregard P1075 Not all paths return a value.
 */
function test(?string $description = null, ?Closure $closure = null): HigherOrderTapProxy|TestCall {}

/**
 * @param-closure-this TestCase $closure
 *
 * @disregard P1075 Not all paths return a value.
 */
function it(string $description, ?Closure $closure = null): TestCall {}
