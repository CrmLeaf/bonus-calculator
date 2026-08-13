<?php

declare(strict_types=1);

namespace Crmleaf\Payroll\Tools\BonusCalculator\Http\Controllers;

use Crmleaf\Payroll\Calculators\BonusCalculator;
use Crmleaf\Payroll\Contracts\CalculationResult;
use Crmleaf\Payroll\Exceptions\InvalidInputException;
use Crmleaf\Payroll\Tools\BonusCalculator\Http\Requests\BonusCalculatorRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;

/**
 * The whole HTTP surface of Bonus Calculator: one action, one calculator call.
 *
 * A GET with no input renders the form. Anything else validates, calculates and
 * answers in the caller's preferred format. Nothing here decides anything about
 * payroll - that all lives in Crmleaf\Payroll\Calculators\BonusCalculator - which is why the tool can
 * be embedded, mounted at any prefix, or ignored entirely in favour of calling
 * the calculator yourself.
 */
final class BonusCalculatorController
{
    public function __construct(
        private readonly BonusCalculator $calculator,
    ) {
    }

    public function __invoke(BonusCalculatorRequest $request): JsonResponse|View
    {
        if (!$request->submitted()) {
            return $this->view($request, null);
        }

        try {
            $result = $this->calculator->calculate(...$request->payload());
        } catch (InvalidInputException $e) {
            // A statutory *ineligibility* is never an exception - the calculator
            // returns a zero result and explains itself. Landing here means the
            // input was genuinely unusable, so 422 is the honest answer.
            if ($request->expectsJson()) {
                return new JsonResponse([
                    'tool' => 'bonus-calculator',
                    'message' => $e->getMessage(),
                ], JsonResponse::HTTP_UNPROCESSABLE_ENTITY);
            }

            return $this->view($request, null, $e->getMessage());
        }

        if ($request->expectsJson()) {
            return new JsonResponse([
                'tool' => 'bonus-calculator',
                'input' => $request->validated(),
                'data' => $result->toArray(),
                'explain' => $result->explain(),
                'working' => $result->steps(),
                'citations' => $result->citations(),
            ]);
        }

        return $this->view($request, $result);
    }

    private function view(BonusCalculatorRequest $request, ?CalculationResult $result, ?string $error = null): View
    {
        /** @var \Illuminate\Contracts\Config\Repository $config */
        $config = app('config');

        return view('bonus-calculator::bonus-calculator', [
            'result' => $result,
            'error' => $error,
            'input' => $request->submitted() ? $request->validated() : [],
            'defaults' => (array) $config->get('bonus-calculator.defaults', []),
            'title' => (string) $config->get('bonus-calculator.view.title', 'Bonus Calculator'),
            'action' => $request->url(),
        ]);
    }
}
