<?php

/*
 * Initial content for the generated resume. Shared by the seeders and by the
 * migration that backfills existing databases. Once loaded, everything here is
 * edited from the admin panel, not from this file.
 */
return [
    // Company => public website, linked from the PDF.
    'company_urls' => [
        'Vehicle Acquisition Network' => 'https://www.buywithvan.com/',
        'Workana' => 'https://www.workana.com/freelancer/2dabb583384666d5ff6a1ecc0208bd69',
        'iCorebiz' => 'https://www.actualisapbolivia.com/servicios/icorebiz/',
        'OsBolivia' => 'http://www.osbolivia.com/',
    ],

    // Company => role => technologies printed next to the dates.
    'tech_highlights' => [
        'Vehicle Acquisition Network' => ['Ssr. Backend Engineer' => 'Laravel, Git, AWS, SingleStore…'],
        'Workana' => ['Ssr. Backend Engineer' => 'Native PHP, Laravel, C#, Angular, Vue…'],
        'iCorebiz' => [
            'Ssr. Software Engineer' => 'SAP B1 Integrations, Laravel…',
            'Jr. Software Engineer' => 'SAP B1 Integrations, Laravel…',
        ],
        'CenturySoft' => ['Jr. Software Engineer' => '.NET, Native PHP, Xamarin, Laravel'],
        'OsBolivia' => ['Trainee Software Engineer' => '.NET, Laravel, MSSQL'],
    ],

    // Institution => place, printed after its name.
    'study_locations' => [
        'Universidad Autónoma Gabriel René Moreno' => 'Santa Cruz, Bolivia',
    ],

    // English source text => Spanish translation.
    'es' => [
        // Vehicle Acquisition Network
        'Day-to-day ownership of a large scrapper estate — overseeing failed jobs and shipping fixes as issues arise on a daily basis.' => 'Responsable del día a día de un gran conjunto de scrapers: supervisión de jobs fallidos y corrección de los problemas a medida que aparecen.',
        'Work with scrappers, using proxies and improving the infrastructure.' => 'Trabajo con scrapers, usando proxies y mejorando la infraestructura.',
        'Evolve scrapper methods, steps and the surrounding tooling.' => 'Evolución de los métodos y pasos de los scrapers y de las herramientas que los rodean.',

        // Workana
        'Led projects for many customers, almost always as a single developer or inside a small team. Agile methodologies for time management.' => 'Lideré proyectos para muchos clientes, casi siempre como único desarrollador o dentro de un equipo pequeño. Metodologías ágiles para la gestión del tiempo.',
        'International projects and clients: PKT1, Skymedia, Nubefact, EntertainmentATT, and others.' => 'Proyectos y clientes internacionales: PKT1, Skymedia, Nubefact, EntertainmentATT, entre otros.',
        'Agile methodologies to improve time management across parallel customers.' => 'Metodologías ágiles para mejorar la gestión del tiempo entre clientes en paralelo.',

        // iCorebiz
        "Led projects for several customers. Measured requirements time and organized the team's work." => 'Lideré proyectos para varios clientes. Medí el tiempo de los requerimientos y organicé el trabajo del equipo.',
        'Improved communication between the customer and the development team.' => 'Mejoré la comunicación entre el cliente y el equipo de desarrollo.',
        'Learned to communicate with internal customers and suppliers, and got better at analyzing requirements and translating them into functions — large reduction in analysis/planning time, higher delivery quality, fewer requirement errors.' => 'Aprendí a comunicarme con clientes internos y proveedores, y a analizar mejor los requerimientos y traducirlos en funciones: gran reducción del tiempo de análisis y planificación, mayor calidad en los entregables y menos errores de requerimientos.',
        "Improved organization in at least 15% of the projects I led, assigning tasks based on each developer's expertise." => 'Mejoré la organización en al menos el 15% de los proyectos que lideré, asignando las tareas según la experiencia de cada desarrollador.',
        'Maintained multiple software products in different languages and developed integrations with SAP Business One.' => 'Mantenimiento de múltiples productos de software en distintos lenguajes y desarrollo de integraciones con SAP Business One.',
        "Developed Bolivia's new electronic and computerized invoicing (Impuestos Nacionales) with a team." => 'Desarrollo en equipo de la nueva facturación electrónica y computarizada de Bolivia (Impuestos Nacionales).',
        'Created a SAP B1 Service Layer connection package, reused across many follow-up projects to speed up further development.' => 'Creación de un paquete de conexión a SAP B1 vía Service Layer, reutilizado en muchos proyectos posteriores para acelerar el desarrollo.',
        'Transformed an ERP into a lightweight e-commerce and built a REST API for an Order mobile app to reach small customers.' => 'Transformación de un ERP en un e-commerce liviano y desarrollo de una API REST para una app móvil de pedidos, para llegar a clientes pequeños.',

        // CenturySoft
        'Maintenance and development of tracking software.' => 'Mantenimiento y desarrollo de software de rastreo.',
        'Maintained the existing tracking platform and developed it forward in Laravel.' => 'Mantenimiento de la plataforma de rastreo existente y continuación de su desarrollo en Laravel.',
        'Mobile companion app built with Xamarin.' => 'App móvil complementaria desarrollada con Xamarin.',

        // OsBolivia
        'First software job. Team of seven; no version control at the time, so maintenance was a complicated job.' => 'Mi primer trabajo en software. Éramos un equipo de siete personas; en ese momento no se usaba control de versiones, por lo que el mantenimiento era complicado.',
        'Initialization as a software developer — learned to provide services to business customers.' => 'Mis inicios como desarrollador de software: aprendí a brindar servicios a clientes empresariales.',

        // Education
        'Bachelor of Informatics Engineering' => 'Licenciatura en Ingeniería Informática',
        'Bachelor degree in Informatics Engineering. Universidad Autónoma Gabriel René Moreno (UAGRM), Santa Cruz de la Sierra, Bolivia.' => 'Licenciatura en Ingeniería Informática. Universidad Autónoma Gabriel René Moreno (UAGRM), Santa Cruz de la Sierra, Bolivia.',
    ],

    // Initial value of users.resume_settings. The phone is left out on purpose:
    // this repository is public, so it is only ever typed in the admin.
    'settings' => [
        'enabled' => true,
        'location' => 'Bolivia (GMT -4)',
        'phone' => null,
        'content' => [
            'en' => [
                'button_label' => null,
                'summary' => null,
                'skills' => [
                    ['label' => 'Programming Languages', 'lines' => "Intermediate: PHP, SQL, HTML5, Java, C#\nBeginner: Ruby, TypeScript, ASP, Xamarin"],
                    ['label' => 'Frameworks and Tools', 'lines' => "Advanced: Laravel\nIntermediate: Service Layer SAP B1, Git, Jira\nBeginner: DiApi SAP B1, Rails, React Native, Xamarin, .NET Framework, Android Studio, Spring"],
                    ['label' => 'Database', 'lines' => 'Intermediate: MySQL, Postgres, SQL Server'],
                    ['label' => 'Project Management', 'lines' => 'Beginner: Scrum, Extreme Programming, Kanban'],
                    ['label' => 'Languages', 'lines' => "Speaking English: Beginner\nWriting English: Intermediate\nSpanish: Native"],
                ],
            ],
            'es' => [
                'button_label' => null,
                'summary' => null,
                'skills' => [
                    ['label' => 'Lenguajes de programación', 'lines' => "Intermedio: PHP, SQL, HTML5, Java, C#\nPrincipiante: Ruby, TypeScript, ASP, Xamarin"],
                    ['label' => 'Frameworks y herramientas', 'lines' => "Avanzado: Laravel\nIntermedio: Service Layer SAP B1, Git, Jira\nPrincipiante: DiApi SAP B1, Rails, React Native, Xamarin, .NET Framework, Android Studio, Spring"],
                    ['label' => 'Bases de datos', 'lines' => 'Intermedio: MySQL, Postgres, SQL Server'],
                    ['label' => 'Gestión de proyectos', 'lines' => 'Principiante: Scrum, Extreme Programming, Kanban'],
                    ['label' => 'Idiomas', 'lines' => "Inglés hablado: Principiante\nInglés escrito: Intermedio\nEspañol: Nativo"],
                ],
            ],
        ],
    ],
];
