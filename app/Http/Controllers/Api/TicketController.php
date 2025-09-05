<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Services\TicketClassifier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Ticket::query();
        
        // Apply filters
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        
        if ($request->has('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }
        
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")
                  ->orWhere('body', 'like', "%{$search}%");
            });
        }
        
        // Paginate results
        $perPage = $request->get('per_page', 10);
        $tickets = $query->orderBy('created_at', 'desc')->paginate($perPage);
        
        return response()->json($tickets);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
        ]);
        
        $ticket = Ticket::create($validated);
        
        return response()->json($ticket, 201);
    }

    public function show(Ticket $ticket): JsonResponse
    {
        return response()->json($ticket);
    }

    public function update(Request $request, Ticket $ticket): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'sometimes|in:open,pending,resolved',
            'category' => 'sometimes|string|max:255',
            'note' => 'sometimes|string|nullable',
        ]);
        
        $ticket->update($validated);
        
        return response()->json($ticket);
    }

    public function classify(Ticket $ticket, TicketClassifier $classifier): JsonResponse
    {
        // If classification is disabled, return mock data
        if (!config('services.openai.classify_enabled', false)) {
            $categories = ['billing', 'technical', 'sales', 'general'];
            $ticket->update([
                'category' => $categories[array_rand($categories)],
                'explanation' => 'Mock classification - AI disabled',
                'confidence' => rand(70, 99) / 100,
            ]);
            
            return response()->json($ticket);
        }
        
        // Dispatch classification job
        dispatch(new \App\Jobs\ClassifyTicket($ticket, $classifier));
        
        return response()->json(['message' => 'Classification job queued']);
    }
}