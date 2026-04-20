{{-- resources/views/messages/conversation.blade.php --}}
{{-- Két felhasználó közötti chat ablak egy adott hirdetéshez --}}

@extends('layout')

@section('title', 'Beszélgetés - Dealr')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            {{-- Vissza gomb --}}
            <div class="mb-3">
                <a href="{{ route('messages.index') }}" class="btn btn-outline-secondary btn-sm mb-2">
                    ← Vissza az üzenetekhez
                </a>
            </div>

            {{-- A hirdetés rövid összefoglalója a chat tetején --}}
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-2">
                            @if($ad->mainImage)
                                <img src="{{ asset('storage/' . $ad->mainImage->image_path) }}" class="img-fluid rounded conversation-ad-thumb" alt="{{ $ad->title }}">
                            @endif
                        </div>
                        <div class="col-md-7">
                            <h6 class="mb-1">{{ $ad->title }}</h6>
                            <p class="mb-0 text-primary fw-bold">{{ number_format($ad->price, 0, ',', ' ') }} Ft</p>
                        </div>
                        <div class="col-md-3 text-end">
                            <a href="{{ route('ad.show', $ad->ad_id) }}" class="btn btn-sm btn-outline-primary">Hirdetés megtekintése</a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- A másik felhasználó neve és városa --}}
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body py-2">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="text-primary" viewBox="0 0 16 16">
                                <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                                <path d="M2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2zm12 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1v-1c0-1-1-4-6-4s-6 3-6 4v1a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h12z"/>
                            </svg>
                        </div>
                        <div>
                            <h6 class="mb-0">{{ $otherUser->username }}</h6>
                            <small class="text-muted">{{ $otherUser->city }}</small>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Üzenetlista --}}
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body message-scroll-container" id="messageContainer">
                    @if($messages->count() > 0)
                        @foreach($messages as $message)
                            {{-- A saját üzenetek jobbra, a másik félé balra igazítva --}}
                            <div class="mb-3 {{ $message->sender_id === Auth::id() ? 'text-end' : '' }}">
                                <div class="d-inline-block message-bubble-wrap">
                                    <div class="p-3 message-bubble {{ $message->sender_id === Auth::id() ? 'bg-primary text-white message-bubble-sent' : 'bg-light message-bubble-received' }}">
                                        <p class="mb-1 message-text">{{ $message->message_text }}</p>
                                        <small class="{{ $message->sender_id === Auth::id() ? 'text-white-50' : 'text-muted' }}">
                                            {{ $message->created_at->format('H:i') }}
                                            {{-- Olvasási nyugta (pipák) a saját üzeneteknél --}}
                                            @if($message->sender_id === Auth::id())
                                                {{ $message->is_read ? '✓✓' : '✓' }}
                                            @endif
                                        </small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center py-5">
                            <p class="text-muted">Még nincs üzenet. Kezdd el a beszélgetést!</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Üzenet küldő mező --}}
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="{{ route('messages.send', ['adId' => $ad->ad_id, 'receiverId' => $otherUser->user_id]) }}" method="POST" id="messageForm">
                        @csrf
                        <div class="input-group">
                            <textarea
                                class="form-control @error('message_text') is-invalid @enderror"
                                name="message_text"
                                id="messageText"
                                rows="2"
                                placeholder="Írj üzenetet... (Enter = küldés, Shift+Enter = új sor)"
                                maxlength="1000"
                                required
                            ></textarea>
                        </div>
                        @error('message_text')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
// ── Chat oldal JavaScript ─────────────────────────────────────────────────────

// LocalStorage kulcsok (egyedi minden hirdetés+user párhoz)
const draftKey  = 'draft_{{ $ad->ad_id }}_{{ $otherUser->user_id }}';
const scrollKey = 'scroll_{{ $ad->ad_id }}_{{ $otherUser->user_id }}';

const input     = document.getElementById('messageText');
const container = document.getElementById('messageContainer');
const form      = document.getElementById('messageForm');

let isSubmitting = false;

// Oldal betöltésekor: visszatölti a mentett piszkozatot és scroll pozíciót
window.addEventListener('DOMContentLoaded', () => {
    const draft = localStorage.getItem(draftKey);
    if (draft && input) input.value = draft;

    const savedScroll = sessionStorage.getItem(scrollKey);
    if (container) {
        // Ha van mentett scroll pozíció, visszaállítjuk, különben az aljára görgetünk
        container.scrollTop = savedScroll ? parseInt(savedScroll) : container.scrollHeight;
    }
});

// Scroll pozíció mentése görgetéskor
container?.addEventListener('scroll', () => {
    sessionStorage.setItem(scrollKey, container.scrollTop);
});

// Piszkozat mentése gépelés közben (500ms késleltetéssel)
let saveTimeout;
input?.addEventListener('input', () => {
    clearTimeout(saveTimeout);
    saveTimeout = setTimeout(() => {
        const text = input.value.trim();
        text.length > 0
            ? localStorage.setItem(draftKey, text)
            : localStorage.removeItem(draftKey);
    }, 500);
});

// Küldéskor töröljük a piszkozatot és a mentett scroll pozíciót
form?.addEventListener('submit', () => {
    isSubmitting = true;
    localStorage.removeItem(draftKey);
    sessionStorage.removeItem(scrollKey);
    if (input) input.value = '';
});

// Enter = küldés, Shift+Enter = új sor
input?.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' && !e.shiftKey && input.value.trim().length > 0) {
        e.preventDefault();
        isSubmitting = true;
        localStorage.removeItem(draftKey);
        sessionStorage.removeItem(scrollKey);
        form.submit();
    }
});

// Auto-frissítés 5 másodpercenként, de csak ha a felhasználó nem gépel
let isTyping = false;
let lastTyped = 0;

input?.addEventListener('input', () => {
    isTyping = true;
    lastTyped = Date.now();
    setTimeout(() => { if (Date.now() - lastTyped >= 3000) isTyping = false; }, 3000);
});

setInterval(() => {
    if (isSubmitting || isTyping || document.activeElement === input) return;
    sessionStorage.setItem(scrollKey, container?.scrollTop ?? 0);
    location.reload();
}, 5000);

// Figyelmeztetés, ha mentetlen szöveggel lép ki
window.addEventListener('beforeunload', (e) => {
    if (!isSubmitting && input?.value.trim().length > 0) {
        sessionStorage.setItem(scrollKey, container?.scrollTop ?? 0);
        e.preventDefault();
        e.returnValue = '';
    }
});
</script>
@endsection
