<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis deposiciones</title>
    <style>
        body {
            margin: 0;
            padding: 32px 16px;
            font-family: system-ui, sans-serif;
            color: #0f172a;
            background: #fff8e7;
        }

        main {
            max-width: 960px;
            margin: 0 auto;

            h1 {
                margin: 0;
                font-size: 28px;
            }
        }

        .subtitulo {
            margin: 4px 0 24px;
            font-size: 14px;
            color: #64748b;
        }

        /* Bloque de cada mes: título verde, número de registros y tabla */
        .mes {
            margin-bottom: 40px;
            break-inside: avoid-page;

            h2 {
                display: inline-block;
                margin: 0;
                padding: 2px 8px;
                font-size: 22px;
                font-weight: 800;
                background: #bef264;
                border: 2px solid #000;
                border-radius: 8px;
            }

            .subtitulo {
                margin: 6px 0 12px;
            }
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: #fff;
            border: 2px solid #000;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 4px 4px 0 0 #000;

            th,
            td {
                padding: 10px 12px;
                font-size: 14px;
                text-align: left;
                vertical-align: middle;
                border-bottom: 2px solid #000;
            }

            th {
                font-weight: 900;
                color: #000;
                background: #bef264;
            }

            tbody tr:last-child td {
                border-bottom: none;
            }
        }

        img {
            width: 48px;
            height: 48px;
            object-fit: contain;
        }

        .descripcion {
            white-space: pre-line;
            color: #475569;
        }

        .vacio {
            padding: 16px;
            text-align: center;
            color: #64748b;
            background: #fff;
            border: 2px solid #000;
            border-radius: 12px;
            box-shadow: 4px 4px 0 0 #000;
        }

        /* Móvil: la tabla no cabe. Cada mes sigue siendo una sola tarjeta, y cada deposición
           ocupa dos líneas dentro de ella:
             Sábado  14/11/2026          08:27
             Alargada y lisa   Marrón      2/4
           con la descripción debajo si la hay */
        @media screen and (max-width: 640px) {
            body {
                padding: 24px 12px;
            }

            main h1 {
                font-size: 24px;
            }

            .mes h2 {
                font-size: 18px;
            }

            table {
                display: block;

                thead {
                    display: none;
                }

                tbody {
                    display: block;
                }

                tr {
                    display: grid;
                    /* 1ª columna fija para que todas las filas queden alineadas */
                    grid-template-columns: 10.5rem 1fr auto;
                    column-gap: 8px;
                    row-gap: 2px;
                    padding: 10px 12px;
                    border-bottom: 2px solid #000;
                }

                tbody tr:last-child {
                    border-bottom: none;
                }

                td {
                    padding: 0;
                    border: none;

                    /* Primera línea: día, fecha y hora en negrita */
                    &:nth-child(1),
                    &:nth-child(2),
                    &:nth-child(3) {
                        font-weight: 700;
                    }

                    /* Segunda línea: forma, color y urgencia, más pequeñas y en gris */
                    &:nth-child(4),
                    &:nth-child(5),
                    &:nth-child(6) {
                        font-size: 13px;
                        color: #475569;
                    }

                    /* Hora y urgencia, a la derecha */
                    &:nth-child(3),
                    &:nth-child(6) {
                        text-align: right;
                    }

                    /* Descripción: ocupa todo el ancho; si no hay, no se muestra */
                    &.descripcion {
                        grid-column: 1 / -1;
                        margin-top: 4px;
                        font-size: 13px;

                        &:empty {
                            display: none;
                        }
                    }
                }

                tbody tr:last-child td {
                    border: none;
                }
            }
        }

        @media print {
            body {
                background: #fff;
            }

            table,
            .vacio {
                box-shadow: none;
            }

            table th {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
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
