@extends('layouts.app')
@section('title', 'Proyectos I+D · IA-GPS')

@section('content')

<h1 class="section-title" style="margin-top:0;">Proyectos I+D</h1>
<p class="section-sub">
    Proyectos de investigación (nacionales e internacionales) y redes. También puedes ver los convenios de
    <a href="https://gps.blogs.upv.es/transferencia-tecnologica/" target="_blank" rel="noopener">Transferencia Tecnológica</a>.
</p>

<div class="card" style="margin-top:14px;">
    <div class="kicker">Búsqueda</div>
    <div class="title">Buscar proyectos</div>
    <p class="small">Escribe una palabra (por ejemplo: “scheduling”, “TIN”, “robust”, “railway”…)</p>

    <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:12px;">
        <div class="search" style="flex:1; min-width:260px;">
            <input id="projSearch" type="text" placeholder="Buscar en proyectos...">
            <button type="button" aria-label="Buscar">🔎</button>
        </div>
        <button class="btn btn-ghost" type="button" id="clearSearch">Limpiar</button>
    </div>
</div>

@php
$national = [
  [
    'type' => 'I+D MEC-FEDER',
    'title' => 'Tecnologías Inteligentes para la resolución centralizada y distribuída de problemas de scheduling sostenible en procesos industriales y logísticos',
    'ref' => '(TIN2016-80856-R MINECO Spain)',
    'ip' => 'Coordinator/I.P.: M. A. Salido, F. Barber',
    'years' => '(2016-2020)',
    'link' => null,
  ],
  [
    'type' => 'I+D MEC-FEDER',
    'title' => 'Técnicas inteligentes para la obtención de soluciones robustas y eficientes energéticamente en scheduling: Aplicación al transporte',
    'ref' => '(TIN2013-46511-C2-1-P MINECO Spain)',
    'ip' => 'Coordinator/I.P.: M. A. Salido, F. Barber',
    'years' => '(2014-2018)',
    'link' => null,
  ],
  [
    'type' => 'I+D MEC-FEDER',
    'title' => 'Técnicas para la evaluación y obtención de soluciones estables y robustas en problemas de optimización y satisfacción de restricciones',
    'ref' => '(TIN2010-20976-C02-01 MEC-FEDER Spain)',
    'ip' => 'Coordinator/I.P.: M. A. Salido',
    'years' => '(2011-2014)',
    'link' => 'https://users.dsic.upv.es/grupos/gps/robust/', // link en la web
  ],
  [
    'type' => 'I+D MEC / M. Fomento / FEDER',
    'title' => '“MASPORT”: Metodologías de automatización y simulación para la evaluación y mejora de la capacidad, rendimiento y nivel de servicio de terminales portuarias de contenedores.',
    'ref' => '(P19/08 I+D M. Fomento / M.E.C., Spain)',
    'ip' => 'Coordinator/I.P.: A. Monfort (Fundación ValenciaPort)',
    'years' => '(2009-2011)',
    'link' => null,
  ],
  [
    'type' => 'I+D MEC-FEDER',
    'title' => '«RobustDiSat» Desarrollo de Técnicas de Satisfacción de Restricciones para la Obtención de Soluciones Robustas en Entornos Dinámicos y Distribuidos.',
    'ref' => '(TIN2007-67943-C02-01 MEC-FEDER Spain)',
    'ip' => 'Coordinator/I.P.: F. Barber',
    'years' => '(2008-2010)',
    'link' => null,
  ],
  [
    'type' => 'UPV – INNOVA',
    'title' => 'OPTIHPERVISUAL: Asignacion optimizada de horarios a personal',
    'ref' => '',
    'ip' => 'Coordinator/I.P.: F. Barber (UPV)',
    'years' => '(2008-2009)',
    'link' => null,
  ],
  [
    'type' => 'I+D MEC-FEDER (Acc. Especiales)',
    'title' => 'Algoritmos para scheduling en entornos complejos: aplicación a la planificación Robusta y on-line de horarios ferroviarios',
    'ref' => '(TIN2007-29666-E/ MEC-FEDER Spain)',
    'ip' => 'Coordinator/I.P.: Federico Barber',
    'years' => '(2007-2008)',
    'link' => null,
  ],
  [
    'type' => '',
    'title' => 'Desarrollo de tecnologías para Problemas de Satisfacción de Restricciones Distribuidas y su aplicación a Planificación y Scheduling.',
    'ref' => 'TIN2004-06354-C02-01 – M.E.C – FEDER, Spain',
    'ip' => 'Coordinator/I.P.: Federico Barber',
    'years' => '(2005-2007)',
    'link' => 'https://users.dsic.upv.es/grupos/gps/rcd/', // link en la web
  ],
  [
    'type' => '',
    'title' => 'Sistemas inteligentes aplicados a la gestión de capacidades del tráfico ferroviario y acceso de nuevos operadores',
    'ref' => 'I+D Ministerio de Fomento, Ref. 70022/T05.',
    'ip' => 'Coordinator/I.P.: Federico Barber',
    'years' => '(2005-2007)',
    'link' => null,
  ],
  [
    'type' => '',
    'title' => 'Desarrollo de Sistemas Inteligentes de Planificación y Scheduling Aplicados a Problemas de Transporte.',
    'ref' => '(GV04B/516 Generalitat Valenciana)',
    'ip' => 'Coordinator/I.P.: Pilar Tormos',
    'years' => '(2004-2005)',
    'link' => null,
  ],
  [
    'type' => '',
    'title' => 'Sistema adaptativo multi-agente de planificacion dependiente del contexto.',
    'ref' => 'TIC2002-04146-C05-04. Ministerio de Ciencia y Tecnología.',
    'ip' => 'Coordinator/I.P.: Eva Onaindía',
    'years' => '(2003-2005)',
    'link' => null,
  ],
  [
    'type' => '',
    'title' => 'Spanish National Network on Planning, Scheduling and Temporal Reasoning',
    'ref' => 'TIN2004-20168-F MEC (Spain)',
    'ip' => 'Coordinator/I.P.: Luis Castillo (UG).',
    'years' => '(2003-2004, 2005-2006)',
    'link' => 'https://decsai.ugr.es/~luis/plan/', // link en la web
  ],
  [
    'type' => '',
    'title' => 'Integration of Planning and Scheduling (Diseño y aplicación de modelos de integración y técnicas avanzadas de planificación y scheduling.',
    'ref' => 'CTIDIB/2002/112. Generalitat Valenciana.',
    'ip' => 'Coordinator/I.P.: Federico Barber.',
    'years' => '(2002-2003)',
    'link' => null,
  ],
  [
    'type' => '',
    'title' => 'Sistema Inteligente Integrado para la Planificación y Asignación de Recursos.',
    'ref' => 'Proyecto de Investigación Interdisciplinar. PPI-05-01, UPV’2001.',
    'ip' => 'Coordinator/I.P.: Federico Barber.',
    'years' => '(2002-2003)',
    'link' => null,
  ],
  [
    'type' => '',
    'title' => 'Sistema Inteligente para la Planificación y Asignación de Recursos en un entorno multiagente – SINPAR.',
    'ref' => 'DPI2001-2094-C03-03. Ministerio de Ciencia y Tecnología.',
    'ip' => 'Coordinator/I.P.: Federico Barber.',
    'years' => '(2002-2004)',
    'link' => 'https://users.dsic.upv.es/grupos/gps/sinpar/', // link en la web
  ],
  [
    'type' => '',
    'title' => 'Stock Management for POOL Problems — Sistema de Gestion y Optimizacion de Stock para Empresas POOL.',
    'ref' => 'CICYT-FEDER nº 0887.',
    'ip' => 'Coordinator/I.P.: Vicente Botti.',
    'years' => '(1999-2001)',
    'link' => null,
  ],
  [
    'type' => '',
    'title' => 'Desarrollo de una Arquitectura Integrada de Planificacion y Scheduling Inteligente de Procesos.',
    'ref' => 'CICYT- MEC nº: TAP98-0345.',
    'ip' => 'Coordinator/I.P.: Federico Barber.',
    'years' => '(1998-1999)',
    'link' => null,
  ],
  [
    'type' => '',
    'title' => 'Entorno de Sistemas Basados en el Conocimiento de Tiempo Real.',
    'ref' => 'CICYT – MEC nº TAP94-0511-C02-01.',
    'ip' => 'Coordinator/I.P.: Vicente Botti.',
    'years' => '(1994-1997)',
    'link' => null,
  ],
  [
    'type' => '',
    'title' => 'Desarrollo de Tecnicas Informaticas para la Optimizacion de la Planificacion y Control de Procesos de Corte.',
    'ref' => 'IMPIVA, DOGV nº 2729, 17 abril 1996.',
    'ip' => 'Coordinator/I.P.: Federico Barber.',
    'years' => '(1996-1997)',
    'link' => 'https://users.dsic.upv.es/grupos/gps/corte/',
  ],
  [
    'type' => '',
    'title' => 'Sistema de Planificacion Inteligente No Lineal Multiagente.',
    'ref' => 'Generalitat Valenciana nº: GV-1112/93.',
    'ip' => 'Coordinator/I.P.: Federico Barber.',
    'years' => '(1993-1996)',
    'link' => null,
  ],
  [
    'type' => '',
    'title' => 'Metodología y Entorno para Sistemas Basados en el Conocimiento de Tiempo Real.',
    'ref' => 'CICYT – MEC nº TIC91-1287-CE.',
    'ip' => 'Coordinator/I.P.: Alfons Crespo.',
    'years' => '(1992-1994)',
    'link' => null,
  ],
  [
    'type' => '',
    'title' => 'Técnicas Avanzadas en Sistemas Informáticos para el Control de Procesos Industriales.',
    'ref' => 'CAICYT. MEC PA85-0286.',
    'ip' => 'Coordinator/I.P.: Pedro Albertos.',
    'years' => '(1987-1989)',
    'link' => null,
  ],
];

