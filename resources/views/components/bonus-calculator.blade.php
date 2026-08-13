@props([
    'action' => null,
    'method' => 'post',
    'defaults' => [],
    'input' => [],
    'result' => null,
    'error' => null,
    'heading' => 'Bonus Calculator',
    'tagline' => 'Statutory bonus under the Payment of Bonus Act, 8.33% to 20%.',
    'showWorking' => true,
])

<section class="crmleaf-tool crmleaf-tool--bonus-calculator" data-crmleaf-tool="bonus-calculator">
    <header class="crmleaf-tool__header">
        <h2 class="crmleaf-tool__heading">{{ $heading }}</h2>
        <p class="crmleaf-tool__tagline">{{ $tagline }}</p>
    </header>

    @if ($error)
        <p class="crmleaf-tool__error" role="alert">{{ $error }}</p>
    @endif

    <form class="crmleaf-tool__form"
          method="{{ strtolower($method) === 'get' ? 'get' : 'post' }}"
          action="{{ $action }}"
          data-crmleaf-form>
        @if (strtolower($method) !== 'get')
            @csrf
        @endif

        <label class="crmleaf-field">
            <span>Monthly wages (basic + DA)</span>
            <input type="number" step="0.01" min="0" inputmode="decimal" name="monthly_wages" value="{{ old('monthly_wages', $input['monthly_wages'] ?? ($defaults['monthly_wages'] ?? '')) }}" required>
        </label>

        <label class="crmleaf-field">
            <span>Bonus rate %</span>
            <input type="number" step="any" inputmode="decimal" name="bonus_rate" value="{{ old('bonus_rate', $input['bonus_rate'] ?? ($defaults['bonus_rate'] ?? '')) }}">
        </label>

        <label class="crmleaf-field">
            <span>Months worked</span>
            <input type="number" step="1" inputmode="numeric" name="months_worked" value="{{ old('months_worked', $input['months_worked'] ?? ($defaults['months_worked'] ?? '')) }}">
        </label>

        <label class="crmleaf-field">
            <span>Days worked in the accounting year</span>
            <input type="number" step="1" inputmode="numeric" name="days_worked" value="{{ old('days_worked', $input['days_worked'] ?? ($defaults['days_worked'] ?? '')) }}">
            <small>Thirty working days in the year is the eligibility threshold under section 8.</small>
        </label>

        <label class="crmleaf-field">
            <span>Scheduled minimum wage</span>
            <input type="number" step="0.01" min="0" inputmode="decimal" name="minimum_wage" value="{{ old('minimum_wage', $input['minimum_wage'] ?? ($defaults['minimum_wage'] ?? '')) }}">
            <small>Where the state minimum wage exceeds ₹7,000, it becomes the calculation ceiling.</small>
        </label>

        <label class="crmleaf-field">
            <span>Rates as on</span>
            <input type="date" name="as_of" value="{{ old('as_of', $input['as_of'] ?? ($defaults['as_of'] ?? '')) }}">
        </label>

        <input type="hidden" name="tool" value="bonus-calculator">

        <div class="crmleaf-tool__actions">
            <button type="submit" class="crmleaf-tool__submit">Calculate</button>
        </div>
    </form>

    {{-- The client-side path writes its answer here; the server-side path fills it below. --}}
    <div class="crmleaf-tool__output" data-crmleaf-output hidden></div>

    @if ($result)
        <div class="crmleaf-tool__result">
            <p class="crmleaf-tool__explain"><code>{{ $result->explain() }}</code></p>

            <table class="crmleaf-tool__figures">
                <tbody>
                @foreach ($result->toArray() as $key => $value)
                    @continue(is_array($value) || str_ends_with((string) $key, '_formatted'))
                    <tr>
                        <th scope="row">{{ ucfirst(str_replace('_', ' ', (string) $key)) }}</th>
                        <td>{{ $result->toArray()[$key.'_formatted'] ?? (is_bool($value) ? ($value ? 'Yes' : 'No') : $value) }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            @if ($showWorking && count($result->steps()))
                <details class="crmleaf-tool__working" open>
                    <summary>How this was worked out</summary>
                    <ol>
                        @foreach ($result->steps() as $step)
                            <li>
                                <span class="crmleaf-step__label">{{ $step->label }}</span>
                                @if ($step->amount)
                                    <span class="crmleaf-step__amount">{{ $step->amount->format() }}</span>
                                @endif
                                @if ($step->formula)
                                    <code class="crmleaf-step__formula">{{ $step->formula }}</code>
                                @endif
                                @if ($step->citation)
                                    <small class="crmleaf-step__citation">{{ $step->citation }}</small>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                </details>
            @endif

            @if (count($result->citations()))
                <ul class="crmleaf-tool__citations">
                    @foreach ($result->citations() as $citation)
                        <li>{{ $citation }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endif
</section>
