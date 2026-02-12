<?php

return [
  'page_title' => 'Benchmarks · IA-GPS',
  'h1' => 'Benchmarks',
  'sub' => 'Conjunto de benchmarks disponibles para investigación. Usa el buscador para encontrar rápidamente un benchmark por palabra clave (energy, open-shop, job-shop, berth…).',

  'search' => [
    'kicker' => 'Buscar',
    'title' => 'Buscar benchmarks',
    'help' => 'Escribe una palabra clave (p. ej., “energy”, “open-shop”, “JSMS”, “BAP”…).',
    'placeholder' => 'Buscar benchmarks...',
    'aria' => 'Buscar',
    'clear' => 'Limpiar',
  ],

  'list' => [
    'kicker' => 'Lista',
    'title' => 'Benchmarks disponibles',
    'help' => 'Pulsa y lee los detalles. Usa el buscador para filtrar al instante.',
  ],

  'items' => [
    [
      'title' => 'PSPLIB-ENERGY: extensión de PSPLIB para evaluar optimización energética en RCPSP',
      'tag'   => 'Project Scheduling · Energía',
      'desc'  => 'PSPLIB-ENERGY es una extensión de Project Scheduling Problem Library (PSPLIB) que proporciona conjuntos de problemas para evaluar optimización energética en problemas de planificación de proyectos con recursos limitados.',
      'bullets' => [
        'Los datos de actividades, duraciones y requisitos de recursos son los mismos, obtenidos de PSPLIB.',
        'Cada actividad puede ejecutarse con distintos requerimientos energéticos; cada alternativa implica diferente duración de ejecución.',
        'El objetivo es planificar la secuencia de actividades y el consumo energético para maximizar la eficiencia (minimizando makespan + consumo).',
      ],
    ],
    [
      'title' => 'Open-shop con conciencia energética y tiempos de preparación dependientes de la secuencia',
      'tag'   => 'Open-shop · Setups · Multiobjetivo',
      'desc'  => 'El problema consiste en planificar off-line un conjunto de pedidos sobre un conjunto de prensas de inyección en paralelo, donde cada pedido se caracteriza por tipo de producto y penalización por retraso.',
      'bullets' => [
        'Hay prensas alternativas por pedido; el tiempo de proceso y la energía dependen del par pedido-máquina.',
        'Se consideran tiempos de preparación (cambio de molde y limpieza) entre operaciones sucesivas en la misma prensa.',
        'Multiobjetivo: minimizar tardanza total, tiempo total de setups y consumo total de energía.',
        'Es análogo a trabajos independientes en máquinas paralelas no relacionadas con setups dependientes; pertenece a la clase NP-hard.',
      ],
    ],
    [
      'title' => 'Job-shop con máquinas de diferentes velocidades (JSMS)',
      'tag'   => 'Job-shop · Velocidad/Voltaje · Energía',
      'desc'  => 'Se estudia un job-shop donde las máquinas pueden trabajar con diferentes consumos energéticos. Es una extensión del job-shop clásico: cada operación se ejecuta en una máquina, que puede operar a distintos voltajes.',
      'bullets' => [
        'Indicadores tradicionales (tiempo, coste, calidad) suelen optimizarse, pero a menudo se ignora la energía.',
        'Cada operación se ejecuta en una máquina que puede funcionar con distintos consumos (diferente voltaje).',
      ],
    ],
    [
      'title' => 'Asignación de atraque (BAP) + asignación de grúas (QCAP)',
      'tag'   => 'Logística portuaria · Asignación · Instancias',
      'desc'  => 'BAP asigna posiciones y tiempos de atraque a buques entrantes. QCAP asigna un número de grúas a cada buque atracado para completar los movimientos de contenedores.',
      'bullets' => [
        'No existía un benchmark en la literatura para estos problemas.',
        'Se proporciona un corpus de 100 instancias generadas aleatoriamente siguiendo sugerencias de operadores reales.',
      ],
    ],
  ],
];

