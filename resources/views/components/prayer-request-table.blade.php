<div class="mt-4 overflow-x-auto">
    <table {{ $attributes->merge(['class' => 'prayer-table stats-table w-full border border-[#c4962c] bg-[#fffdf8] text-left']) }}>
        <thead>
            <tr class="border-b border-[#c9bda8]">
                <th class="px-3 py-2 font-normal">For</th>
                <th class="px-3 py-2 font-normal">Why</th>
                <th class="px-3 py-2 font-normal">Praying for</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($prayerRequests as $prayerRequest)
                <tr class="prayer-row-{{ $loop->index % 5 }} {{ $loop->last ? '' : 'border-b border-[#c9bda8]' }}">
                    <td class="px-3 py-2">
                        <a href="{{ route('prayer-requests.show', $prayerRequest) }}">{{ $prayerRequest->subjectName() }}</a>
                        @if ($prayerRequest->deathDateLabel())
                            <span class="prayer-death">{{ $prayerRequest->deathDateLabel() }}</span>
                        @endif
                    </td>
                    <td class="px-3 py-2">{{ $prayerRequest->needLabel() }}</td>
                    <td class="px-3 py-2">{{ $prayerRequest->intentionPhrase() }}</td>
                </tr>
            @empty
                <tr>
                    <td class="px-3 py-2" colspan="3">No public prayer requests are waiting at this time.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
