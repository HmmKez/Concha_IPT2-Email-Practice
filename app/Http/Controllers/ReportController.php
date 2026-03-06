<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function monthly(Request $request)
    {
        $year = $request->year;
        $month = $request->month;

        [$report, $totalDisbursement, $totalPayment] =
            $this->generateReportData($year, $month);

        return view('reports.monthly', compact(
            'report',
            'year',
            'month',
            'totalDisbursement',
            'totalPayment'
        ));
    }

    public function monthlyPdf(Request $request)
    {
        $year = $request->year;
        $month = $request->month;

        if (!$year || !$month) {
            return redirect()->back()
                ->with('error', 'Please select year and month.');
        }

        [$report, $totalDisbursement, $totalPayment] =
            $this->generateReportData($year, $month);

        $monthName = Carbon::createFromDate($year, (int) $month, 1)->format('F');

        $pdf = Pdf::loadView('reports.monthly-pdf', compact(
            'report',
            'year',
            'month',
            'monthName',
            'totalDisbursement',
            'totalPayment'
        ))->setPaper('a4', 'portrait');

        return $pdf->download("Monthly_Report_{$monthName}_{$year}.pdf");
    }

    /**
     * Reusable Report Builder
     */
    private function generateReportData($year, $month)
    {
        $report = collect();
        $totalDisbursement = 0;
        $totalPayment = 0;

        if ($year && $month) {
            $transactions = Transaction::with('account.customer')
                ->whereYear('transaction_date', $year)
                ->whereMonth('transaction_date', $month)
                ->get();

            $report = $transactions
                ->groupBy('account_id')
                ->map(function ($accountTransactions) {

                    $account = $accountTransactions->first()->account;

                    $disbursement = $accountTransactions
                        ->where('type', 'disbursement')
                        ->sum('amount');

                    $payment = $accountTransactions
                        ->where('type', 'payment')
                        ->sum('amount');

                    return [
                        'client_name' => $account->customer->name,
                        'account_number' => $account->account_number,
                        'disbursement' => $disbursement,
                        'payment' => $payment
                    ];
                })
                ->values();

            $totalDisbursement = $report->sum('disbursement');
            $totalPayment = $report->sum('payment');
        }

        return [$report, $totalDisbursement, $totalPayment];
    }
}