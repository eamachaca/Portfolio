<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 34pt 30pt 30pt 34pt; }
        body { font-family: '{{ $font }}', sans-serif; font-size: 9pt; line-height: 1.24; color: #000; margin: 0; }
        p, h1, h2, ul { margin: 0; padding: 0; }
        a { color: #0000ee; }
        .header { width: 100%; border-collapse: collapse; }
        .header td { vertical-align: top; padding: 0 0 0 4pt; }
        .header .contact { text-align: right; font-style: italic; padding: 0; }
        h1 { font-size: 16pt; line-height: 1.15; }
        .sub { font-size: 9pt; }
        .rule { border-top: 1pt solid #808080; margin: 7pt 90pt 8pt -34pt; }
        h2 { font-size: 11pt; text-transform: uppercase; margin-top: 3pt; line-height: 1.2; }
        .job { margin-bottom: 5pt; }
        .role { font-weight: bold; page-break-after: avoid; }
        .role .when { font-weight: normal; font-style: italic; }
        ul { padding-left: 32pt; }
        li { page-break-inside: avoid; }
        .stack { color: #808080; font-weight: bold; }
        .level { color: #a6a6a6; }
    </style>
</head>
<body>
    <table class="header">
        <tr>
            <td>
                <h1>{{ $fullName }}</h1>
                @if(filled($headline))<p class="sub">{{ $headline }}</p>@endif
                @if(filled($location))<p class="sub">{{ $location }}</p>@endif
            </td>
            <td class="contact">
                @if(filled($phone))<p><a href="https://wa.me/{{ $phoneDigits }}">{{ $phone }}</a></p>@endif
                <p><a href="mailto:{{ $email }}">{{ $email }}</a></p>
                @if($links->isNotEmpty())
                    <p>@foreach($links as $link)@if(! $loop->first) &amp; @endif<a href="{{ $link->url }}">{{ $link->network->name }}</a>@endforeach</p>
                @endif
            </td>
        </tr>
    </table>
    <div class="rule"></div>

    @if(filled($summary))<p>{{ $summary }}</p>@endif

    @if($experiences->isNotEmpty())
        <h2>{{ __('Experience', [], $locale) }}</h2>
        @foreach($experiences as $job)
            @foreach($job['levels'] as $level)
                <div class="job">
                    <p class="role">@if($loop->first)@if(filled($job['url']))<a href="{{ $job['url'] }}">{{ $job['company'] }}</a>@else{{ $job['company'] }}@endif, @endif{{ $level['role'] }} <span class="when">— {{ $level['range'] }}@if(filled($level['tech'])) ({{ $level['tech'] }})@endif</span></p>
                    @if($loop->first && filled($job['summary']))<p>{{ $job['summary'] }}</p>@endif
                    @if(filled($level['description']))<p>{{ $level['description'] }}</p>@endif
                    @if($level['highlights'])
                        <ul>
                            @foreach($level['highlights'] as $bullet)<li>{{ $bullet }}</li>@endforeach
                        </ul>
                    @endif
                    @if($loop->last && $job['tech'])
                        <p><span class="stack">{{ __('Tech stack', [], $locale) }}:</span> {{ implode(', ', $job['tech']) }}.</p>
                    @endif
                </div>
            @endforeach
        @endforeach
    @endif

    @if($skills)
        <h2>{{ __('Skills', [], $locale) }}</h2>
        @foreach($skills as $group)
            <p><strong>{{ $group['label'] }}:</strong> @foreach($group['lines'] as $line)@if(filled($line['level']))<span class="level">{{ $line['level'] }}:</span> @endif{{ $line['items'] }}{{ $loop->last ? '.' : '; ' }}@endforeach</p>
        @endforeach
    @endif

    @if($studies->isNotEmpty())
        <h2>{{ __('Education', [], $locale) }}</h2>
        @foreach($studies as $study)
            <p><strong>{{ $study['institution'] }}</strong>@if(filled($study['location'])) – {{ $study['location'] }}@endif</p>
            <p><em>{{ $study['line'] }}</em></p>
        @endforeach
    @endif
</body>
</html>
