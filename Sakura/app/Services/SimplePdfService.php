<?php

namespace App\Services;

class SimplePdfService
{
    /**
     * Menghasilkan dokumen PDF valid (PDF 1.4) tanpa dependensi eksternal.
     *
     * @param  array<int, string>  $lines
     */
    public static function fromLines(string $title, array $lines): string
    {
        $allLines = array_merge([$title, str_repeat('-', 70)], $lines);
        $pages = array_chunk($allLines, 42);

        $objects = [];
        $pageObjectIds = [];

        // 1: Catalog, 2: Pages, 3: Font
        $nextId = 4;

        foreach ($pages as $pageLines) {
            $contentStream = "BT\n/F1 10 Tf\n50 780 Td\n15 TL\n";
            foreach ($pageLines as $idx => $line) {
                $clean = static::sanitizeText($line);
                if ($idx === 0) {
                    $contentStream .= "({$clean}) Tj\n";
                } else {
                    $contentStream .= "T* ({$clean}) Tj\n";
                }
            }
            $contentStream .= "ET";

            $contentId = $nextId++;
            $pageId = $nextId++;

            $objects[$contentId] = "<< /Length " . strlen($contentStream) . " >>\nstream\n{$contentStream}\nendstream";
            $objects[$pageId] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 3 0 R >> >> /Contents {$contentId} 0 R >>";
            $pageObjectIds[] = "{$pageId} 0 R";
        }

        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[2] = '<< /Type /Pages /Kids [' . implode(' ', $pageObjectIds) . '] /Count ' . count($pageObjectIds) . ' >>';
        $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>';
        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$body}\nendobj\n";
        }

        $xrefPos = strlen($pdf);
        $count = count($objects) + 1;
        $pdf .= "xref\n0 {$count}\n0000000000 65535 f \n";
        for ($i = 1; $i < $count; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= "trailer\n<< /Size {$count} /Root 1 0 R >>\nstartxref\n{$xrefPos}\n%%EOF\n";

        return $pdf;
    }

    private static function sanitizeText(string $text): string
    {
        $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text) ?: $text;
        $ascii = preg_replace('/[^\x20-\x7E]/', ' ', $ascii) ?? '';

        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], substr($ascii, 0, 105));
    }
}
