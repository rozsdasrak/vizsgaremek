<?php
// app/Http/Controllers/MessageController.php

namespace App\Http\Controllers;

use App\Models\Ad;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    /**
     * Display all conversations for the authenticated user.
     */
    public function index()
    {
        $currentUserId = Auth::id();

        $latestMessages = Message::with(['ad.mainImage', 'sender', 'receiver'])
            ->forUser($currentUserId)
            ->whereNull('deleted_at')
            ->orderByDesc('created_at')
            ->get()
            ->groupBy(function (Message $message) {
                $participants = [$message->sender_id, $message->receiver_id];
                sort($participants);

                return $message->ad_id . ':' . $participants[0] . ':' . $participants[1];
            })
            ->map(fn ($group) => $group->first())
            ->values()
            ->sortByDesc('created_at')
            ->values();

        $unreadCounts = Message::query()
            ->selectRaw('ad_id, sender_id, COUNT(*) as unread_count')
            ->where('receiver_id', $currentUserId)
            ->where('is_read', false)
            ->whereNull('deleted_at')
            ->groupBy('ad_id', 'sender_id')
            ->get()
            ->keyBy(fn ($row) => $row->ad_id . ':' . $row->sender_id);

        $conversationsData = $latestMessages
            ->map(function (Message $message) use ($currentUserId, $unreadCounts) {
                $otherUser = $message->sender_id === $currentUserId
                    ? $message->receiver
                    : $message->sender;

                if (!$message->ad || !$otherUser) {
                    return null;
                }

                $unreadKey = $message->ad_id . ':' . $otherUser->user_id;
                $unreadCount = (int) optional($unreadCounts->get($unreadKey))->unread_count;

                return [
                    'ad' => $message->ad,
                    'other_user' => $otherUser,
                    'last_message' => $message,
                    'last_message_at' => $message->created_at,
                    'unread_count' => $unreadCount,
                ];
            })
            ->filter()
            ->values();

        return view('messages.index', compact('conversationsData'));
    }

    /**
     * Display conversation with a specific user about a specific ad.
     */
    public function conversation($adId, $userId)
    {
        $currentUserId = Auth::id();

        if ((int) $currentUserId === (int) $userId) {
            return redirect()
                ->route('messages.index')
                ->withErrors(['error' => 'Nem küldhetsz üzenetet magadnak!']);
        }

        $ad = Ad::with(['mainImage', 'user'])->findOrFail($adId);
        $otherUser = User::findOrFail($userId);

        $messages = $this->conversationQuery($adId, $currentUserId, $userId)
            ->with(['sender', 'receiver'])
            ->orderBy('created_at')
            ->get();

        Message::where('ad_id', $adId)
            ->where('sender_id', $userId)
            ->where('receiver_id', $currentUserId)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return view('messages.conversation', compact('ad', 'otherUser', 'messages'));
    }

    /**
     * Send a new message.
     */
    public function send(Request $request, $adId, $receiverId)
    {
        $request->validate([
            'message_text' => 'required|string|min:1|max:1000',
        ], [
            'message_text.required' => 'Az üzenet nem lehet üres!',
            'message_text.max' => 'Az üzenet maximum 1000 karakter lehet!',
        ]);

        $senderId = Auth::id();
        $receiverId = (int) $receiverId;

        if ($senderId === $receiverId) {
            return back()->withErrors(['error' => 'Nem küldhetsz üzenetet magadnak!']);
        }

        $ad = Ad::with('user')->findOrFail($adId);
        User::findOrFail($receiverId);

        $adOwnerId = (int) $ad->user_id;
        $hasExistingConversation = $this->conversationQuery($adId, $senderId, $receiverId)->exists();

        if (
            !$hasExistingConversation
            && $senderId !== $adOwnerId
            && $receiverId !== $adOwnerId
        ) {
            return back()->withErrors(['error' => 'Ehhez a beszélgetéshez nincs jogosultságod.']);
        }

        Message::create([
            'ad_id' => $adId,
            'sender_id' => $senderId,
            'receiver_id' => $receiverId,
            'message_text' => trim($request->message_text),
        ]);

        return back()->with('siker', 'Üzenet elküldve!');
    }

    /**
     * Mark message as read.
     */
    public function markAsRead($messageId)
    {
        $message = Message::findOrFail($messageId);

        if ($message->receiver_id !== Auth::id()) {
            abort(403, 'Nincs jogosultságod!');
        }

        $message->markAsRead();

        return response()->json(['success' => true]);
    }

    /**
     * Base query for messages between two users for one ad.
     */
    private function conversationQuery(int $adId, int $firstUserId, int $secondUserId)
    {
        return Message::where('ad_id', $adId)
            ->where(function ($query) use ($firstUserId, $secondUserId) {
                $query
                    ->where(function ($innerQuery) use ($firstUserId, $secondUserId) {
                        $innerQuery
                            ->where('sender_id', $firstUserId)
                            ->where('receiver_id', $secondUserId);
                    })
                    ->orWhere(function ($innerQuery) use ($firstUserId, $secondUserId) {
                        $innerQuery
                            ->where('sender_id', $secondUserId)
                            ->where('receiver_id', $firstUserId);
                    });
            });
    }
}