$international = [
  [
    'type' => 'FP7-UE',
    'title' => 'TETRACOM (Technology Transfer in Computing Systems) · OPTIGLASS: Artificial Intelligence-based techniques for optimizing the continuous Glass Cutting Problems',
    'ref' => 'FP7-ICT-2013-10 · Nº 609491',
    'ip' => 'Coordinator/I.P.: M. A. Salido',
    'years' => '(2015-2016)',
    'link' => null,
  ],
  [
    'type' => 'FP6 (6th Framework Programme)',
    'title' => 'ARRIVAL: Algorithms for Robust and online Railway optimization: Improving the Validity and reliAbility of Large-scale systems.',
    'ref' => 'IST-C-021235-2',
    'ip' => 'Coord-UPV: Federico Barber',
    'years' => '(2006-2009)',
    'link' => 'http://arrival.cti.gr/', // link en la web
  ],
  [
    'type' => 'ESPRIT-III',
    'title' => "COMBICAT: ‘Catalyst design and optimisation by fast combinatorial analysis’",
    'ref' => 'GRD1-1999-10696',
    'ip' => 'Coordinator/I.P.: Avelino Corma.',
    'years' => '(2000 / 2002)',
    'link' => null,
  ],
  [
    'type' => 'Network of Excellence',
    'title' => "PLANET ‘European Network of Excellence in AI Planning’",
    'ref' => 'ESPRIT Network of Excellence nº 28439, 29.656.',
    'ip' => 'Coord-UPV: Federico Barber, E. Onaindía.',
    'years' => '',
    'link' => 'http://www.planet-noe.org/',
  ],
  [
    'type' => 'ESPRIT II / III',
    'title' => 'REAKT: Environment and Methodology for Real Time Knowledge Based Systems.',
    'ref' => 'ESPRIT II 5146 (90-92), ESPRIT III 7805 (93-94).',
    'ip' => 'Coordinator/I.P.: Alfons Crespo.',
    'years' => '(1990 – 1994)',
    'link' => null,
  ],
  [
    'type' => 'BRITE/EURAM',
    'title' => 'PROMEAT: Quality Improvement in Meet Transformation Proccess by Vision Sensors and Knowledge-Based Techniques',
    'ref' => 'Project Nr. 4265 (LCS Software Factory)',
    'ip' => 'Coordinator/I.P.: Francisco Morant Anglada',
    'years' => '(1987 -1990)',
    'link' => null,
  ],
  [
    'type' => 'COMETT',
    'title' => 'Aide Informatisee a la Decision (AID)',
    'ref' => 'COMETT nº 88/3/1544/C-1 (CEE)',
    'ip' => 'Coordinator/I.P.: Alfons Crespo',
    'years' => '(1988-1990)',
    'link' => null,
  ],
];
@endphp

