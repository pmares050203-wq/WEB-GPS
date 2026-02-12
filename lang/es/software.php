<?php

return [
  'page_title' => 'Developed Software · IA-GPS',
  'h1' => 'Developed Software',
  'sub' => 'Technology Transfer systems. Software developed by the group in different domains: staff assignment, railway, cutting/packing, and decision support.',

  'search' => [
    'kicker' => 'Search',
    'title' => 'Search software',
    'help' => 'Filter by keyword (OPTIHPER, RailML, ERTMS, glass, cardboard, human resources, port…).',
    'placeholder' => 'Search...',
    'clear' => 'Clear',
    'aria' => 'Search',
    'original' => 'View original page',
  ],

  'labels' => [
    'system' => 'System',
  ],

  'sections' => [
    'staff' => [
      'kicker' => 'Staff',
      'title' => 'OPTIHPER (Staff Scheduling: Shifts, Tasks and Assignments)',
      'desc' => 'Software system for optimized assignment of schedules, shifts, tasks and/or destinations to a company workforce.',
      'bullets' => [
        'OptiHper Multi-section, OptiHper-Retail, OptiHper-Shifts.',
        'Efficient and flexible system, available to be adapted and applied to multiple specific environments.',
        'Software registered at the Polytechnic University of Valencia. OPTIHPER in ERCIM News.',
        'Deployed versions in operation. Patented system.',
      ],
    ],

    'rail' => [
      'kicker' => 'Railway',
      'title' => 'Systems for Railway Service Planning and Management',
      'sub' => 'Planning, timetable generation, assignment, capacity analysis and robustness.',
      'mom' => [
        'IT system for optimized timetable generation, railway traffic planning, capacity analysis and robustness evaluation under incidents.',
        'MOM (Mesh Optimizer Module) builds optimized railway timetables according to user requirements, commercial demands, railway infrastructure and traffic constraints.',
        'Applied at: ADIF (currently not maintained).',
      ],
      'planirailml' => [
        'Decision-support system for service planning and automatic timetable generation for local and periodic rail services (tram/metro).',
        'Integration with RailML files (data/results). Timetable generation, train/driver assignment and capacity analysis.',
        'Deployed system (integrated into esTRAUSS). Patented system.',
      ],
      'planirailml_btn' => 'View PlaniRailML',
      'ertms' => [
        'The system reads infrastructure and rolling stock data from text files and automatically computes headways and maximum theoretical section capacity for signalling/control systems ASFA, ERTMS L1/L2.',
        'Applied at: ADIF.',
      ],
    ],

    'material' => [
      'kicker' => 'Material',
      'title' => 'Material Optimization Systems (Coating, Partitioning and Packing)',
      'glass' => [
        'kicker' => 'Glass',
        'title' => 'Continuous Flat Glass Cutting Optimization (Optimisation System for Cutting Continuous Flat Glass)',
        'desc' => 'Software system for optimized flat-glass cutting planning considering orders (size, number of pieces and minimum required quality) and the glass ribbon quality according to defects and positions detected by scanners. The system automatically groups orders and computes the cutting plan to minimize waste.',
        'bullets' => [
          'Available to be adapted and applied. Web-based evaluation system available.',
          'Visual demo (large size file).',
          'Applied at AGC Flat Glass Ibérica S.A. and partially funded by TETRACOM (EU).',
          'ERCIM News reference (ERCIM News 107, Oct 2016).',
          'Online simulators: Info, Simulator-1, Simulator-2.',
        ],
        'pdf_btn' => 'View info (PDF)',
      ],
      'cardboard' => [
        'kicker' => 'Cardboard',
        'title' => 'Raw Material Cutting (Cardboard)',
        'desc' => 'Software tool for optimization and control of raw material cutting processes. Configuration and optimized planning for cutting raw material in continuous coils, maximizing cut pieces and minimizing material loss. Available to be adapted and applied in different environments.',
        'bullets' => [
          'Applied at Río Verde Cartón, S.A., for cutting continuous cardboard coils.',
          'See also: Abstract, TTIA’97, and IEA-AIE’98.',
        ],
      ],
    ],

    'hr' => [
      'kicker' => 'HR',
      'title' => 'Human Resources Expert System',
      'desc' => 'Knowledge-based system for human resources evaluation. Expert system for personnel selection. Developed for Studio-2000.',
    ],

    'ports' => [
      'kicker' => 'Ports',
      'desc1' => 'Software system for berth planning, container removal planning and loading orders. Developed for managing public container terminals.',
      'video_btn' => 'Watch video: Container Yard Planning',
    ],
  ],
];
