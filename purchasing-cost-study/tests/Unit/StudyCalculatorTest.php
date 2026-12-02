<?php

namespace Tests\Unit;

use App\Domain\StudyCost\StudyCalculator;
use PHPUnit\Framework\TestCase;

final class StudyCalculatorTest extends TestCase
{
    private function sample(): array
    {
        return json_decode(file_get_contents(dirname(__DIR__, 2).'/database/templates/batch-2.json'), true, flags: JSON_THROW_ON_ERROR);
    }

    public function test_reference_pdf_totals_and_awards(): void
    {
        $document = $this->sample();
        $result = (new StudyCalculator())->calculate($document);
        self::assertSame(8324867205, $result['target']);
        self::assertSame(7560060000, $result['award']->price);
        self::assertSame(764807205, $result['award']->gap());
        self::assertSame(9.2, round($result['award']->percent(), 1));
        self::assertSame(['gti' => 6, 'yoska' => 4], $result['quantities']);
        self::assertSame(7, $result['awarded']);
        $expected = ['gti' => 6655060000, 'yoska' => 905000000, 'sjm' => 11421000000,
            'osi' => 9653480000, 'tcf' => 1707335000, 'sasahara' => 13712979000];
        foreach ($expected as $id => $value) {
            self::assertSame($value, $result['suppliers'][$id]->price);
        }
        self::assertSame(8324867205, $result['suppliers']['osi']->target);
        self::assertSame(-15.96, round($result['suppliers']['osi']->percent(), 2));
        self::assertNull($result['parts'][0]['offers']['tcf']->price);
        self::assertSame(0, $result['parts'][3]['offers']['osi']->price);
    }

    public function test_unbudgeted_additional_cost_and_sjm_annotations(): void
    {
        $document = $this->sample();
        $calculator = new StudyCalculator();
        $op = $document['parts'][4]['operations'][4];
        $line = $calculator->line($op, 'osi');
        self::assertSame(-473580000, $line->gap());
        self::assertNull($line->percent());
        $result = $calculator->calculate($document);
        self::assertSame(2222090000, $result['parts'][4]['offers']['osi']->price);
        self::assertSame(-8480795, $result['parts'][4]['offers']['osi']->gap());
        self::assertSame(427500000, $result['parts'][1]['offers']['sjm']->price);
    }

    public function test_missing_award_line_and_explicit_zero_behave_differently(): void
    {
        $document = $this->sample();
        $document['parts'] = [$document['parts'][1]];
        $document['parts'][0]['operations'][0]['prices']['yoska'] = null;
        $calculator = new StudyCalculator();
        self::assertNull($calculator->calculate($document)['award']->price);
        $document['parts'][0]['operations'][0]['prices']['yoska'] = 0;
        self::assertSame(225000000, $calculator->calculate($document)['award']->price);
        foreach ($document['parts'][0]['operations'] as &$op) {
            $op['target'] = 0;
            $op['prices']['yoska'] = 0;
        }
        unset($op);
        $result = $calculator->calculate($document);
        self::assertSame(0, $result['award']->price);
        self::assertNull($result['award']->percent());
    }
}
