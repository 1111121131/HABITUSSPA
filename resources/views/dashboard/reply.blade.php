@extends('layouts.admin')

@section('title', 'Responder consulta | HABITUSSPA')

@push('styles')
<style>
  body {
    background: #f6f1ea;
  }
  .reply-container {
    max-width: 1100px;
    margin: 0 auto;
    padding: 40px 2rem 60px;
  }
  .reply-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    color: #3e230f;
    font-weight: 600;
    margin-bottom: 20px;
  }
  .reply-back::before {
    content: '←';
    font-size: 1.1rem;
  }
  .reply-heading h1 {
    margin: 0;
    font-size: 2rem;
    color: #3e230f;
  }
  .reply-heading p {
    margin: 8px 0 0 0;
    color: rgba(62, 35, 15, 0.7);
  }
  .reply-layout {
    margin-top: 30px;
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 26px;
  }
  .reply-card {
    background: #fff;
    border-radius: 22px;
    padding: 28px;
    box-shadow: 0 22px 45px rgba(62, 35, 15, 0.12);
    border: 1px solid rgba(62, 35, 15, 0.08);
  }
  .reply-card h2,
  .reply-card h3 {
    margin: 0 0 18px 0;
    color: #3e230f;
  }
  .reply-field {
    margin-bottom: 20px;
  }
  .reply-field label {
    display: block;
    font-weight: 600;
    margin-bottom: 6px;
    color: #3e230f;
  }
  .reply-input,
  .reply-textarea {
    width: 95%;
    border-radius: 16px;
    border: 1px solid rgba(62, 35, 15, 0.25);
    padding: 12px 16px;
    font-size: 1rem;
    font-family: inherit;
    color: #3e230f;
    background: rgba(62, 35, 15, 0.02);
  }
  .reply-textarea {
    min-height: 240px;
    resize: vertical;
  }
  .reply-error {
    margin-top: 6px;
    font-size: 0.85rem;
    color: #b45309;
  }
  .reply-alert {
    margin-bottom: 20px;
    padding: 12px 16px;
    border-radius: 14px;
    background: rgba(178, 83, 9, 0.1);
    border: 1px solid rgba(178, 83, 9, 0.2);
    color: #702f06;
    font-weight: 600;
  }
  .reply-submit {
    display: inline-flex;
    padding: 12px 28px;
    border-radius: 999px;
    border: none;
    background: #3e230f;
    color: #fff;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: background 0.2s ease, transform 0.15s ease;
  }
  .reply-submit:hover {
    background: #2b1607;
  }
  .reply-submit:active {
    transform: translateY(1px);
  }
  .reply-sidebar p {
    margin: 6px 0;
    color: rgba(62, 35, 15, 0.8);
    font-size: 0.95rem;
  }
  .reply-chips {
    margin-top: 14px;
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
  }
  .reply-chip {
    padding: 6px 12px;
    border-radius: 999px;
    background: rgba(62, 35, 15, 0.08);
    color: #3e230f;
    font-size: 0.85rem;
    font-weight: 600;
  }
  .reply-original {
    margin-top: 22px;
    padding: 18px;
    border-radius: 18px;
    background: rgba(62, 35, 15, 0.04);
    font-size: 0.92rem;
    color: rgba(62, 35, 15, 0.9);
    line-height: 1.6;
    white-space: pre-wrap;
  }
  .reply-history-card {
    margin-top: 30px;
  }
  .reply-history-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin: 0;
    padding: 0;
  }
  .reply-history-item {
    border: 1px solid rgba(62, 35, 15, 0.12);
    border-radius: 18px;
    background: rgba(62, 35, 15, 0.02);
    overflow: hidden;
  }
  .reply-history-item summary {
    cursor: pointer;
    padding: 18px;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 6px;
    font-weight: 600;
    color: #3e230f;
    position: relative;
    padding-right: 44px;
  }
  .reply-history-item summary::-webkit-details-marker {
    display: none;
  }
  .reply-history-item summary::after {
    content: '▾';
    position: absolute;
    right: 18px;
    top: 20px;
    font-size: 1rem;
    color: rgba(62, 35, 15, 0.7);
    transition: transform 0.2s ease;
  }
  .reply-history-item[open] summary::after {
    transform: rotate(180deg);
  }
  .reply-history-subject {
    font-size: 1rem;
  }
  .reply-history-date,
  .reply-history-recipient {
    font-size: 0.85rem;
    color: rgba(62, 35, 15, 0.7);
  }
  .reply-history-message {
    padding: 0 18px 20px;
    font-size: 0.92rem;
    color: rgba(62, 35, 15, 0.9);
    line-height: 1.6;
    white-space: pre-wrap;
  }
  .reply-history-empty {
    margin: 0;
    color: rgba(62, 35, 15, 0.65);
    font-size: 0.95rem;
  }
  @media (max-width: 960px) {
    .reply-layout {
      grid-template-columns: 1fr;
    }
  }
  @media (max-width: 640px) {
    .reply-container {
      padding: 32px 16px 48px;
    }
    .reply-heading h1 {
      font-size: 1.6rem;
    }
  }
