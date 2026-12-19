<?php

namespace Database\Seeders;

use App\Models\Programa;
use App\Models\ConceptoPago;
use App\Models\Facultad;
use App\Models\Grado;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProgramaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $programas = [
            // MAESTRÍAS - FIQIA (2 programas)
            [
                'nombre' => 'Ciencias con mención en Gestión de la Calidad e Inocuidad de Alimentos',
                'grado_id' => 2, // MAESTRÍA
                'facultad_id' => 1, //FIQIA
                'concepto_pago_id' => 1,
                'duracion_meses' => 18,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1M2sk3B_hdpjXPwHNhjVjDrDKn0jZiqmk/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1-Zk6wnka23A7sZLSMizTAFcYLrdYf_cU/view?usp=sharing',
            ],
            [
                'nombre' => 'Ciencias con mención en Ingeniería de Procesos Industriales',
                'grado_id' => 2, // MAESTRÍA
                'facultad_id' => 1, //FIQIA
                'concepto_pago_id' => 1,
                'duracion_meses' => 18,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1WBGzXwLJOSVwcYylog2FGGqULavpiUse/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1jGZAbDX7mijmCpKs1OG2ixRC7pWxyr-z/view?usp=sharing',
            ],

            // SEGUNDAS ESPECIALIDADES - FIQIA (2 programas)
            [
                'nombre' => 'Gestión Ambiental - PRESENCIAL',
                'grado_id' => 3, // SEGUNDA ESPECIALIDAD
                'facultad_id' => 1, // FIQIA
                'concepto_pago_id' => 3,
                'duracion_meses' => 12,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1VLGbJY-yuulLQbRVID3EHSwBI8c_yFjj/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1BqqKFWs85XGpJTxOeV1wdqzCh9cbBfmf/view?usp=sharing',
            ],
            [
                'nombre' => 'Gestión Ambiental - VIRTUAL',
                'grado_id' => 3, // SEGUNDA ESPECIALIDAD
                'facultad_id' => 1, // FIQIA
                'concepto_pago_id' => 3,
                'duracion_meses' => 12,
                'modalidad' => 'VIRTUAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1VLGbJY-yuulLQbRVID3EHSwBI8c_yFjj/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1BqqKFWs85XGpJTxOeV1wdqzCh9cbBfmf/view?usp=sharing',
            ],
            [
                'nombre' => 'Educación Ambiental Intercultural - PRESENCIAL',
                'grado_id' => 3, // SEGUNDA ESPECIALIDAD
                'facultad_id' => 1, //FIQIA
                'concepto_pago_id' => 3,
                'duracion_meses' => 12,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1WCY2MqGLuI0eVfJhjnHQXezxUUmtHJnR/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1DMa94BgyzVrRoveLbRf0GSETh2halzv0/view?usp=sharing',
            ],
            [
                'nombre' => 'Educación Ambiental Intercultural - VIRTUAL',
                'grado_id' => 3, // SEGUNDA ESPECIALIDAD
                'facultad_id' => 1, //FIQIA
                'concepto_pago_id' => 3,
                'duracion_meses' => 12,
                'modalidad' => 'VIRTUAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1WCY2MqGLuI0eVfJhjnHQXezxUUmtHJnR/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1DMa94BgyzVrRoveLbRf0GSETh2halzv0/view?usp=sharing',
            ],

            // MAESTRÍAS - FICSA (4 programas)
            [
                'nombre' => 'Ciencias con mención en Ingeniería Hidráulica',
                'grado_id' => 2, // MAESTRÍA
                'facultad_id' => 2, //FICSA
                'concepto_pago_id' => 1,
                'duracion_meses' => 18,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1vqhYeEhcidBLs7xD_g5SUufR0NTMGMjY/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1pj0a3aNyNc9voYvuuHdabdkzv4lSeCPP/view?usp=sharing',
            ],
            [
                'nombre' => 'Ciencias con mención en Ordenamiento Territorial y Desarrollo Urbano',
                'grado_id' => 2, // MAESTRÍA
                'facultad_id' => 2, //FICSA
                'concepto_pago_id' => 1,
                'duracion_meses' => 18,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/152QrvgJRPSkR8SLIMwxcs8-_qd1wIn4O/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1_XiVdm5zJMl-3Slmfmr2IzfJdPFDEPNw/view?usp=sharing',
            ],
            [
                'nombre' => 'Gerencia de Obras y Construcción',
                'grado_id' => 2, // MAESTRÍA
                'facultad_id' => 2, //FICSA
                'concepto_pago_id' => 1,
                'duracion_meses' => 18,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1nkVVxINMIjADWIEg_v63REo35rXUKm4q/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1goGCXl1_ascGklAC-CZgUv32dwt5ScPt/view?usp=sharing',
            ],
            [
                'nombre' => 'Ingeniería de Sistemas con Mención en Gerencia de Tecnologías de la Información y Gestión del Software',
                'grado_id' => 2, // MAESTRÍA
                'facultad_id' => 2, //FICSA
                'concepto_pago_id' => 1,
                'duracion_meses' => 18,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1tVC96_jpQVQOHikT0l__RRYfcgxGnoGc/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1MsDDPwLDGjKT_x-Z-Cm72c36JvFUKWUJ/view?usp=sharing',
            ],

            // DOCTORADO - FICSA (1 programa)
            [
                'nombre' => 'Territorio y Urbanismo Sostenible',
                'grado_id' => 1, // DOCTORADO
                'facultad_id' => 2, //FICSA
                'concepto_pago_id' => 1,
                'duracion_meses' => 36,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1T7SyNza2NYOpCcn9Yp9hA9AXvpFztyEX/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1LlfIfzGsa8AG_Ma1lnwV8tkPqOqONjQ8/view?usp=sharing',
            ],

            // MAESTRÍAS - FACEAC (2 programas)
            [
                'nombre' => 'Ciencias con mención en Proyectos de Inversión',
                'grado_id' => 2, // MAESTRÍA
                'facultad_id' => 3, //FACEAC
                'concepto_pago_id' => 1,
                'duracion_meses' => 24,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1ipt0QgffpxzwGrwrd3OZ7D_3AaLxgIGs/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1_a4DsXJfNMBF6t1Z0DtPUzOhUweWduS4/view?usp=sharing',
            ],
            [
                'nombre' => 'Administración con mención en Gerencia Empresarial',
                'grado_id' => 2, // MAESTRÍA
                'facultad_id' => 3, //FACEAC
                'concepto_pago_id' => 1,
                'duracion_meses' => 24,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1pY3ZgtrtKyPN1KdSXJFBJQT8qDSwMUu5/view',
                'brochure' => 'https://drive.google.com/file/d/1AMK7evewvD6MeErpr6B8HqQf2F7_172m/view?usp=sharing',
            ],

            // DOCTORADO - FACEAC (1 programa)
            [
                'nombre' => 'Administración',
                'grado_id' => 1, // DOCTORADO
                'facultad_id' => 3, //FACEAC
                'concepto_pago_id' => 1,
                'duracion_meses' => 36,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1qmHt8GXNotvXNSAl-OXQ7j4h2ehe_A8S/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1mchSEUkqce31w6fACWrqnoz5VtedjNXK/view?usp=sharing',
            ],

            // MAESTRÍA - FE (1 programa)
            [
                'nombre' => 'Ciencias de Enfermería',
                'grado_id' => 2, // MAESTRÍA
                'facultad_id' => 4, // FE
                'concepto_pago_id' => 1,
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1GAGGgiEjPWP63nbFNTykmudTO83lRNHm/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1IrbsRdHShOF7P0EkC_fVg67gSxC69lAl/view?usp=sharing',
            ],

            // DOCTORADO - FE (1 programa)
            [
                'nombre' => 'Ciencias de Enfermería',
                'grado_id' => 1, // DOCTORADO
                'facultad_id' => 4, // FE
                'concepto_pago_id' => 1,
                'duracion_meses' => 36,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1k5xYvxreshkHxBR_8heqiab8kolvfDFW/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/11eFgYi8wXOrpwD8e4bVpEV6v0BWbsOOD/view?usp=sharing',
            ],

            // MAESTRÍA - FIME (1 programa)
            [
                'nombre' => 'Ciencias de la Ingeniería Mecánica y Eléctrica con mención en Energía',
                'grado_id' => 2, // MAESTRÍA
                'facultad_id' => 5, // FIME
                'concepto_pago_id' => 1,
                'duracion_meses' => 24,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1MQlqMNOVc0o6XUtRdl5d9-e6G-zdbTcp/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1sjERKOwUIl5i8Skj-Newr11qg0SRTJWZ/view?usp=sharing',
            ],

            // DOCTORADO - FIME (1 programa)
            [
                'nombre' => 'Ciencias de la Ingeniería Mecánica y Eléctrica con mención en Energía',
                'grado_id' => 1, // DOCTORADO
                'facultad_id' => 5,  // FIME
                'concepto_pago_id' => 1,
                'duracion_meses' => 36,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/199DjP8knqOqZNPW3tHdX_W6L0rMxdlmx/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1Wt2se_g4CiIEzgLFmSZgQ5mubceD2SP-/view?usp=sharing',
            ],

            // MAESTRÍAS - FDCP (3 programas)
            [
                'nombre' => 'Derecho con mención en Civil y Comercial',
                'grado_id' => 2, // MAESTRÍA
                'facultad_id' => 6, // FDCP
                'concepto_pago_id' => 1,
                'duracion_meses' => 24,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1ylWlix6QG5YLuHrggyzuz6AymudqRVQD/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1JmoX9_JHt-1RG6koS712rM2wAXDNPvoL/view?usp=sharing',
            ],
            [
                'nombre' => 'Derecho con mención en Derecho Constitucional y Procesal Constitucional',
                'grado_id' => 2, // MAESTRÍA
                'facultad_id' => 6, // FDCP
                'concepto_pago_id' => 1,
                'duracion_meses' => 24,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1XO3ER4y7GGOi_UwkAwmunbAeHfA_SIKr/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1OlW088lOyTG0oN24iQB6OPEOjJLMw-Ri/view?usp=sharing',
            ],
            [
                'nombre' => 'Derecho con mención en Derecho Penal y Procesal Penal',
                'grado_id' => 2, // MAESTRÍA
                'facultad_id' => 6, // FDCP
                'concepto_pago_id' => 1,
                'duracion_meses' => 24,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1JWF-_tAPuisZvS_WT5EtT-lzbay9Zujf/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1Tx8xb9e25JcK00CrwwJy7haj2YuxqmrF/view?usp=sharing',
            ],

            // DOCTORADO - FDCP (1 programa)
            [
                'nombre' => 'Derecho y Ciencia Política',
                'grado_id' => 1, // DOCTORADO
                'facultad_id' => 6, // FDCP
                'concepto_pago_id' => 1,
                'duracion_meses' => 36,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1xz0JZil_nV3husR_-p24nMN0xeqDRn5J/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1gizAhDey_81B1igX4ogd7aAJDWJ_0UZs/view?usp=sharing',
            ],

            // MAESTRÍA - FIA (1 programa)
            [
                'nombre' => 'Gestión Integrada de los Recursos Hídricos',
                'grado_id' => 2, // MAESTRÍA
                'facultad_id' => 7, // FIA
                'concepto_pago_id' => 1,
                'duracion_meses' => 18,
                'modalidad' => 'SEMIPRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1ntyUJGBJnRmEZbSZN7-PyaFzdDVpHRzb/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1zufFqYbBabw_W3RoHXXvaJeN2Xozh_CL/view?usp=sharing',
            ],

            // MAESTRÍA - FACHSE (4 programas)
            [
                'nombre' => 'Ciencias de la Educación con mención en Docencia y Gestión Universitaria',
                'grado_id' => 2, // MAESTRÍA
                'facultad_id' => 8, // FACHSE 
                'concepto_pago_id' => 1,
                'duracion_meses' => 18,
                'modalidad' => 'SEMIPRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/15QVBFAAEneoi3YqbRRPKA298Hm1TPtIo/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1giJ7tiTe4h3MxlqX7aUUq9BVB-yt2u2U/view?usp=sharing',
            ],
            [
                'nombre' => 'Ciencias Sociales con mención en Gestión Pública y Gerencia Social',
                'grado_id' => 2, // MAESTRÍA
                'facultad_id' => 8, // FACHSE 
                'concepto_pago_id' => 1,
                'duracion_meses' => 18,
                'modalidad' => 'SEMIPRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1on4UnheUKsVVJXlm_YPd-iZnua8DnyZN/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1h9LcHN6GY-v1hbYM9ov7Dz6IhMWtUzK1/view?usp=sharing',
            ],
            [
                'nombre' => 'Ciencias de la Educación con mención en Gerencia Educativa Estratégica',
                'grado_id' => 2, // MAESTRÍA
                'facultad_id' => 8, // FACHSE 
                'concepto_pago_id' => 1,
                'duracion_meses' => 18,
                'modalidad' => 'SEMIPRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1lailKNJ6GBpVAG43rbmUEFNo4KWQW3KE/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/14IU_hVTzUHrIXLMGBOyz8i-S0c6EIvgl/view?usp=sharing',
            ],
            [
                'nombre' => 'Ciencias de la Educación con mención en Investigación y Docencia',
                'grado_id' => 2, // MAESTRÍA
                'facultad_id' => 8, // FACHSE 
                'concepto_pago_id' => 1,
                'duracion_meses' => 18,
                'modalidad' => 'SEMIPRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1rvND8TleYTsku6IT6PR8x1yJGuSncK44/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1TxjBw4Aq2ZcRxGprVui-j3K2YCBDGkzR/view?usp=sharing',
            ],

            // DOCTORADOS - FACHSE (1 programa)
            [
                'nombre' => 'Ciencias de la Educación',
                'grado_id' => 1, // DOCTORADO
                'facultad_id' => 8, // FACHSE 
                'concepto_pago_id' => 1,
                'duracion_meses' => 36,
                'modalidad' => 'SEMIPRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1Wzx3IriRIozl5grMZ9A-CIp7MgLXt9vk/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1iqzF-zemYf_fAbEHoSVs3vL_P_ZHH7y8/view?usp=sharing',
            ],

            // SEGUNDA ESPECIALIDAD - FCCBB (1 programa)
            [
                'nombre' => 'Microbiología Clínica',
                'grado_id' => 3, // SEGUNDA ESPECIALIDAD
                'facultad_id' => 9, //FCCBB
                'concepto_pago_id' => 1,
                'duracion_meses' => 12,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1u8jmJCkEUCDXcBQoljqMl0phrijnvWY9/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1tIc1UMBJ-XJFvRto70yPtcjV2Somf070/view?usp=sharing',
            ],

            // DOCTORADO - FCCBB (1 programa)
            [
                'nombre' => 'Ciencias Ambientales',
                'grado_id' => 1, // DOCTORADO
                'facultad_id' => 9, // FCCBB
                'concepto_pago_id' => 1,
                'duracion_meses' => 36,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1RIa2RnyjD_j2mdAmd2yGhqPk-cz5Q79w/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1lmKGW0JRQVrtECeXFO7M3O9DMk6rOT4L/view?usp=sharing',
            ],

            // MAESTRÍA - FMV (1 programa)
            [
                'nombre' => 'Ciencias Veterinarias con Mención en Salud Animal',
                'grado_id' => 2, // MAESTRÍA
                'facultad_id' => 10, //FMV
                'concepto_pago_id' => 1,
                'duracion_meses' => 24,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1EF9ycTZvjWhSkjCl4N-0jk2CEpr9GNZ4/view',
                'brochure' => 'https://drive.google.com/file/d/1RL0ZQT2hopWpQNjP_PFxX5j_Yw9tIFuH/view?usp=sharing',
            ],

            // MAESTRÍAS - FAG (3 programas)
            [
                'nombre' => 'Ciencias Agrarias con mención en Agroexportación Sostenible',
                'grado_id' => 2, // MAESTRÍA
                'facultad_id' => 11, // FAG
                'concepto_pago_id' => 1,
                'duracion_meses' => 24,
                'modalidad' => 'SEMIPRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1XIpRF1TUUU85aVriPScZ_ys7dbftKlwC/view?usp=sharing', // Sin plan de estudio aún
                'brochure' => 'https://drive.google.com/file/d/1qWLS_ECdzd5HNC1Jfpicv7fuutjMmMrD/view?usp=sharing',
            ],
            [
                'nombre' => 'Manejo Sostenible de Suelos',
                'grado_id' => 2, // MAESTRÍA
                'facultad_id' => 11, // FAG
                'concepto_pago_id' => 1,
                'duracion_meses' => 24,
                'modalidad' => 'SEMIPRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1ldKYsr-9fBH7Ug73hSr_NPX8NQEEYYhb/view?usp=sharing', // Sin plan de estudio aún
                'brochure' => 'https://drive.google.com/file/d/1eUdRtQRIvG0XVD6VK3UmnWp46Pz_uMQ4/view?usp=sharing',
            ],
            [
                'nombre' => 'Ciencias con mención en Manejo Integrado de Plagas y Enfermedades',
                'grado_id' => 2, // MAESTRÍA
                'facultad_id' => 11, // FAG
                'concepto_pago_id' => 1,
                'duracion_meses' => 24,
                'modalidad' => 'SEMIPRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1BfPFL4ndic8dCuEIpxFj6m5LlfrVOdw4/view?usp=sharing', // Sin plan de estudio aún
                'brochure' => 'https://drive.google.com/file/d/1HmM46rU6oZkdvVYAuKyIfQmpt58k1ncH/view?usp=sharing',
            ],
            // Programas del catálogo 2025 que aún no están en el catálogo 2027.
            // Completar plan_estudio y brochure cuando estén disponibles los enlaces.
            [
                'nombre' => 'Ciencias de la Educación con mención en Didáctica del Idioma Inglés',
                'grado_id' => 2, // MAESTRÍA
                'facultad_id' => 8, // FACHSE
                'concepto_pago_id' => 1,
                'duracion_meses' => 18,
                'modalidad' => 'SEMIPRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1KYy_NZgm0rkCwAYpVFE8PQpiiLZbHuCb/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1w0KIy4ldDmrOgU_ll6H4mm9ZhbowRyjw/view?usp=sharing',
            ],
            [
                'nombre' => 'Ciencias de la Educación con mención en Tecnologías de la Información e Informática Educativa',
                'grado_id' => 2, // MAESTRÍA
                'facultad_id' => 8, // FACHSE
                'concepto_pago_id' => 1,
                'duracion_meses' => 18,
                'modalidad' => 'SEMIPRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1g9QVA7SLowKTXkxvNIeoTeTEQJQHZA_O/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/18PocJMMX2uGPBTcu0K8LjSguhHSVJb2d/view?usp=sharing',
            ],
            [
                'nombre' => 'Sociología',
                'grado_id' => 1, // DOCTORADO
                'facultad_id' => 8, // FACHSE
                'concepto_pago_id' => 1,
                'duracion_meses' => 36,
                'modalidad' => 'SEMIPRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1yryABNk4FIzKxOd1K-K-1Uunj-S_Xzoe/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1iWESoHZ2V2v21FTKN8X9djeiM4qQoIzQ/view?usp=sharing',
            ],
            [
                'nombre' => 'Área Organizacional y de Gestión Enfermera Especialista en Administración y Gerencia en Salud con mención en Gestión de la Calidad',
                'grado_id' => 3, // SEGUNDA ESPECIALIDAD
                'facultad_id' => 4, // FCS
                'concepto_pago_id' => 2,
                'duracion_meses' => 12,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => null,
                'brochure' => 'https://drive.google.com/file/d/1Lm6zrdgJ80oVzgW74G2AxDA5UZ_cF1hD/view?usp=sharing',
            ],
            [
                'nombre' => 'Área de Salud Pública y Comunitaria Enfermera Especialista en Salud Pública con mención en Salud Familiar',
                'grado_id' => 3,
                'facultad_id' => 4,
                'concepto_pago_id' => 2,
                'duracion_meses' => 12,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => null,
                'brochure' => null,
            ],
            [
                'nombre' => 'Área del cuidado a la Persona Enfermera Especialista en Cuidado Integral Infantil con Mención en Crecimiento y Desarrollo',
                'grado_id' => 3,
                'facultad_id' => 4,
                'concepto_pago_id' => 2,
                'duracion_meses' => 12,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1TJiazuME8aEwjvQRBm1_vpD9YVzwPtg-/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1whU0DY-g0EHYp1WvIAPHMsOSELqN1vF5/view?usp=sharing',
            ],
            [
                'nombre' => 'Área del cuidado a la Persona Enfermera Especialista en Cuidados Críticos con mención en Adulto',
                'grado_id' => 3,
                'facultad_id' => 4,
                'concepto_pago_id' => 2,
                'duracion_meses' => 12,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1KPplFKraFX7j9OZtY-4Im7NVUpS4Awmy/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1BVUuX4UP-LUn7eBAVirx7Q8mWxsCK6_A/view?usp=sharing',
            ],
            [
                'nombre' => 'Área del cuidado a la Persona Enfermera Especialista en Cuidados Críticos con mención en Neonatología',
                'grado_id' => 3,
                'facultad_id' => 4,
                'concepto_pago_id' => 2,
                'duracion_meses' => 12,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1WhfxDL7WFIfmQ__btI9cDA01waIbD_R5/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1MTxMjBF6QsRvJ5bJnvqlRnTQM_ZXODD4/view?usp=sharing',
            ],
            [
                'nombre' => 'Área del cuidado a la Persona Enfermera Especialista en Emergencia y Desastres con mención en Cuidados Hospitalarios',
                'grado_id' => 3,
                'facultad_id' => 4,
                'concepto_pago_id' => 2,
                'duracion_meses' => 12,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => null,
                'brochure' => 'https://drive.google.com/file/d/1cOHWCGRdQIu95BgT1uVL0kd3cXKoQLQs/view?usp=sharing',
            ],
            [
                'nombre' => 'Enfermería en Emergencia y Desastres. Modelo Residentado',
                'grado_id' => 3, // SEGUNDA ESPECIALIDAD
                'facultad_id' => 4, // FACULTAD DE ENFERMERÍA
                'concepto_pago_id' => 2,
                'duracion_meses' => 12,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1zoFXTOguwOwOApGXlbMsVy03-s4TnIHq/view?usp=sharing',
                'brochure' => null,
            ],
            [
                'nombre' => 'Área del cuidado a la Persona Enfermera Especialista en Gastroenterología y Procedimientos Endoscópicos con mención En Procedimientos Endoscópicos',
                'grado_id' => 3,
                'facultad_id' => 4,
                'concepto_pago_id' => 2,
                'duracion_meses' => 12,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => null,
                'brochure' => 'https://drive.google.com/file/d/1FsrYqYx4kDIiOskWwO1NnwwrORk0TuWW/view?usp=sharing',
            ],
            [
                'nombre' => 'Área del cuidado a la Persona Especialista en Enfermería Nefrológica y Urológica con mención en Diálisis',
                'grado_id' => 3,
                'facultad_id' => 4,
                'concepto_pago_id' => 2,
                'duracion_meses' => 12,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1GPEDt2GYcrrsDY_xs2BiynDou0yzhAEW/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1lw6Wz8LkbqQTPju3I2oOWyLf1Ag59Fs1/view?usp=sharing',
            ],
            [
                'nombre' => 'Área del cuidado a la Persona Especialista en Enfermería Oncológica con mención en Oncología',
                'grado_id' => 3,
                'facultad_id' => 4,
                'concepto_pago_id' => 2,
                'duracion_meses' => 12,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1E0s4CQzgpu69EH_g0F0TurqXT2oyt6JF/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1ruWAxZN-kCLCbfzM8WuXh_NiOxvodbuT/view?usp=sharing',
            ],
            [
                'nombre' => 'Área del Cuidado a la Persona Especialista en Enfermería Pediátrica Y Neonatología con mención en Pediatría',
                'grado_id' => 3,
                'facultad_id' => 4,
                'concepto_pago_id' => 2,
                'duracion_meses' => 12,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1hj4-vIGvDvGa_fFav-oS609pHixXAQUG/view?usp=sharing',
                'brochure' => 'https://drive.google.com/file/d/1sISfDh-qjgDhJdvrkWISTRvlyf-n_uBM/view?usp=sharing',
            ],
            [
                'nombre' => 'Área de Salud Pública y Comunitaria Enfermera Especialista en Salud Ocupacional con mención en Salud Ocupacional',
                'grado_id' => 3,
                'facultad_id' => 4,
                'concepto_pago_id' => 2,
                'duracion_meses' => 12,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1o99UYYt-P05ULnaHDb1zkP-yCdpshYy9/view?usp=sharing',
                'brochure' => null,
            ],
            [
                'nombre' => 'Área del Cuidado a la Persona Enfermera Especialista en Centro Quirúrgico Especializado con mención en Centro Quirúrgico',
                'grado_id' => 3,
                'facultad_id' => 4,
                'concepto_pago_id' => 2,
                'duracion_meses' => 12,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1_fF7t8a9R_zgVagaDyIwcmOuFZp84xWl/view?usp=sharing',
                'brochure' => null,
            ],
            // PROGRAMAS 2027-I
            [
                'nombre' => 'Ciencias con mención en Ingeniería Geotécnica',
                'grado_id' => 2,
                'facultad_id' => 2,
                'concepto_pago_id' => 1,
                'duracion_meses' => 18,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1UAeE4zbXKF8kR5Z7D96JPmsPPJB0wFVm/view?usp=sharing', // Sin plan de estudio aún
                'brochure' => null
            ],
            [
                'nombre' => 'Ciencias con mención en Ingeniería Estructural',
                'grado_id' => 2,
                'facultad_id' => 2,
                'concepto_pago_id' => 1,
                'modalidad' => 'PRESENCIAL',
                'duracion_meses' => 18,
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1oMpbNiHqSbVZoHHMIKWX2-sR8HZzTEcq/view?usp=sharing', // Sin plan de estudio aún
                'brochure' => null
            ],
            [
                'nombre' => 'Ciencias Pecuarias con mención en Producción Animal',
                'grado_id' => 2,
                'facultad_id' => 12,
                'concepto_pago_id' => 1,
                'modalidad' => 'SEMIPRESENCIAL',
                'duracion_meses' => 24,
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/1abDznbCK7fi0594261leB2bBBIce4e--/view?usp=sharing', // Sin plan de estudio aún
                'brochure' => null
            ],
            [
                'nombre' => 'Análisis Clínicos',
                'grado_id' => 3,
                'facultad_id' => 9,
                'concepto_pago_id' => 1,
                'duracion_meses' => 12,
                'modalidad' => 'PRESENCIAL',
                'vacantes' => 30,
                'plan_estudio' => 'https://drive.google.com/file/d/16a-b75eeyb327CM3epYQ3OyXYpnjge-J/view?usp=sharing', // Sin plan de estudio aún
                'brochure' => null
            ]
        ];

        foreach ($programas as $programaData) {
            Programa::create($programaData);
        }
    }
}
