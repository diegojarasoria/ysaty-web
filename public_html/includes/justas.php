<?php

/**
 * Configuración pública y administrativa de Las Justas.
 *
 * Se guarda en la tabla configuracion existente para que el evento pueda
 * cambiarse cada año desde el panel sin editar las páginas públicas.
 */

function justas_default_modalidades()
{
    return [
        [
            'slug' => 'safari',
            'nombre' => 'Safari',
            'descripcion' => 'Desafíos de observación, conocimiento y trabajo en equipo.',
            'icono' => 'fa-binoculars',
            'pdf' => 'assets/docs/justas/2026/bases_safari_2026.pdf'
        ],
        [
            'slug' => 'masterchef',
            'nombre' => 'MasterChef',
            'descripcion' => 'Creatividad, organización y sabor en una competencia para compartir.',
            'icono' => 'fa-utensils',
            'pdf' => 'assets/docs/justas/2026/bases_masterchef_2026.pdf'
        ],
        [
            'slug' => 'afiche',
            'nombre' => 'Afiche',
            'descripcion' => 'Diseño y expresión visual para comunicar el espíritu de las Justas.',
            'icono' => 'fa-palette',
            'pdf' => ''
        ],
        [
            'slug' => 'guarani',
            'nombre' => 'Guaraní · Lectura',
            'descripcion' => 'Una oportunidad para valorar y compartir nuestra lengua guaraní.',
            'icono' => 'fa-book-open',
            'pdf' => 'assets/docs/justas/2026/bases_dramatizacion_guarani_2026.pdf'
        ],
        [
            'slug' => 'matematicas',
            'nombre' => 'Matemáticas',
            'descripcion' => 'Razonamiento, estrategia y precisión para resolver cada desafío.',
            'icono' => 'fa-square-root-variable',
            'pdf' => 'assets/docs/justas/2026/bases_matematica_2026.pdf'
        ],
        [
            'slug' => 'dramatizacion',
            'nombre' => 'Dramatización',
            'descripcion' => 'Historias, interpretación y creatividad sobre el escenario.',
            'icono' => 'fa-masks-theater',
            'pdf' => ''
        ],
        [
            'slug' => 'teatro',
            'nombre' => 'Teatro',
            'descripcion' => 'Una puesta en escena para emocionar, representar y competir.',
            'icono' => 'fa-masks-theater',
            'pdf' => 'assets/docs/justas/2026/bases_teatro_2026.pdf'
        ],
        [
            'slug' => 'cultura-general',
            'nombre' => 'Cultura General',
            'descripcion' => 'Preguntas, rapidez y conocimiento para sumar puntos al equipo.',
            'icono' => 'fa-lightbulb',
            'pdf' => 'assets/docs/justas/2026/bases_cultura_general_2026.pdf'
        ],
        [
            'slug' => 'ciencias-basicas',
            'nombre' => 'Ciencias Básicas',
            'descripcion' => 'Experimentos, pensamiento científico y curiosidad en acción.',
            'icono' => 'fa-flask',
            'pdf' => 'assets/docs/justas/2026/bases_ciencias_basicas_2026.pdf'
        ]
    ];
}

function justas_default_equipos()
{
    return [
        [
            'id' => 'rojo',
            'nombre' => 'Rojo',
            'pais' => 'España',
            'color' => '#d92335',
            'suave' => '#fff0f2',
            'lema' => 'Pasión, fuerza y compromiso',
            'foto_inchada' => 'assets/img/justas/2026/justas-inauguracion.png',
            'capitan' => '',
            'vice_manana' => '',
            'vice_tarde' => ''
        ],
        [
            'id' => 'amarillo',
            'nombre' => 'Amarillo',
            'pais' => 'Colombia',
            'color' => '#e8ac19',
            'suave' => '#fff8df',
            'lema' => 'Energía que inspira',
            'foto_inchada' => 'assets/img/justas/2026/justas-inchada.png',
            'capitan' => '',
            'vice_manana' => '',
            'vice_tarde' => ''
        ],
        [
            'id' => 'verde',
            'nombre' => 'Verde',
            'pais' => 'Brasil',
            'color' => '#169b62',
            'suave' => '#e9f8ef',
            'lema' => 'Alegría que impulsa',
            'foto_inchada' => 'assets/img/justas/2026/justas-banderas.png',
            'capitan' => '',
            'vice_manana' => '',
            'vice_tarde' => ''
        ],
        [
            'id' => 'celeste',
            'nombre' => 'Celeste',
            'pais' => 'Argentina',
            'color' => '#69b8e6',
            'suave' => '#edf8ff',
            'lema' => 'Talento que deja huella',
            'foto_inchada' => 'assets/img/justas/2026/justas-inauguracion.png',
            'capitan' => '',
            'vice_manana' => '',
            'vice_tarde' => ''
        ]
    ];
}

function justas_default_config()
{
    return [
        'habilitadas' => '1',
        'fecha_inicio' => '2026-09-01',
        'fecha_fin' => '2026-10-31',
        'nombre' => 'Copa Mundial Ysaty 2026',
        'lema' => 'Uniendo Culturas y Talentos',
        'intro' => 'Una semana para encontrarnos, competir, crear y celebrar todo lo que podemos lograr juntos.',
        'fecha_inauguracion' => '29 de septiembre de 2026',
        'fecha_clausura' => '2 de octubre de 2026',
        'imagen_hero' => 'assets/img/justas/2026/justas-inauguracion.png',
        'imagen_inchada' => 'assets/img/justas/2026/justas-inchada.png',
        'equipos' => justas_default_equipos(),
        'modalidades' => justas_default_modalidades(),
        'galeria' => [],
        'historial' => []
    ];
}

