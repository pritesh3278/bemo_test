<?php

namespace App\Jobs;

use App\Models\Ticket;
use App\Services\TicketClassifier;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ClassifyTicket implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Ticket $ticket) {}

    public function handle(TicketClassifier $classifier): void
    {
        // Only update category if it hasn't been manually changed
        $currentCategory = $this->ticket->category;
        $isManuallySet = $this->ticket->wasChanged('category') || $this->ticket->getOriginal('category') !== null;
        
        $classification = $classifier->classify(
            $this->ticket->subject,
            $this->ticket->body
        );
        
        $updateData = [
            'explanation' => $classification['explanation'],
            'confidence' => $classification['confidence'],
        ];
        
        // Only update category if it wasn't manually set
        if (!$isManuallySet) {
            $updateData['category'] = $classification['category'];
        }
        
        $this->ticket->update($updateData);
    }
}