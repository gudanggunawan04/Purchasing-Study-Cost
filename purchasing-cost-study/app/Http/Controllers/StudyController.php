<?php

namespace App\Http\Controllers;

use App\Domain\StudyCost\StudyCalculator;
use App\Domain\StudyCost\StudyTemplate;
use App\Http\Requests\StudyRequest;
use App\Models\Study;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class StudyController
{
    public function __construct(private readonly StudyCalculator $calculator) {}

    public function index(): View
    {
        return view('studies.index', ['studies' => Study::query()
            ->select(['id', 'title', 'version', 'updated_at'])
            ->orderByDesc('updated_at')->orderByDesc('id')->paginate(20)]);
    }

    public function store(Request $request, StudyTemplate $template): RedirectResponse
    {
        $input = $request->validate([
            'template' => ['required', 'in:blank,example'],
            'title' => ['required_if:template,blank', 'nullable', 'string', 'max:200'],
        ]);
        $document = $input['template'] === 'example' ? $template->example() : $template->blank($input['title']);
        $study = Study::create(['title' => $document['title'], 'document' => $document, 'version' => 1]);

        return to_route('studies.edit', $study);
    }

    public function edit(Study $study): View
    {
        $document = $study->document;

        return view('studies.edit', ['study' => $study, 'document' => $document,
            'summary' => $this->calculator->calculate($document)]);
    }

    public function update(StudyRequest $request, Study $study): JsonResponse
    {
        $document = $request->document();
        $version = (int) $request->validated('version');
        // A single conditional write protects the whole worksheet from stale tabs.
        $changed = Study::query()->whereKey($study->getKey())->where('version', $version)->update([
            'title' => $document['title'], 'document' => json_encode($document, JSON_THROW_ON_ERROR),
            'version' => $version + 1,
        ]);
        if (!$changed) {
            return response()->json(['message' => 'Studi telah disimpan dari tab lain. Salin perubahan Anda sebelum memuat ulang.'], 409);
        }

        return response()->json(['version' => $version + 1]);
    }

    public function preview(StudyRequest $request, Study $study): JsonResponse
    {
        $document = $request->document();
        $summary = $this->calculator->calculate($document);

        return response()->json(['summary' => view('editor.summary', compact('summary', 'document'))->render(),
            'part' => $this->partFigures($document, $summary)]);
    }

    private function partFigures(array $document, array $summary): array
    {
        $figures = [];
        foreach ($summary['parts'] as $index => $part) {
            $offers = [];
            foreach ($part['offers'] as $id => $offer) {
                $offers[$id] = ['price' => $offer->price, 'gap' => $offer->gap(),
                    'percent' => $offer->percent(), 'complete' => $offer->complete];
            }
            $lines = [];
            foreach ($document['parts'][$index]['operations'] as $operation) {
                $row = [];
                foreach ($operation['prices'] as $id => $price) {
                    if ($price === null) {
                        continue;
                    }
                    $line = $this->calculator->line($operation, $id);
                    $row[$id] = ['gap' => $line->gap(), 'percent' => $this->calculator->lineRate($operation, $line)];
                }
                $lines[] = $row;
            }
            $figures[] = ['target' => $part['target'], 'offers' => $offers, 'lines' => $lines];
        }

        return $figures;
    }

    public function report(Study $study): View
    {
        $document = $study->document;

        return view('report.show', ['study' => $study, 'document' => $document,
            'summary' => $this->calculator->calculate($document), 'calculator' => $this->calculator]);
    }
}
