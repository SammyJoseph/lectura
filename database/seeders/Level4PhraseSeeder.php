<?php

namespace Database\Seeders;

use App\Models\Phrase;
use Illuminate\Database\Seeder;

class Level4PhraseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Seeds 108 progressive phrases and short sentences for Level 4 (Frases Mágicas).
     * 3 stages x 36 phrases each (24 sensible + 12 silly), without punctuation marks.
     */
    public function run(): void
    {
        Phrase::where('level', 4)->delete();

        $phrases = [
            // =================================================================
            // ETAPA 1 (2–3 palabras): trabadas suaves, sin signos
            // =================================================================
            // 24 reales
            ['stage' => 1, 'text' => 'EL GATO NEGRO', 'emoji' => '🐱⚫', 'is_sensible' => true, 'fun_feedback' => '¡Muy bien! Sí existen los gatos negros.'],
            ['stage' => 1, 'text' => 'LA FLOR ROJA', 'emoji' => '🌹', 'is_sensible' => true, 'fun_feedback' => '¡Genial! ¡Qué linda flor roja!'],
            ['stage' => 1, 'text' => 'MI TREN AZUL', 'emoji' => '🚂🔵', 'is_sensible' => true, 'fun_feedback' => '¡Muy bien! ¡Chú chú, el tren azul!'],
            ['stage' => 1, 'text' => 'EL GLOBO GRANDE', 'emoji' => '🎈', 'is_sensible' => true, 'fun_feedback' => '¡Súper! Un globo bien grande.'],
            ['stage' => 1, 'text' => 'LA NUBE BLANCA', 'emoji' => '☁️⚪', 'is_sensible' => true, 'fun_feedback' => '¡Bravo! Las nubes son blancas y suaves.'],
            ['stage' => 1, 'text' => 'UN PLATO LIMPIO', 'emoji' => '🍽️✨', 'is_sensible' => true, 'fun_feedback' => '¡Muy bien! Un plato listo para comer.'],
            ['stage' => 1, 'text' => 'EL PEZ NADA', 'emoji' => '🐟🌊', 'is_sensible' => true, 'fun_feedback' => '¡Exacto! Los peces nadan en el agua.'],
            ['stage' => 1, 'text' => 'EL PERRO LADRA', 'emoji' => '🐶🔊', 'is_sensible' => true, 'fun_feedback' => '¡Muy bien! ¡Guau guau!'],
            ['stage' => 1, 'text' => 'EL SAPO SALTA', 'emoji' => '🐸⬆️', 'is_sensible' => true, 'fun_feedback' => '¡Genial! ¡Boing, boing, salta el sapo!'],
            ['stage' => 1, 'text' => 'LA VACA MUGE', 'emoji' => '🐮🔊', 'is_sensible' => true, 'fun_feedback' => '¡Súper! ¡Muuu dice la vaca!'],
            ['stage' => 1, 'text' => 'EL PATO NADA', 'emoji' => '🦆🌊', 'is_sensible' => true, 'fun_feedback' => '¡Muy bien! ¡Cuac cuac en el agua!'],
            ['stage' => 1, 'text' => 'EL SOL BRILLA', 'emoji' => '☀️✨', 'is_sensible' => true, 'fun_feedback' => '¡Bravo! El sol brilla fuerte.'],
            ['stage' => 1, 'text' => 'MI MAMÁ SONRÍE', 'emoji' => '👩😊', 'is_sensible' => true, 'fun_feedback' => '¡Qué lindo! Una gran sonrisa.'],
            ['stage' => 1, 'text' => 'MI PAPÁ COCINA', 'emoji' => '👨🍳', 'is_sensible' => true, 'fun_feedback' => '¡Muy bien! ¡Qué rico huele!'],
            ['stage' => 1, 'text' => 'EL BEBÉ DUERME', 'emoji' => '👶😴', 'is_sensible' => true, 'fun_feedback' => '¡Shhh! El bebé descansa.'],
            ['stage' => 1, 'text' => 'EL LOBO AÚLLA', 'emoji' => '🐺🌙', 'is_sensible' => true, 'fun_feedback' => '¡Exacto! ¡Auuu a la luna!'],
            ['stage' => 1, 'text' => 'EL TIGRE RUGE', 'emoji' => '🐯🔊', 'is_sensible' => true, 'fun_feedback' => '¡Genial! ¡Grrr ruge el tigre!'],
            ['stage' => 1, 'text' => 'LA FRESA DULCE', 'emoji' => '🍓😋', 'is_sensible' => true, 'fun_feedback' => '¡Mmm! ¡Qué rica fresa dulce!'],
            ['stage' => 1, 'text' => 'UN LIBRO NUEVO', 'emoji' => '📖✨', 'is_sensible' => true, 'fun_feedback' => '¡Muy bien! Un libro lleno de historias.'],
            ['stage' => 1, 'text' => 'EL BRAZO FUERTE', 'emoji' => '💪', 'is_sensible' => true, 'fun_feedback' => '¡Súper! ¡Qué fuerza!'],
            ['stage' => 1, 'text' => 'HOLA MAMÁ', 'emoji' => '👋👩', 'is_sensible' => true, 'fun_feedback' => '¡Qué bonito saludo!'],
            ['stage' => 1, 'text' => 'HOLA PAPÁ', 'emoji' => '👋👨', 'is_sensible' => true, 'fun_feedback' => '¡Qué bonito saludo!'],
            ['stage' => 1, 'text' => 'BUENOS DÍAS', 'emoji' => '☀️👋', 'is_sensible' => true, 'fun_feedback' => '¡Muy bien! ¡Buenos días!'],
            ['stage' => 1, 'text' => 'QUÉ LINDO SOL', 'emoji' => '☀️😍', 'is_sensible' => true, 'fun_feedback' => '¡Genial! ¡Hoy es un día soleado!'],

            // 12 locas
            ['stage' => 1, 'text' => 'EL PEZ VUELA', 'emoji' => '🐟☁️', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! Los peces nadan, ¡no vuelan!'],
            ['stage' => 1, 'text' => 'LA MESA CORRE', 'emoji' => '🪑💨', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! Las mesas no pueden correr.'],
            ['stage' => 1, 'text' => 'EL ZAPATO COME', 'emoji' => '👞🍽️', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! ¡Los zapatos no tienen boca!'],
            ['stage' => 1, 'text' => 'LA SILLA LADRA', 'emoji' => '🪑🐶', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! Quien ladra es el perro, no la silla.'],
            ['stage' => 1, 'text' => 'LA VACA VUELA', 'emoji' => '🐮☁️', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! ¡Las vacas no tienen alas!'],
            ['stage' => 1, 'text' => 'EL LÁPIZ DUERME', 'emoji' => '✏️😴', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! ¡Los lápices nunca se duermen!'],
            ['stage' => 1, 'text' => 'EL SOL LLUEVE', 'emoji' => '☀️🌧️', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! La lluvia cae de las nubes, no del sol.'],
            ['stage' => 1, 'text' => 'LA SOPA SALTA', 'emoji' => '🥣⬆️', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! ¡Imagínate una sopa saltando!'],
            ['stage' => 1, 'text' => 'EL GATO VUELA', 'emoji' => '🐱☁️', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! Los gatos saltan alto, ¡pero no vuelan!'],
            ['stage' => 1, 'text' => 'LA PUERTA CANTA', 'emoji' => '🚪🎤', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! Las puertas rechinan, ¡no cantan!'],
            ['stage' => 1, 'text' => 'EL PAN NADA', 'emoji' => '🍞🌊', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! Si el pan entra al agua se moja.'],
            ['stage' => 1, 'text' => 'LA CAMA CAMINA', 'emoji' => '🛏️🚶', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! ¡Las camas siempre se quedan quietas!'],

            // =================================================================
            // ETAPA 2 (3–4 palabras): más trabadas, sin signos
            // =================================================================
            // 24 reales
            ['stage' => 2, 'text' => 'LA ESTRELLA BRILLA MUCHO', 'emoji' => '⭐✨', 'is_sensible' => true, 'fun_feedback' => '¡Muy bien! Las estrellas brillan en la noche.'],
            ['stage' => 2, 'text' => 'EL TIGRE CORRE RÁPIDO', 'emoji' => '🐯💨', 'is_sensible' => true, 'fun_feedback' => '¡Genial! ¡Qué veloz es el tigre!'],
            ['stage' => 2, 'text' => 'EL SAPO SALTA ALTO', 'emoji' => '🐸⬆️', 'is_sensible' => true, 'fun_feedback' => '¡Súper! ¡Un salto gigante!'],
            ['stage' => 2, 'text' => 'LA CEBRA COME PASTO', 'emoji' => '🦓🌿', 'is_sensible' => true, 'fun_feedback' => '¡Exacto! A la cebra le encanta el pasto.'],
            ['stage' => 2, 'text' => 'EL GATO TOMA LECHE', 'emoji' => '🐱🥛', 'is_sensible' => true, 'fun_feedback' => '¡Muy bien! ¡Miau, qué rica leche!'],
            ['stage' => 2, 'text' => 'EL PERRO COME CARNE', 'emoji' => '🐶🥩', 'is_sensible' => true, 'fun_feedback' => '¡Bravo! ¡A los perros les encanta!'],
            ['stage' => 2, 'text' => 'EL MONO COME BANANA', 'emoji' => '🐵🍌', 'is_sensible' => true, 'fun_feedback' => '¡Genial! ¡Es la fruta favorita del mono!'],
            ['stage' => 2, 'text' => 'LA ABEJA HACE MIEL', 'emoji' => '🐝🍯', 'is_sensible' => true, 'fun_feedback' => '¡Súper! ¡La miel es muy dulce!'],
            ['stage' => 2, 'text' => 'EL PÁJARO VUELA ALTO', 'emoji' => '🐦☁️', 'is_sensible' => true, 'fun_feedback' => '¡Muy bien! ¡Arriba en el cielo!'],
            ['stage' => 2, 'text' => 'MI PRIMO JUEGA FÚTBOL', 'emoji' => '👦⚽', 'is_sensible' => true, 'fun_feedback' => '¡Bravo! ¡Gooool!'],
            ['stage' => 2, 'text' => 'LA PLANTA CRECE PRONTO', 'emoji' => '🌱☀️', 'is_sensible' => true, 'fun_feedback' => '¡Exacto! Con sol y agua crece fuerte.'],
            ['stage' => 2, 'text' => 'EL TROMPO GIRA RÁPIDO', 'emoji' => '🌀✨', 'is_sensible' => true, 'fun_feedback' => '¡Genial! ¡Mira cómo gira!'],
            ['stage' => 2, 'text' => 'LA NIÑA PINTA FLORES', 'emoji' => '👧🎨', 'is_sensible' => true, 'fun_feedback' => '¡Qué lindo! ¡Flores de colores!'],
            ['stage' => 2, 'text' => 'EL NIÑO COME FRUTA', 'emoji' => '👦🍎', 'is_sensible' => true, 'fun_feedback' => '¡Muy bien! ¡La fruta es saludable!'],
            ['stage' => 2, 'text' => 'LA RANA VIVE AQUÍ', 'emoji' => '🐸🌿', 'is_sensible' => true, 'fun_feedback' => '¡Súper! ¡Croac croac entre las hojas!'],
            ['stage' => 2, 'text' => 'EL TREN VA RÁPIDO', 'emoji' => '🚂💨', 'is_sensible' => true, 'fun_feedback' => '¡Exacto! ¡A toda velocidad!'],
            ['stage' => 2, 'text' => 'EL GLOBO SUBE ALTO', 'emoji' => '🎈☁️', 'is_sensible' => true, 'fun_feedback' => '¡Bravo! ¡Sube hacia las nubes!'],
            ['stage' => 2, 'text' => 'MI PERRO ES GRANDE', 'emoji' => '🐶❤️', 'is_sensible' => true, 'fun_feedback' => '¡Qué tierno! Un perro grandote.'],
            ['stage' => 2, 'text' => 'DÓNDE ESTÁ EL GATO', 'emoji' => '❓🐱', 'is_sensible' => true, 'fun_feedback' => '¡Muy bien! Es una pregunta real.'],
            ['stage' => 2, 'text' => 'QUIÉN TOCA LA PUERTA', 'emoji' => '❓🚪', 'is_sensible' => true, 'fun_feedback' => '¡Genial! ¡Toc, toc, toc!'],
            ['stage' => 2, 'text' => 'VES LA LUNA LLENA', 'emoji' => '❓🌕', 'is_sensible' => true, 'fun_feedback' => '¡Súper! La luna brilla redondita.'],
            ['stage' => 2, 'text' => 'QUÉ RICO HELADO', 'emoji' => '🍨😋', 'is_sensible' => true, 'fun_feedback' => '¡Mmm! ¡Delicioso y fresquito!'],
            ['stage' => 2, 'text' => 'MIRA ESE ARCOÍRIS', 'emoji' => '👀🌈', 'is_sensible' => true, 'fun_feedback' => '¡Bravo! ¡Cuántos colores bonitos!'],
            ['stage' => 2, 'text' => 'BRAVO LO LOGRASTE', 'emoji' => '👏🎉', 'is_sensible' => true, 'fun_feedback' => '¡Yuju! ¡Lo estás haciendo genial!'],

            // 12 locas
            ['stage' => 2, 'text' => 'EL TREN NADA RÁPIDO', 'emoji' => '🚂🌊', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! ¡Los trenes van por rieles, no nadan!'],
            ['stage' => 2, 'text' => 'MI ZAPATO CANTA BIEN', 'emoji' => '👞🎤', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! ¡Los zapatos no cantan canciones!'],
            ['stage' => 2, 'text' => 'LA TORTUGA VUELA ALTO', 'emoji' => '🐢☁️', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! ¡Las tortugas caminan despacito!'],
            ['stage' => 2, 'text' => 'EL CARRO COME PASTO', 'emoji' => '🚗🌿', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! Los carros no comen pasto como las vacas.'],
            ['stage' => 2, 'text' => 'EL PEZ CAMINA SOLO', 'emoji' => '🐟🚶', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! ¡Los peces no tienen pies para caminar!'],
            ['stage' => 2, 'text' => 'LA LUNA COME SOPA', 'emoji' => '🌙🥣', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! ¡La luna no usa cuchara ni come sopa!'],
            ['stage' => 2, 'text' => 'EL RELOJ LADRA FUERTE', 'emoji' => '⏰🐶', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! ¡El reloj hace tic-tac, no guau-guau!'],
            ['stage' => 2, 'text' => 'LA ESCOBA COME QUESO', 'emoji' => '🧹🧀', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! ¡La escoba barre, no come queso!'],
            ['stage' => 2, 'text' => 'EL PATO MANEJA MOTO', 'emoji' => '🦆🏍️', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! ¡Qué pato tan loco en moto!'],
            ['stage' => 2, 'text' => 'LA LLUVIA ES SECA', 'emoji' => '🌧️🏜️', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! ¡La lluvia siempre moja todo!'],
            ['stage' => 2, 'text' => 'EL ÁRBOL CORRE RÁPIDO', 'emoji' => '🌳💨', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! ¡Los árboles tienen raíces y no corren!'],
            ['stage' => 2, 'text' => 'MI LIBRO COME PAN', 'emoji' => '📖🍞', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! ¡Los libros son para leer, no para comer!'],

            // =================================================================
            // ETAPA 3 (4–5+ palabras): trabadas variadas, sin signos
            // =================================================================
            // 24 reales
            ['stage' => 3, 'text' => 'EL GATO TOMA LECHE TIBIA', 'emoji' => '🐱🥛', 'is_sensible' => true, 'fun_feedback' => '¡Muy bien! Qué rico para el gatito.'],
            ['stage' => 3, 'text' => 'LA NIÑA LEE UN LIBRO', 'emoji' => '👧📖', 'is_sensible' => true, 'fun_feedback' => '¡Excelente! Leer es una gran aventura.'],
            ['stage' => 3, 'text' => 'EL DRAGÓN SOPLA FUEGO ROJO', 'emoji' => '🐉🔥', 'is_sensible' => true, 'fun_feedback' => '¡Genial! ¡Como en los cuentos de fantasía!'],
            ['stage' => 3, 'text' => 'EL CONEJO COME ZANAHORIA DULCE', 'emoji' => '🐰🥕', 'is_sensible' => true, 'fun_feedback' => '¡Súper! ¡Ñam, ñam, qué crujiente!'],
            ['stage' => 3, 'text' => 'MI MAMÁ PREPARA SOPA RICA', 'emoji' => '👩🥣', 'is_sensible' => true, 'fun_feedback' => '¡Muy bien! ¡La mejor sopa de casa!'],
            ['stage' => 3, 'text' => 'EL NIÑO TOCA LA FLAUTA', 'emoji' => '👦🪈', 'is_sensible' => true, 'fun_feedback' => '¡Bravo! ¡Qué bonita música!'],
            ['stage' => 3, 'text' => 'LA PRINCESA USA UNA CORONA', 'emoji' => '👸👑', 'is_sensible' => true, 'fun_feedback' => '¡Exacto! ¡Una corona muy brillante!'],
            ['stage' => 3, 'text' => 'EL GRILLO CANTA DE NOCHE', 'emoji' => '🦗🌙', 'is_sensible' => true, 'fun_feedback' => '¡Genial! ¡Cri-cri bajo las estrellas!'],
            ['stage' => 3, 'text' => 'MI PAPÁ LLEVA UN SOMBRERO', 'emoji' => '👨👒', 'is_sensible' => true, 'fun_feedback' => '¡Súper! ¡Para cuidarse del sol!'],
            ['stage' => 3, 'text' => 'EL PERRO JUEGA CON PELOTA', 'emoji' => '🐶⚽', 'is_sensible' => true, 'fun_feedback' => '¡Muy bien! ¡Qué divertido juego!'],
            ['stage' => 3, 'text' => 'LA FRESA ESTÁ MUY DULCE', 'emoji' => '🍓😋', 'is_sensible' => true, 'fun_feedback' => '¡Bravo! ¡Deliciosa fresa roja!'],
            ['stage' => 3, 'text' => 'EL TRICICLO TIENE TRES RUEDAS', 'emoji' => '🚲3️⃣', 'is_sensible' => true, 'fun_feedback' => '¡Exacto! Uno, dos y tres ruedas.'],
            ['stage' => 3, 'text' => 'LA BALLENA NADA MUY LEJOS', 'emoji' => '🐋🌊', 'is_sensible' => true, 'fun_feedback' => '¡Genial! ¡Por el enorme océano!'],
            ['stage' => 3, 'text' => 'EL PATO NADA EN EL LAGO', 'emoji' => '🦆🌊', 'is_sensible' => true, 'fun_feedback' => '¡Muy bien! ¡Chapoteando feliz!'],
            ['stage' => 3, 'text' => 'LA GALLINA PONE UN HUEVO', 'emoji' => '🐔🥚', 'is_sensible' => true, 'fun_feedback' => '¡Súper! ¡Cococó dice la gallina!'],
            ['stage' => 3, 'text' => 'LA TORTUGA CAMINA MUY DESPACIO', 'emoji' => '🐢🌿', 'is_sensible' => true, 'fun_feedback' => '¡Exacto! Pasito a pasito llega lejos.'],
            ['stage' => 3, 'text' => 'MI AMIGO TRAE UN REGALO', 'emoji' => '🧒🎁', 'is_sensible' => true, 'fun_feedback' => '¡Bravo! ¡Qué linda sorpresa!'],
            ['stage' => 3, 'text' => 'EL SOL SALE MUY TEMPRANO', 'emoji' => '🌅☀️', 'is_sensible' => true, 'fun_feedback' => '¡Muy bien! ¡Empieza un nuevo día!'],
            ['stage' => 3, 'text' => 'LA BLUSA TIENE FLORES ROJAS', 'emoji' => '👚🌺', 'is_sensible' => true, 'fun_feedback' => '¡Genial! ¡Qué blusa tan alegre!'],
            ['stage' => 3, 'text' => 'QUIERES COMER FRESAS CON CREMA', 'emoji' => '🍓🍨', 'is_sensible' => true, 'fun_feedback' => '¡Mmm! ¡Sí, qué pregunta tan rica!'],
            ['stage' => 3, 'text' => 'DÓNDE ESTÁ MI MOCHILA AZUL', 'emoji' => '❓🎒', 'is_sensible' => true, 'fun_feedback' => '¡Muy bien! Vamos a buscarla.'],
            ['stage' => 3, 'text' => 'PUEDES VER LAS ESTRELLAS HOY', 'emoji' => '❓✨', 'is_sensible' => true, 'fun_feedback' => '¡Súper! ¡Hoy el cielo está despejado!'],
            ['stage' => 3, 'text' => 'EL GLOBO SUBE AL CIELO', 'emoji' => '🎈☁️', 'is_sensible' => true, 'fun_feedback' => '¡Bravo! ¡Vuela muy alto!'],
            ['stage' => 3, 'text' => 'GANASTE UN GRAN PREMIO HOY', 'emoji' => '🏆🎉', 'is_sensible' => true, 'fun_feedback' => '¡Felicidades, campeón de la lectura!'],

            // 12 locas
            ['stage' => 3, 'text' => 'EL PATO DUERME EN LA SOPA', 'emoji' => '🦆🥣', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! ¡La sopa no es una cama para patos!'],
            ['stage' => 3, 'text' => 'EL PEZ MANEJA UN TREN', 'emoji' => '🐟🚂', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! ¡Un pez no puede manejar un tren!'],
            ['stage' => 3, 'text' => 'EL PERRO COME UNA SILLA', 'emoji' => '🐶🪑', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! ¡Las sillas no se comen!'],
            ['stage' => 3, 'text' => 'LA VACA DUERME EN UNA NUBE', 'emoji' => '🐮☁️', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! ¡Una vaca no cabe en una nube!'],
            ['stage' => 3, 'text' => 'EL CONEJO NADA EN UN PLATO', 'emoji' => '🐰🍽️', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! ¡Los conejos no nadan en platos!'],
            ['stage' => 3, 'text' => 'LA RANA COME UNA PIEDRA DURA', 'emoji' => '🐸🪨', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! ¡Las piedras están durísimas!'],
            ['stage' => 3, 'text' => 'EL TIGRE DUERME EN UN VASO', 'emoji' => '🐯🥛', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! ¡El tigre es gigante para un vaso!'],
            ['stage' => 3, 'text' => 'MI ZAPATO COME HELADO DE FRESA', 'emoji' => '👞🍨', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! ¡Qué locura, los zapatos no comen helado!'],
            ['stage' => 3, 'text' => 'EL GATO MANEJA UN AVIÓN ROJO', 'emoji' => '🐱✈️', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! ¡Los gatos no son pilotos de avión!'],
            ['stage' => 3, 'text' => 'LA MESA VUELA POR EL CIELO', 'emoji' => '🪑☁️', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! ¡Las mesas no tienen alas!'],
            ['stage' => 3, 'text' => 'EL LÁPIZ TOMA JUGO DE LIMÓN', 'emoji' => '✏️🍋', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! ¡El lápiz escribe, no toma jugo!'],
            ['stage' => 3, 'text' => 'EL RELOJ COME BANANAS MUY DULCES', 'emoji' => '⏰🍌', 'is_sensible' => false, 'fun_feedback' => '¡Jaja! ¡Los relojes no comen frutas!'],
        ];

        foreach ($phrases as $item) {
            Phrase::updateOrCreate(
                [
                    'level' => 4,
                    'text' => $item['text'],
                ],
                [
                    'stage' => $item['stage'],
                    'emoji' => $item['emoji'],
                    'is_sensible' => $item['is_sensible'],
                    'fun_feedback' => $item['fun_feedback'],
                    'is_active' => true,
                ]
            );
        }
    }
}
