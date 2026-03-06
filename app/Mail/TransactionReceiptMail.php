<?php

namespace App\Mail;

use App\Models\Transaction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TransactionReceiptMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $transaction;

    public function __construct(Transaction $transaction)
    {
        // Ensure relationships are loaded
        $transaction->load('account.customer');

        $this->transaction = $transaction;
    }

    public function build()
    {
        return $this->subject('Your Transaction Receipt')
                    ->markdown('emails.transactions.receipt')
                    ->with([
                        'transaction' => $this->transaction,
                        'account' => $this->transaction->account,
                        'customer' => $this->transaction->account->customer,
                    ]);
    }
}