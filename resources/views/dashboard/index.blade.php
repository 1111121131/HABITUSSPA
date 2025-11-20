@extends('layouts.admin')

@section('title', 'Dashboard | HABITUSSPA')

@push('styles')
<style>
  .hero {
    display: none !important;
  }
  body {
    background: #f6f1ea;
  }
  .dashboard-container {
    padding: 40px 1rem 60px;
    max-width: 1300px;
    margin: 0 auto;
  }
  .dashboard-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 28px;
  }
  .dashboard-logout {
    padding: 10px 18px;
    border-radius: 999px;
    border: 1px solid rgba(62, 35, 15, 0.2);
    background: rgba(62, 35, 15, 0.08);
    color: #3e230f;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s ease, transform 0.15s ease;
  }
  .dashboard-logout:hover {
    background: rgba(62, 35, 15, 0.18);
  }
  .dashboard-logout:active {
    transform: translateY(1px);
  }
  .dashboard-heading h1 {
    font-size: 2rem;
    font-weight: 700;
    color: #3e230f;
    margin: 0;
  }
  .dashboard-card {
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 18px 40px rgba(62, 35, 15, 0.12);
    border: 1px solid rgba(62, 35, 15, 0.08);
    overflow: hidden;
  }
  .dashboard-table {
    width: 100%;
    border-collapse: collapse;
  }
  .dashboard-table thead {
    background: rgba(62, 35, 15, 0.08);
  }
  .dashboard-table th {
    text-align: left;
    padding: 14px 18px;
    font-size: 0.9rem;
    font-weight: 700;
    color: #3e230f;
    text-transform: uppercase;
    letter-spacing: 0.03em;
  }
  .dashboard-table td {
    padding: 16px 18px;
    font-size: 0.95rem;
    border-bottom: 1px solid rgba(62, 35, 15, 0.08);
    vertical-align: top;
  }
  .dashboard-status {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 14px;
    border-radius: 999px;
    font-weight: 600;
    font-size: 0.85rem;
    border: 1px solid transparent;
  }
  .dashboard-status__icon {
    font-size: 1rem;
    line-height: 1;
  }
  .dashboard-status.is-responded {
    background: rgba(32, 148, 89, 0.12);
    color: #1a3a22;
    border-color: rgba(32, 148, 89, 0.4);
  }
  .dashboard-status.is-pending {
    background: rgba(178, 83, 9, 0.12);
    color: #662500;
    border-color: rgba(178, 83, 9, 0.4);
  }
  .dashboard-status-note {
    margin-top: 8px;
    font-size: 0.82rem;
    color: rgba(62, 35, 15, 0.7);
  }
  .dashboard-badge {
    display: inline-flex;
    align-items: center;
    padding: 4px 10px;
    border-radius: 999px;
    background: rgba(62, 35, 15, 0.08);
    color: #3e230f;
    font-size: 0.85rem;
    font-weight: 600;
    margin: 0 6px 6px 0;
  }
  .dashboard-actions {
    text-align: right;
    min-width: 180px;
  }
  .dashboard-respond-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 10px 16px;
    border-radius: 999px;
    background: #3e230f;
    color: #fff;
    font-weight: 600;
    text-decoration: none;
    font-size: 0.9rem;
    border: 1px solid transparent;
    transition: background 0.2s ease, box-shadow 0.2s ease, transform 0.15s ease;
  }
  .dashboard-respond-btn:hover {
    background: #2b1607;
    box-shadow: 0 8px 20px rgba(62, 35, 15, 0.25);
  }
  .dashboard-respond-btn:active {
    transform: translateY(1px);
  }
  .dashboard-empty {
    padding: 40px;
    text-align: center;
    color: rgba(62, 35, 15, 0.7);
    font-size: 1rem;
  }
  .dashboard-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    font-size: 0.88rem;
    color: rgba(62, 35, 15, 0.7);
  }
  .dashboard-alert {
    margin-bottom: 24px;
    padding: 14px 18px;
    border-radius: 14px;
    font-size: 0.95rem;
    font-weight: 600;
    color: #1a3a22;
    background: rgba(32, 148, 89, 0.12);
    border: 1px solid rgba(32, 148, 89, 0.2);
  }
  .dashboard-pagination {
    padding: 20px 24px;
    border-top: 1px solid rgba(62, 35, 15, 0.08);
    background: rgba(62, 35, 15, 0.02);
  }
  .dashboard-pagination__nav {
    display: flex;
    flex-direction: column;
    gap: 12px;
  }
  .dashboard-pagination__controls {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 12px;
    flex-wrap: wrap;
  }
  .dashboard-pagination__pages {
    display: flex;
    gap: 8px;
    list-style: none;
    margin: 0;
    padding: 0;
  }
  .dashboard-pagination__btn,
  .dashboard-pagination__page {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 38px;
    padding: 8px 14px;
    border-radius: 10px;
    border: 1px solid rgba(62, 35, 15, 0.18);
    color: #3e230f;
    font-size: 0.9rem;
    text-decoration: none;
    background: #fff;
    transition: background 0.2s ease, color 0.2s ease, border-color 0.2s ease;
  }
  .dashboard-pagination__btn:hover,
  .dashboard-pagination__page:hover {
    background: rgba(62, 35, 15, 0.08);
  }
  .dashboard-pagination__page.is-active {
    background: #3e230f;
    color: #fff;
    border-color: #3e230f;
    cursor: default;
  }
  .dashboard-pagination__btn.is-disabled {
    opacity: 0.45;
    cursor: not-allowed;
    pointer-events: none;
    background: rgba(62, 35, 15, 0.04);
  }
  .dashboard-pagination__ellipsis {
    color: rgba(62, 35, 15, 0.6);
    padding: 0 4px;
    display: flex;
    align-items: center;
  }
  .dashboard-pagination__summary {
    font-size: 0.85rem;
    color: rgba(62, 35, 15, 0.7);
    text-align: right;
  }
  @media (max-width: 900px) {
    .dashboard-container {
      padding: 32px 16px 48px;
    }
    .dashboard-table th,
    .dashboard-table td {
      padding: 12px;
    }
    .dashboard-table {
      font-size: 0.88rem;
    }
    .dashboard-actions {
      text-align: left;
    }
  }
  @media (max-width: 640px) {
    .dashboard-heading h1 {
      font-size: 1.6rem;
    }
    .desktop-only { display: none; }
    .dashboard-mobile-list {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }
    .dashboard-mobile-card {
      border: 1px solid rgba(62, 35, 15, 0.1);
      border-radius: 18px;
      padding: 12px 14px;
      background: #fff;
      box-shadow: 0 8px 18px rgba(62, 35, 15, 0.12);
      overflow: hidden;
    }
    .dashboard-mobile-card[open] { padding-bottom: 14px; }
    .dashboard-mobile-summary {
      list-style: none;
      display: grid;
      grid-template-columns: auto 1fr auto;
      align-items: center;
      gap: 10px;
      cursor: pointer;
      user-select: none;
    }
    .dashboard-mobile-summary::-webkit-details-marker { display: none; }
    .dashboard-mobile-id {
      font-weight: 700;
      color: #3e230f;
    }
    .dashboard-mobile-name {
      font-weight: 700;
      color: #3e230f;
      font-size: 0.98rem;
    }
    .dashboard-mobile-status { justify-self: end; }
    .dashboard-mobile-details {
      margin-top: 12px;
      display: grid;
      gap: 10px;
    }
    .dashboard-mobile-row {
      display: flex;
      justify-content: space-between;
      gap: 10px;
      font-size: 0.92rem;
      color: #3e230f;
    }
    .dashboard-mobile-row span { color: rgba(62, 35, 15, 0.72); }
    .dashboard-mobile-meta { display: grid; gap: 4px; }
    .dashboard-mobile-tags { display: flex; flex-wrap: wrap; gap: 6px; }
    .dashboard-mobile-message { margin: 0; color: #3e230f; line-height: 1.45; }
    .dashboard-mobile-actions { text-align: right; }
    .dashboard-table thead { display: none; }
    .dashboard-table thead { display: none; }
    .dashboard-table { border-collapse: separate; border-spacing: 0; }
    .dashboard-table tr {
      display: block;
      padding: 12px;
      margin-bottom: 12px;
      border: 1px solid rgba(62, 35, 15, 0.08);
      border-radius: 16px;
      box-shadow: 0 8px 18px rgba(62, 35, 15, 0.1);
      background: #fff;
    }
    .dashboard-table td {
      display: block;
      padding: 8px 0;
      border-bottom: none;
    }
    .dashboard-table td + td {
      border-top: 1px solid rgba(62, 35, 15, 0.06);
    }
    .dashboard-table td::before {
      content: attr(data-label);
      display: block;
      font-weight: 700;
      color: #3e230f;
      margin-bottom: 4px;
      font-size: 0.9rem;
    }
    .dashboard-meta { gap: 4px; font-size: 0.86rem; }
    .dashboard-badge { margin: 0 6px 4px 0; padding: 3px 9px; }
    .dashboard-actions { text-align: left; }
    .dashboard-pagination__controls { justify-content: center; }
    .dashboard-pagination__summary { text-align: center; }
  }
  @media (min-width: 641px) {
    .mobile-only { display: none; }
  }
</style>
@endpush

@section('content')
  <div class="dashboard-container">
    <div class="dashboard-heading">
      <h1>Solicitudes recibidas</h1>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="dashboard-logout">Cerrar sesión</button>
      </form>
    </div>
    @if (session('status'))
      <div class="dashboard-alert">{{ session('status') }}</div>
    @endif

    <div class="dashboard-card">
      @if ($consultations->isEmpty())
        <div class="dashboard-empty">Todavía no hay solicitudes registradas.</div>
      @else
        <div class="dashboard-table-wrapper desktop-only">
          <table class="dashboard-table">
            <thead>
              <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Contacto</th>
                <th>Servicios solicitados</th>
                <th>Mensaje</th>
                <th>Fecha</th>
                <th>Estado</th>
                <th>Responder</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($consultations as $consultation)
                <tr>
                  <td data-label="ID">#{{ $consultation->id }}</td>
                  <td data-label="Nombre">
                    <div>{{ $consultation->name }}</div>
                    @if ($consultation->comuna)
                      <div class="dashboard-meta">Comuna: {{ $consultation->comuna }}</div>
                    @endif
                  </td>
                  <td data-label="Contacto">
                    <div class="dashboard-meta">
                      <span>Email: {{ $consultation->email }}</span>
                      @if ($consultation->phone)
                        <span>Teléfono: {{ $consultation->phone }}</span>
                      @endif
                    </div>
                  </td>
                  <td data-label="Servicios solicitados">
                    @foreach ($consultation->services as $service)
                      <span class="dashboard-badge">{{ $service->name }}</span>
                    @endforeach
                    @if ($consultation->services->isEmpty())
                      <span class="dashboard-meta">Sin servicios asociados</span>
                    @endif
                  </td>
                  <td data-label="Mensaje">{{ $consultation->message }}</td>
                  <td data-label="Fecha">{{ $consultation->created_at->setTimezone('America/Santiago')->format('d/m/Y H:i') }}</td>
                  <td data-label="Estado">
                    @if ($consultation->replies_count > 0)
                      <span class="dashboard-status is-responded" title="Registro con {{ $consultation->replies_count }} respuesta(s)">
                        <span class="dashboard-status__icon">✔</span>
                        Respondida
                      </span>
                      @if ($consultation->latestReply?->created_at)
                        <div class="dashboard-status-note">
                          Última respuesta: {{ $consultation->latestReply->created_at->setTimezone('America/Santiago')->format('d/m/Y H:i') }}
                        </div>
                      @endif
                    @else
                      <span class="dashboard-status is-pending">
                        Pendiente
                      </span>
                    @endif
                  </td>
                  <td data-label="Responder" class="dashboard-actions">
                    <a class="dashboard-respond-btn"
                       href="{{ route('dashboard.consultations.reply', $consultation) }}">
                      Responder consulta
                    </a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        {{-- Vista móvil cards --}}
        <div class="dashboard-mobile-list mobile-only">
          @foreach ($consultations as $consultation)
            <details class="dashboard-mobile-card">
              <summary class="dashboard-mobile-summary">
                <div class="dashboard-mobile-id">#{{ $consultation->id }}</div>
                <div class="dashboard-mobile-name">{{ $consultation->name }}</div>
                <div class="dashboard-mobile-status">
                  @if ($consultation->replies_count > 0)
                    <span class="dashboard-status is-responded">
                      <span class="dashboard-status__icon">✔</span> Respondida
                    </span>
                  @else
                    <span class="dashboard-status is-pending">Pendiente</span>
                  @endif
                </div>
              </summary>
              <div class="dashboard-mobile-details">
                @if ($consultation->comuna)
                  <div class="dashboard-mobile-row"><span>Comuna</span><strong>{{ $consultation->comuna }}</strong></div>
                @endif
                <div class="dashboard-mobile-row">
                  <span>Contacto</span>
                  <div class="dashboard-mobile-meta">
                    <div>Email: {{ $consultation->email }}</div>
                    @if ($consultation->phone)
                      <div>Teléfono: {{ $consultation->phone }}</div>
                    @endif
                  </div>
                </div>
                <div class="dashboard-mobile-row">
                  <span>Servicios</span>
                  <div class="dashboard-mobile-tags">
                    @forelse ($consultation->services as $service)
                      <span class="dashboard-badge">{{ $service->name }}</span>
                    @empty
                      <span class="dashboard-meta">Sin servicios asociados</span>
                    @endforelse
                  </div>
                </div>
                <div class="dashboard-mobile-row">
                  <span>Mensaje</span>
                  <p class="dashboard-mobile-message">{{ $consultation->message }}</p>
                </div>
                <div class="dashboard-mobile-row"><span>Fecha</span><strong>{{ $consultation->created_at->setTimezone('America/Santiago')->format('d/m/Y H:i') }}</strong></div>
                @if ($consultation->latestReply?->created_at)
                  <div class="dashboard-mobile-row"><span>Última respuesta</span><strong>{{ $consultation->latestReply->created_at->setTimezone('America/Santiago')->format('d/m/Y H:i') }}</strong></div>
                @endif
                <div class="dashboard-mobile-actions">
                  <a class="dashboard-respond-btn" href="{{ route('dashboard.consultations.reply', $consultation) }}">Responder consulta</a>
                </div>
              </div>
            </details>
          @endforeach
        </div>
        <div class="dashboard-pagination">
          {{ $consultations->withQueryString()->links('vendor.pagination.dashboard') }}
        </div>
      @endif
    </div>
  </div>
@endsection
