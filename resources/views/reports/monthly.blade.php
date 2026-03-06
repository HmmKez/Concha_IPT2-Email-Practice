<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Monthly Transaction Report
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            <!-- Report Card -->
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 mb-6">
                <form method="GET" action="{{ route('reports.monthly') }}" class="flex gap-4">

                    <select name="year" required class="rounded-md border-gray-300">
                        <option value="">Select Year</option>
                        @for($y = date('Y'); $y >= 2020; $y--)
                            <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>
                                {{ $y }}
                            </option>
                        @endfor
                    </select>

                    <select name="month" required class="rounded-md border-gray-300">
                        <option value="">Select Month</option>
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                                {{ date('F', mktime(0,0,0,$m,1)) }}
                            </option>
                        @endfor
                    </select>

                    <button type="submit"
                        class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">
                        Generate
                    </button>
                        @if($year && $month)
                            <a href="{{ route('reports.monthly.pdf', ['year' => $year, 'month' => $month]) }}"
                            class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                                Download PDF
                            </a>
                        @endif
                </form>
            </div>

            @if($report->count() > 0)
            <!-- Report Table -->
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left">Client Name</th>
                                <th class="px-6 py-3 text-left">Account No.</th>
                                <th class="px-6 py-3 text-right">Disbursements</th>
                                <th class="px-6 py-3 text-right">Payments</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($report as $row)
                                <tr>
                                    <td class="px-6 py-4">{{ $row['client_name'] }}</td>
                                    <td class="px-6 py-4">{{ $row['account_number'] }}</td>
                                    <td class="px-6 py-4 text-right">
                                        ₱{{ number_format($row['disbursement'], 2) }}
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        ₱{{ number_format($row['payment'], 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                        <tfoot>
                            <tr class="font-bold border-t">
                                <td colspan="2" class="px-6 py-4 text-right">TOTAL</td>
                                <td class="px-6 py-4 text-right">
                                    ₱{{ number_format($totalDisbursement, 2) }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    ₱{{ number_format($totalPayment, 2) }}
                                </td>
                            </tr>
                        </tfoot>

                    </table>
                </div>
            </div>
            @endif

        </div>
    </div>
</x-app-layout>