</style>
@endpush

@section('content')
  @php
    $prefilledSubject = old('subject', $defaultSubject);
    $prefilledMessage = old('message', $defaultBody);
    $previousReplies = $previousReplies ?? collect();
  @endphp
  <div class="reply-container">
    <a class="reply-back" href="{{ route('dashboard') }}">Volver</a>

    <div class="reply-heading">
      <h1>Responder consulta</h1>
      <p>Envía una respuesta desde tu plantilla y guarda el seguimiento directamente desde el panel.</p>
    </div>

    <div class="reply-layout">
      <div class="reply-card">
        <h2>Mensaje para {{ $consultation->name }}</h2>
        @error('send')
          <div class="reply-alert">{{ $message }}</div>
        @enderror
        <form method="POST" action="{{ route('dashboard.consultations.reply.send', $consultation) }}">
          @csrf
          <div class="reply-field">
            <label for="subject">Asunto</label>
            <input
              id="subject"
              type="text"
              name="subject"
              class="reply-input"
              value="{{ $prefilledSubject }}"
              required
            >
            @error('subject')
              <p class="reply-error">{{ $message }}</p>
            @enderror
          </div>

          <div class="reply-field">
            <label for="message">Mensaje</label>
            <textarea
              id="message"
              name="message"
              class="reply-textarea"
              required>{{ $prefilledMessage }}</textarea>
            @error('message')
              <p class="reply-error">{{ $message }}</p>
            @enderror
          </div>

          <button type="submit" class="reply-submit">Enviar correo</button>
        </form>
      </div>

      <div class="reply-card reply-sidebar">
        <h3>Detalles de la solicitud</h3>
        <p><strong>Nombre:</strong> {{ $consultation->name }}</p>
        <p><strong>Correo:</strong> <a href="mailto:{{ $consultation->email }}">{{ $consultation->email }}</a></p>
        <p><strong>Teléfono:</strong> {{ $consultation->phone ?: 'Sin teléfono' }}</p>
        <p><strong>Comuna:</strong> {{ $consultation->comuna ?: 'No indicada' }}</p>

        @if ($consultation->services->isNotEmpty())
          <div class="reply-chips">
            @foreach ($consultation->services as $service)
              <span class="reply-chip">{{ $service->name }}</span>
            @endforeach
          </div>
        @endif

        <div class="reply-original">
          {{ $consultation->message }}
        </div>
      </div>
    </div>

    <div class="reply-history-card reply-card">
      <h3>Historial de respuestas</h3>
      @if ($previousReplies->isEmpty())
        <p class="reply-history-empty">Aún no registras respuestas para esta solicitud.</p>
      @else
        <div class="reply-history-list">
          @foreach ($previousReplies as $reply)
            @php
              $replyDate = $reply->created_at?->setTimezone('America/Santiago');
            @endphp
            <details class="reply-history-item" @if ($loop->first) open @endif>
              <summary>
                <span class="reply-history-subject">{{ $reply->subject }}</span>
                @if ($replyDate)
                  <span class="reply-history-date">Enviado el {{ $replyDate->format('d/m/Y H:i') }}</span>
                @endif
                <span class="reply-history-recipient">Para: {{ $reply->recipient_email }}</span>
              </summary>
              <div class="reply-history-message">
                {{ $reply->message }}
              </div>
            </details>
          @endforeach
        </div>
      @endif
    </div>
  </div>
@endsection
