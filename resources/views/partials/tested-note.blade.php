@php($note = \App\Support\SiteData::testedNote($tool['slug']))
@if ($note)
    <h2 id="tested">We tested it</h2>
    <p class="text-sm text-muted">Tested on the live site on <time datetime="{{ $note['tested'] }}">{{ \Illuminate\Support\Carbon::parse($note['tested'])->isoFormat('LL') }}</time>, {{ $note['with'] ?? 'with sample files we made for the test' }}.</p>
    @foreach ($note['paragraphs'] as $paragraph)
        <p>{{ $paragraph }}</p>
    @endforeach
    @if (! empty($note['table']))
        <div class="table-wrap">
            <table class="compare-table">
                <thead><tr>@foreach ($note['table']['headers'] as $h)<th scope="col">{{ $h }}</th>@endforeach</tr></thead>
                <tbody>
                    @foreach ($note['table']['rows'] as $row)
                        <tr>@foreach ($row as $i => $cell)@if ($i === 0)<th scope="row">{{ $cell }}</th>@else<td>{{ $cell }}</td>@endif @endforeach</tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
    @foreach ($note['sections'] ?? [] as $section)
        <h3>{{ $section['heading'] }}</h3>
        @foreach ($section['paragraphs'] ?? [] as $paragraph)
            <p>{{ $paragraph }}</p>
        @endforeach
        @if (! empty($section['table']))
            <div class="table-wrap">
                <table class="compare-table">
                    <thead><tr>@foreach ($section['table']['headers'] as $h)<th scope="col">{{ $h }}</th>@endforeach</tr></thead>
                    <tbody>
                        @foreach ($section['table']['rows'] as $row)
                            <tr>@foreach ($row as $i => $cell)@if ($i === 0)<th scope="row">{{ $cell }}</th>@else<td>{{ $cell }}</td>@endif @endforeach</tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
        @if (! empty($section['list']))
            <ul>
                @foreach ($section['list'] as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
        @endif
    @endforeach
    @if (! empty($note['limits']))
        <h3>Limits</h3>
        <ul>
            @foreach ($note['limits'] as $limit)
                <li>{{ $limit }}</li>
            @endforeach
        </ul>
    @endif
@endif
