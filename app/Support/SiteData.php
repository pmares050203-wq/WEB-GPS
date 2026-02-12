<?php

namespace App\Support;

class SiteData
{
    /**
     * Reconocimientos (los que me pasaste).
     * date en formato YYYY-MM-DD.
     */
    public static function awards(): array
    {
        return [
            [
                'type' => 'Reconocimiento',
                'title' => '2º Premio Accésit',
                'date' => '1992-12-01',
                'url'  => route('info_awards'),
                'desc' => '1ª Edición “Premios de Estímulo a la Investigación en Programas Europeos”, Proyecto Esprit-II nº5156 (REAKT). Resp.-UPV: A. Crespo (& F. Barber, V. Botti). Consejo Social UPV.',
            ],
            [
                'type' => 'Reconocimiento',
                'title' => 'Premio Accésit a Empresas e Instituciones',
                'date' => '1999-01-01',
                'url'  => route('info_awards'),
                'desc' => '“Desarrollo e Implantación de las Tecnologías de la Información”. VI Encuentro TI Comunidad Valenciana. Convenio de Transferencia Tecnológica (corte materia prima). Responsable: F. Barber.',
            ],
            [
                'type' => 'Reconocimiento',
                'title' => 'Premio-Accésit al mejor artículo científico (CAEPIA’99)',
                'date' => '1999-11-01',
                'url'  => route('info_awards'),
                'desc' => '“Combinación de Procesos de Clausura y CSP para la Resolución de Problemas de Scheduling”. M.I. Alfonso, F. Barber.',
            ],
            [
                'type' => 'Reconocimiento',
                'title' => 'Award for a Best Paper (IEA/AIE 2001)',
                'date' => '2001-06-01',
                'url'  => route('info_awards'),
                'desc' => '“A Mixed Closure-CSP Method to Solve Scheduling Problems”. M. I. Alfonso, F. Barber. Budapest (Hungría).',
            ],
            [
                'type' => 'Reconocimiento',
                'title' => 'Premio al Mejor Artículo Científico (Iberamia’02)',
                'date' => '2002-11-01',
                'url'  => route('info_awards'),
                'desc' => 'VIII Congreso Iberoamericano de IA (Iberamia’02). O. Sapena, E. Onaindía.',
            ],
            [
                'type' => 'Reconocimiento',
                'title' => 'Award for One of the Best Papers (SGAI 2002)',
                'date' => '2002-12-01',
                'url'  => route('info_awards'),
                'desc' => '“A Polynomial Algorithm for Continuous Non-binary Disjunctive CSPs.” M. A. Salido, F. Barber. Cambridge, UK.',
            ],
            [
                'type' => 'Reconocimiento',
                'title' => 'Roll of Honour — International Planning Competition (IPC-2, 2002)',
                'date' => '2002-09-01',
                'url'  => route('info_awards'),
                'desc' => 'AIPS’02, Toulouse (France): “TPSYS (Antonio Garrido, Eva Onaindia and Federico Barber)”.',
            ],
            [
                'type' => 'Reconocimiento',
                'title' => 'Premio a la mejor Aplicación de IA (CAEPIA-TTIA’03)',
                'date' => '2003-11-01',
                'url'  => route('info_awards'),
                'desc' => '“An Interactive Train Scheduling Tool…” F. Barber; M. A. Salido; L. Ingolotti; M. Abril; A. Lova; P. Tormos.',
            ],
            [
                'type' => 'Reconocimiento',
                'title' => 'Premio Extraordinario de Tesis Doctoral (Miguel A. Salido)',
                'date' => '2004-06-01',
                'url'  => route('info_awards'),
                'desc' => '“Polyhedra: …” Director: Federico Barber. UPV.',
            ],
            [
                'type' => 'Reconocimiento',
                'title' => 'Premio al mejor trabajo en Transferencia Tecnológica en IA (TTIA’05)',
                'date' => '2005-09-01',
                'url'  => route('info_awards'),
                'desc' => 'VI Jornadas TTIA’05 (CEDI’2005, Granada).',
            ],
            [
                'type' => 'Reconocimiento',
                'title' => 'Best Refereed Application Paper – Application Stream (AI-2006)',
                'date' => '2006-06-01',
                'url'  => route('info_awards'),
                'desc' => '“Domain Dependent Distributed Models for Railway Scheduling”. Cambridge, UK.',
            ],
            [
                'type' => 'Reconocimiento',
                'title' => 'Premio Extraordinario de Tesis Doctoral (Laura P. Ingolotti)',
                'date' => '2008-05-01',
                'url'  => route('info_awards'),
                'desc' => '“Modelos y métodos para la optimización…” Directores: Federico Barber, Pilar Tormos. UPV.',
            ],
            [
                'type' => 'Reconocimiento',
                'title' => 'Reconocimiento AEPIA a trayectoria científica destacada en IA',
                'date' => '2009-11-01',
                'url'  => route('info_awards'),
                'desc' => 'Federico Barber. Sevilla, 2009.',
            ],
            [
                'type' => 'Reconocimiento',
                'title' => 'Best AI Master Thesis 2010 Award (SAIS)',
                'date' => '2010-04-01',
                'url'  => route('info_awards'),
                'desc' => '“Constraint Programming for Random Testing of a Trading System” (KTH). Co-supervised by … y Federico Barber.',
            ],
            [
                'type' => 'Reconocimiento',
                'title' => 'Premio Extraordinario de Tesis Doctoral (Montserrat Abril López)',
                'date' => '2010-05-01',
                'url'  => route('info_awards'),
                'desc' => '“Particionamiento y resolución distribuida…” Directores: Federico Barber, Miguel A. Salido. UPV.',
            ],
            [
                'type' => 'Reconocimiento',
                'title' => 'Winner — Best Refereed Application Paper (AI-2010)',
                'date' => '2010-12-01',
                'url'  => route('info_awards'),
                'desc' => '“Artificial Intelligence Techniques for the Integration of Berth Allocation…” Cambridge, England.',
            ],
            [
                'type' => 'Reconocimiento',
                'title' => 'Reconocimiento Visitante Ilustre',
                'date' => '2013-02-01',
                'url'  => route('info_awards'),
                'desc' => 'Federico Barber. Universidad Nacional de Piura (Perú).',
            ],
        ];
    }

  
    public static function transferProjects(): array
    {
        return [
            // EJEMPLO (si quieres):
            // [
            //   'type' => 'Transferencia',
            //   'title' => 'OPTIGLASS (AGC) — Optimización de corte de vidrio',
            //   'date' => '2015-01-01',
            //   'url'  => route('transfer_projects'),
            //   'desc' => 'Contrato Transferencia Tecnológica. Coordinator/I.P.: M. A. Salido (2015–2017).',
            // ],
        ];
    }

    /**
     * Genera novedades automáticas: combina fuentes y devuelve las N más recientes.
     */
    public static function latestNews(int $limit = 3): array
    {
        $items = array_merge(self::awards(), self::transferProjects());

        usort($items, fn($a, $b) => strcmp($b['date'], $a['date']));

        return array_slice($items, 0, $limit);
    }
}
