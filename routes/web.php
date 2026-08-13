<?php

declare(strict_types=1);

use Crmleaf\Payroll\Tools\BonusCalculator\Http\Controllers\BonusCalculatorController;
use Illuminate\Support\Facades\Route;

/*
 * Loaded by BonusCalculatorServiceProvider only when config('bonus-calculator.route.enabled')
 * is true, so requiring the package never adds a URL on its own.
 */

/** @var \Illuminate\Contracts\Config\Repository $config */
$config = app('config');

Route::middleware((array) $config->get('bonus-calculator.route.middleware', ['web']))
    ->prefix((string) $config->get('bonus-calculator.route.prefix', 'tools'))
    ->group(static function () use ($config): void {
        Route::match(['get', 'post'], '/bonus-calculator', BonusCalculatorController::class)
            ->name((string) $config->get('bonus-calculator.route.name', 'bonus-calculator'));
    });
