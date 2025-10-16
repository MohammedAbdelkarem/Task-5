<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class DueWindow implements CastsAttributes
{
    public function get(Model $model, string $key, mixed $value, array $attributes): ?DueWindowValue
    {
        if (is_null($value)) {
            return null;
        }

        $data = json_decode($value, true);

        return new DueWindowValue(
            isset($data['start_date']) ? Carbon::parse($data['start_date']) : null,
            isset($data['end_date']) ? Carbon::parse($data['end_date']) : null
        );
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): array
    {
        if (is_null($value)) {
            return [$key => null];
        }

        if ($value instanceof DueWindowValue) {
            return [
                $key => json_encode([
                    'start_date' => $value->startDate?->toDateString(),
                    'end_date' => $value->endDate?->toDateString(),
                ])
            ];
        }

        if (is_array($value)) {
            return [
                $key => json_encode([
                    'start_date' => isset($value['start_date']) ? Carbon::parse($value['start_date'])->toDateString() : null,
                    'end_date' => isset($value['end_date']) ? Carbon::parse($value['end_date'])->toDateString() : null,
                ])
            ];
        }

        return [$key => $value];
    }
}

