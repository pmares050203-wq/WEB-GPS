<?php

return [
  'meta' => [
    'title' => 'Software I+D · IA-GPS',
  ],

  'h1' => 'Software I+D',

  'lead' => 'Sistemas software desarrollados por el grupo en el marco de la actividad de investigación y desarrollo. (Cuando pegues el listado completo del webarchive, lo dejo idéntico.)',

  'search' => [
    'kicker' => 'Búsqueda',
    'title' => 'Buscar software',
    'desc' => 'Filtra por nombre, dominio (railway, scheduling, constraints…), o estado.',
    'placeholder' => 'Buscar software...',
    'aria' => 'Buscar',
    'clear' => 'Limpiar',
  ],

  'list' => [
    'kicker' => 'Listado',
    'title' => 'Software de Investigación',
    'desc' => 'Tarjetas con descripción, área y enlaces.',
  ],

  'item' => [
    'status' => 'Estado',
    'view' => 'Ver página',
  ],

  'next' => [
    'kicker' => 'Siguiente',
    'title' => '¿Quieres que lo deje idéntico a la web antigua?',
    'desc' => 'Pásame el contenido de “Software I+D” (copiar/pegar el texto o un pantallazo con el listado) y lo transformo a estas tarjetas respetando nombres, orden y enlaces.',
  ],

  // ✅ Items (arrays, para que foreach funcione)
  'items' => [
    [
      'name' => 'PlaniRailML',
      'tag'  => 'Railway scheduling',
      'desc' => 'Sistema de ayuda para planificación de servicios y generación automática de horarios en servicios ferroviarios locales/periódicos. Integración con RailML y análisis de capacidades.',
      'status' => 'Sistema en explotación / patentado (según web)',
      'link' => 'https://gps.blogs.upv.es/planirail/',
    ],
    [
      'name' => 'Sistema / Herramienta (placeholder)',
      'tag'  => 'Constraints / Optimization',
      'desc' => 'Aquí irá uno de los softwares listados en la página original de Software I+D (pendiente de copiar el listado exacto).',
      'status' => 'Por definir',
      'link' => null,
    ],
    [
      'name' => 'Sistema / Herramienta (placeholder)',
      'tag'  => 'Metaheuristics',
      'desc' => 'Tarjeta preparada para meter nombre, descripción, referencia y enlace.',
      'status' => 'Por definir',
      'link' => null,
    ],
  ],
];