function justas_get_config($conexion)
{
    $config = justas_default_config();
    $query = @mysqli_query($conexion, "SELECT clave, valor FROM configuracion WHERE clave LIKE 'justas_%'");

    if ($query) {
        while ($fila = mysqli_fetch_assoc($query)) {
            $clave = substr($fila['clave'], 7);

            // Campos de texto simple
            if (array_key_exists($clave, $config) && !in_array($clave, ['equipos', 'modalidades', 'galeria', 'historial'], true)) {
                $config[$clave] = (string)$fila['valor'];
            }

            // Campos guardados en formato JSON (equipos, modalidades, galeria, historial)
            if (in_array($clave, ['equipos', 'modalidades', 'galeria', 'historial'], true)) {
                $valor = json_decode((string)$fila['valor'], true);
                if (is_array($valor)) {
                    $config[$clave] = $valor;
                }
            }
        }
    }

    foreach ($config['equipos'] as &$equipo) {
        if (!isset($equipo['capitan']) || $equipo['capitan'] === '') {
            $equipo['capitan'] = $equipo['capitan_manana'] ?? ($equipo['capitan_tarde'] ?? '');
        }
        unset($equipo['capitan_manana'], $equipo['capitan_tarde']);
    }
    unset($equipo);

    return $config;
}

function justas_save_config($conexion, $config)
{
    $valores = [
        'habilitadas' => isset($config['habilitadas']) ? (string)$config['habilitadas'] : '0',
        'fecha_inicio' => (string)($config['fecha_inicio'] ?? ''),
        'fecha_fin' => (string)($config['fecha_fin'] ?? ''),
        'nombre' => (string)($config['nombre'] ?? ''),
        'lema' => (string)($config['lema'] ?? ''),
        'intro' => (string)($config['intro'] ?? ''),
        'fecha_inauguracion' => (string)($config['fecha_inauguracion'] ?? ''),
        'fecha_clausura' => (string)($config['fecha_clausura'] ?? ''),
        'imagen_hero' => (string)($config['imagen_hero'] ?? ''),
        'imagen_inchada' => (string)($config['imagen_inchada'] ?? ''),
        'equipos' => json_encode($config['equipos'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        'modalidades' => json_encode($config['modalidades'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        'galeria' => json_encode($config['galeria'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        'historial' => json_encode($config['historial'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
    ];

    foreach ($valores as $clave => $valor) {
        $clave_sql = mysqli_real_escape_string($conexion, 'justas_' . $clave);
        $valor_sql = mysqli_real_escape_string($conexion, $valor);
        $existe = @mysqli_query($conexion, "SELECT clave FROM configuracion WHERE clave = '$clave_sql' LIMIT 1");

        if ($existe && mysqli_num_rows($existe) > 0) {
            @mysqli_query($conexion, "UPDATE configuracion SET valor = '$valor_sql' WHERE clave = '$clave_sql'");
        } else {
            @mysqli_query($conexion, "INSERT INTO configuracion (clave, valor) VALUES ('$clave_sql', '$valor_sql')");
        }
    }
}

function justas_esta_visible($config)
{
    if (($config['habilitadas'] ?? '0') !== '1') {
        return false;
    }

    $zona = new DateTimeZone('America/Asuncion');
    $hoy = new DateTimeImmutable('today', $zona);

    if (!empty($config['fecha_inicio'])) {
        $inicio = DateTimeImmutable::createFromFormat('!Y-m-d', $config['fecha_inicio'], $zona);
        if ($inicio && $hoy < $inicio) {
            return false;
        }
    }

    if (!empty($config['fecha_fin'])) {
        $fin = DateTimeImmutable::createFromFormat('!Y-m-d', $config['fecha_fin'], $zona);
        if ($fin && $hoy > $fin) {
            return false;
        }
    }

    return true;
}

function justas_archivo_publico_existe($ruta)
{
    return is_string($ruta) && $ruta !== '' && is_file(dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $ruta));
}

function justas_e($valor)
{
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}

function justas_svg_pelota($clase)
{
    return '<svg class="' . justas_e($clase) . '" viewBox="0 0 100 100" aria-hidden="true" focusable="false">'
        . '<circle cx="50" cy="50" r="47" fill="#f7f8fa" stroke="#fff" stroke-width="3"/>'
        . '<g fill="#202a36">'
        . '<path d="m50 35 12 9-5 14H43l-5-14Z"/>'
        . '<path d="m50 7 12 4 2 12-10 8-8-2-8-7 1-12Z"/>'
        . '<path d="m85 24 9 10-5 13-12 3-10-7 1-10 8-8Z"/>'
        . '<path d="m80 71-3 13-11 8-11-6-3-10 8-10 10-2Z"/>'
        . '<path d="m20 71 3 13 11 8 11-6 3-10-8-10-10-2Z"/>'
        . '<path d="m15 24-9 10 5 13 12 3 10-7-1-10-8-8Z"/>'
        . '</g>'
        . '<circle cx="50" cy="50" r="47" fill="none" stroke="rgba(32,42,54,.2)" stroke-width="1.5"/></svg>';
}