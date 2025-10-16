<?php

namespace App\Casts;

use Carbon\Carbon;

class DueWindowValue
{
    public function __construct(
        public ?Carbon $startDate = null,
        public ?Carbon $endDate = null
    ) {}

    public function isOverdue(): bool
    {
        if (is_null($this->endDate)) {
            return false;
        }

        return Carbon::now()->isAfter($this->endDate);
    }

    public function daysRemaining(): ?int
    {
        if (is_null($this->endDate)) {
            return null;
        }

        return Carbon::now()->diffInDays($this->endDate, false);
    }

    public function duration(): ?int
    {
        if (is_null($this->startDate) || is_null($this->endDate)) {
            return null;
        }

        return $this->startDate->diffInDays($this->endDate);
    }

    public function toArray(): array
    {
        return [
            'start_date' => $this->startDate?->toDateString(),
            'end_date' => $this->endDate?->toDateString(),
            'is_overdue' => $this->isOverdue(),
            'days_remaining' => $this->daysRemaining(),
            'duration' => $this->duration(),
        ];
    }
}

