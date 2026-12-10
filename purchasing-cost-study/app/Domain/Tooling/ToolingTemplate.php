<?php

namespace App\Domain\Tooling;

final class ToolingTemplate
{
    public function form(): array
    {
        $file = storage_path('app/private/tooling-template.json');
        if (is_file($file)) {
            return json_decode(file_get_contents($file), true, flags: JSON_THROW_ON_ERROR);
        }

        return ['reference' => '', 'exchange_rate' => '2720.41', 'parts' => [[
            'kind' => 'NEW PART', 'number' => '', 'name' => '', 'material' => '', 'thickness' => '',
            'operations' => [
                $this->die('10', 'DRAW', 800), $this->die('20', 'TRIM', 400),
                $this->die('30', 'RESTRIKE', 400), $this->die('40', 'C/PIE+PIE-C/PIE(G)', 400),
                ['process' => 'CF', 'condition' => 'NEW', 'detail' => 'CF', 'tool' => 'CF', 'cf' => 1],
            ],
        ]]];
    }

    private function die(string $op, string $name, int $tonnage): array
    {
        return ['process' => 'STAMPING', 'condition' => 'NEW', 'op' => $op, 'detail' => $name,
            'tool' => 'DIE', 'dies' => 1, 'tonnage' => $tonnage, 'height' => 800];
    }
}
