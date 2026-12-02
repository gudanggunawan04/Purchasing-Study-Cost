<?php

namespace App\Domain\StudyCost;

final class StudyTemplate
{
    public function example(): array
    {
        return json_decode(file_get_contents(database_path('templates/batch-2.json')), true, flags: JSON_THROW_ON_ERROR);
    }

    public function blank(string $title): array
    {
        $document = $this->example();
        $document['title'] = $title;
        foreach ($document['suppliers'] as &$supplier) {
            $supplier['date'] = null;
            $supplier['note'] = '';
        }
        unset($supplier);
        $document['parts'] = [[
            'numbers' => '', 'name' => '', 'image' => '', 'award' => null, 'award_count' => 1,
            'offers' => [], 'operations' => [[
                'description' => '', 'target' => null, 'kind' => 'standard', 'target_note' => '', 'prices' => [],
            ]],
        ]];
        foreach ($document['signatures'] as &$signature) {
            $signature['name'] = '';
            $signature['position'] = '';
        }

        return $document;
    }
}
