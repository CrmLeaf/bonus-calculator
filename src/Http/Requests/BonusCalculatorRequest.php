<?php

declare(strict_types=1);

namespace Crmleaf\Payroll\Tools\BonusCalculator\Http\Requests;

use Crmleaf\Payroll\Money;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates the wire input for Bonus Calculator and turns it into named arguments
 * for Crmleaf\Payroll\Calculators\BonusCalculator::calculate().
 *
 * Optional fields that were not sent are left out of the payload entirely
 * rather than passed as null, so the calculator's own documented defaults apply
 * and there is exactly one place each default is written down.
 */
final class BonusCalculatorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        if (!$this->submitted()) {
            return [];
        }

        return [
            'monthly_wages' => ['required', 'numeric', 'min:0'],
            'bonus_rate' => ['nullable', 'numeric', 'between:8.33,20'],
            'months_worked' => ['nullable', 'integer', 'min:0', 'max:12'],
            'days_worked' => ['nullable', 'integer', 'min:0', 'max:366'],
            'minimum_wage' => ['nullable', 'numeric', 'min:0'],
            'as_of' => ['nullable', 'date'],
        ];
    }

    /**
     * Named arguments for BonusCalculator::calculate().
     *
     * @return array<string, mixed>
     */
    public function payload(): array
    {
        /** @var array<string, mixed> $input */
        $input = $this->validated();

        $payload = [
            'monthlyWages' => Money::fromRupees((float) $input['monthly_wages']),
        ];

        if (array_key_exists('bonus_rate', $input) && $input['bonus_rate'] !== null) {
            $payload['bonusRate'] = (float) $input['bonus_rate'];
        }

        if (array_key_exists('months_worked', $input) && $input['months_worked'] !== null) {
            $payload['monthsWorked'] = (int) $input['months_worked'];
        }

        if (array_key_exists('days_worked', $input) && $input['days_worked'] !== null) {
            $payload['daysWorked'] = (int) $input['days_worked'];
        }

        if (array_key_exists('minimum_wage', $input) && $input['minimum_wage'] !== null) {
            $payload['minimumWage'] = Money::fromRupees((float) $input['minimum_wage']);
        }

        if (array_key_exists('as_of', $input) && $input['as_of'] !== null) {
            $payload['asOf'] = new \DateTimeImmutable((string) $input['as_of']);
        }

        return $payload;
    }

    /**
     * A bare GET renders an empty form; everything else is a submission.
     */
    public function submitted(): bool
    {
        return $this->isMethod('post') || $this->expectsJson() || $this->query->count() > 0;
    }
}
