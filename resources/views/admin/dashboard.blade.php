@extends('layouts.app')

@section('title', 'Administración de donaciones | Uj Maya')

@section('header-action')
    <div class="header-actions">
        <a class="button button-light" href="{{ route('inicio') }}">← Volver al inicio</a>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button class="button-light" type="submit">Cerrar sesión</button>
        </form>
    </div>
@endsection

@section('body-class', 'admin-dashboard')

@section('content')
    <section class="intro">
        <span class="eyebrow">Administración</span>
        <h1>Validación de donaciones y donativos</h1>
        <p class="muted">Revisa cada comprobante o fotografía y aprueba o rechaza el registro.</p>
    </section>

    <div class="admin-records-grid">
        <section class="card admin-record-card donations-admin-section">
            <span class="eyebrow">Aportes solidarios</span>
            <h2>Donaciones directas</h2>
            <div class="admin-kpi-grid" aria-label="Estadísticas de donaciones">
                <div class="kpi"><span>Donaciones registradas</span><strong>{{ $donacionesRegistradas }}</strong></div>
                <div class="kpi"><span>En espera de validación</span><strong>{{ $donacionesEnRevision }}</strong></div>
                <div class="kpi"><span>Donaciones validadas</span><strong>{{ $donacionesValidadas }}</strong></div>
                <div class="kpi"><span>Monto estimado</span><strong>S/ {{ number_format($montoDonacionesEstimado, 2) }}</strong></div>
                <div class="kpi"><span>Monto validado</span><strong>S/ {{ number_format($montoDonacionesValidado, 2) }}</strong></div>
            </div>
            <details class="admin-record-details">
                <summary>Ver donaciones, comprobantes y acciones <span>({{ $donaciones->total() }})</span></summary>
                <p class="muted">Revisa cada captura y valida o rechaza el aporte.</p>
                <div class="table-wrap admin-record-table-scroll">
                    <table>
                        <thead>
                        <tr>
                            <th>Donante</th>
                            <th>Contacto</th>
                            <th>DNI</th>
                            <th>Monto</th>
                            <th>Comprobante</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($donaciones as $donacion)
                            <tr>
                                <td>{{ $donacion->nombre }}<br><span class="muted">#{{ $donacion->id }}</span></td>
                                <td>{{ $donacion->correo }}<br>{{ $donacion->telefono }}</td>
                                <td>{{ $donacion->dni }}</td>
                                <td>S/ {{ number_format((float) $donacion->monto, 2) }}</td>
                                <td>
                                    <a href="{{ \Illuminate\Support\Facades\URL::temporarySignedRoute('admin.donaciones.comprobante', now()->addMinutes(10), ['donacion' => $donacion]) }}" target="_blank" rel="noopener">Ver captura</a>
                                </td>
                                <td><span class="status status-{{ $donacion->estado }}">{{ ucfirst($donacion->estado) }}</span></td>
                                <td>
                                    @if ($donacion->estado === \App\Models\Donacion::ESTADO_PENDIENTE)
                                        <div class="actions">
                                            <form method="POST" action="{{ route('admin.donaciones.aprobar', $donacion) }}">
                                                @csrf
                                                <button class="button-green button-small" type="submit">Aceptar</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.donaciones.rechazar', $donacion) }}">
                                                @csrf
                                                <button class="button-red button-small" type="submit">Rechazar</button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="muted">Procesada</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7">Aún no hay donaciones registradas.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="pagination">{{ $donaciones->links() }}</div>
            </details>
        </section>

        <section class="card admin-record-card donativos-admin-section">
            <span class="eyebrow">Productos físicos</span>
            <h2>Donativos</h2>
            <div class="admin-kpi-grid" aria-label="Estadísticas de donativos">
                <div class="kpi"><span>Donativos registrados</span><strong>{{ $donativosRegistrados }}</strong></div>
                <div class="kpi"><span>En espera de validación</span><strong>{{ $donativosEnRevision }}</strong></div>
                <div class="kpi"><span>Donativos validados</span><strong>{{ $donativosValidados }}</strong></div>
            </div>
            <details class="admin-record-details">
                <summary>Ver donativos y fotografías <span>({{ $donativos->total() }})</span></summary>
                <p class="muted">Revisa cada foto y valida o rechaza el donativo.</p>
                <div class="table-wrap admin-record-table-scroll">
                    <table>
                        <thead>
                        <tr>
                            <th>Donante</th>
                            <th>Contacto</th>
                            <th>DNI</th>
                            <th>Producto</th>
                            <th>Descripción</th>
                            <th>Fotografía</th>
                            <th>Estado y acciones</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($donativos as $donativo)
                            <tr>
                                <td>{{ $donativo->nombre }}<br><span class="muted">#{{ $donativo->id }}</span></td>
                                <td>{{ $donativo->correo }}<br>{{ $donativo->telefono }}</td>
                                <td>{{ $donativo->dni }}</td>
                                <td>{{ $donativo->tipo_producto }}<br><strong>{{ $donativo->cantidad }}</strong></td>
                                <td>{{ $donativo->descripcion ?: 'Sin descripción' }}</td>
                                <td>
                                    <a href="{{ \Illuminate\Support\Facades\URL::temporarySignedRoute('admin.donativos.foto', now()->addMinutes(10), ['donativo' => $donativo]) }}" target="_blank" rel="noopener">Ver fotografía</a>
                                </td>
                                <td>
                                    <span class="status status-{{ $donativo->estado }}">{{ ucfirst($donativo->estado) }}</span>
                                    @if ($donativo->estado === \App\Models\Donativo::ESTADO_PENDIENTE)
                                        <div class="actions">
                                            <form method="POST" action="{{ route('admin.donativos.aprobar', $donativo) }}">
                                                @csrf
                                                <button class="button-green button-small" type="submit">Aceptar</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.donativos.rechazar', $donativo) }}">
                                                @csrf
                                                <button class="button-red button-small" type="submit">Rechazar</button>
                                            </form>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7">Aún no hay donativos registrados.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="pagination">{{ $donativos->links() }}</div>
            </details>
        </section>
    </div>

    <script>
        document.addEventListener('click', async (event) => {
            const link = event.target.closest('.pagination a');

            if (!link) {
                return;
            }

            event.preventDefault();

            const card = link.closest('.admin-record-card');
            const details = card.querySelector('.admin-record-details');
            const wasOpen = details?.open ?? false;
            const selector = card.classList.contains('donativos-admin-section')
                ? '.donativos-admin-section'
                : '.donations-admin-section';

            card.setAttribute('aria-busy', 'true');
            link.setAttribute('aria-disabled', 'true');

            try {
                const response = await fetch(link.href, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });

                if (!response.ok) {
                    throw new Error(`Error al cargar la página: ${response.status}`);
                }

                const html = await response.text();
                const documentResponse = new DOMParser().parseFromString(html, 'text/html');
                const newCard = documentResponse.querySelector(selector);

                if (!newCard) {
                    throw new Error('No se encontró el listado actualizado.');
                }

                card.replaceWith(newCard);

                const replacement = document.querySelector(selector);
                const replacementDetails = replacement?.querySelector('.admin-record-details');

                if (replacementDetails) {
                    replacementDetails.open = wasOpen;
                }

                history.replaceState({}, '', link.href);
                replacement?.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
            } catch (error) {
                card.removeAttribute('aria-busy');
                link.removeAttribute('aria-disabled');
                console.error(error);
                window.alert(error.message);
            }
        });
    </script>
@endsection
