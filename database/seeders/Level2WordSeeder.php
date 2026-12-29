<?php

namespace Database\Seeders;

use App\Models\Word;
use Illuminate\Database\Seeder;

class Level2WordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Seeds direct/open syllable words (plus TORTUGA as requested) for Level 2 (Palabras Mágicas).
     */
    public function run(): void
    {
        Word::where('level', 2)->delete();

        $wordsLevel2 = [
            // Animales (sílabas directas + TORTUGA)
            ['word' => 'GATO', 'emoji' => '🐱', 'syllables' => ['GA', 'TO'], 'phonetic' => 'gato'],
            ['word' => 'PERRO', 'emoji' => '🐶', 'syllables' => ['PE', 'RRO'], 'phonetic' => 'perro'],
            ['word' => 'SAPO', 'emoji' => '🐸', 'syllables' => ['SA', 'PO'], 'phonetic' => 'sapo'],
            ['word' => 'LORO', 'emoji' => '🦜', 'syllables' => ['LO', 'RO'], 'phonetic' => 'loro'],
            ['word' => 'PATO', 'emoji' => '🦆', 'syllables' => ['PA', 'TO'], 'phonetic' => 'pato'],
            ['word' => 'VACA', 'emoji' => '🐮', 'syllables' => ['VA', 'CA'], 'phonetic' => 'vaca'],
            ['word' => 'MONO', 'emoji' => '🐵', 'syllables' => ['MO', 'NO'], 'phonetic' => 'mono'],
            ['word' => 'FOCA', 'emoji' => '🦭', 'syllables' => ['FO', 'CA'], 'phonetic' => 'foca'],
            ['word' => 'LOBO', 'emoji' => '🐺', 'syllables' => ['LO', 'BO'], 'phonetic' => 'lobo'],
            ['word' => 'TORO', 'emoji' => '🐂', 'syllables' => ['TO', 'RO'], 'phonetic' => 'toro'],
            ['word' => 'MULA', 'emoji' => '🐴', 'syllables' => ['MU', 'LA'], 'phonetic' => 'mula'],
            ['word' => 'PUMA', 'emoji' => '🐆', 'syllables' => ['PU', 'MA'], 'phonetic' => 'puma'],
            ['word' => 'RANA', 'emoji' => '🐸', 'syllables' => ['RA', 'NA'], 'phonetic' => 'rana'],
            ['word' => 'OSO', 'emoji' => '🐻', 'syllables' => ['O', 'SO'], 'phonetic' => 'oso'],
            ['word' => 'RATA', 'emoji' => '🐀', 'syllables' => ['RA', 'TA'], 'phonetic' => 'rata'],
            ['word' => 'PALOMA', 'emoji' => '🕊️', 'syllables' => ['PA', 'LO', 'MA'], 'phonetic' => 'paloma'],
            ['word' => 'CONEJO', 'emoji' => '🐰', 'syllables' => ['CO', 'NE', 'JO'], 'phonetic' => 'conejo'],
            ['word' => 'JIRAFA', 'emoji' => '🦒', 'syllables' => ['JI', 'RA', 'FA'], 'phonetic' => 'jirafa'],
            ['word' => 'OVEJA', 'emoji' => '🐑', 'syllables' => ['O', 'VE', 'JA'], 'phonetic' => 'oveja'],
            ['word' => 'CABALLO', 'emoji' => '🐴', 'syllables' => ['CA', 'BA', 'LLO'], 'phonetic' => 'caballo'],
            ['word' => 'GALLINA', 'emoji' => '🐔', 'syllables' => ['GA', 'LLI', 'NA'], 'phonetic' => 'gallina'],
            ['word' => 'POLLITO', 'emoji' => '🐥', 'syllables' => ['PO', 'LLI', 'TO'], 'phonetic' => 'pollito'],
            ['word' => 'TORTUGA', 'emoji' => '🐢', 'syllables' => ['TOR', 'TU', 'GA'], 'phonetic' => 'tortuga'],
            ['word' => 'BALLENA', 'emoji' => '🐋', 'syllables' => ['BA', 'LLE', 'NA'], 'phonetic' => 'ballena'],
            ['word' => 'GUSANO', 'emoji' => '🐛', 'syllables' => ['GU', 'SA', 'NO'], 'phonetic' => 'gusano'],
            ['word' => 'ABEJA', 'emoji' => '🐝', 'syllables' => ['A', 'BE', 'JA'], 'phonetic' => 'abeja'],
            ['word' => 'ARAÑA', 'emoji' => '🕷️', 'syllables' => ['A', 'RA', 'ÑA'], 'phonetic' => 'araña'],
            ['word' => 'ZORRO', 'emoji' => '🦊', 'syllables' => ['ZO', 'RRO'], 'phonetic' => 'zorro'],
            ['word' => 'BURRO', 'emoji' => '🫏', 'syllables' => ['BU', 'RRO'], 'phonetic' => 'burro'],
            ['word' => 'BÚHO', 'emoji' => '🦉', 'syllables' => ['BÚ', 'HO'], 'phonetic' => 'búho'],
            ['word' => 'PAVO', 'emoji' => '🦃', 'syllables' => ['PA', 'VO'], 'phonetic' => 'pavo'],
            ['word' => 'CAMELLO', 'emoji' => '🐫', 'syllables' => ['CA', 'ME', 'LLO'], 'phonetic' => 'camello'],
            ['word' => 'KOALA', 'emoji' => '🐨', 'syllables' => ['KO', 'A', 'LA'], 'phonetic' => 'koala'],

            // Frutas, Verduras y Alimentos
            ['word' => 'PERA', 'emoji' => '🍐', 'syllables' => ['PE', 'RA'], 'phonetic' => 'pera'],
            ['word' => 'BANANA', 'emoji' => '🍌', 'syllables' => ['BA', 'NA', 'NA'], 'phonetic' => 'banana'],
            ['word' => 'UVA', 'emoji' => '🍇', 'syllables' => ['U', 'VA'], 'phonetic' => 'uva'],
            ['word' => 'PIÑA', 'emoji' => '🍍', 'syllables' => ['PI', 'ÑA'], 'phonetic' => 'piña'],
            ['word' => 'COCO', 'emoji' => '🥥', 'syllables' => ['CO', 'CO'], 'phonetic' => 'coco'],
            ['word' => 'MORA', 'emoji' => '🫐', 'syllables' => ['MO', 'RA'], 'phonetic' => 'mora'],
            ['word' => 'LIMA', 'emoji' => '🍋', 'syllables' => ['LI', 'MA'], 'phonetic' => 'lima'],
            ['word' => 'CEREZA', 'emoji' => '🍒', 'syllables' => ['CE', 'RE', 'ZA'], 'phonetic' => 'cereza'],
            ['word' => 'TOMATE', 'emoji' => '🍅', 'syllables' => ['TO', 'MA', 'TE'], 'phonetic' => 'tomate'],
            ['word' => 'PAPA', 'emoji' => '🥔', 'syllables' => ['PA', 'PA'], 'phonetic' => 'papa'],
            ['word' => 'CEBOLLA', 'emoji' => '🧅', 'syllables' => ['CE', 'BO', 'LLA'], 'phonetic' => 'cebolla'],
            ['word' => 'LECHUGA', 'emoji' => '🥬', 'syllables' => ['LE', 'CHU', 'GA'], 'phonetic' => 'lechuga'],
            ['word' => 'SOPA', 'emoji' => '🥣', 'syllables' => ['SO', 'PA'], 'phonetic' => 'sopa'],
            ['word' => 'PIZZA', 'emoji' => '🍕', 'syllables' => ['PI', 'ZZA'], 'phonetic' => 'pizza'],
            ['word' => 'JUGO', 'emoji' => '🧃', 'syllables' => ['JU', 'GO'], 'phonetic' => 'jugo'],
            ['word' => 'HELADO', 'emoji' => '🍨', 'syllables' => ['HE', 'LA', 'DO'], 'phonetic' => 'helado'],
            ['word' => 'LECHE', 'emoji' => '🥛', 'syllables' => ['LE', 'CHE'], 'phonetic' => 'leche'],
            ['word' => 'QUESO', 'emoji' => '🧀', 'syllables' => ['QUE', 'SO'], 'phonetic' => 'queso'],
            ['word' => 'POLLO', 'emoji' => '🍗', 'syllables' => ['PO', 'LLO'], 'phonetic' => 'pollo'],
            ['word' => 'GALLETA', 'emoji' => '🍪', 'syllables' => ['GA', 'LLE', 'TA'], 'phonetic' => 'galleta'],
            ['word' => 'DONA', 'emoji' => '🍩', 'syllables' => ['DO', 'NA'], 'phonetic' => 'dona'],
            ['word' => 'CHOCOLATE', 'emoji' => '🍫', 'syllables' => ['CHO', 'CO', 'LA', 'TE'], 'phonetic' => 'chocolate'],
            ['word' => 'CARAMELO', 'emoji' => '🍬', 'syllables' => ['CA', 'RA', 'ME', 'LO'], 'phonetic' => 'caramelo'],
            ['word' => 'MANÍ', 'emoji' => '🥜', 'syllables' => ['MA', 'NÍ'], 'phonetic' => 'maní'],
            ['word' => 'KIWI', 'emoji' => '🥝', 'syllables' => ['KI', 'WI'], 'phonetic' => 'kiwi'],
            ['word' => 'GELATINA', 'emoji' => '🍮', 'syllables' => ['GE', 'LA', 'TI', 'NA'], 'phonetic' => 'gelatina'],
            ['word' => 'FIDEOS', 'emoji' => '🍝', 'syllables' => ['FI', 'DE', 'OS'], 'phonetic' => 'fideos'],
            ['word' => 'PURÉ', 'emoji' => '🥣', 'syllables' => ['PU', 'RÉ'], 'phonetic' => 'puré'],
            ['word' => 'MASA', 'emoji' => '🥟', 'syllables' => ['MA', 'SA'], 'phonetic' => 'masa'],

            // Hogar y Escuela
            ['word' => 'CASA', 'emoji' => '🏠', 'syllables' => ['CA', 'SA'], 'phonetic' => 'casa'],
            ['word' => 'SALA', 'emoji' => '🛋️', 'syllables' => ['SA', 'LA'], 'phonetic' => 'sala'],
            ['word' => 'MESA', 'emoji' => '🪑', 'syllables' => ['ME', 'SA'], 'phonetic' => 'mesa'],
            ['word' => 'SILLA', 'emoji' => '🪑', 'syllables' => ['SI', 'LLA'], 'phonetic' => 'silla'],
            ['word' => 'CAMA', 'emoji' => '🛏️', 'syllables' => ['CA', 'MA'], 'phonetic' => 'cama'],
            ['word' => 'TAZA', 'emoji' => '☕', 'syllables' => ['TA', 'ZA'], 'phonetic' => 'taza'],
            ['word' => 'COPA', 'emoji' => '🥂', 'syllables' => ['CO', 'PA'], 'phonetic' => 'copa'],
            ['word' => 'TAPA', 'emoji' => '🫙', 'syllables' => ['TA', 'PA'], 'phonetic' => 'tapa'],
            ['word' => 'VASO', 'emoji' => '🥛', 'syllables' => ['VA', 'SO'], 'phonetic' => 'vaso'],
            ['word' => 'OLLA', 'emoji' => '🍲', 'syllables' => ['O', 'LLA'], 'phonetic' => 'olla'],
            ['word' => 'CUCHARA', 'emoji' => '🥄', 'syllables' => ['CU', 'CHA', 'RA'], 'phonetic' => 'cuchara'],
            ['word' => 'TETERA', 'emoji' => '🫖', 'syllables' => ['TE', 'TE', 'RA'], 'phonetic' => 'tetera'],
            ['word' => 'SOFÁ', 'emoji' => '🛋️', 'syllables' => ['SO', 'FÁ'], 'phonetic' => 'sofá'],
            ['word' => 'LLAVE', 'emoji' => '🔑', 'syllables' => ['LLA', 'VE'], 'phonetic' => 'llave'],
            ['word' => 'VELA', 'emoji' => '🕯️', 'syllables' => ['VE', 'LA'], 'phonetic' => 'vela'],
            ['word' => 'FOCO', 'emoji' => '💡', 'syllables' => ['FO', 'CO'], 'phonetic' => 'foco'],
            ['word' => 'BOTELLA', 'emoji' => '🍼', 'syllables' => ['BO', 'TE', 'LLA'], 'phonetic' => 'botella'],
            ['word' => 'CAJA', 'emoji' => '📦', 'syllables' => ['CA', 'JA'], 'phonetic' => 'caja'],
            ['word' => 'LATA', 'emoji' => '🥫', 'syllables' => ['LA', 'TA'], 'phonetic' => 'lata'],
            ['word' => 'LUPA', 'emoji' => '🔍', 'syllables' => ['LU', 'PA'], 'phonetic' => 'lupa'],
            ['word' => 'PALA', 'emoji' => '🪴', 'syllables' => ['PA', 'LA'], 'phonetic' => 'pala'],
            ['word' => 'PILA', 'emoji' => '🔋', 'syllables' => ['PI', 'LA'], 'phonetic' => 'pila'],
            ['word' => 'TINA', 'emoji' => '🛁', 'syllables' => ['TI', 'NA'], 'phonetic' => 'tina'],
            ['word' => 'MACETA', 'emoji' => '🪴', 'syllables' => ['MA', 'CE', 'TA'], 'phonetic' => 'maceta'],
            ['word' => 'CEPILLO', 'emoji' => '🪥', 'syllables' => ['CE', 'PI', 'LLO'], 'phonetic' => 'cepillo'],
            ['word' => 'TOALLA', 'emoji' => '🧖', 'syllables' => ['TO', 'A', 'LLA'], 'phonetic' => 'toalla'],
            ['word' => 'BASURA', 'emoji' => '🗑️', 'syllables' => ['BA', 'SU', 'RA'], 'phonetic' => 'basura'],
            ['word' => 'TIJERA', 'emoji' => '✂️', 'syllables' => ['TI', 'JE', 'RA'], 'phonetic' => 'tijera'],
            ['word' => 'GOMA', 'emoji' => '🧴', 'syllables' => ['GO', 'MA'], 'phonetic' => 'goma'],
            ['word' => 'MOCHILA', 'emoji' => '🎒', 'syllables' => ['MO', 'CHI', 'LA'], 'phonetic' => 'mochila'],
            ['word' => 'MAPA', 'emoji' => '🗺️', 'syllables' => ['MA', 'PA'], 'phonetic' => 'mapa'],
            ['word' => 'FOTO', 'emoji' => '📷', 'syllables' => ['FO', 'TO'], 'phonetic' => 'foto'],
            ['word' => 'CUNA', 'emoji' => '👶', 'syllables' => ['CU', 'NA'], 'phonetic' => 'cuna'],
            ['word' => 'ROPERO', 'emoji' => '🚪', 'syllables' => ['RO', 'PE', 'RO'], 'phonetic' => 'ropero'],
            ['word' => 'TELE', 'emoji' => '📺', 'syllables' => ['TE', 'LE'], 'phonetic' => 'tele'],
            ['word' => 'LANA', 'emoji' => '🧶', 'syllables' => ['LA', 'NA'], 'phonetic' => 'lana'],
            ['word' => 'MALETA', 'emoji' => '🧳', 'syllables' => ['MA', 'LE', 'TA'], 'phonetic' => 'maleta'],
            ['word' => 'MONEDA', 'emoji' => '🪙', 'syllables' => ['MO', 'NE', 'DA'], 'phonetic' => 'moneda'],

            // Ropa y Accesorios
            ['word' => 'ROPA', 'emoji' => '👕', 'syllables' => ['RO', 'PA'], 'phonetic' => 'ropa'],
            ['word' => 'POLO', 'emoji' => '👕', 'syllables' => ['PO', 'LO'], 'phonetic' => 'polo'],
            ['word' => 'BATA', 'emoji' => '🥼', 'syllables' => ['BA', 'TA'], 'phonetic' => 'bata'],
            ['word' => 'CAMISA', 'emoji' => '👔', 'syllables' => ['CA', 'MI', 'SA'], 'phonetic' => 'camisa'],
            ['word' => 'ZAPATO', 'emoji' => '👞', 'syllables' => ['ZA', 'PA', 'TO'], 'phonetic' => 'zapato'],
            ['word' => 'ZAPATILLA', 'emoji' => '👟', 'syllables' => ['ZA', 'PA', 'TI', 'LLA'], 'phonetic' => 'zapatilla'],
            ['word' => 'BOTA', 'emoji' => '👢', 'syllables' => ['BO', 'TA'], 'phonetic' => 'bota'],
            ['word' => 'GORRO', 'emoji' => '🧢', 'syllables' => ['GO', 'RRO'], 'phonetic' => 'gorro'],
            ['word' => 'CASACA', 'emoji' => '🧥', 'syllables' => ['CA', 'SA', 'CA'], 'phonetic' => 'casaca'],
            ['word' => 'CORONA', 'emoji' => '👑', 'syllables' => ['CO', 'RO', 'NA'], 'phonetic' => 'corona'],
            ['word' => 'ANILLO', 'emoji' => '💍', 'syllables' => ['A', 'NI', 'LLO'], 'phonetic' => 'anillo'],

            // Juguetes y Vehículos
            ['word' => 'PELOTA', 'emoji' => '⚽', 'syllables' => ['PE', 'LO', 'TA'], 'phonetic' => 'pelota'],
            ['word' => 'BOLA', 'emoji' => '⚽', 'syllables' => ['BO', 'LA'], 'phonetic' => 'bola'],
            ['word' => 'MUÑECA', 'emoji' => '🪆', 'syllables' => ['MU', 'ÑE', 'CA'], 'phonetic' => 'muñeca'],
            ['word' => 'CARRO', 'emoji' => '🚗', 'syllables' => ['CA', 'RRO'], 'phonetic' => 'carro'],
            ['word' => 'MOTO', 'emoji' => '🏍️', 'syllables' => ['MO', 'TO'], 'phonetic' => 'moto'],
            ['word' => 'BOTE', 'emoji' => '🛶', 'syllables' => ['BO', 'TE'], 'phonetic' => 'bote'],
            ['word' => 'COHETE', 'emoji' => '🚀', 'syllables' => ['CO', 'HE', 'TE'], 'phonetic' => 'cohete'],
            ['word' => 'COMETA', 'emoji' => '🪁', 'syllables' => ['CO', 'ME', 'TA'], 'phonetic' => 'cometa'],
            ['word' => 'DADO', 'emoji' => '🎲', 'syllables' => ['DA', 'DO'], 'phonetic' => 'dado'],
            ['word' => 'YOYO', 'emoji' => '🪀', 'syllables' => ['YO', 'YO'], 'phonetic' => 'yoyo'],
            ['word' => 'GUITARRA', 'emoji' => '🎸', 'syllables' => ['GUI', 'TA', 'RRA'], 'phonetic' => 'guitarra'],
            ['word' => 'PITO', 'emoji' => '🪈', 'syllables' => ['PI', 'TO'], 'phonetic' => 'pito'],
            ['word' => 'PATINETA', 'emoji' => '🛹', 'syllables' => ['PA', 'TI', 'NE', 'TA'], 'phonetic' => 'patineta'],

            // Naturaleza y Clima
            ['word' => 'LUNA', 'emoji' => '🌙', 'syllables' => ['LU', 'NA'], 'phonetic' => 'luna'],
            ['word' => 'NUBE', 'emoji' => '☁️', 'syllables' => ['NU', 'BE'], 'phonetic' => 'nube'],
            ['word' => 'GOTA', 'emoji' => '💧', 'syllables' => ['GO', 'TA'], 'phonetic' => 'gota'],
            ['word' => 'RAYO', 'emoji' => '⚡', 'syllables' => ['RA', 'YO'], 'phonetic' => 'rayo'],
            ['word' => 'RÍO', 'emoji' => '🌊', 'syllables' => ['RÍ', 'O'], 'phonetic' => 'río'],
            ['word' => 'LAGO', 'emoji' => '🏞️', 'syllables' => ['LA', 'GO'], 'phonetic' => 'lago'],
            ['word' => 'CERRO', 'emoji' => '⛰️', 'syllables' => ['CE', 'RRO'], 'phonetic' => 'cerro'],
            ['word' => 'ARENA', 'emoji' => '🏖️', 'syllables' => ['A', 'RE', 'NA'], 'phonetic' => 'arena'],
            ['word' => 'ROCA', 'emoji' => '🪨', 'syllables' => ['RO', 'CA'], 'phonetic' => 'roca'],
            ['word' => 'HOJA', 'emoji' => '🍃', 'syllables' => ['HO', 'JA'], 'phonetic' => 'hoja'],
            ['word' => 'RAMA', 'emoji' => '🌿', 'syllables' => ['RA', 'MA'], 'phonetic' => 'rama'],
            ['word' => 'ROSA', 'emoji' => '🌹', 'syllables' => ['RO', 'SA'], 'phonetic' => 'rosa'],
            ['word' => 'PINO', 'emoji' => '🌲', 'syllables' => ['PI', 'NO'], 'phonetic' => 'pino'],
            ['word' => 'NIDO', 'emoji' => '🪺', 'syllables' => ['NI', 'DO'], 'phonetic' => 'nido'],

            // Cuerpo y Personas
            ['word' => 'OJO', 'emoji' => '👁️', 'syllables' => ['O', 'JO'], 'phonetic' => 'ojo'],
            ['word' => 'BOCA', 'emoji' => '👄', 'syllables' => ['BO', 'CA'], 'phonetic' => 'boca'],
            ['word' => 'MANO', 'emoji' => '✋', 'syllables' => ['MA', 'NO'], 'phonetic' => 'mano'],
            ['word' => 'DEDO', 'emoji' => '👆', 'syllables' => ['DE', 'DO'], 'phonetic' => 'dedo'],
            ['word' => 'CODO', 'emoji' => '💪', 'syllables' => ['CO', 'DO'], 'phonetic' => 'codo'],
            ['word' => 'OREJA', 'emoji' => '👂', 'syllables' => ['O', 'RE', 'JA'], 'phonetic' => 'oreja'],
            ['word' => 'PELO', 'emoji' => '💇', 'syllables' => ['PE', 'LO'], 'phonetic' => 'pelo'],
            ['word' => 'UÑA', 'emoji' => '💅', 'syllables' => ['U', 'ÑA'], 'phonetic' => 'uña'],
            ['word' => 'CARA', 'emoji' => '😊', 'syllables' => ['CA', 'RA'], 'phonetic' => 'cara'],
            ['word' => 'CABEZA', 'emoji' => '🗣️', 'syllables' => ['CA', 'BE', 'ZA'], 'phonetic' => 'cabeza'],
            ['word' => 'RODILLA', 'emoji' => '🦵', 'syllables' => ['RO', 'DI', 'LLA'], 'phonetic' => 'rodilla'],
            ['word' => 'BIGOTE', 'emoji' => '🥸', 'syllables' => ['BI', 'GO', 'TE'], 'phonetic' => 'bigote'],
            ['word' => 'BEBÉ', 'emoji' => '👶', 'syllables' => ['BE', 'BÉ'], 'phonetic' => 'bebé'],
            ['word' => 'NIÑO', 'emoji' => '👦', 'syllables' => ['NI', 'ÑO'], 'phonetic' => 'niño'],
            ['word' => 'NIÑA', 'emoji' => '👧', 'syllables' => ['NI', 'ÑA'], 'phonetic' => 'niña'],
            ['word' => 'MAMÁ', 'emoji' => '👩', 'syllables' => ['MA', 'MÁ'], 'phonetic' => 'mamá'],
            ['word' => 'PAPÁ', 'emoji' => '👨', 'syllables' => ['PA', 'PÁ'], 'phonetic' => 'papá'],
            ['word' => 'TÍO', 'emoji' => '🧑', 'syllables' => ['TÍ', 'O'], 'phonetic' => 'tío'],
            ['word' => 'TÍA', 'emoji' => '👩', 'syllables' => ['TÍ', 'A'], 'phonetic' => 'tía'],
            ['word' => 'AMIGO', 'emoji' => '🧑‍🤝‍🧑', 'syllables' => ['A', 'MI', 'GO'], 'phonetic' => 'amigo'],
            ['word' => 'MAGO', 'emoji' => '🧙', 'syllables' => ['MA', 'GO'], 'phonetic' => 'mago'],
            ['word' => 'PAYASO', 'emoji' => '🤡', 'syllables' => ['PA', 'YA', 'SO'], 'phonetic' => 'payaso'],
        ];

        foreach ($wordsLevel2 as $data) {
            Word::updateOrCreate(
                [
                    'word' => $data['word'],
                    'level' => 2,
                ],
                [
                    'emoji' => $data['emoji'],
                    'syllables' => $data['syllables'],
                    'phonetic' => $data['phonetic'],
                    'is_active' => true,
                ]
            );
        }
    }
}
