<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis deposiciones</title>
    <style>
        body { font-family: system-ui, sans-serif; color: #0f172a; background: #fff8e7; margin: 0; padding: 32px 16px; }
        main { max-width: 960px; margin: 0 auto; }
        h1 { margin: 0; font-size: 28px; }
        .subtitulo { margin: 4px 0 24px; color: #64748b; font-size: 14px; }
        .mes { margin-bottom: 40px; break-inside: avoid-page; }
        h2 { display: inline-block; margin: 0; padding: 2px 8px; font-size: 22px; font-weight: 800; background: #67e8f9; border: 2px solid #000; border-radius: 8px; }
        .mes .subtitulo { margin: 6px 0 12px; }
        table { width: 100%; border-collapse: separate; border-spacing: 0; background: #fff; border: 2px solid #000; border-radius: 16px; overflow: hidden; box-shadow: 4px 4px 0 0 #000; }
        th, td { padding: 10px 12px; border-bottom: 2px solid #000; text-align: left; font-size: 14px; vertical-align: middle; }
        tbody tr:last-child td { border-bottom: none; }
        th { background: #67e8f9; color: #000; font-weight: 900; }
        img { width: 48px; height: 48px; object-fit: contain; }
        .descripcion { white-space: pre-line; color: #475569; }
        .vacio { padding: 16px; text-align: center; color: #64748b; border: 2px solid #000; border-radius: 12px; background: #fff; box-shadow: 4px 4px 0 0 #000; }
        @media print { body { background: #fff; } table, .vacio { box-shadow: none; } th { -webkit-print-color-adjust: exact; print-color-adjust: exact; } }
    </style>
</head>
<body>
    <main>
        <h1>Mis deposiciones</h1>
        <p class="subtitulo">
            {{ $deposiciones->count() }} {{ $deposiciones->count() === 1 ? 'registro' : 'registros' }} · Generado el {{ now()->format('d/m/Y H:i') }}
        </p>

        @if($deposiciones->isEmpty())
            <p class="vacio">No hay deposiciones que mostrar.</p>
        @else
            {{-- Agrupadas por mes, de más reciente a más antiguo --}}
            @foreach($deposiciones->sortByDesc(fn ($d) => $d->dia->format('Y-m-d').' '.$d->hora)->groupBy(fn ($d) => $d->dia->format('Y-m')) as $delMes)
                <section class="mes">
                    <h2>{{ ucfirst($delMes->first()->dia->locale('es')->translatedFormat('F Y')) }}</h2>
                    <p class="subtitulo">{{ $delMes->count() }} {{ $delMes->count() === 1 ? 'registro' : 'registros' }}</p>
                    <table>
                        <thead>
                            <tr>
                                <th>Día</th>
                                <th>Fecha</th>
                                <th>Hora</th>
                                <th>Forma</th>
                                <th>Color</th>
                                <th>Urgencia</th>
                                <th>Descripción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($delMes as $deposicion)
                                <tr>
                                    <td>{{ ucfirst($deposicion->dia->locale('es')->dayName) }}</td>
                                    <td>{{ $deposicion->dia->format('d/m/Y') }}</td>
                                    <td>{{ $deposicion->hora }}</td>
                                    <td>{{ $deposicion->forma->label() }}</td>
                                    <td>{{ $deposicion->color->label() }}</td>
                                    <td>{{ $deposicion->nivel_urgencia }}/4</td>
                                    <td class="descripcion">{{ $deposicion->descripcion }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </section>
            @endforeach
        @endif
    </main>
</body>
</html>
