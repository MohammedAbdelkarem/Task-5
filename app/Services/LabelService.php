<?php

namespace App\Services;

use App\Models\Label;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class LabelService
 */
class LabelService extends MainService
{
    protected function model(): string
    {
        return Label::class;
    }

    /**
     * Get all labels for a specific issue
     */
    public function getLabelsByIssue(int $issueId): Collection
    {
        return Label::where('issue_id', $issueId)->get();
    }

    /**
     * Create multiple labels for an issue
     */
    public function createMultiple(int $issueId, array $labels): Collection
    {
        return $this->transaction(function () use ($issueId, $labels) {
            $createdLabels = collect();

            foreach ($labels as $labelTitle) {
                $label = Label::create([
                    'title' => $labelTitle,
                    'issue_id' => $issueId,
                ]);
                $createdLabels->push($label);
            }

            return $createdLabels;
        });
    }
}

