<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Performans Analizi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <div class="bg-white p-6 rounded-lg shadow-lg border-t-4 border-indigo-500">
                    <h3 class="text-lg font-bold mb-4">Yeni Hesabat</h3>
                    <form action="{{ route('report.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Tarix</label>
                            <input type="date" name="date" class="w-full border rounded-md p-2" required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Reklam Xərci (AZN)</label>
                            <input type="number" step="0.01" min="0" name="ad_spend" class="w-full border rounded-md p-2" placeholder="0.00" required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Ümumi Gəlir (AZN)</label>
                            <input type="number" step="0.01" min="0" name="income" class="w-full border rounded-md p-2" placeholder="0.00" required>                        </div>
                        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded transition">
                            Yadda Saxla
                        </button>
                    </form>
                </div>

                <div class="md:col-span-2 bg-white p-6 rounded-lg shadow-lg">
                    <h3 class="text-lg font-bold mb-4">Gəlir və Xərc Trendi</h3>
                    <canvas id="businessChart" style="max-height: 300px;"></canvas>
                </div>

                <div class="md:col-span-3 bg-white p-6 rounded-lg shadow-lg overflow-x-auto">
                    <h3 class="text-lg font-bold mb-4">Hesabatlar Listi</h3>
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100 font-semibold uppercase text-xs">
                                <th class="p-3 border">Tarix</th>
                                <th class="p-3 border">Xərc</th>
                                <th class="p-3 border">Gəlir</th>
                                <th class="p-3 border">Mənfəət</th>
                                <th class="p-3 border">ROI %</th>
                                <th class="p-3 border">Vəziyyət</th>
                                <th class="p-3 border text-center">Əməliyyat</th> </tr>
                        </thead>
                        <tbody>
                            @foreach($reports as $report)
                                @php
                                    $profit = $report->income - $report->ad_spend;
                                    $roi = $report->ad_spend > 0 ? ($profit / $report->ad_spend) * 100 : 0;
                                @endphp
                                <tr class="hover:bg-gray-50 text-sm border-b">
                                    <td class="p-3 border">{{ $report->date }}</td>
                                    <td class="p-3 border text-red-600 font-semibold">{{ number_format($report->ad_spend, 2) }}</td>
                                    <td class="p-3 border text-green-600 font-semibold">{{ number_format($report->income, 2) }}</td>
                                    <td class="p-3 border font-bold {{ $profit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ number_format($profit, 2) }} AZN
                                    </td>
                                    <td class="p-3 border">{{ number_format($roi, 1) }}%</td>
                                    <td class="p-3 border text-center">
                                        <span class="px-2 py-1 rounded text-xs font-bold {{ $profit >= 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $profit >= 0 ? 'QAZANCLI' : 'ZƏRƏR' }}
                                        </span>
                                    </td>
                                    <td class="p-3 border text-center">
                                        <form action="{{ route('report.destroy', $report) }}" method="POST" onsubmit="return confirm('Həqiqətən silmək istəyirsiniz?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 font-bold underline">
                                                Sil
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('businessChart').getContext('2d');
        const reports = @json($reports);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: reports.map(r => r.date),
                datasets: [
                    {
                        label: 'Gəlir',
                        data: reports.map(r => r.income),
                        borderColor: '#10b981',
                        fill: false,
                        tension: 0.1
                    },
                    {
                        label: 'Xərc',
                        data: reports.map(r => r.ad_spend),
                        borderColor: '#ef4444',
                        fill: false,
                        tension: 0.1
                    }
                ]
            }
        });
    </script>
</x-app-layout>