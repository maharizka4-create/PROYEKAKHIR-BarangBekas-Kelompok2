<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ChatController extends Controller
{
    // Menampilkan daftar percakapan
    public function index(): View
    {
        $userId = auth()->id();

        $conversations = Conversation::with([
            'product',
            'buyer',
            'seller',
            'messages' => function ($query) {
                $query->latest()->limit(1);
            }
        ])
        ->where(function ($query) use ($userId) {
            $query->where('buyer_id', $userId)
                  ->orWhere('seller_id', $userId);
        })
        ->orderByDesc('updated_at')
        ->get();

        return view('chat.index', compact('conversations'));
    }

    // Memulai percakapan dari halaman produk
    public function start(Product $product): RedirectResponse
    {
        $userId = auth()->id();

        if ((int) $product->user_id === (int) $userId) {
            return back()->with(
                'error',
                'Kamu tidak bisa chat dengan diri sendiri.'
            );
        }

        $conversation = Conversation::firstOrCreate([
            'product_id' => $product->id,
            'buyer_id' => $userId,
            'seller_id' => $product->user_id,
        ]);

        return redirect()->route(
            'user.chat.show',
            $conversation
        );
    }

    // Membuka percakapan
    public function show(Conversation $conversation): View
    {
        $userId = auth()->id();

        abort_unless(
            in_array($userId, [
                $conversation->buyer_id,
                $conversation->seller_id
            ]),
            403
        );

        $conversation->messages()
            ->where('sender_id', '!=', $userId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $conversation->load([
            'product',
            'buyer',
            'seller',
            'messages.sender'
        ]);

        return view('chat.show', compact('conversation'));
    }

    // Mengirim pesan
    public function send(
        Request $request,
        Conversation $conversation
    ): RedirectResponse {
        $userId = auth()->id();

        abort_unless(
            in_array($userId, [
                $conversation->buyer_id,
                $conversation->seller_id
            ]),
            403
        );

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
        ]);

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $userId,
            'body' => $validated['body'],
        ]);

        $conversation->touch();

        return redirect()
            ->route('user.chat.show', $conversation)
            ->with('success', 'Pesan berhasil dikirim.');
    }
}
