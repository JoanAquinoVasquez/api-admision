<?php

return [
    'google_drive_folder' => env('GOOGLE_DRIVE_FOLDER'),
    'grados' => [
        'doctorado' => 1,
        'maestria' => 2,
        'segunda_especialidad' => 3,
    ],

    'carpetas_drive' => [
        1 => 'DOCTORADO',
        2 => 'MAESTRIA',
        3 => 'SEGUNDA-ESPECIALIDAD-PROFESIONAL',
    ],

    'autoridades' => [
        1 => 'Rector.', // Doctorado
        2 => 'Rector.', // Maestría
        3 => 'Decano(a).', // Segunda Especialidad
    ],

    'grados_requeridos' => [
        1 => ' grado de MAESTRO',
        2 => ' grado de BACHILLER',
        3 => ' TITULO PROFESIONAL',
    ],

    'url_documentos' => [
        'default' => 'https://drive.google.com/drive/folders/1lmdHbP0VO5IFlU-DtWt-Wm-04dZiwJxe?usp=drive_link',
        'facultades' => [
            1 => 'https://drive.google.com/drive/folders/1_XarGM36EErGcNeTUOqtry7uuYi-rUW0?usp=sharing', // FIQIA
            4 => 'https://drive.google.com/drive/folders/1N9tT000Ea8DyQLHg6IU4een08BMcAF7S', // FE
            9 => 'https://drive.google.com/drive/folders/1FqRzE0vyrgHH1j5wQxyr5K0eK_gONe12?usp=sharing', // FCCBB
        ]
    ],
    'email_images' => [
        'logo_epg' => 'https://drive.usercontent.google.com/download?id=1XdEM7PcBXuRfkkdsBp3MqlDRz4n-GsJf&export=view&authuser=0',
        'logo_unprg' => 'https://drive.usercontent.google.com/download?id=1ph6WsmccjVnNwkK70-ntCVKKdHGJucS5&export=view&authuser=0',
        'barra_colores' => 'https://drive.google.com/uc?export=view&id=1bXqmf32tJmjzpoG90fJJwkGN9N2_fKyQ',
    ],
    'cronograma' => [
        'prospecto_url' => env('ADMISSION_PROSPECTUS_URL'),
        'examen_admision' => env('ADMISSION_EXAM_DATE'),
        'periodo' => env('PERIODO_ADMISION', 'Proceso vigente'),
        // Control de Etapas (Automatización)
        // Si 'etapa_manual' tiene valor, se usará ese. Si es null, se calculará por fechas.
        'etapa_manual' => env('ADMISSION_STAGE'), // Opcional: PREINSCRIPCION, INSCRIPCION, EVALUACION, RESULTADOS, FINALIZADO o STANDBY

        'fechas_control' => [
            // Preinscripción
            'inicio_preinscripcion' => env('ADMISSION_PREINSCRIPTION_START'),
            'fin_preinscripcion' => env('ADMISSION_PREINSCRIPTION_END'),

            // Inscripción
            'inicio_inscripcion' => env('ADMISSION_INSCRIPTION_START'),
            'fin_inscripcion' => env('ADMISSION_INSCRIPTION_END'),

            // Evaluación (Examen y Entrevista)
            'inicio_evaluacion' => env('ADMISSION_EVALUATION_START'),
            'fin_evaluacion' => env('ADMISSION_EVALUATION_END'),

            // Resultados
            'resultados_publicacion' => env('ADMISSION_RESULTS_DATE'),
        ],
    ],
];
