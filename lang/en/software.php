<?php

return [
  'page_title' => 'Software Desarrollado · IA-GPS',
  'h1' => 'Software Desarrollado',
  'sub' => 'Sistemas para la Transferencia Tecnológica. Software desarrollado por el grupo en distintos ámbitos: asignación de personal, ferrocarril, corte y empaquetamiento, y apoyo a la decisión.',

  'search' => [
    'kicker' => 'Búsqueda',
    'title' => 'Buscar software',
    'help' => 'Filtra por palabra clave (OPTIHPER, RailML, ERTMS, vidrio, cartón, recursos humanos, puerto…).',
    'placeholder' => 'Buscar...',
    'clear' => 'Limpiar',
    'aria' => 'Buscar',
    'original' => 'Ver página original',
  ],

  'labels' => [
    'system' => 'Sistema',
  ],

  'sections' => [
    'staff' => [
      'kicker' => 'Personal',
      'title' => 'OPTIHPER (Asignación Horarios, Turnos y Tareas al Personal)',
      'desc' => 'Sistema software para la asignación optimizada de horarios, turnos, tareas y/o destinos al personal de una empresa.',
      'bullets' => [
        'OptiHper Multi-sección, OptiHper-Retail, OptiHper-Turnos.',
        'Sistema eficiente y flexible, disponible para ser adaptado y aplicado a diversos entornos específicos.',
        'Sistema Software registrado en la Universidad Politécnica de Valencia. OPTIHPER in ERCIM News.',
        'Versiones en explotación. Sistema patentado.',
      ],
    ],

    'rail' => [
      'kicker' => 'Ferroviario',
      'title' => 'Sistemas para la Planificación y Gestión de Servicios Ferroviarios',
      'sub' => 'Planificación, generación de horarios, asignación, análisis de capacidades y robustez.',
      'mom' => [
        'Sistema informático para la generación optimizada de horarios, planificación del tráfico ferroviario, análisis de capacidades y evaluación de la robustez frente a incidencias.',
        'MOM (Módulo Optimizador de Mallas) obtiene mallas ferroviarias optimizadas de acuerdo a los requerimientos del usuario, demandas comerciales, infraestructura ferroviaria y restricciones de tráfico.',
        'Aplicado en: ADIF (actualmente no mantenido).',
      ],
      'planirailml' => [
        'Sistema de ayuda para la planificación de servicios y generación automática de horarios en servicios ferroviarios locales y periódicos (tranvías/metro).',
        'Integración con ficheros (datos/resultados) en formato RailML. Generación de horarios, asignación de trenes/conductores y análisis de capacidades.',
        'Sistema en explotación (integrado en esTRAUSS). Sistema patentado.',
      ],
      'planirailml_btn' => 'Ver PlaniRailML',
      'ertms' => [
        'El sistema adquiere datos de la infraestructura y material rodante de ficheros texto y calcula automáticamente los tiempos de sucesión y capacidad teórica máxima de los tramos, en sistemas de señalización y control ASFA, ERTMS N1/N2.',
        'Aplicado en: ADIF.',
      ],
    ],

    'material' => [
      'kicker' => 'Material',
      'title' => 'Sistemas de Optimización del Material (Recubrimiento, Particionamiento y Empaquetamiento)',
      'glass' => [
        'kicker' => 'Vidrio',
        'title' => 'Optimización del corte de vidrio plano (Optimisation System for Cutting Continuous Flat Glass)',
        'desc' => 'Sistema software para la planificación optimizada del corte del vidrio plano, considerando los pedidos (tamaño, número de piezas y nivel de calidad mínima requerida) y la calidad de la banda de vidrio, según los defectos y posición detectados por los escáneres. El sistema realiza automáticamente la agrupación óptima de pedidos y la planificación correspondiente del corte a fin de minimizar la merma producida.',
        'bullets' => [
          'Disponible para ser adaptado y aplicado. Sistema de evaluación disponible en entorno web.',
          'Visual Demo (large size file).',
          'Sistema aplicado en AGC Flat Glass Ibérica S.A. y financiado parcialmente por TETRACOM (UE).',
          'Info en ERCIM News. In: ERCIM News 107 (Oct 2016).',
          'Simuladores on-line: Info, Simulador-1, Simulador-2.',
        ],
        'pdf_btn' => 'Ver info (PDF)',
      ],
      'cardboard' => [
        'kicker' => 'Cartón',
        'title' => 'Corte Materia Prima (Cartón)',
        'desc' => 'Herramienta software para la optimización y control de procesos de corte de materia prima. Sistema software para la configuración y planificación optimizada del corte de materia prima, en bobinas continuas, maximizando las piezas cortadas y minimizando la pérdida de material. Disponible para ser adaptado y aplicado en diversos entornos.',
        'bullets' => [
          'Sistema aplicado en Río Verde Cartón, S.A., para el corte de bobinas de cartón continuas.',
          'Ver también: Abstract, TTIA’97, and IEA-AIE’98.',
        ],
      ],
    ],

    'hr' => [
      'kicker' => 'RRHH',
      'title' => 'Sistema Experto Recursos Humanos',
      'desc' => 'Sistema basado en el conocimiento para la evaluación de recursos humanos. Sistema experto para la selección de personal. Desarrollado para la empresa Studio-2000.',
    ],

    'ports' => [
      'kicker' => 'Puertos',
      'desc1' => 'Sistema software para la planificación del atraque, planificación remoción de contenedores y órdenes de carga. Sistema desarrollado para la gestión de terminales públicas de contenedores.',
      'video_btn' => 'Ver vídeo: Planificación Patio Contenedores',
    ],
  ],
];
