<?php

namespace Database\Seeders;

use App\Models\Line;
use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class DeodeiCatalogSeeder extends Seeder
{
    public function run(): void
    {
        SiteSetting::updateOrCreate(
            ['id' => 1],
            [
                'brand_name' => 'DEODEI Beauty For Life',
                'whatsapp_number' => '529932227028',
                'whatsapp_template' => 'Hola Deodei Cosmetics, vi en su catálogo web el producto *{product}* ({line}) y me gustaría recibir asesoría para pedirlo.',
                'instagram_handle' => '@deodei_cosmetics',
                'facebook_name' => 'Deodei Cosmetics',
                'email' => 'deodeicosmetics@gmail.com',
                'contact_phone' => '55 7869 4945',
            ]
        );

        $linesData = [
            [
                'name' => 'Anticaída y Fortalecedor',
                'slug' => 'anticaida-fortalecedor',
                'need_label' => 'Caída y debilitamiento',
                'description' => 'Fórmulas botánicas libres de sulfatos y parabenos diseñadas para nutrir el folículo, estimular el crecimiento y frenar la caída capilar.',
                'accent_color' => '#669966',
                'sort_order' => 1,
                'products' => [
                    [
                        'name' => 'Champú Anticaída Fortalecedor',
                        'slug' => 'champu-anticaida-fortalecedor',
                        'subtitle' => 'Estimula el crecimiento y fortalece el folículo desde la raíz',
                        'benefits' => [
                            'Detiene y previene la caída excesiva del cabello',
                            'Estimula el crecimiento de cabello nuevo y engrosa el folículo',
                            'Purifica el cuero cabelludo y ayuda a controlar grasa y caspa',
                            'Libre de sulfatos, parabenos y crueldad animal',
                        ],
                        'active_ingredients' => 'Guásimo, cacao, coco, maculí, clavo, cola de caballo, malanga, romero, ortiga, canela y minoxidil orgánico',
                        'hair_or_concern' => 'Cabello débil, fino o con caída excesiva',
                        'presentations' => '250 ml / 1000 ml',
                        'is_featured' => true,
                        'sort_order' => 1,
                    ],
                ],
            ],
            [
                'name' => 'Hidratación Intensiva',
                'slug' => 'hidratacion-intensiva',
                'need_label' => 'Resequedad y frizz',
                'description' => 'Nutrición profunda que sella la cutícula, aporta brillo, elasticidad y suavidad sin sensación pesada.',
                'accent_color' => '#2B517A',
                'sort_order' => 2,
                'products' => [
                    [
                        'name' => 'Champú Hidratación Intensiva',
                        'slug' => 'champu-hidratacion-intensiva',
                        'subtitle' => 'Limpieza suave con barrera natural anti-frizz',
                        'benefits' => [
                            'Hidratación intensiva y sellado de cutícula',
                            'Aporta brillo, suavidad y elasticidad',
                            'Protección natural contra rayos UV y resequedad',
                        ],
                        'active_ingredients' => 'Cúrcuma, cacao, coco, romero, cola de caballo, aceite de almendras dulces y manteca de karité',
                        'hair_or_concern' => 'Cabello seco, opaco o con frizz',
                        'presentations' => '250 ml / 1000 ml',
                        'is_featured' => true,
                        'sort_order' => 1,
                    ],
                    [
                        'name' => 'Acondicionador Hidratación Intensiva',
                        'slug' => 'acondicionador-hidratacion-intensiva',
                        'subtitle' => 'Desenredo inmediato, sedosidad y nutrición capilar',
                        'benefits' => [
                            'Facilita el desenredo sin trozar la fibra capilar',
                            'Mantiene la humedad interna del cabello',
                            'Controla el encrespamiento y aporta suavidad',
                        ],
                        'active_ingredients' => 'Cúrcuma, cacao, coco, romero, cola de caballo, aceite de colza y manteca de karité',
                        'hair_or_concern' => 'Cabello seco, rizado o difícil de peinar',
                        'presentations' => '250 ml / 1000 ml',
                        'is_featured' => false,
                        'sort_order' => 2,
                    ],
                    [
                        'name' => 'Crema para Peinar Hidratación Intensiva',
                        'slug' => 'crema-peinar-hidratacion-intensiva',
                        'subtitle' => 'Control de frizz y definición durante todo el día',
                        'benefits' => [
                            'Controla el frizz y sella puntas sin enjuague',
                            'Protección térmica y ambiental cotidiana',
                            'Deja el cabello manejable, suave y con brillo natural',
                        ],
                        'active_ingredients' => 'Cúrcuma, cacao, coco, romero, cola de caballo y manteca de karité',
                        'hair_or_concern' => 'Todo tipo de cabello con frizz o sequedad',
                        'presentations' => '250 ml / 500 ml',
                        'is_featured' => false,
                        'sort_order' => 3,
                    ],
                ],
            ],
            [
                'name' => 'Reconstrucción Intensiva',
                'slug' => 'reconstruccion-intensiva',
                'need_label' => 'Cabello quebradizo o dañado',
                'description' => 'Regeneración estructural con activos botánicos mexicanos para devolver fuerza, resistencia y elasticidad.',
                'accent_color' => '#5C4B8A',
                'sort_order' => 3,
                'products' => [
                    [
                        'name' => 'Champú Reconstrucción Intensiva',
                        'slug' => 'champu-reconstruccion-intensiva',
                        'subtitle' => 'Reparación profunda de la fibra capilar maltratada',
                        'benefits' => [
                            'Revitaliza y reconstruye cabellos debilitados',
                            'Reduce el quiebre y mejora la elasticidad',
                            'Equilibra el pH y fortalece el cuero cabelludo',
                        ],
                        'active_ingredients' => 'Maguey morado, fenogreco, cola de caballo, cacao, coco y almendras',
                        'hair_or_concern' => 'Cabello maltratado, quebradizo o procesado',
                        'presentations' => '250 ml / 1000 ml',
                        'is_featured' => false,
                        'sort_order' => 1,
                    ],
                    [
                        'name' => 'Acondicionador y Crema Reconstrucción Intensiva',
                        'slug' => 'acondicionador-crema-reconstruccion',
                        'subtitle' => 'Nutrición intensiva y sellado anti-quiebre',
                        'benefits' => [
                            'Nutre profundamente de medios a puntas',
                            'Combate el encrespamiento y la porosidad',
                            'Aporta brillo, fuerza y textura sedosa',
                        ],
                        'active_ingredients' => 'Maguey morado, fenogreco, cola de caballo, cacao y coco',
                        'hair_or_concern' => 'Cabello con daño mecánico o térmico',
                        'presentations' => '250 ml / 500 ml / 1000 ml',
                        'is_featured' => false,
                        'sort_order' => 2,
                    ],
                ],
            ],
            [
                'name' => 'Protección Color y Matizante',
                'slug' => 'proteccion-color-matizante',
                'need_label' => 'Cabello teñido, rubio o con canas',
                'description' => 'Prolonga la intensidad del tinte, equilibra el pH y protege contra la oxidación solar sin sulfatos agresivos.',
                'accent_color' => '#9A2A29',
                'sort_order' => 4,
                'products' => [
                    [
                        'name' => 'Champú y Crema Protección Color',
                        'slug' => 'champu-crema-proteccion-color',
                        'subtitle' => 'Conserva el tono vibrante y sella puntas tras el tinte',
                        'benefits' => [
                            'Previene la pérdida prematura de color',
                            'Equilibra el pH después de procesos de coloración',
                            'Protege contra radicales libres y radiación UV',
                        ],
                        'active_ingredients' => 'Cardo mariano, ginkgo biloba, aceite de jojoba, fenogreco, malanga, romero y cacao',
                        'hair_or_concern' => 'Cabello teñido o con mechas',
                        'presentations' => '250 ml / 1000 ml',
                        'is_featured' => false,
                        'sort_order' => 1,
                    ],
                    [
                        'name' => 'Champú Matizante Rubios y Canas',
                        'slug' => 'champu-matizante-rubios-canas',
                        'subtitle' => 'Neutraliza reflejos amarillos y aporta luminosidad',
                        'benefits' => [
                            'Matiza tonos indeseados en cabellos rubios, decolorados o canosos',
                            'Aporta brillo platinado y suavidad sin resecar',
                            'Fórmula libre de sulfatos y parabenos',
                        ],
                        'active_ingredients' => 'Extractos botánicos matizantes, jojoba y ginkgo biloba',
                        'hair_or_concern' => 'Cabello rubio, decolorado o con canas',
                        'presentations' => '250 ml / 1000 ml',
                        'is_featured' => false,
                        'sort_order' => 2,
                    ],
                ],
            ],
            [
                'name' => 'Tratamientos Profesionales y Suero Sublin',
                'slug' => 'tratamientos-profesionales-suero',
                'need_label' => 'Alisado, reparación extrema y brillo',
                'description' => 'Línea especializada para uso en casa o salón de belleza: sellado de puntas, botox capilar orgánico y taninoplastia.',
                'accent_color' => '#1F2937',
                'sort_order' => 5,
                'products' => [
                    [
                        'name' => 'Suero Sublin (Aceite Capilar)',
                        'slug' => 'suero-sublin',
                        'subtitle' => 'Elixir de aceites naturales para alto brillo y sellado de puntas',
                        'benefits' => [
                            'Sella puntas abiertas al instante sin dejar sensación grasosa',
                            'Máxima sedosidad, alto brillo y control de frizz',
                            'Estabiliza la estructura capilar y facilita el peinado',
                        ],
                        'active_ingredients' => 'Aceite de nuez de macadamia, almendras dulces, linaza, coco, jojoba, aguacate, colágeno, elastina y keratina',
                        'hair_or_concern' => 'Puntas abiertas, frizz y falta de brillo',
                        'presentations' => '120 ml',
                        'is_featured' => true,
                        'sort_order' => 1,
                    ],
                    [
                        'name' => 'Taninoplastia / Lactoplastia Organic 3 & One',
                        'slug' => 'taninoplastia-organic-3-one',
                        'subtitle' => 'Tratamiento regenerador y alaciante progresivo orgánico',
                        'benefits' => [
                            'Alisa progresivamente y elimina el encrespamiento',
                            'Reconstruye la fibra capilar con ácido hialurónico y keratina',
                            'Brillo espejo y suavidad duradera para uso profesional o en casa',
                        ],
                        'active_ingredients' => 'Taninos naturales, ácido hialurónico, colágeno, keratina, aceite de argán y germen de trigo',
                        'hair_or_concern' => 'Cabello rebelde, esponjado o con frizz severo',
                        'presentations' => '500 ml / 1000 ml',
                        'is_featured' => true,
                        'sort_order' => 2,
                    ],
                    [
                        'name' => 'Bótox Orgánica Capilar',
                        'slug' => 'botox-organica-capilar',
                        'subtitle' => 'Tratamiento de humectación intensa y rejuvenecimiento capilar',
                        'benefits' => [
                            'Rellena y revitaliza la fibra capilar dañada por químicos',
                            'Retiene la humedad y devuelve cuerpo y sedosidad',
                            'Acabado brillante y libre de estática',
                        ],
                        'active_ingredients' => 'Ácido hialurónico, colágeno, elastina, keratina, aceite de macadamia y glicerina vegetal',
                        'hair_or_concern' => 'Cabello decolorado, poroso o sin vida',
                        'presentations' => '500 ml / 1000 ml',
                        'is_featured' => false,
                        'sort_order' => 3,
                    ],
                    [
                        'name' => 'Champú Post Alisado',
                        'slug' => 'champu-post-alisado',
                        'subtitle' => 'Mantenimiento libre de sales para prolongar tratamientos',
                        'benefits' => [
                            'Prolonga la duración de taninoplastia, keratina y bótox capilar',
                            'Limpia suavemente sin barrer nutrientes ni proteínas',
                            'Mantiene el cabello liso, hidratado y manejable',
                        ],
                        'active_ingredients' => 'Aceite de argán, cola de caballo, cacao y romero',
                        'hair_or_concern' => 'Cabello con tratamientos de alisado o keratina',
                        'presentations' => '250 ml / 500 ml',
                        'is_featured' => false,
                        'sort_order' => 4,
                    ],
                ],
            ],
        ];

        foreach ($linesData as $lineItem) {
            $products = $lineItem['products'];
            unset($lineItem['products']);

            $line = Line::updateOrCreate(
                ['slug' => $lineItem['slug']],
                $lineItem
            );

            foreach ($products as $productItem) {
                $productItem['line_id'] = $line->id;
                $productItem['is_active'] = true;

                Product::updateOrCreate(
                    ['slug' => $productItem['slug']],
                    $productItem
                );
            }
        }
    }
}
