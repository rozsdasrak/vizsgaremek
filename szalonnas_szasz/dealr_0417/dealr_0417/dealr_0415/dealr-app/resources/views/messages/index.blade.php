{{-- resources/views/messages/index.blade.php --}}

@extends('layout')

@section('title', 'Üzenetek - Dealr')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold text-gradient mb-0">Üzenetek</h2>
                <a href="{{ route('profile') }}" class="btn btn-outline-secondary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="me-2" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                    </svg>
                    Vissza a profilhoz
                </a>
            </div>

            @if($conversationsData->count() > 0)
                <div class="card border-0 shadow-sm">
                    <div class="list-group list-group-flush">
                        @foreach($conversationsData as $conversation)
                        <a href="{{ route('messages.conversation', ['adId' => $conversation['ad']->ad_id, 'userId' => $conversation['other_user']->user_id]) }}" class="list-group-item list-group-item-action">
                            <div class="row align-items-center">
                                <div class="col-md-2">
                                    @if($conversation['ad']->mainImage)
                                        <img src="{{ asset('storage/' . $conversation['ad']->mainImage->image_path) }}" class="img-fluid rounded thumb-80" alt="{{ $conversation['ad']->title }}">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center placeholder-80">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="text-muted" viewBox="0 0 16 16">
                                                <path d="M6.002 5.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/>
                                                <path d="M2.002 1a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2h-12zm12 1a1 1 0 0 1 1 1v6.5l-3.777-1.947a.5.5 0 0 0-.577.093l-3.71 3.71-2.66-1.772a.5.5 0 0 0-.63.062L1.002 12V3a1 1 0 0 1 1-1h12z"/>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-7">
                                    <h6 class="mb-1">{{ $conversation['ad']->title }}</h6>
                                    <p class="mb-1 text-muted small">
                                        <strong>{{ $conversation['other_user']->username }}</strong>
                                    </p>
                                    @if($conversation['last_message'])
                                        <p class="mb-0 text-muted small text-truncate">
                                            {{ $conversation['last_message']->sender_id === Auth::id() ? 'Te: ' : '' }}
                                            {{ Str::limit($conversation['last_message']->message_text, 50) }}
                                        </p>
                                    @endif
                                </div>
                                <div class="col-md-3 text-md-end">
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($conversation['last_message_at'])->diffForHumans() }}</small>
                                    @if($conversation['unread_count'] > 0)
                                        <br>
                                        <span class="badge bg-danger rounded-pill mt-1">{{ $conversation['unread_count'] }} új</span>
                                    @endif
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor" class="text-muted mb-3" viewBox="0 0 16 16">
                            <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4Zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1H2Zm13 2.383-4.708 2.825L15 11.105V5.383Zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741ZM1 11.105l4.708-2.897L1 5.383v5.722Z"/>
                        </svg>
                        <h5 class="text-muted">Még nincs üzeneted</h5>
                        <p class="text-muted">Kezdj el beszélgetni a hirdetőkkel!</p>
                        <a href="{{ route('home') }}" class="btn btn-primary">Hirdetések böngészése</a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
