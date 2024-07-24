<?php

namespace App\Observers;

use App\Models\Quote;
use App\Services\EmailService;
use Illuminate\Support\Facades\Log;

class QuoteObserver
{
    /**
     * Handle the Quote "created" event.
     */
    public function created(Quote $quote): void
    {
    }

    /**
     * Handle the Quote "updated" event.
     */
    public function updated(Quote $quote): void
    {
        if (
            $quote && $quote->is_published &&
            $quote->isDirty('is_published')
        ) {
            try {
                $emailService = new EmailService();
                $emailService->sendQuoteEmail($quote, "quote-created");
            } catch (\Throwable $th) {
                Log::error('Error in sending quote email: ' .  $th->getMessage());
            }
        }
    }

    /**
     * Handle the Quote "deleted" event.
     */
    public function deleted(Quote $quote): void
    {
        //
    }

    /**
     * Handle the Quote "restored" event.
     */
    public function restored(Quote $quote): void
    {
        //
    }

    /**
     * Handle the Quote "force deleted" event.
     */
    public function forceDeleted(Quote $quote): void
    {
        //
    }
}
