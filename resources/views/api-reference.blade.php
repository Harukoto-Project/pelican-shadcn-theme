@php
    $reference = app('view')->file($haruReferenceViewPath, compact('spec', 'config', 'result'))->render();
    $style = view('haru-theme::reference-styles')->render();
    $header = view('haru-theme::reference-header')->render();
    $reference = str_ireplace('</head>', $style . '</head>', $reference);
    $reference = preg_replace_callback('/<body\b[^>]*>/i', fn (array $match): string => $match[0] . $header, $reference, 1);
@endphp
{!! $reference !!}