<div class="card" style="margin-top:16px;">
    <div class="kicker">Listado</div>
    <div class="title">Proyectos I+D Nacionales</div>
    <p class="small">Proyectos nacionales y autonómicos, con referencias y coordinadores.</p>

    <div class="grid grid-2" style="margin-top:12px;" id="nationalList">
        @foreach($national as $p)
            <div class="card soft projCard">
                <div class="kicker">{{ $p['type'] ?: 'I+D' }}</div>
                <div class="title">{{ $p['title'] }}</div>
                @if($p['ref'])
                    <p class="small"><span style="color:var(--muted)">Ref:</span> {{ $p['ref'] }}</p>
                @endif
                <p class="small">{{ $p['ip'] }} {!! $p['years'] ? '<span style="color:var(--muted)"> '.$p['years'].'</span>' : '' !!}</p>

                @if($p['link'])
                    <div style="margin-top:12px;">
                        <a class="btn btn-ghost" href="{{ $p['link'] }}" target="_blank" rel="noopener">Ver info</a>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>

<div class="card" style="margin-top:16px;">
    <div class="kicker">Listado</div>
    <div class="title">International Research Projects and Networks</div>
    <p class="small">Proyectos internacionales y redes.</p>

    <div class="grid grid-2" style="margin-top:12px;" id="internationalList">
        @foreach($international as $p)
            <div class="card soft projCard">
                <div class="kicker">{{ $p['type'] ?: 'International' }}</div>
                <div class="title">{{ $p['title'] }}</div>
                @if($p['ref'])
                    <p class="small"><span style="color:var(--muted)">Ref:</span> {{ $p['ref'] }}</p>
                @endif
                <p class="small">{{ $p['ip'] }} {!! $p['years'] ? '<span style="color:var(--muted)"> '.$p['years'].'</span>' : '' !!}</p>

                @if($p['link'])
                    <div style="margin-top:12px;">
                        <a class="btn btn-ghost" href="{{ $p['link'] }}" target="_blank" rel="noopener">Ver info</a>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>

<script>
(function(){
  const input = document.getElementById('projSearch');
  const clear = document.getElementById('clearSearch');

  function normalize(s){
    return (s || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'');
  }

  function filter(){
    const q = normalize(input.value);
    document.querySelectorAll('.projCard').forEach(card => {
      const text = normalize(card.innerText);
      card.style.display = text.includes(q) ? '' : 'none';
    });
  }

  input?.addEventListener('input', filter);
  clear?.addEventListener('click', () => { input.value=''; filter(); input.focus(); });
})();
</script>

@endsection
