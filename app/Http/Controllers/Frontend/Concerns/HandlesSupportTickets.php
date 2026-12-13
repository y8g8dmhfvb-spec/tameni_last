<?php

namespace App\Http\Controllers\Frontend\Concerns;

use App\Models\SupportTicket;
use Illuminate\Support\Facades\Log;

trait HandlesSupportTickets
{
    /**
     * Centralized error handler and support ticket creation.
     */
    protected function supportTicketSave(\Throwable $th, string $functionName)
    {
        Log::error("Error in {$functionName}.", [
            'exception' => get_class($th),
            'message' => $th->getMessage(),
            'line' => $th->getLine(),
        ]);

        $ticket = SupportTicket::firstOrCreate([
            'error_location' => $th->getFile(),
            'error_description' => $th->getMessage(),
            'function_name' => $functionName,
            'error_line' => $th->getLine(),
        ]);

        return view('errors.support_tickets', [
            'th' => $th,
            'function_name' => $functionName,
            'end_error_ticket' => $ticket,
        ]);
    }
}
