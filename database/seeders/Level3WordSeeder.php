<?php

namespace Database\Seeders;

use App\Models\Word;
use Illuminate\Database\Seeder;

class Level3WordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Seeds words with consonant blends (trabadas), closed syllables (CVC/VC), and diphthongs for Level 3 (Súper Palabras).
     * All words have at least 2 syllables.
     */
    public function run(): void
    {
        Word::where('level', 3)->delete();

        $wordsLevel3 = [
            // =================================================================
            // A. SÍLABAS CERRADAS (TERMINADAS EN CONSONANTE) Y DIPTONGOS
            // =================================================================
            ['word' => 'DELFÍN', 'emoji' => '🐬', 'syllables' => ['DEL', 'FÍN'], 'phonetic' => 'delfín'],
            ['word' => 'MOSCA', 'emoji' => '🪰', 'syllables' => ['MOS', 'CA'], 'phonetic' => 'mosca'],
            ['word' => 'RATÓN', 'emoji' => '🐭', 'syllables' => ['RA', 'TÓN'], 'phonetic' => 'ratón'],
            ['word' => 'CERDO', 'emoji' => '🐷', 'syllables' => ['CER', 'DO'], 'phonetic' => 'cerdo'],
            ['word' => 'CISNE', 'emoji' => '🦢', 'syllables' => ['CIS', 'NE'], 'phonetic' => 'cisne'],
            ['word' => 'PINGÜINO', 'emoji' => '🐧', 'syllables' => ['PIN', 'GÜI', 'NO'], 'phonetic' => 'pingüino'],
            ['word' => 'TUCÁN', 'emoji' => '🦜', 'syllables' => ['TU', 'CÁN'], 'phonetic' => 'tucán'],
            ['word' => 'PANDA', 'emoji' => '🐼', 'syllables' => ['PAN', 'DA'], 'phonetic' => 'panda'],
            ['word' => 'PULPO', 'emoji' => '🐙', 'syllables' => ['PUL', 'PO'], 'phonetic' => 'pulpo'],
            ['word' => 'MANZANA', 'emoji' => '🍎', 'syllables' => ['MAN', 'ZA', 'NA'], 'phonetic' => 'manzana'],
            ['word' => 'LIMÓN', 'emoji' => '🍋', 'syllables' => ['LI', 'MÓN'], 'phonetic' => 'limón'],
            ['word' => 'SANDÍA', 'emoji' => '🍉', 'syllables' => ['SAN', 'DÍ', 'A'], 'phonetic' => 'sandía'],
            ['word' => 'ZANAHORIA', 'emoji' => '🥕', 'syllables' => ['ZA', 'NA', 'HO', 'RIA'], 'phonetic' => 'zanahoria'],
            ['word' => 'ARROZ', 'emoji' => '🍚', 'syllables' => ['A', 'RROZ'], 'phonetic' => 'arroz'],
            ['word' => 'HUEVO', 'emoji' => '🥚', 'syllables' => ['HUE', 'VO'], 'phonetic' => 'huevo'],
            ['word' => 'CARNE', 'emoji' => '🥩', 'syllables' => ['CAR', 'NE'], 'phonetic' => 'carne'],
            ['word' => 'TORTA', 'emoji' => '🎂', 'syllables' => ['TOR', 'TA'], 'phonetic' => 'torta'],
            ['word' => 'MELÓN', 'emoji' => '🍈', 'syllables' => ['ME', 'LÓN'], 'phonetic' => 'melón'],
            ['word' => 'NARANJA', 'emoji' => '🍊', 'syllables' => ['NA', 'RAN', 'JA'], 'phonetic' => 'naranja'],
            ['word' => 'DURAZNO', 'emoji' => '🍑', 'syllables' => ['DU', 'RAZ', 'NO'], 'phonetic' => 'durazno'],
            ['word' => 'MANGO', 'emoji' => '🥭', 'syllables' => ['MAN', 'GO'], 'phonetic' => 'mango'],
            ['word' => 'PALTA', 'emoji' => '🥑', 'syllables' => ['PAL', 'TA'], 'phonetic' => 'palta'],
            ['word' => 'MAÍZ', 'emoji' => '🌽', 'syllables' => ['MA', 'ÍZ'], 'phonetic' => 'maíz'],
            ['word' => 'PUERTA', 'emoji' => '🚪', 'syllables' => ['PUER', 'TA'], 'phonetic' => 'puerta'],
            ['word' => 'VENTANA', 'emoji' => '🪟', 'syllables' => ['VEN', 'TA', 'NA'], 'phonetic' => 'ventana'],
            ['word' => 'RELOJ', 'emoji' => '⏰', 'syllables' => ['RE', 'LOJ'], 'phonetic' => 'reloj'],
            ['word' => 'BOLSA', 'emoji' => '🛍️', 'syllables' => ['BOL', 'SA'], 'phonetic' => 'bolsa'],
            ['word' => 'BOLSO', 'emoji' => '👜', 'syllables' => ['BOL', 'SO'], 'phonetic' => 'bolso'],
            ['word' => 'SACOS', 'emoji' => '🧥', 'syllables' => ['SA', 'COS'], 'phonetic' => 'sacos'],
            ['word' => 'ESPEJO', 'emoji' => '🪞', 'syllables' => ['ES', 'PE', 'JO'], 'phonetic' => 'espejo'],
            ['word' => 'JABÓN', 'emoji' => '🧼', 'syllables' => ['JA', 'BÓN'], 'phonetic' => 'jabón'],
            ['word' => 'BALDE', 'emoji' => '🪣', 'syllables' => ['BAL', 'DE'], 'phonetic' => 'balde'],
            ['word' => 'ESCOBA', 'emoji' => '🧹', 'syllables' => ['ES', 'CO', 'BA'], 'phonetic' => 'escoba'],
            ['word' => 'LÁPIZ', 'emoji' => '✏️', 'syllables' => ['LÁ', 'PIZ'], 'phonetic' => 'lápiz'],
            ['word' => 'CUADERNO', 'emoji' => '📓', 'syllables' => ['CUA', 'DER', 'NO'], 'phonetic' => 'cuaderno'],
            ['word' => 'PAPEL', 'emoji' => '📄', 'syllables' => ['PA', 'PEL'], 'phonetic' => 'papel'],
            ['word' => 'PINTURA', 'emoji' => '🎨', 'syllables' => ['PIN', 'TU', 'RA'], 'phonetic' => 'pintura'],
            ['word' => 'PINCEL', 'emoji' => '🖌️', 'syllables' => ['PIN', 'CEL'], 'phonetic' => 'pincel'],
            ['word' => 'MANTA', 'emoji' => '🧶', 'syllables' => ['MAN', 'TA'], 'phonetic' => 'manta'],
            ['word' => 'RADIO', 'emoji' => '📻', 'syllables' => ['RA', 'DIO'], 'phonetic' => 'radio'],
            ['word' => 'TENEDOR', 'emoji' => '🍴', 'syllables' => ['TE', 'NE', 'DOR'], 'phonetic' => 'tenedor'],
            ['word' => 'LINTERNA', 'emoji' => '🔦', 'syllables' => ['LIN', 'TER', 'NA'], 'phonetic' => 'linterna'],
            ['word' => 'ESCALERA', 'emoji' => '🪜', 'syllables' => ['ES', 'CA', 'LE', 'RA'], 'phonetic' => 'escalera'],
            ['word' => 'CARTA', 'emoji' => '✉️', 'syllables' => ['CAR', 'TA'], 'phonetic' => 'carta'],
            ['word' => 'PANTALÓN', 'emoji' => '👖', 'syllables' => ['PAN', 'TA', 'LÓN'], 'phonetic' => 'pantalón'],
            ['word' => 'FALDA', 'emoji' => '👗', 'syllables' => ['FAL', 'DA'], 'phonetic' => 'falda'],
            ['word' => 'VESTIDO', 'emoji' => '👗', 'syllables' => ['VES', 'TI', 'DO'], 'phonetic' => 'vestido'],
            ['word' => 'MEDIAS', 'emoji' => '🧦', 'syllables' => ['ME', 'DIAS'], 'phonetic' => 'medias'],
            ['word' => 'GUANTE', 'emoji' => '🧤', 'syllables' => ['GUAN', 'TE'], 'phonetic' => 'guante'],
            ['word' => 'CHOMPA', 'emoji' => '🧥', 'syllables' => ['CHOM', 'PA'], 'phonetic' => 'chompa'],
            ['word' => 'BOTÓN', 'emoji' => '🔘', 'syllables' => ['BO', 'TÓN'], 'phonetic' => 'botón'],
            ['word' => 'PERLA', 'emoji' => '🦪', 'syllables' => ['PER', 'LA'], 'phonetic' => 'perla'],
            ['word' => 'AUTO', 'emoji' => '🚙', 'syllables' => ['AU', 'TO'], 'phonetic' => 'auto'],
            ['word' => 'CAMIÓN', 'emoji' => '🚚', 'syllables' => ['CA', 'MIÓN'], 'phonetic' => 'camión'],
            ['word' => 'BARCO', 'emoji' => '⛵', 'syllables' => ['BAR', 'CO'], 'phonetic' => 'barco'],
            ['word' => 'AVIÓN', 'emoji' => '✈️', 'syllables' => ['A', 'VIÓN'], 'phonetic' => 'avión'],
            ['word' => 'PISTA', 'emoji' => '🛣️', 'syllables' => ['PIS', 'TA'], 'phonetic' => 'pista'],
            ['word' => 'RUEDA', 'emoji' => '🛞', 'syllables' => ['RUE', 'DA'], 'phonetic' => 'rueda'],
            ['word' => 'TAMBOR', 'emoji' => '🥁', 'syllables' => ['TAM', 'BOR'], 'phonetic' => 'tambor'],
            ['word' => 'PIANO', 'emoji' => '🎹', 'syllables' => ['PIA', 'NO'], 'phonetic' => 'piano'],
            ['word' => 'CAMPANA', 'emoji' => '🔔', 'syllables' => ['CAM', 'PA', 'NA'], 'phonetic' => 'campana'],
            ['word' => 'PATÍN', 'emoji' => '🛼', 'syllables' => ['PA', 'TÍN'], 'phonetic' => 'patín'],
            ['word' => 'ROBOT', 'emoji' => '🤖', 'syllables' => ['RO', 'BOT'], 'phonetic' => 'robot'],
            ['word' => 'CASTILLO', 'emoji' => '🏰', 'syllables' => ['CAS', 'TI', 'LLO'], 'phonetic' => 'castillo'],
            ['word' => 'SOLDADO', 'emoji' => '💂', 'syllables' => ['SOL', 'DA', 'DO'], 'phonetic' => 'soldado'],
            ['word' => 'LLUVIA', 'emoji' => '🌧️', 'syllables' => ['LLU', 'VIA'], 'phonetic' => 'lluvia'],
            ['word' => 'NIEVE', 'emoji' => '❄️', 'syllables' => ['NIE', 'VE'], 'phonetic' => 'nieve'],
            ['word' => 'VIENTO', 'emoji' => '💨', 'syllables' => ['VIEN', 'TO'], 'phonetic' => 'viento'],
            ['word' => 'FUEGO', 'emoji' => '🔥', 'syllables' => ['FUE', 'GO'], 'phonetic' => 'fuego'],
            ['word' => 'MONTAÑA', 'emoji' => '🏔️', 'syllables' => ['MON', 'TA', 'ÑA'], 'phonetic' => 'montaña'],
            ['word' => 'ISLA', 'emoji' => '🏝️', 'syllables' => ['IS', 'LA'], 'phonetic' => 'isla'],
            ['word' => 'TIERRA', 'emoji' => '🌍', 'syllables' => ['TIE', 'RRA'], 'phonetic' => 'tierra'],
            ['word' => 'ÁRBOL', 'emoji' => '🌳', 'syllables' => ['ÁR', 'BOL'], 'phonetic' => 'árbol'],
            ['word' => 'BOSQUE', 'emoji' => '🌲', 'syllables' => ['BOS', 'QUE'], 'phonetic' => 'bosque'],
            ['word' => 'SELVA', 'emoji' => '🌴', 'syllables' => ['SEL', 'VA'], 'phonetic' => 'selva'],
            ['word' => 'PASTO', 'emoji' => '🌿', 'syllables' => ['PAS', 'TO'], 'phonetic' => 'pasto'],
            ['word' => 'PARQUE', 'emoji' => '🏞️', 'syllables' => ['PAR', 'QUE'], 'phonetic' => 'parque'],
            ['word' => 'PALMERA', 'emoji' => '🌴', 'syllables' => ['PAL', 'ME', 'RA'], 'phonetic' => 'palmera'],
            ['word' => 'CIELO', 'emoji' => '🌤️', 'syllables' => ['CIE', 'LO'], 'phonetic' => 'cielo'],
            ['word' => 'ARCOÍRIS', 'emoji' => '🌈', 'syllables' => ['AR', 'CO', 'Í', 'RIS'], 'phonetic' => 'arcoíris'],
            ['word' => 'VOLCÁN', 'emoji' => '🌋', 'syllables' => ['VOL', 'CÁN'], 'phonetic' => 'volcán'],
            ['word' => 'NARIZ', 'emoji' => '👃', 'syllables' => ['NA', 'RIZ'], 'phonetic' => 'nariz'],
            ['word' => 'DIENTE', 'emoji' => '🦷', 'syllables' => ['DIEN', 'TE'], 'phonetic' => 'diente'],
            ['word' => 'ABUELO', 'emoji' => '👴', 'syllables' => ['A', 'BUE', 'LO'], 'phonetic' => 'abuelo'],
            ['word' => 'ABUELA', 'emoji' => '👵', 'syllables' => ['A', 'BUE', 'LA'], 'phonetic' => 'abuela'],
            ['word' => 'REINA', 'emoji' => '👸', 'syllables' => ['REI', 'NA'], 'phonetic' => 'reina'],

            // =================================================================
            // B. SÍLABAS TRABADAS (12 GRUPOS: BL, BR, CL, CR, DR, FL, FR, GL, GR, PL, PR, TR)
            // =================================================================
            // BL
            ['word' => 'BLUSA', 'emoji' => '👚', 'syllables' => ['BLU', 'SA'], 'phonetic' => 'blusa'],
            ['word' => 'BLANCO', 'emoji' => '⚪', 'syllables' => ['BLAN', 'CO'], 'phonetic' => 'blanco'],
            ['word' => 'TABLA', 'emoji' => '🪵', 'syllables' => ['TA', 'BLA'], 'phonetic' => 'tabla'],
            ['word' => 'BLOQUE', 'emoji' => '🧱', 'syllables' => ['BLO', 'QUE'], 'phonetic' => 'bloque'],
            ['word' => 'CABLE', 'emoji' => '🔌', 'syllables' => ['CA', 'BLE'], 'phonetic' => 'cable'],
            ['word' => 'PUEBLO', 'emoji' => '🏘️', 'syllables' => ['PUE', 'BLO'], 'phonetic' => 'pueblo'],
            ['word' => 'ROBLE', 'emoji' => '🌳', 'syllables' => ['RO', 'BLE'], 'phonetic' => 'roble'],
            ['word' => 'OMBLIGO', 'emoji' => '🤰', 'syllables' => ['OM', 'BLI', 'GO'], 'phonetic' => 'ombligo'],

            // BR
            ['word' => 'LIBRO', 'emoji' => '📖', 'syllables' => ['LI', 'BRO'], 'phonetic' => 'libro'],
            ['word' => 'BRAZO', 'emoji' => '💪', 'syllables' => ['BRA', 'ZO'], 'phonetic' => 'brazo'],
            ['word' => 'CEBRA', 'emoji' => '🦓', 'syllables' => ['CE', 'BRA'], 'phonetic' => 'cebra'],
            ['word' => 'BRUJA', 'emoji' => '🧙‍♀️', 'syllables' => ['BRU', 'JA'], 'phonetic' => 'bruja'],
            ['word' => 'CABRA', 'emoji' => '🐐', 'syllables' => ['CA', 'BRA'], 'phonetic' => 'cabra'],
            ['word' => 'SOBRE', 'emoji' => '✉️', 'syllables' => ['SO', 'BRE'], 'phonetic' => 'sobre'],
            ['word' => 'SOMBRERO', 'emoji' => '👒', 'syllables' => ['SOM', 'BRE', 'RO'], 'phonetic' => 'sombrero'],
            ['word' => 'BRISA', 'emoji' => '🌬️', 'syllables' => ['BRI', 'SA'], 'phonetic' => 'brisa'],
            ['word' => 'BROCHA', 'emoji' => '🖌️', 'syllables' => ['BRO', 'CHA'], 'phonetic' => 'brocha'],
            ['word' => 'BRÚJULA', 'emoji' => '🧭', 'syllables' => ['BRÚ', 'JU', 'LA'], 'phonetic' => 'brújula'],
            ['word' => 'FIEBRE', 'emoji' => '🤒', 'syllables' => ['FIE', 'BRE'], 'phonetic' => 'fiebre'],

            // CL
            ['word' => 'CLAVO', 'emoji' => '🔩', 'syllables' => ['CLA', 'VO'], 'phonetic' => 'clavo'],
            ['word' => 'CHICLE', 'emoji' => '🍬', 'syllables' => ['CHI', 'CLE'], 'phonetic' => 'chicle'],
            ['word' => 'ANCLA', 'emoji' => '⚓', 'syllables' => ['AN', 'CLA'], 'phonetic' => 'ancla'],
            ['word' => 'BICICLETA', 'emoji' => '🚲', 'syllables' => ['BI', 'CI', 'CLE', 'TA'], 'phonetic' => 'bicicleta'],
            ['word' => 'CHOCLO', 'emoji' => '🌽', 'syllables' => ['CHO', 'CLO'], 'phonetic' => 'choclo'],
            ['word' => 'CLIMA', 'emoji' => '🌦️', 'syllables' => ['CLI', 'MA'], 'phonetic' => 'clima'],
            ['word' => 'CLASE', 'emoji' => '🏫', 'syllables' => ['CLA', 'SE'], 'phonetic' => 'clase'],
            ['word' => 'TECLADO', 'emoji' => '⌨️', 'syllables' => ['TE', 'CLA', 'DO'], 'phonetic' => 'teclado'],

            // CR
            ['word' => 'CREMA', 'emoji' => '🍦', 'syllables' => ['CRE', 'MA'], 'phonetic' => 'crema'],
            ['word' => 'CRÁTER', 'emoji' => '🌋', 'syllables' => ['CRÁ', 'TER'], 'phonetic' => 'cráter'],
            ['word' => 'CRAYÓN', 'emoji' => '🖍️', 'syllables' => ['CRA', 'YÓN'], 'phonetic' => 'crayón'],
            ['word' => 'CRISTAL', 'emoji' => '💎', 'syllables' => ['CRIS', 'TAL'], 'phonetic' => 'cristal'],
            ['word' => 'MICRÓFONO', 'emoji' => '🎤', 'syllables' => ['MI', 'CRÓ', 'FO', 'NO'], 'phonetic' => 'micrófono'],
            ['word' => 'ALACRÁN', 'emoji' => '🦂', 'syllables' => ['A', 'LA', 'CRÁN'], 'phonetic' => 'alacrán'],
            ['word' => 'CROQUETA', 'emoji' => '🍘', 'syllables' => ['CRO', 'QUE', 'TA'], 'phonetic' => 'croqueta'],

            // DR
            ['word' => 'DRAGÓN', 'emoji' => '🐉', 'syllables' => ['DRA', 'GÓN'], 'phonetic' => 'dragón'],
            ['word' => 'PIEDRA', 'emoji' => '🪨', 'syllables' => ['PIE', 'DRA'], 'phonetic' => 'piedra'],
            ['word' => 'CUADRO', 'emoji' => '🖼️', 'syllables' => ['CUA', 'DRO'], 'phonetic' => 'cuadro'],
            ['word' => 'COCODRILO', 'emoji' => '🐊', 'syllables' => ['CO', 'CO', 'DRI', 'LO'], 'phonetic' => 'cocodrilo'],
            ['word' => 'LADRILLO', 'emoji' => '🧱', 'syllables' => ['LA', 'DRI', 'LLO'], 'phonetic' => 'ladrillo'],
            ['word' => 'PADRE', 'emoji' => '👨', 'syllables' => ['PA', 'DRE'], 'phonetic' => 'padre'],
            ['word' => 'MADRE', 'emoji' => '👩', 'syllables' => ['MA', 'DRE'], 'phonetic' => 'madre'],
            ['word' => 'AJEDREZ', 'emoji' => '♟️', 'syllables' => ['A', 'JE', 'DREZ'], 'phonetic' => 'ajedrez'],
            ['word' => 'TALADRO', 'emoji' => '🛠️', 'syllables' => ['TA', 'LA', 'DRO'], 'phonetic' => 'taladro'],
            ['word' => 'MANDRIL', 'emoji' => '🐒', 'syllables' => ['MAN', 'DRIL'], 'phonetic' => 'mandril'],

            // FL
            ['word' => 'FLAUTA', 'emoji' => '🪈', 'syllables' => ['FLAU', 'TA'], 'phonetic' => 'flauta'],
            ['word' => 'FLECHA', 'emoji' => '🏹', 'syllables' => ['FLE', 'CHA'], 'phonetic' => 'flecha'],
            ['word' => 'FLAMENCO', 'emoji' => '🦩', 'syllables' => ['FLA', 'MEN', 'CO'], 'phonetic' => 'flamenco'],
            ['word' => 'FLORES', 'emoji' => '💐', 'syllables' => ['FLO', 'RES'], 'phonetic' => 'flores'],
            ['word' => 'FLOTADOR', 'emoji' => '🛟', 'syllables' => ['FLO', 'TA', 'DOR'], 'phonetic' => 'flotador'],
            ['word' => 'PANTUFLA', 'emoji' => '🥿', 'syllables' => ['PAN', 'TU', 'FLA'], 'phonetic' => 'pantufla'],
            ['word' => 'INFLAR', 'emoji' => '🎈', 'syllables' => ['IN', 'FLAR'], 'phonetic' => 'inflar'],
            ['word' => 'FLACO', 'emoji' => '🧍', 'syllables' => ['FLA', 'CO'], 'phonetic' => 'flaco'],

            // FR
            ['word' => 'FRESA', 'emoji' => '🍓', 'syllables' => ['FRE', 'SA'], 'phonetic' => 'fresa'],
            ['word' => 'FRUTA', 'emoji' => '🍎', 'syllables' => ['FRU', 'TA'], 'phonetic' => 'fruta'],
            ['word' => 'FRASCO', 'emoji' => '🫙', 'syllables' => ['FRAS', 'CO'], 'phonetic' => 'frasco'],
            ['word' => 'FRÍO', 'emoji' => '🥶', 'syllables' => ['FRÍ', 'O'], 'phonetic' => 'frío'],
            ['word' => 'FRENTE', 'emoji' => '🤦', 'syllables' => ['FREN', 'TE'], 'phonetic' => 'frente'],
            ['word' => 'COFRE', 'emoji' => '🧰', 'syllables' => ['CO', 'FRE'], 'phonetic' => 'cofre'],
            ['word' => 'DISFRAZ', 'emoji' => '🎭', 'syllables' => ['DIS', 'FRAZ'], 'phonetic' => 'disfraz'],
            ['word' => 'FRIJOL', 'emoji' => '🫘', 'syllables' => ['FRI', 'JOL'], 'phonetic' => 'frijol'],
            ['word' => 'FRITO', 'emoji' => '🍟', 'syllables' => ['FRI', 'TO'], 'phonetic' => 'frito'],

            // GL
            ['word' => 'GLOBO', 'emoji' => '🎈', 'syllables' => ['GLO', 'BO'], 'phonetic' => 'globo'],
            ['word' => 'IGLÚ', 'emoji' => '🧊', 'syllables' => ['I', 'GLÚ'], 'phonetic' => 'iglú'],
            ['word' => 'REGLA', 'emoji' => '📏', 'syllables' => ['RE', 'GLA'], 'phonetic' => 'regla'],
            ['word' => 'IGLESIA', 'emoji' => '⛪', 'syllables' => ['I', 'GLE', 'SIA'], 'phonetic' => 'iglesia'],
            ['word' => 'GLACIAR', 'emoji' => '🏔️', 'syllables' => ['GLA', 'CIAR'], 'phonetic' => 'glaciar'],
            ['word' => 'ARREGLO', 'emoji' => '💐', 'syllables' => ['A', 'RRE', 'GLO'], 'phonetic' => 'arreglo'],
            ['word' => 'GLOTÓN', 'emoji' => '😋', 'syllables' => ['GLO', 'TÓN'], 'phonetic' => 'glotón'],

            // GR
            ['word' => 'TIGRE', 'emoji' => '🐯', 'syllables' => ['TI', 'GRE'], 'phonetic' => 'tigre'],
            ['word' => 'NEGRO', 'emoji' => '⚫', 'syllables' => ['NE', 'GRO'], 'phonetic' => 'negro'],
            ['word' => 'GRILLO', 'emoji' => '🦗', 'syllables' => ['GRI', 'LLO'], 'phonetic' => 'grillo'],
            ['word' => 'GRANDE', 'emoji' => '🦣', 'syllables' => ['GRAN', 'DE'], 'phonetic' => 'grande'],
            ['word' => 'GRANJA', 'emoji' => '🚜', 'syllables' => ['GRAN', 'JA'], 'phonetic' => 'granja'],
            ['word' => 'GRÚA', 'emoji' => '🏗️', 'syllables' => ['GRÚ', 'A'], 'phonetic' => 'grúa'],
            ['word' => 'CANGREJO', 'emoji' => '🦀', 'syllables' => ['CAN', 'GRE', 'JO'], 'phonetic' => 'cangrejo'],
            ['word' => 'LÁGRIMA', 'emoji' => '😢', 'syllables' => ['LÁ', 'GRI', 'MA'], 'phonetic' => 'lágrima'],
            ['word' => 'GRANO', 'emoji' => '🌾', 'syllables' => ['GRA', 'NO'], 'phonetic' => 'grano'],
            ['word' => 'GRIFO', 'emoji' => '🚰', 'syllables' => ['GRI', 'FO'], 'phonetic' => 'grifo'],
            ['word' => 'OGRO', 'emoji' => '👹', 'syllables' => ['O', 'GRO'], 'phonetic' => 'ogro'],
            ['word' => 'GRUTA', 'emoji' => '🕳️', 'syllables' => ['GRU', 'TA'], 'phonetic' => 'gruta'],

            // PL
            ['word' => 'PLATO', 'emoji' => '🍽️', 'syllables' => ['PLA', 'TO'], 'phonetic' => 'plato'],
            ['word' => 'PLÁTANO', 'emoji' => '🍌', 'syllables' => ['PLÁ', 'TA', 'NO'], 'phonetic' => 'plátano'],
            ['word' => 'PLANTA', 'emoji' => '🪴', 'syllables' => ['PLAN', 'TA'], 'phonetic' => 'planta'],
            ['word' => 'PLAZA', 'emoji' => '⛲', 'syllables' => ['PLA', 'ZA'], 'phonetic' => 'plaza'],
            ['word' => 'PLUMA', 'emoji' => '🪶', 'syllables' => ['PLU', 'MA'], 'phonetic' => 'pluma'],
            ['word' => 'PLAYA', 'emoji' => '🏖️', 'syllables' => ['PLA', 'YA'], 'phonetic' => 'playa'],
            ['word' => 'PLANETA', 'emoji' => '🪐', 'syllables' => ['PLA', 'NE', 'TA'], 'phonetic' => 'planeta'],
            ['word' => 'SOPLAR', 'emoji' => '💨', 'syllables' => ['SO', 'PLAR'], 'phonetic' => 'soplar'],
            ['word' => 'APLAUDIR', 'emoji' => '👏', 'syllables' => ['A', 'PLAU', 'DIR'], 'phonetic' => 'aplaudir'],
            ['word' => 'PLOMO', 'emoji' => '🩶', 'syllables' => ['PLO', 'MO'], 'phonetic' => 'plomo'],
            ['word' => 'PLANCHA', 'emoji' => '♨️', 'syllables' => ['PLAN', 'CHA'], 'phonetic' => 'plancha'],

            // PR
            ['word' => 'PRIMO', 'emoji' => '👦', 'syllables' => ['PRI', 'MO'], 'phonetic' => 'primo'],
            ['word' => 'PREMIO', 'emoji' => '🏆', 'syllables' => ['PRE', 'MIO'], 'phonetic' => 'premio'],
            ['word' => 'PRINCESA', 'emoji' => '👸', 'syllables' => ['PRIN', 'CE', 'SA'], 'phonetic' => 'princesa'],
            ['word' => 'PRÍNCIPE', 'emoji' => '🤴', 'syllables' => ['PRÍN', 'CI', 'PE'], 'phonetic' => 'príncipe'],
            ['word' => 'PRADO', 'emoji' => '🌾', 'syllables' => ['PRA', 'DO'], 'phonetic' => 'prado'],
            ['word' => 'PROFESOR', 'emoji' => '👨‍🏫', 'syllables' => ['PRO', 'FE', 'SOR'], 'phonetic' => 'profesor'],
            ['word' => 'SORPRESA', 'emoji' => '🎁', 'syllables' => ['SOR', 'PRE', 'SA'], 'phonetic' => 'sorpresa'],
            ['word' => 'PRONTO', 'emoji' => '⏱️', 'syllables' => ['PRON', 'TO'], 'phonetic' => 'pronto'],
            ['word' => 'PRUEBA', 'emoji' => '📝', 'syllables' => ['PRUE', 'BA'], 'phonetic' => 'prueba'],
            ['word' => 'COMPRAR', 'emoji' => '🛒', 'syllables' => ['COM', 'PRAR'], 'phonetic' => 'comprar'],

            // TR
            ['word' => 'ESTRELLA', 'emoji' => '⭐', 'syllables' => ['ES', 'TRE', 'LLA'], 'phonetic' => 'estrella'],
            ['word' => 'TROMPO', 'emoji' => '🌀', 'syllables' => ['TROM', 'PO'], 'phonetic' => 'trompo'],
            ['word' => 'TRICICLO', 'emoji' => '🚲', 'syllables' => ['TRI', 'CI', 'CLO'], 'phonetic' => 'triciclo'],
            ['word' => 'TRAJE', 'emoji' => '🤵', 'syllables' => ['TRA', 'JE'], 'phonetic' => 'traje'],
            ['word' => 'TRONO', 'emoji' => '🪑', 'syllables' => ['TRO', 'NO'], 'phonetic' => 'trono'],
            ['word' => 'TROMPETA', 'emoji' => '🎺', 'syllables' => ['TROM', 'PE', 'TA'], 'phonetic' => 'trompeta'],
            ['word' => 'TRÉBOL', 'emoji' => '🍀', 'syllables' => ['TRÉ', 'BOL'], 'phonetic' => 'trébol'],
            ['word' => 'TRIGO', 'emoji' => '🌾', 'syllables' => ['TRI', 'GO'], 'phonetic' => 'trigo'],
            ['word' => 'TRINEO', 'emoji' => '🛷', 'syllables' => ['TRI', 'NE', 'O'], 'phonetic' => 'trineo'],
            ['word' => 'TRACTOR', 'emoji' => '🚜', 'syllables' => ['TRAC', 'TOR'], 'phonetic' => 'tractor'],
            ['word' => 'TRENZA', 'emoji' => '👧', 'syllables' => ['TREN', 'ZA'], 'phonetic' => 'trenza'],
            ['word' => 'CUATRO', 'emoji' => '4️⃣', 'syllables' => ['CUA', 'TRO'], 'phonetic' => 'cuatro'],
            ['word' => 'METRO', 'emoji' => '🚇', 'syllables' => ['ME', 'TRO'], 'phonetic' => 'metro'],
            ['word' => 'NUTRIA', 'emoji' => '🦦', 'syllables' => ['NU', 'TRIA'], 'phonetic' => 'nutria'],
            ['word' => 'TRENES', 'emoji' => '🚂', 'syllables' => ['TRE', 'NES'], 'phonetic' => 'trenes'],
            ['word' => 'TRAPO', 'emoji' => '🧽', 'syllables' => ['TRA', 'PO'], 'phonetic' => 'trapo'],
        ];

        foreach ($wordsLevel3 as $data) {
            Word::updateOrCreate(
                [
                    'word' => $data['word'],
                    'level' => 3,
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
