/* ==========================================================================
   1. BANCO DE PALABRAS (FALLBACK) Y DICCIONARIO FONÉTICO
   ========================================================================== */
const FALLBACK_WORD_BANK = [
	{ word: "mamá", emoji: "👩", syllables: ["ma", "má"], phonetic: "mamá" },
	{ word: "papá", emoji: "👨", syllables: ["pa", "pá"], phonetic: "papá" },
	{ word: "oso", emoji: "🐻", syllables: ["o", "so"], phonetic: "oso" },
	{ word: "sopa", emoji: "🍲", syllables: ["so", "pa"], phonetic: "sopa" },
	{ word: "luna", emoji: "🌙", syllables: ["lu", "na"], phonetic: "luna" },
	{ word: "gato", emoji: "🐱", syllables: ["ga", "to"], phonetic: "gato" },
	{ word: "pato", emoji: "🦆", syllables: ["pa", "to"], phonetic: "pato" },
	{ word: "casa", emoji: "🏠", syllables: ["ca", "sa"], phonetic: "casa" },
	{ word: "mesa", emoji: "🪑", syllables: ["me", "sa"], phonetic: "mesa" },
	{ word: "mano", emoji: "✋", syllables: ["ma", "no"], phonetic: "mano" },
	{ word: "pelo", emoji: "💇‍♀️", syllables: ["pe", "lo"], phonetic: "pelo" },
	{ word: "sapo", emoji: "🐸", syllables: ["sa", "po"], phonetic: "sapo" },
	{ word: "puma", emoji: "🐆", syllables: ["pu", "ma"], phonetic: "puma" },
	{ word: "vaca", emoji: "🐮", syllables: ["va", "ca"], phonetic: "vaca" },
	{ word: "pera", emoji: "🍐", syllables: ["pe", "ra"], phonetic: "pera" },
	{ word: "uva", emoji: "🍇", syllables: ["u", "va"], phonetic: "uva" },
	{ word: "piña", emoji: "🍍", syllables: ["pi", "ña"], phonetic: "piña" },
	{ word: "mono", emoji: "🐵", syllables: ["mo", "no"], phonetic: "mono" },
	{ word: "bota", emoji: "🥾", syllables: ["bo", "ta"], phonetic: "bota" },
	{ word: "dado", emoji: "🎲", syllables: ["da", "do"], phonetic: "dado" },
	{ word: "dedo", emoji: "☝️", syllables: ["de", "do"], phonetic: "dedo" },
	{ word: "nido", emoji: "🪺", syllables: ["ni", "do"], phonetic: "nido" },
	{ word: "nube", emoji: "☁️", syllables: ["nu", "be"], phonetic: "nube" },
	{ word: "foca", emoji: "🦭", syllables: ["fo", "ca"], phonetic: "foca" },
	{ word: "lobo", emoji: "🐺", syllables: ["lo", "bo"], phonetic: "lobo" },
	{ word: "loro", emoji: "🦜", syllables: ["lo", "ro"], phonetic: "loro" },
	{ word: "toro", emoji: "🐂", syllables: ["to", "ro"], phonetic: "toro" },
	{ word: "mula", emoji: "🫏", syllables: ["mu", "la"], phonetic: "mula" },
	{ word: "cama", emoji: "🛏️", syllables: ["ca", "ma"], phonetic: "cama" },
	{ word: "cuna", emoji: "🍼", syllables: ["cu", "na"], phonetic: "cuna" },
	{ word: "foto", emoji: "📷", syllables: ["fo", "to"], phonetic: "foto" },
	{ word: "moto", emoji: "🏍️", syllables: ["mo", "to"], phonetic: "moto" },
	{ word: "vela", emoji: "🕯️", syllables: ["ve", "la"], phonetic: "vela" },
	{ word: "vaso", emoji: "🥛", syllables: ["va", "so"], phonetic: "vaso" },
	{ word: "mapa", emoji: "🗺️", syllables: ["ma", "pa"], phonetic: "mapa" },
	{ word: "boca", emoji: "👄", syllables: ["bo", "ca"], phonetic: "boca" },
	{ word: "codo", emoji: "💪", syllables: ["co", "do"], phonetic: "codo" },
	{ word: "lima", emoji: "🍋", syllables: ["li", "ma"], phonetic: "lima" },
	{ word: "rosa", emoji: "🌹", syllables: ["ro", "sa"], phonetic: "rosa" },
	{ word: "bola", emoji: "⚽", syllables: ["bo", "la"], phonetic: "bola" },
	{ word: "bote", emoji: "⛵", syllables: ["bo", "te"], phonetic: "bote" },
	{ word: "taza", emoji: "☕", syllables: ["ta", "za"], phonetic: "taza" },
	{ word: "jugo", emoji: "🧃", syllables: ["ju", "go"], phonetic: "jugo" },
	{ word: "lana", emoji: "🧶", syllables: ["la", "na"], phonetic: "lana" },
	{ word: "pala", emoji: "🪴", syllables: ["pa", "la"], phonetic: "pala" },
	{ word: "pino", emoji: "🌲", syllables: ["pi", "no"], phonetic: "pino" },
	{ word: "topo", emoji: "🦔", syllables: ["to", "po"], phonetic: "topo" },
	{ word: "leche", emoji: "🥛", syllables: ["le", "che"], phonetic: "leche" },
	{ word: "bebé", emoji: "👶", syllables: ["be", "bé"], phonetic: "bebé" },
	// Palabras de 3 sílabas simples (sin trabadas ni grupos consonánticos como 'tren')
	{ word: "tenedor", emoji: "🍴", syllables: ["te", "ne", "dor"], phonetic: "tenedor" },
	{ word: "tomate", emoji: "🍅", syllables: ["to", "ma", "te"], phonetic: "tomate" },
	{ word: "pelota", emoji: "⚽", syllables: ["pe", "lo", "ta"], phonetic: "pelota" },
	{ word: "maleta", emoji: "🧳", syllables: ["ma", "le", "ta"], phonetic: "maleta" },
	{ word: "camisa", emoji: "👕", syllables: ["ca", "mi", "sa"], phonetic: "camisa" },
	{ word: "zapato", emoji: "👞", syllables: ["za", "pa", "to"], phonetic: "zapato" },
	{ word: "paloma", emoji: "🕊️", syllables: ["pa", "lo", "ma"], phonetic: "paloma" },
	{ word: "corona", emoji: "👑", syllables: ["co", "ro", "na"], phonetic: "corona" },
	{ word: "payaso", emoji: "🤡", syllables: ["pa", "ya", "so"], phonetic: "payaso" },
	{ word: "galleta", emoji: "🍪", syllables: ["ga", "lle", "ta"], phonetic: "galleta" },
	{ word: "moneda", emoji: "🪙", syllables: ["mo", "ne", "da"], phonetic: "moneda" },
	{ word: "conejo", emoji: "🐰", syllables: ["co", "ne", "jo"], phonetic: "conejo" },
	{ word: "cometa", emoji: "🪁", syllables: ["co", "me", "ta"], phonetic: "cometa" },
	{ word: "botella", emoji: "🍾", syllables: ["bo", "te", "lla"], phonetic: "botella" },
	{ word: "gallina", emoji: "🐔", syllables: ["ga", "lli", "na"], phonetic: "gallina" },
	{ word: "cereza", emoji: "🍒", syllables: ["ce", "re", "za"], phonetic: "cereza" },
	{ word: "ballena", emoji: "🐋", syllables: ["ba", "lle", "na"], phonetic: "ballena" },
	{ word: "lechuga", emoji: "🥬", syllables: ["le", "chu", "ga"], phonetic: "lechuga" },
	{ word: "maceta", emoji: "🪴", syllables: ["ma", "ce", "ta"], phonetic: "maceta" },
	{ word: "camello", emoji: "🐫", syllables: ["ca", "me", "llo"], phonetic: "camello" },
	{ word: "gusano", emoji: "🐛", syllables: ["gu", "sa", "no"], phonetic: "gusano" },
	{ word: "tetera", emoji: "🫖", syllables: ["te", "te", "ra"], phonetic: "tetera" }
];

let activeWordsPool = [...FALLBACK_WORD_BANK];
let shuffledDeck = [];

function shuffleArray(arr) {
	const a = [...arr];
	for (let i = a.length - 1; i > 0; i--) {
		const j = Math.floor(Math.random() * (i + 1));
		[a[i], a[j]] = [a[j], a[i]];
	}
	return a;
}

function updateWordsPool(words) {
	if (Array.isArray(words) && words.length > 0) {
		activeWordsPool = words.map(w => ({
			word: String(w.word || "").toLowerCase(),
			emoji: w.emoji || "⭐",
			syllables: Array.isArray(w.syllables) ? w.syllables.map(s => String(s).toLowerCase()) : [String(w.word || "").toLowerCase()],
			phonetic: w.phonetic || String(w.word || "").toLowerCase()
		}));
		shuffledDeck = shuffleArray(activeWordsPool);
		state.level3SyllablesPool = buildLevel3ComplexSyllablesPool(activeWordsPool);
		state.level3SyllableDeck = shuffleArray(state.level3SyllablesPool);
	}
}

/* Diccionario fonético seguro para evitar que el navegador lea sílabas
   como siglas ("SA", "SO"), elementos químicos ("NA" -> Sodio) o deletree
   letras individuales con tilde ("RRO" -> "ERRE ERRE O CON ACENTO AGUDO") */
const SYLLABLE_PHONETIC_MAP = {
	// Vocales aisladas (sin tilde para evitar que el TTS diga "A con acento")
	"a": "a", "e": "e", "i": "i", "o": "o", "u": "u",

	// Sílabas con M
	"ma": "ma", "me": "me", "mi": "mi", "mo": "mo", "mu": "mu", "má": "má",

	// Sílabas con P
	"pa": "pa", "pe": "pe", "pi": "pi", "po": "po", "pu": "pu", "pá": "pá",

	// Sílabas con S (sa -> sá previene lectura de sigla 'S.A.', so -> so evita deletreo 'SÓ')
	"sa": "sá", "se": "se", "si": "sí", "so": "so", "su": "su",

	// Sílabas con L (lo -> lo evita deletreo de 'LÓ')
	"la": "la", "le": "le", "li": "li", "lo": "lo", "lu": "lu",

	// Sílabas con N (na -> na sin tilde; 'ná' inducía sonido palatalizado 'ÑA' en el TTS)
	"na": "na", "ne": "ne", "ni": "ni", "no": "no", "nu": "nu",

	// Sílabas con T (to -> to evita deletreo de 'TÓ')
	"ta": "ta", "te": "te", "ti": "ti", "to": "to", "tu": "tu",

	// Sílabas con D (do -> do evita deletreo de 'DÓ')
	"da": "da", "de": "de", "di": "di", "do": "do", "du": "du",

	// Sílabas con C (fuerte -> k para evitar que el TTS las lea como siglas: CA->California, CO->Colombia/Company, CU->see you)
	"ca": "ka", "co": "ko", "cu": "ku", "cán": "kán", "car": "kar", "cam": "kam", "cua": "kua",

	// Sílabas con V y B (ve/be -> ve evita lectura de 'bé' como letra 'b con acento', ba -> va evita deletreo 'B.A.')
	"va": "va", "ve": "ve", "vi": "vi", "vo": "bo", "vu": "bu",
	"ba": "va", "be": "ve", "bi": "bi", "bo": "bo", "bu": "bu",

	// Sílabas con G (go -> go evita deletreo de 'GÓ')
	"ga": "ga", "ge": "je", "gi": "ji", "go": "go", "gu": "gu", "gue": "ge", "gui": "gi",

	// Sílabas con R (fuerte / inicial):
	"ra": "ra", "re": "re", "ri": "ri", "ro": "ro", "ru": "ru",
	"rra": "ra", "rre": "re", "rri": "ri", "rro": "ro", "rru": "ru",

	// Sílabas con Ñ (ño -> ño evita deletreo de 'ñó')
	"ña": "ña", "ñe": "ñe", "ñi": "ñi", "ño": "ño", "ñu": "ñu",

	// Sílabas con F (fo -> fo evita deletreo de 'fó')
	"fa": "fa", "fe": "fe", "fi": "fi", "fo": "fo", "fu": "fu",

	// Sílabas con J (ja -> já evita deletreo 'JOTA A' como sigla en Chrome/Windows TTS)
	"ja": "já", "je": "je", "ji": "ji", "jo": "jo", "ju": "ju",

	// Sílabas con K
	"ka": "ka", "ke": "ke", "ki": "ki", "ko": "ko", "ku": "ku",

	// Sílabas con Q
	"que": "ke", "qui": "ki",

	// Sílabas con H
	"ha": "a", "he": "e", "hi": "i", "ho": "o", "hu": "u", "hue": "ue",

	// Sílabas con W (we -> güe evita que el TTS lo confunda con el pronombre en inglés 'we' /wi/)
	"wa": "gua", "we": "güe", "wi": "güi", "wo": "guo", "wu": "gu",

	// Sílabas con X (evita que el TTS deletree "equis...")
	"xa": "sa", "xe": "se", "xi": "si", "xo": "so", "xu": "su",

	// Sílabas con C suave y coda (evita deletreo "ce e re", etc.)
	"cer": "ser", "cel": "sel", "cis": "sis",

	// Diptongos y sílabas susceptibles de colisión con inglés o lectura errónea
	"tie": "tié", "cie": "cié", "bue": "bué", "rue": "rué", "fue": "fué",
	"puer": "puér", "pie": "pié", "rei": "rey",

	// Sílabas con Z y C suave
	"za": "za", "ze": "ce", "zi": "sí", "zo": "zo", "zu": "zu", "ce": "ce", "ci": "sí",

	// Sílabas con CH
	"cha": "cha", "che": "che", "chi": "chi", "cho": "cho", "chu": "chu",

	// Sílabas con LL y Y (usar pronunciación yeísta para evitar deletreo de dígrafo aislado)
	"lla": "ya", "lle": "ye", "lli": "yi", "llo": "yo", "llu": "yu",
	"ya": "ya", "ye": "ye", "yi": "yi", "yo": "yo", "yu": "yu",

	// Sílabas acentuadas o con coda de Nivel 2 (evita lectura de 'A con acento' o 'I con acento')
	"bé": "be", "bú": "bu", "dí": "di", "fá": "fa", "fín": "fin", "lá": "la",
	"má": "ma", "món": "món", "ní": "ni", "pá": "pa", "ré": "re", "rí": "ri",
	"rón": "rón", "tín": "tin", "tón": "tón", "ár": "ar", "íz": "is", "zza": "sa",
	"rroz": "ros", "vión": "bión", "mión": "mión", "dor": "dor",

	// Sílabas cerradas y trabadas del Nivel 3 (fallback TTS)
	"cos": "kós", "com": "kom", "con": "kon", "cas": "kas", "lin": "lin", "ter": "ter",
	"es": "es", "sol": "sol", "pul": "pul", "pas": "pas", "par": "par", "pal": "pal",
	"per": "per", "sor": "sor", "nes": "nes", "ves": "bes", "vol": "bol", "ven": "bén",
	"res": "res", "dis": "dis", "jol": "jol", "raz": "rás", "pue": "pué", "fie": "fié",
	"sia": "siá", "ciar": "siár", "tria": "triá", "trac": "trak", "tren": "tren", "trom": "trom",
	"tra": "trá", "tre": "tre", "tri": "trí", "tro": "tro", "tru": "trú",
	"bla": "blá", "ble": "ble", "bli": "blí", "blo": "blo", "blu": "blú", "blan": "blán",
	"bra": "brá", "bre": "bre", "bri": "brí", "bro": "bro", "bru": "brú",
	"cla": "klá", "cle": "kle", "cli": "klí", "clo": "klo", "clu": "klú",
	"cra": "krá", "cre": "kre", "cri": "krí", "cro": "kro", "cru": "krú", "cran": "krán", "cris": "krís",
	"dra": "drá", "dre": "dre", "dri": "drí", "dro": "dro", "dru": "drú", "drez": "drés", "dril": "dríl",
	"fla": "flá", "fle": "fle", "fli": "flí", "flo": "flo", "flu": "flú", "flar": "flár", "flau": "fláu",
	"fra": "frá", "fre": "fre", "fri": "frí", "fro": "fro", "fru": "frú", "fras": "frás", "fraz": "frás", "fren": "frén",
	"gla": "glá", "gle": "gle", "gli": "glí", "glo": "glo", "glu": "glú",
	"gra": "grá", "gre": "greh", "gri": "grí", "gro": "gro", "gru": "grú", "gran": "grán",
	"pla": "plá", "ple": "ple", "pli": "plí", "plo": "plo", "plu": "plú", "plan": "plán", "plar": "plár", "plau": "pláu",
	"pra": "prá", "pre": "pre", "pri": "prí", "pro": "pro", "pru": "prú", "pran": "prán", "prar": "prár", "prin": "prín", "pron": "prón", "prue": "prué"
};

const LETTER_PHONETIC_MAP = {
	"a": "a", "á": "a", "b": "be", "c": "ce", "d": "de", "e": "e", "é": "e",
	"f": "efe", "g": "ge", "h": "hache", "i": "i", "í": "i", "j": "jota",
	"k": "ka", "l": "ele", "m": "eme", "n": "ene", "ñ": "eñe",
	"o": "o", "ó": "o", "p": "pe", "q": "cu", "r": "erre", "s": "ese",
	"t": "te", "u": "u", "ú": "u", "v": "uve", "w": "doble uve",
	"x": "equis", "y": "ye", "z": "zeta"
};

const DISTRACTOR_SYLLABLES = ["ma", "pa", "so", "lu", "te", "ca", "no", "mi", "la", "to", "pe", "sa"];
const DISTRACTOR_COMPLEX_SYLLABLES = ["bra", "bro", "pla", "tre", "gre", "fre", "cla", "dra", "glo", "pri", "flo", "cos", "pal", "man", "sol", "tor"];
const DISTRACTOR_LETTERS = ["m", "p", "s", "l", "t", "a", "e", "o", "u", "n", "c", "r"];

/* Helpers fonológicos para Nivel 3 (Súper Palabras): detecta sílabas trabadas, cerradas y diptongos */
function normalizeSyllableForCheck(syl) {
	return String(syl || "")
		.toLowerCase()
		.normalize("NFD")
		.replace(/[\u0300-\u036f]/g, "")
		.replace(/[^a-zñ]/g, "")
		.trim();
}

function isComplexSyllable(syl) {
	const clean = normalizeSyllableForCheck(syl);
	if (clean.length < 2) return false;
	// Trabadas (bl, br, cl, cr, dr, fl, fr, gl, gr, pl, pr, tr)
	if (/^(bl|br|cl|cr|dr|fl|fr|gl|gr|pl|pr|tr)/.test(clean)) return true;
	// Cerradas (terminadas en consonante)
	if (/[bcdfghjklmnñpqrstvwxyz]$/.test(clean)) return true;
	// Diptongo real (ignorando la u muda de que/qui/gue/gui)
	const withoutSilentU = clean.replace(/^(qu|gu)(?=[ei])/, "$1_");
	if (/[aeiou]{2}/.test(withoutSilentU)) return true;
	return false;
}

function getComplexSyllableGroup(syl) {
	const clean = normalizeSyllableForCheck(syl).toUpperCase();
	const blendMatch = clean.match(/^(BL|BR|CL|CR|DR|FL|FR|GL|GR|PL|PR|TR)/);
	if (blendMatch) return blendMatch[1];
	return clean.charAt(0);
}

function buildLevel3ComplexSyllablesPool(words) {
	if (!Array.isArray(words) || !words.length) return [];
	const seen = new Set();
	const list = [];
	words.forEach(w => {
		const syls = Array.isArray(w.syllables) ? w.syllables : [];
		syls.forEach(s => {
			const upper = String(s || "").trim().toUpperCase();
			const norm = normalizeSyllableForCheck(upper);
			if (upper && norm && isComplexSyllable(upper) && !seen.has(norm)) {
				seen.add(norm);
				list.push(upper);
			}
		});
	});
	return list;
}

const FALLBACK_PHRASE_BANK = [
	{ id: 1, text: "EL GATO NEGRO", emoji: "🐱⚫", stage: 1, is_sensible: true, fun_feedback: "¡Muy bien! Sí existen los gatos negros." },
	{ id: 2, text: "LA FLOR ROJA", emoji: "🌹", stage: 1, is_sensible: true, fun_feedback: "¡Genial! ¡Qué linda flor roja!" },
	{ id: 3, text: "EL PEZ VUELA", emoji: "🐟☁️", stage: 1, is_sensible: false, fun_feedback: "¡Jaja! Los peces nadan, ¡no vuelan!" },
	{ id: 4, text: "LA ESTRELLA BRILLA MUCHO", emoji: "⭐✨", stage: 2, is_sensible: true, fun_feedback: "¡Muy bien! Las estrellas brillan en la noche." },
	{ id: 5, text: "EL TREN NADA RÁPIDO", emoji: "🚂🌊", stage: 2, is_sensible: false, fun_feedback: "¡Jaja! ¡Los trenes van por rieles, no nadan!" },
	{ id: 6, text: "EL GATO TOMA LECHE TIBIA", emoji: "🐱🥛", stage: 3, is_sensible: true, fun_feedback: "¡Muy bien! Qué rico para el gatito." },
	{ id: 7, text: "EL PATO DUERME EN LA SOPA", emoji: "🦆🥣", stage: 3, is_sensible: false, fun_feedback: "¡Jaja! ¡La sopa no es una cama para patos!" }
];

const PHRASE_DISTRACTOR_FALLBACK = [
	"SOL", "PAN", "SOPA", "LUNA", "CASA", "MESA", "ROSA", "PATO", "PERA", "TREN",
	"FLOR", "NUBE", "AGUA", "NADA", "SALTA", "CORRE", "AZUL", "ROJO", "DULCE", "LIBRO"
];

let activePhrasesPool = [...FALLBACK_PHRASE_BANK];

function updatePhrasesPool(phrases) {
	if (Array.isArray(phrases) && phrases.length > 0) {
		activePhrasesPool = phrases.map((p, idx) => ({
			id: p.id ?? (idx + 1),
			text: String(p.text || "").replace(/[¿¡?!.,;:]/g, "").replace(/\s+/g, " ").trim(),
			emoji: p.emoji || "⭐",
			stage: Math.min(3, Math.max(1, parseInt(p.stage, 10) || 1)),
			is_sensible: Boolean(p.is_sensible),
			fun_feedback: p.fun_feedback ? String(p.fun_feedback) : null
		})).filter(p => p.text !== "");
	}
}

/* ==========================================================================
   2. ESTADO GLOBAL DE LA APLICACIÓN
   ========================================================================== */
const state = {
	stars: 0,
	targetStars: 100,
	currentLevel: 1,
	isUppercase: true,        // MAYÚSCULAS por defecto
	unitMode: "syllables",    // "syllables" por defecto ("letters" opcional)
	gameModeFilter: "random",   // "random" | "speak" | "build" (Nivel 2)
	currentMode: "speak",       // "speak" | "build" | "listen"
	level3ModeFilter: "random", // "random" | "speak" | "build" | "listen" (Nivel 3)
	level3CurrentSyllable: null,
	level3SyllablesPool: [],
	level3SyllableDeck: [],
	level4ModeFilter: "random", // "random" | "read" | "order" | "sense" (Nivel 4)
	currentLevel4Mode: "read",  // "read" | "order" | "sense"
	currentPhraseObj: null,
	lastPhraseId: null,
	level4WordTargets: [],
	level4PlacedWords: [],
	level4TilePool: [],
	level4MatchedIndices: new Set(),
	level4FinalTranscript: "",
	level4RecognitionTimer: null,
	isListeningL4: false,
	currentWordObj: null,
	lastWordIndex: -1,
	targetUnits: [],
	placedUnits: [],
	tilePool: [],
	isListening: false,
	isTransitioning: false,
	slowTimers: [],
	transitionTimers: [],
	unlockModalTimer: null
};

function hideUnlockModal() {
	if (state.unlockModalTimer) {
		clearTimeout(state.unlockModalTimer);
		state.unlockModalTimer = null;
	}
	const unlockModal = document.getElementById("unlock-modal");
	if (unlockModal) unlockModal.classList.add("hidden");
}

function clearTransitionTimers() {
	if (Array.isArray(state.transitionTimers)) {
		state.transitionTimers.forEach(t => clearTimeout(t));
		state.transitionTimers = [];
	}
}

/* ==========================================================================
   3. EFECTOS DE SONIDO (WEB AUDIO API NATIVO)
   ========================================================================== */
const SoundFX = {
	ctx: null,
	init() {
		if (!this.ctx) {
			const AudioCtx = window.AudioContext || window.webkitAudioContext;
			if (AudioCtx) this.ctx = new AudioCtx();
		}
		if (this.ctx && this.ctx.state === "suspended") {
			this.ctx.resume();
		}
	},
	playTone(freq, type = "sine", duration = 0.14, delay = 0, vol = 0.14) {
		try {
			this.init();
			if (!this.ctx) return;
			const start = this.ctx.currentTime + delay;
			const osc = this.ctx.createOscillator();
			const gain = this.ctx.createGain();
			osc.type = type;
			osc.frequency.setValueAtTime(freq, start);
			gain.gain.setValueAtTime(vol, start);
			gain.gain.exponentialRampToValueAtTime(0.001, start + duration);
			osc.connect(gain);
			gain.connect(this.ctx.destination);
			osc.start(start);
			osc.stop(start + duration);
		} catch (e) { }
	},
	pop() {
		this.playTone(540, "sine", 0.09, 0, 0.14);
	},
	nudge() {
		this.playTone(300, "triangle", 0.14, 0, 0.11);
		this.playTone(250, "triangle", 0.18, 0.11, 0.11);
	},
	fanfare() {
		const notes = [523.25, 659.25, 783.99, 1046.5];
		notes.forEach((n, idx) => {
			this.playTone(n, "triangle", 0.2, idx * 0.08, 0.16);
		});
	}
};

/* ==========================================================================
   4. MOTOR DE SÍNTESIS DE VOZ (TTS) CON PROTECCIÓN FONÉTICA
   ========================================================================== */
let selectedSpanishVoice = null;

function loadSpanishVoice() {
	if (!("speechSynthesis" in window)) return null;
	const voices = window.speechSynthesis.getVoices();
	if (!voices || !voices.length) return null;

	const allSpanish = voices.filter(v => (v.lang || "").toLowerCase().replace("_", "-").startsWith("es"));
	if (!allSpanish.length) return null;

	// Filtrar dialectos con yeísmo rehilado / sheísmo (Argentina, Uruguay) que pronuncian 'll' y 'y' como 'sh' ("sho", "anisho")
	const isNotRioplatense = (v) => {
		const lang = (v.lang || "").toLowerCase().replace("_", "-");
		const name = (v.name || "").toLowerCase();
		return !lang.includes("-ar") && !lang.includes("-uy") && !name.includes("argentina") && !name.includes("elena") && !name.includes("tomas");
	};

	const neutralVoices = allSpanish.filter(isNotRioplatense);
	const pool = neutralVoices.length > 0 ? neutralVoices : allSpanish;

	// Prioridad de voces naturales y neutrales (México, Perú, Colombia, EE.UU., España):
	selectedSpanishVoice =
		pool.find(v => (v.name.includes("Natural") || v.name.includes("Google") || v.name.includes("Online")) && (v.lang.includes("MX") || v.lang.includes("PE") || v.lang.includes("CO") || v.lang.includes("US") || v.lang.includes("ES"))) ||
		pool.find(v => v.name.includes("Dalia") || v.name.includes("Jorge") || v.name.includes("Sabina") || v.name.includes("Paulina") || v.name.includes("Helena") || v.name.includes("Alvaro") || v.name.includes("Elvira")) ||
		pool.find(v => v.lang.includes("MX") || v.lang.includes("PE") || v.lang.includes("CO") || v.lang.includes("US")) ||
		pool.find(v => v.lang.includes("ES")) ||
		pool[0] ||
		null;

	return selectedSpanishVoice;
}

if ("speechSynthesis" in window) {
	loadSpanishVoice();
	window.speechSynthesis.onvoiceschanged = () => {
		loadSpanishVoice();
	};
}

function clearSlowTimers() {
	state.slowTimers.forEach(t => clearTimeout(t));
	state.slowTimers = [];
}

function toSafeSyllablePhonetic(syllable) {
	const clean = String(syllable || "").trim().toLowerCase();
	if (SYLLABLE_PHONETIC_MAP[clean]) {
		return SYLLABLE_PHONETIC_MAP[clean];
	}
	// Protección para dígrafos que no existen al inicio de palabra en español
	if (clean.startsWith("rr")) {
		return clean.replace(/^rr/, "r");
	}
	return clean;
}

function toSafeLetterPhonetic(letter) {
	const clean = String(letter || "").trim().toLowerCase();
	return LETTER_PHONETIC_MAP[clean] || clean;
}

function updateLevelBadge() {
	const levelBadge = document.getElementById("level-name-badge");
	const stageBadge = document.getElementById("stage-badge");
	if (stageBadge) {
		if (state.currentLevel === 4) {
			const stage = getLevel4Stage();
			const target = Math.max(1, state.targetStars || 100);
			stageBadge.classList.remove("hidden");
			stageBadge.textContent = state.stars >= target ? "⭐ ¡Todas!" : `Etapa ${stage}/3`;
		} else {
			stageBadge.classList.add("hidden");
		}
	}
	if (!levelBadge) return;
	levelBadge.textContent = `Nivel ${state.currentLevel}`;
	if (state.currentLevel === 1) {
		levelBadge.className = "text-xs font-black text-indigo-700 bg-indigo-50 border border-indigo-200 px-2.5 py-0.5 rounded-full";
	} else if (state.currentLevel === 2) {
		levelBadge.className = "text-xs font-black text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded-full";
	} else if (state.currentLevel === 3) {
		levelBadge.className = "text-xs font-black text-amber-700 bg-amber-50 border border-amber-200 px-2.5 py-0.5 rounded-full";
	} else if (state.currentLevel === 4) {
		levelBadge.className = "text-xs font-black text-sky-700 bg-sky-50 border border-sky-200 px-2.5 py-0.5 rounded-full";
	} else {
		levelBadge.className = "text-xs font-black text-rose-700 bg-rose-50 border border-rose-200 px-2.5 py-0.5 rounded-full";
	}
}

/* Voz TTS directa para palabras completas y oraciones en español latino
   (sin pasar por el mapa fonético de sílabas aisladas) */
function speakPlainSpanish(text, rate = 0.88) {
	if (!("speechSynthesis" in window)) return;
	try {
		if (window.speechSynthesis.paused) {
			window.speechSynthesis.resume();
		}
		window.speechSynthesis.cancel();
		const clean = String(text || "").trim();
		if (!clean) return;
		if (!selectedSpanishVoice) {
			loadSpanishVoice();
		}
		const utter = new SpeechSynthesisUtterance(clean.toLowerCase());
		if (selectedSpanishVoice) {
			utter.voice = selectedSpanishVoice;
			utter.lang = selectedSpanishVoice.lang;
		} else {
			utter.lang = "es-MX";
		}
		utter.rate = rate;
		utter.pitch = 1.05;
		window.speechSynthesis.speak(utter);
	} catch (e) { }
}

function speakText(text, rate = 0.9) {
	if (!("speechSynthesis" in window)) return;
	try {
		if (window.speechSynthesis.paused) {
			window.speechSynthesis.resume();
		}
		window.speechSynthesis.cancel();
		let safeLowerText = String(text || "").toLowerCase().trim();
		if (!safeLowerText) return;

		// Si el texto a hablar es una sílaba aislada en el mapa fonético seguro, aplicarlo automáticamente
		const cleanCandidate = safeLowerText.replace(/[¡!¿?.,;:]/g, "").trim();
		if (SYLLABLE_PHONETIC_MAP[cleanCandidate]) {
			safeLowerText = safeLowerText.replace(cleanCandidate, SYLLABLE_PHONETIC_MAP[cleanCandidate]);
		}

		// Si aún no se ha obtenido la voz o el navegador la cargó de forma diferida, buscarla
		if (!selectedSpanishVoice) {
			loadSpanishVoice();
		}

		const utter = new SpeechSynthesisUtterance(safeLowerText);
		if (selectedSpanishVoice) {
			utter.voice = selectedSpanishVoice;
			utter.lang = selectedSpanishVoice.lang;
		} else {
			utter.lang = "es-MX";
		}
		utter.rate = rate;
		utter.pitch = 1.05;
		window.speechSynthesis.speak(utter);
	} catch (e) { }
}

/* ==========================================================================
   4.1 REPRODUCTOR HÍBRIDO DE SÍLABAS (AUDIO LOCAL FIRST + FALLBACK TTS)
   ========================================================================== */
const SYLLABLE_AUDIO_VERSION = "2026.12.29.v3";

const SyllableAudioPlayer = {
	manifest: new Set(),
	audioCache: new Map(),
	currentAudio: null,
	isLoaded: false,

	async init() {
		try {
			const res = await fetch(`/audio/syllables/manifest.json?v=${SYLLABLE_AUDIO_VERSION}`);
			if (res.ok) {
				const list = await res.json();
				if (Array.isArray(list)) {
					this.manifest = new Set(list.map(s => String(s).toLowerCase().trim()));
					this.isLoaded = true;
				}
			}
		} catch (e) {
			console.warn("Manifiesto de audios de sílabas no disponible, usando fallback TTS:", e);
		}
	},

	slugify(syllable) {
		return String(syllable || "")
			.toLowerCase()
			.replace(/[áàä]/g, "a")
			.replace(/[éèë]/g, "e")
			.replace(/[íìï]/g, "i")
			.replace(/[óòö]/g, "o")
			.replace(/[úùü]/g, "u")
			.replace(/[^a-z0-9ñ]/g, "")
			.trim();
	},

	stop() {
		if (this.currentAudio) {
			try {
				this.currentAudio.pause();
				this.currentAudio.currentTime = 0;
			} catch (e) {}
			this.currentAudio = null;
		}
	},

	play(syllable, rate = 0.9, onEnd = null) {
		this.stop();
		if ("speechSynthesis" in window) {
			window.speechSynthesis.cancel();
		}

		const slug = this.slugify(syllable);

		// 1. Si el archivo local existe en el manifiesto, reproducir MP3 local
		if (this.manifest.has(slug)) {
			try {
				let audio = this.audioCache.get(slug);
				if (!audio) {
					audio = new Audio(`/audio/syllables/${slug}.mp3?v=${SYLLABLE_AUDIO_VERSION}`);
					this.audioCache.set(slug, audio);
				}
				audio.currentTime = 0;
				audio.playbackRate = 1.0;
				this.currentAudio = audio;

				if (onEnd) {
					audio.onended = () => {
						audio.onended = null;
						onEnd();
					};
				}

				const playPromise = audio.play();
				if (playPromise !== undefined) {
					playPromise.catch(() => {
						// Fallback a TTS si el navegador bloquea autoplay o falla la carga
						speakText(toSafeSyllablePhonetic(syllable), rate);
						if (onEnd) setTimeout(onEnd, 600);
					});
				}
				return;
			} catch (err) {
				console.warn("Fallo reproducción MP3 de sílaba, aplicando fallback TTS:", err);
			}
		}

		// 2. Fallback transparente a TTS si no existe el archivo MP3
		speakText(toSafeSyllablePhonetic(syllable), rate);
		if (onEnd) setTimeout(onEnd, 650);
	}
};

// Reproduce las sílabas lentamente una por una SIN repetir la palabra completa al final
function speakSlowSyllables() {
	if (!state.currentWordObj) return;
	clearSlowTimers();
	SyllableAudioPlayer.stop();
	if ("speechSynthesis" in window) window.speechSynthesis.cancel();

	const spokenSyllables = state.currentWordObj.syllables.filter(s => s.trim() !== "");
	const stepDelay = 680;

	spokenSyllables.forEach((syl, idx) => {
		const timerId = setTimeout(() => {
			SyllableAudioPlayer.play(syl, 0.82);
		}, idx * stepDelay);
		state.slowTimers.push(timerId);
	});
}

/* ==========================================================================
   5. UTILIDADES DE FORMATO, COMPARACIÓN FONÉTICA Y CONFETI ULTRARRÁPIDO
   ========================================================================== */
function formatTextCase(str) {
	if (!str) return "";
	return state.isUppercase ? str.toUpperCase() : str.toLowerCase();
}

function normalizeString(str) {
	return String(str || "")
		.toLowerCase()
		.normalize("NFD")
		.replace(/[\u0300-\u036f]/g, "")
		.replace(/[^a-z0-9ñ\s]/g, "")
		.replace(/\s+/g, " ")
		.trim();
}

// Normaliza equivalencias fonéticas del español (b/v, s/c/z, ll/y, h muda)
function toSpanishPhoneticKey(str) {
	return normalizeString(str)
		.replace(/\s+/g, "")
		.replace(/h/g, "")
		.replace(/v/g, "b")
		.replace(/ll/g, "y")
		.replace(/ce/g, "se")
		.replace(/ci/g, "si")
		.replace(/z/g, "s")
		.replace(/qu/g, "k")
		.replace(/ca/g, "ka")
		.replace(/co/g, "ko")
		.replace(/cu/g, "ku");
}

function levenshteinDistance(a, b) {
	const m = a.length;
	const n = b.length;
	const dp = Array.from({ length: m + 1 }, () => new Array(n + 1).fill(0));
	for (let i = 0; i <= m; i++) dp[i][0] = i;
	for (let j = 0; j <= n; j++) dp[0][j] = j;

	for (let i = 1; i <= m; i++) {
		for (let j = 1; j <= n; j++) {
			const cost = a[i - 1] === b[j - 1] ? 0 : 1;
			dp[i][j] = Math.min(
				dp[i - 1][j] + 1,
				dp[i][j - 1] + 1,
				dp[i - 1][j - 1] + cost
			);
		}
	}
	return dp[m][n];
}

function fireQuickConfetti() {
	if (typeof confetti === "function") {
		confetti.reset();
		confetti({
			particleCount: 45,
			spread: 70,
			origin: { y: 0.6 },
			ticks: 55,
			gravity: 2.4,
			decay: 0.91,
			scalar: 0.95,
			disableForReducedMotion: true
		});
	}
}

function stopConfettiImmediately() {
	if (typeof confetti === "function") {
		confetti.reset();
	}
}

/* ==========================================================================
   6. GENERACIÓN DE EJERCICIOS Y RENDERIZADO
   ========================================================================== */
function pickRandomWord() {
	const sourcePool = activeWordsPool.length > 0 ? activeWordsPool : FALLBACK_WORD_BANK;
	if (!shuffledDeck || shuffledDeck.length === 0) {
		shuffledDeck = shuffleArray(sourcePool);
	}
	const picked = shuffledDeck.pop();
	// Si hay más de 1 palabra en el mazo, evitar repetir inmediatamente la misma palabra consecutiva
	if (sourcePool.length > 1 && state.currentWordObj && picked.word === state.currentWordObj.word && shuffledDeck.length > 0) {
		const alternative = shuffledDeck.pop();
		shuffledDeck.push(picked);
		return alternative;
	}
	return picked;
}

function showFeedback(message, type = "info") {
	const banner = document.getElementById("feedback-banner");
	if (!banner) return;
	banner.classList.remove("hidden", "bg-amber-100", "text-amber-800", "bg-rose-100", "text-rose-800", "bg-emerald-100", "text-emerald-800");

	if (type === "warn") {
		banner.classList.add("bg-amber-100", "text-amber-800");
	} else if (type === "success") {
		banner.classList.add("bg-emerald-100", "text-emerald-800");
	} else {
		banner.classList.add("bg-rose-100", "text-rose-800");
	}
	banner.textContent = message;
}

function hideFeedback() {
	const banner = document.getElementById("feedback-banner");
	if (banner) banner.classList.add("hidden");
}

function nextExercise() {
	clearTransitionTimers();
	state.isTransitioning = false;
	stopConfettiImmediately();
	clearSlowTimers();
	SyllableAudioPlayer.stop();
	stopMicrophone();
	stopLevel4Microphone();
	hideFeedback();

	if (state.currentLevel === 5) {
		renderCurrentExercise();
		return;
	}

	if (state.currentLevel === 4) {
		const l4Modes = ["read", "order", "sense"];
		if (state.level4ModeFilter === "random") {
			state.currentLevel4Mode = l4Modes[Math.floor(Math.random() * l4Modes.length)];
		} else {
			state.currentLevel4Mode = state.level4ModeFilter;
		}
		state.currentPhraseObj = pickPhraseForLevel4(state.currentLevel4Mode);
		if (state.currentPhraseObj) {
			state.lastPhraseId = state.currentPhraseObj.id;
		}
		renderCurrentExercise();
		return;
	}

	if (state.currentLevel === 3) {
		const l3Modes = ["speak", "build", "listen"];
		if (state.level3ModeFilter === "random") {
			state.currentMode = l3Modes[Math.floor(Math.random() * l3Modes.length)];
		} else {
			state.currentMode = state.level3ModeFilter;
		}

		if (state.currentMode === "listen") {
			state.level3CurrentSyllable = pickRandomLevel3Syllable();
			renderCurrentExercise();
			return;
		}

		state.currentWordObj = pickRandomWord();
		renderCurrentExercise();
		return;
	}

	state.currentWordObj = pickRandomWord();

	if (state.gameModeFilter === "random") {
		state.currentMode = Math.random() < 0.5 ? "speak" : "build";
	} else {
		state.currentMode = state.gameModeFilter;
	}

	renderCurrentExercise();
}

function pickRandomLevel3Syllable() {
	const pool = state.level3SyllablesPool.length > 0
		? state.level3SyllablesPool
		: DISTRACTOR_COMPLEX_SYLLABLES.map(s => s.toUpperCase());

	if (!state.level3SyllableDeck || state.level3SyllableDeck.length === 0) {
		state.level3SyllableDeck = shuffleArray(pool);
	}
	const picked = state.level3SyllableDeck.pop();
	if (pool.length > 1 && state.level3CurrentSyllable && picked === state.level3CurrentSyllable && state.level3SyllableDeck.length > 0) {
		const alternative = state.level3SyllableDeck.pop();
		state.level3SyllableDeck.push(picked);
		return alternative;
	}
	return picked;
}

function renderLevel3SyllablesDiscrimination() {
	const grid = document.getElementById("syllables-grid");
	if (!grid || !state.level3CurrentSyllable) return;

	grid.innerHTML = "";

	const targetSyl = String(state.level3CurrentSyllable).toUpperCase();
	const group = getComplexSyllableGroup(targetSyl);
	const pool = state.level3SyllablesPool.length >= 4
		? state.level3SyllablesPool
		: DISTRACTOR_COMPLEX_SYLLABLES.map(s => s.toUpperCase());

	// 1. Priorizar distractores del mismo grupo trabado (ej. BRA/BRE/BRI/BRO) o consonante inicial
	const sameGroup = pool.filter(s => {
		const upper = String(s).toUpperCase();
		return upper !== targetSyl && getComplexSyllableGroup(upper) === group;
	});
	const pickedDistractors = shuffleArray(sameGroup).slice(0, 3);

	// 2. Completar con otras sílabas complejas del mismo pool de Nivel 3
	if (pickedDistractors.length < 3) {
		const otherPool = pool.filter(s => {
			const upper = String(s).toUpperCase();
			return upper !== targetSyl && !pickedDistractors.includes(upper);
		});
		const shuffledOther = shuffleArray(otherPool);
		while (pickedDistractors.length < 3 && shuffledOther.length > 0) {
			pickedDistractors.push(shuffledOther.pop());
		}
	}

	const options = shuffleArray([targetSyl, ...pickedDistractors]);

	options.forEach(optSyl => {
		const btn = document.createElement("button");
		btn.type = "button";
		btn.className = "syllable-card-btn l3-card btn-3d";
		btn.dataset.syllable = optSyl;
		btn.textContent = formatTextCase(optSyl);

		btn.addEventListener("click", () => {
			if (state.isTransitioning) return;

			if (optSyl === targetSyl) {
				btn.classList.add("correct");
				SoundFX.pop();
				SyllableAudioPlayer.play(optSyl, 0.95);
				triggerSuccess();
			} else {
				btn.classList.add("wrong");
				SoundFX.nudge();
				setTimeout(() => {
					SyllableAudioPlayer.play(targetSyl, 0.88);
				}, 150);
			}
		});

		grid.appendChild(btn);
	});

	setTimeout(() => {
		if (state.currentLevel === 3 && state.currentMode === "listen" && state.level3CurrentSyllable) {
			SyllableAudioPlayer.play(targetSyl, 0.9);
		}
	}, 180);
}

function getConsonantPrefix(rawWord) {
	const w = String(rawWord || "").toUpperCase();
	if (w.startsWith("CH")) return "CH";
	if (w.startsWith("LL")) return "LL";
	if (w.startsWith("QU")) return "QU";
	if (w.startsWith("GU") && (w === "GUE" || w === "GUI")) return "GU";
	return w.charAt(0);
}

function renderSyllablesDiscrimination() {
	const grid = document.getElementById("syllables-grid");
	if (!grid || !state.currentWordObj) return;

	grid.innerHTML = "";

	const targetWord = state.currentWordObj.word.toUpperCase();
	const prefix = getConsonantPrefix(targetWord);

	// 1. Distractores de la misma familia consonántica
	const sameFamily = activeWordsPool
		.filter(w => {
			const itemWord = String(w.word || "").toUpperCase();
			return itemWord !== targetWord && getConsonantPrefix(itemWord) === prefix;
		})
		.map(w => String(w.word || "").toUpperCase());

	const shuffledFamily = shuffleArray(sameFamily);
	const pickedDistractors = shuffledFamily.slice(0, 3);

	// 2. Si la familia tiene menos de 3 (ej. QUE y QUI), rellenar con otras sílabas
	if (pickedDistractors.length < 3) {
		const otherPool = activeWordsPool
			.filter(w => {
				const itemWord = String(w.word || "").toUpperCase();
				return itemWord !== targetWord && !pickedDistractors.includes(itemWord);
			})
			.map(w => String(w.word || "").toUpperCase());
		const shuffledOther = shuffleArray(otherPool);
		while (pickedDistractors.length < 3 && shuffledOther.length > 0) {
			pickedDistractors.push(shuffledOther.pop());
		}
	}

	// 3. Crear el mazo de 4 opciones y barajarlo
	const options = shuffleArray([targetWord, ...pickedDistractors]);

	// 4. Renderizar las tarjetas de texto puro
	options.forEach(optWord => {
		const btn = document.createElement("button");
		btn.type = "button";
		btn.className = "syllable-card-btn btn-3d";
		btn.dataset.syllable = optWord;
		btn.textContent = formatTextCase(optWord);

		btn.addEventListener("click", () => {
			if (state.isTransitioning) return;

			if (optWord === targetWord) {
				btn.classList.add("correct");
				SoundFX.pop();
				SyllableAudioPlayer.play(optWord, 0.95);
				triggerSuccess();
			} else {
				btn.classList.add("wrong");
				SoundFX.nudge();
				// Re-pronunciar la sílaba buscada para reforzar al niño
				setTimeout(() => {
					SyllableAudioPlayer.play(targetWord, 0.88);
				}, 150);
			}
		});

		grid.appendChild(btn);
	});

	// 5. Reproducir automáticamente la sílaba objetivo en Nivel 1
	setTimeout(() => {
		if (state.currentLevel === 1 && state.currentWordObj) {
			SyllableAudioPlayer.play(targetWord, 0.9);
		}
	}, 180);
}

function renderCurrentExercise() {
	updateLevelBadge();

	const badge = document.getElementById("mode-badge");
	const emojiBtn = document.getElementById("emoji-btn");
	const audioRow = document.getElementById("audio-controls-row");
	const sectionA = document.getElementById("section-mode-a");
	const sectionB = document.getElementById("section-mode-b");
	const sectionSyllables = document.getElementById("section-syllables");
	const sectionPhrasesRead = document.getElementById("section-phrases-read");
	const sectionPhrasesOrder = document.getElementById("section-phrases-order");
	const sectionPhrasesSense = document.getElementById("section-phrases-sense");
	const sectionComingSoon = document.getElementById("section-coming-soon");
	const btnToggleMode = document.getElementById("btn-toggle-mode");
	const badgeLevel1Mode = document.getElementById("badge-level1-mode");
	const skipLabel = document.getElementById("skip-label");
	const skipRow = document.getElementById("btn-skip")?.parentElement;
	const slowLabel = document.getElementById("btn-listen-slow-label");

	// Limpiar secciones dinámicas por defecto al renderizar cualquier nivel
	if (sectionPhrasesRead) sectionPhrasesRead.classList.add("hidden");
	if (sectionPhrasesOrder) sectionPhrasesOrder.classList.add("hidden");
	if (sectionPhrasesSense) sectionPhrasesSense.classList.add("hidden");
	if (sectionComingSoon) sectionComingSoon.classList.add("hidden");
	if (skipRow) skipRow.classList.remove("hidden");
	if (emojiBtn) emojiBtn.classList.remove("scene-emoji");

	// ==========================================================
	// CASO E: NIVEL 5 - PEQUEÑOS LECTORES (PRÓXIMAMENTE)
	// ==========================================================
	if (state.currentLevel === 5) {
		if (btnToggleMode) btnToggleMode.classList.add("hidden");
		if (badgeLevel1Mode) badgeLevel1Mode.classList.add("hidden");
		if (emojiBtn) emojiBtn.classList.add("hidden");
		if (audioRow) audioRow.classList.add("hidden");
		if (sectionSyllables) sectionSyllables.classList.add("hidden");
		if (sectionA) sectionA.classList.add("hidden");
		if (sectionB) sectionB.classList.add("hidden");
		if (skipRow) skipRow.classList.add("hidden");
		if (badge) {
			badge.textContent = "📚 PRÓXIMAMENTE";
			badge.className = "px-3.5 py-1 rounded-full text-xs font-extrabold tracking-wide bg-rose-100 text-rose-700";
		}
		if (sectionComingSoon) sectionComingSoon.classList.remove("hidden");
		return;
	}

	// ==========================================================
	// CASO D: NIVEL 4 - FRASES MÁGICAS (ORACIONES CORTAS)
	// ==========================================================
	if (state.currentLevel === 4) {
		if (!state.currentPhraseObj) return;
		if (btnToggleMode) btnToggleMode.classList.remove("hidden");
		if (badgeLevel1Mode) badgeLevel1Mode.classList.add("hidden");
		if (sectionSyllables) sectionSyllables.classList.add("hidden");
		if (sectionA) sectionA.classList.add("hidden");
		if (sectionB) sectionB.classList.add("hidden");
		if (emojiBtn) emojiBtn.classList.remove("hidden");
		if (skipLabel) skipLabel.textContent = "OTRA FRASE";
		if (slowLabel) slowLabel.textContent = "PALABRAS";
		renderLevel4Exercise();
		return;
	}

	// ==========================================================
	// CASO C: NIVEL 3 - MODO ESCUCHO Y TOCO (SÍLABAS TRABADAS)
	// ==========================================================
	if (state.currentLevel === 3 && state.currentMode === "listen") {
		if (btnToggleMode) btnToggleMode.classList.remove("hidden");
		if (badgeLevel1Mode) badgeLevel1Mode.classList.add("hidden");
		if (skipLabel) skipLabel.textContent = "OTRA SÍLABA";
		if (slowLabel) slowLabel.textContent = "SÍLABAS";

		if (badge) {
			badge.textContent = "👂 ESCUCHO Y TOCO";
			badge.className = "px-3.5 py-1 rounded-full text-xs font-extrabold tracking-wide bg-amber-100 text-amber-800";
		}

		if (emojiBtn) emojiBtn.classList.add("hidden");
		if (audioRow) audioRow.classList.add("hidden");
		if (sectionA) sectionA.classList.add("hidden");
		if (sectionB) sectionB.classList.add("hidden");
		if (sectionSyllables) sectionSyllables.classList.remove("hidden");

		renderLevel3SyllablesDiscrimination();
		return;
	}

	if (!state.currentWordObj) return;
	if (slowLabel) slowLabel.textContent = "SÍLABAS";

	// ==========================================================
	// CASO A: NIVEL 1 - SILABARIO (DISCRIMINACIÓN DE SÍLABAS)
	// ==========================================================
	if (state.currentLevel === 1) {
		if (btnToggleMode) btnToggleMode.classList.add("hidden");
		if (badgeLevel1Mode) badgeLevel1Mode.classList.remove("hidden");
		if (skipLabel) skipLabel.textContent = "OTRA SÍLABA";

		if (badge) {
			badge.textContent = "👂 ESCUCHO Y TOCO";
			badge.className = "px-3.5 py-1 rounded-full text-xs font-extrabold tracking-wide bg-indigo-100 text-indigo-700";
		}

		if (emojiBtn) emojiBtn.classList.add("hidden");
		if (audioRow) audioRow.classList.add("hidden");
		if (sectionA) sectionA.classList.add("hidden");
		if (sectionB) sectionB.classList.add("hidden");
		if (sectionSyllables) sectionSyllables.classList.remove("hidden");

		renderSyllablesDiscrimination();
		return;
	}

	// ==========================================================
	// CASO B: NIVEL 2 EN ADELANTE - PALABRAS MÁGICAS
	// ==========================================================
	if (btnToggleMode) btnToggleMode.classList.remove("hidden");
	if (badgeLevel1Mode) badgeLevel1Mode.classList.add("hidden");
	if (skipLabel) skipLabel.textContent = "OTRA PALABRA";
	if (sectionSyllables) sectionSyllables.classList.add("hidden");
	if (emojiBtn) emojiBtn.classList.remove("hidden");

	const emojiEl = document.getElementById("word-emoji");
	const emojiSpeakerBadge = document.getElementById("emoji-speaker-badge");

	if (emojiEl) {
		emojiEl.classList.remove("emoji-reveal-anim");
	}

	if (state.currentMode === "speak") {
		// MODO A: LEO Y HABLO
		if (emojiEl) emojiEl.textContent = "❓";
		if (emojiBtn) {
			emojiBtn.classList.add("mystery");
			emojiBtn.style.cursor = "default";
		}
		if (badge) {
			badge.textContent = "🎤 LEO Y HABLO";
			badge.className = "px-3.5 py-1 rounded-full text-xs font-extrabold tracking-wide bg-rose-100 text-rose-700";
		}
		if (emojiSpeakerBadge) emojiSpeakerBadge.classList.add("hidden");
		if (audioRow) audioRow.classList.add("hidden");
		if (sectionA) sectionA.classList.remove("hidden");
		if (sectionB) sectionB.classList.add("hidden");

		renderModeA();
	} else {
		// MODO B: ESCUCHO Y ARMO
		if (badge) {
			badge.textContent = "🧩 ESCUCHO Y ARMO";
			badge.className = "px-3.5 py-1 rounded-full text-xs font-extrabold tracking-wide bg-indigo-100 text-indigo-700";
		}
		if (emojiEl) emojiEl.textContent = state.currentWordObj.emoji;
		if (emojiBtn) {
			emojiBtn.classList.remove("mystery");
			emojiBtn.style.cursor = "pointer";
		}
		if (emojiSpeakerBadge) emojiSpeakerBadge.classList.remove("hidden");
		if (audioRow) audioRow.classList.remove("hidden");
		if (sectionA) sectionA.classList.add("hidden");
		if (sectionB) sectionB.classList.remove("hidden");

		setupAndRenderModeB();
	}

	// En Nivel 2: auto-reproducir ÚNICAMENTE en Modo B ("Escucho y Armo").
	// En Modo A ("Leo y Hablo"), NUNCA debe auto-pronunciar la palabra al cargar
	// porque el objetivo pedagógico es que el niño lea la palabra por sí mismo antes de hablar al micrófono.
	if (state.currentLevel !== 1 && state.currentMode === "build") {
		setTimeout(() => {
			if (state.currentLevel !== 1 && state.currentWordObj && state.currentMode === "build") {
				speakText(state.currentWordObj.phonetic || state.currentWordObj.word, 0.9);
			}
		}, 180);
	}
}

/* ==========================================================================
   7. LÓGICA DEL MODO A: LEO Y HABLO (MICRÓFONO CON VALIDACIÓN PRECISA)
   ========================================================================== */
function renderModeA() {
	const wordDisplay = document.getElementById("target-word-display");
	const syllablesHelper = document.getElementById("syllables-helper");

	if (wordDisplay) {
		wordDisplay.textContent = formatTextCase(state.currentWordObj.word);
	}

	if (syllablesHelper) {
		syllablesHelper.innerHTML = "";
		state.currentWordObj.syllables.forEach(syl => {
			if (syl.trim() === "") {
				const sep = document.createElement("span");
				sep.className = "text-slate-300 font-bold px-1";
				sep.textContent = "•";
				syllablesHelper.appendChild(sep);
			} else {
				const chip = document.createElement("span");
				const highlightComplex = state.currentLevel === 3 && isComplexSyllable(syl);
				chip.className = "px-3.5 py-1.5 rounded-xl bg-amber-100 border-2 border-amber-300 text-amber-900 font-display font-bold text-lg" + (highlightComplex ? " syllable-chip-complex" : "");
				chip.textContent = formatTextCase(syl);
				syllablesHelper.appendChild(chip);
			}
		});
	}
}

let recognition = null;

function initSpeechRecognition() {
	const SpeechRec = window.SpeechRecognition || window.webkitSpeechRecognition;
	if (!SpeechRec) return null;

	const rec = new SpeechRec();
	rec.lang = "es-ES";
	rec.continuous = false;
	rec.interimResults = false;
	rec.maxAlternatives = 5;

	rec.onstart = () => {
		state.isListening = true;
		const micBtn = document.getElementById("btn-mic");
		const statusText = document.getElementById("mic-status-text");
		if (micBtn) micBtn.classList.add("listening");
		if (statusText) statusText.textContent = "👂 ¡TE ESCUCHO! LEE LA PALABRA...";
		hideFeedback();
	};

	rec.onresult = (event) => {
		const transcripts = [];
		for (let i = 0; i < event.results[0].length; i++) {
			transcripts.push(event.results[0][i].transcript);
		}
		validateSpokenWord(transcripts);
	};

	rec.onerror = () => {
		stopMicrophone();
		showFeedback("¡No se entendió bien! Inténtalo otra vez 🌟", "warn");
	};

	rec.onend = () => {
		stopMicrophone();
	};

	return rec;
}

function stopMicrophone() {
	state.isListening = false;
	const micBtn = document.getElementById("btn-mic");
	const statusText = document.getElementById("mic-status-text");
	if (micBtn) micBtn.classList.remove("listening");
	if (statusText) statusText.textContent = "TOCA EL MICRÓFONO Y LEE EN VOZ ALTA";
	if (recognition) {
		try { recognition.abort(); } catch (e) { }
	}
}

function toggleMicrophone() {
	if (state.isTransitioning) return;
	SoundFX.pop();

	if (state.isListening) {
		stopMicrophone();
		return;
	}

	if (!recognition) {
		recognition = initSpeechRecognition();
	}

	if (!recognition) {
		showFeedback("Tu navegador no tiene micrófono activo. Usa el enlace de abajo para avanzar 🌟", "warn");
		return;
	}

	try {
		recognition.start();
	} catch (e) {
		stopMicrophone();
	}
}

/* Validación estricta contra diminutivos ("mamita", "perita", "osito")
   pero tolerante al silabeo infantil ("pe... ra", "so... pa") */
function isClosePronunciation(spokenRaw, wordObj) {
	const spokenNorm = normalizeString(spokenRaw);
	const targetNorm = normalizeString(wordObj.word);
	if (!spokenNorm || !targetNorm) return false;

	// 1. Coincidencia exacta directa (ej. "pera" === "pera")
	if (spokenNorm === targetNorm) return true;

	// 2. Rechazar diminutivos o palabras derivadas largas (ej. "mamita", "perita", "gatito", "solecito")
	const diminutiveRegex = /(ito|ita|itos|itas|cito|cita|citos|citas)$/;
	if (diminutiveRegex.test(spokenNorm) && !diminutiveRegex.test(targetNorm)) {
		return false;
	}

	// 3. Comparación uniendo sílabas separadas por pausas (ej. "pe ra" -> "pera", "la va ca" -> "lavaca")
	const spokenJoined = spokenNorm.replace(/\s+/g, "");
	const targetJoined = targetNorm.replace(/\s+/g, "");
	if (spokenJoined === targetJoined) return true;

	// 4. Comparación por clave fonética española (acepta "baca" por "vaca" o "pe ra" con pausa)
	const spokenPhon = toSpanishPhoneticKey(spokenRaw);
	const targetPhon = toSpanishPhoneticKey(wordObj.word);
	if (spokenPhon === targetPhon) return true;

	// 5. Tolerancia a repetición de la primera sílaba al silabear (ej. "pe pera" o "so sopa")
	const firstSylPhon = toSpanishPhoneticKey(wordObj.syllables[0] || "");
	if (firstSylPhon && spokenPhon === (firstSylPhon + targetPhon)) {
		return true;
	}

	// 6. Control estricto de longitud: si tiene más de 1 letra de diferencia, no es la palabra
	// (esto bloquea "perita" [6] vs "pera" [4], "mamita" [6] vs "mama" [4], "osito" [5] vs "oso" [3])
	if (Math.abs(spokenPhon.length - targetPhon.length) > 1) {
		return false;
	}

	// 7. Para palabras cortas (3 letras o menos como "sol", "pan", "mar", "oso", "uva"), exigir coincidencia exacta
	if (targetPhon.length <= 3) {
		return false;
	}

	// 8. Para palabras de 4 o más letras, permitir máximo 1 letra de distancia de edición (Levenshtein === 1)
	// siempre que coincida la vocal final para no aceptar palabras distintas
	const dist = levenshteinDistance(spokenPhon, targetPhon);
	const sameEnding = spokenPhon[spokenPhon.length - 1] === targetPhon[targetPhon.length - 1];
	return dist <= 1 && sameEnding;
}

function validateSpokenWord(transcripts) {
	if (!state.currentWordObj) return;

	const matched = transcripts.some(t => isClosePronunciation(t, state.currentWordObj));

	if (matched) {
		triggerSuccess();
	} else {
		SoundFX.nudge();
		showFeedback("¡No se entendió bien! Inténtalo otra vez 🌟", "warn");
	}
}

/* ==========================================================================
   8. LÓGICA DEL MODO B: ESCUCHO Y ARMO (FICHAS)
   ========================================================================== */
function setupAndRenderModeB() {
	if (!state.currentWordObj) return;

	const rawUnits = [];
	if (state.unitMode === "syllables") {
		state.currentWordObj.syllables.forEach(s => {
			if (s.trim() === "") {
				rawUnits.push({ value: " ", isSpace: true });
			} else {
				rawUnits.push({ value: s, isSpace: false });
			}
		});
	} else {
		Array.from(state.currentWordObj.word).forEach(ch => {
			if (ch === " ") {
				rawUnits.push({ value: " ", isSpace: true });
			} else {
				rawUnits.push({ value: ch, isSpace: false });
			}
		});
	}

	state.targetUnits = rawUnits;
	state.placedUnits = [];

	const playableValues = rawUnits.filter(u => !u.isSpace).map(u => u.value);

	let shuffledDistractors = [];
	if (state.unitMode === "syllables" && state.currentLevel === 3) {
		const lowerPlayableSet = new Set(playableValues.map(v => normalizeSyllableForCheck(v)));
		const targetGroups = new Set(
			playableValues.filter(v => isComplexSyllable(v)).map(v => getComplexSyllableGroup(v))
		);
		const complexPool = state.level3SyllablesPool.length > 0
			? state.level3SyllablesPool
			: DISTRACTOR_COMPLEX_SYLLABLES.map(s => s.toUpperCase());

		const sameGroupCandidates = complexPool.filter(s => {
			const norm = normalizeSyllableForCheck(s);
			return norm && !lowerPlayableSet.has(norm) && targetGroups.has(getComplexSyllableGroup(s));
		});
		const otherComplexCandidates = complexPool.filter(s => {
			const norm = normalizeSyllableForCheck(s);
			return norm && !lowerPlayableSet.has(norm) && !targetGroups.has(getComplexSyllableGroup(s));
		});
		const fallbackCandidates = DISTRACTOR_COMPLEX_SYLLABLES.filter(s => {
			const norm = normalizeSyllableForCheck(s);
			return norm && !lowerPlayableSet.has(norm);
		});

		const pickedSet = new Set();
		for (const c of [...shuffleArray(sameGroupCandidates), ...shuffleArray(otherComplexCandidates), ...shuffleArray(fallbackCandidates)]) {
			const norm = normalizeSyllableForCheck(c);
			if (!pickedSet.has(norm)) {
				pickedSet.add(norm);
				shuffledDistractors.push(c.toLowerCase());
				if (shuffledDistractors.length >= 3) break;
			}
		}
	} else {
		const distractorSource = state.unitMode === "syllables" ? DISTRACTOR_SYLLABLES : DISTRACTOR_LETTERS;
		const lowerPlayable = playableValues.map(v => v.toLowerCase());
		const availableDistractors = distractorSource.filter(d => !lowerPlayable.includes(d.toLowerCase()));
		shuffledDistractors = [...availableDistractors].sort(() => Math.random() - 0.5).slice(0, 3);
	}
	const combined = [...playableValues, ...shuffledDistractors];

	state.tilePool = combined
		.map((val, idx) => ({ id: "tile-" + idx + "-" + Math.random().toString(36).slice(2, 6), value: val, used: false }))
		.sort(() => Math.random() - 0.5);

	renderModeBElements();
}

function renderModeBElements() {
	const slotsContainer = document.getElementById("slots-container");
	const tilesPool = document.getElementById("tiles-pool");
	if (!slotsContainer || !tilesPool) return;

	slotsContainer.innerHTML = "";
	tilesPool.innerHTML = "";

	let playableIdx = 0;

	state.targetUnits.forEach(unit => {
		if (unit.isSpace) {
			const dot = document.createElement("span");
			dot.className = "text-slate-300 font-bold text-2xl px-1 select-none";
			dot.textContent = "•";
			slotsContainer.appendChild(dot);
		} else {
			const currentPos = playableIdx;
			const placedTile = state.placedUnits[currentPos];
			const slotEl = document.createElement("div");

			if (placedTile) {
				slotEl.className = "slot-filled";
				slotEl.textContent = formatTextCase(placedTile.value);
				slotEl.title = "Toca para quitar";
				slotEl.addEventListener("click", () => removePlacedTileAt(currentPos));
			} else {
				slotEl.className = "slot-empty";
				slotEl.textContent = "?";
			}
			slotsContainer.appendChild(slotEl);
			playableIdx++;
		}
	});

	state.tilePool.forEach(tile => {
		const btn = document.createElement("button");
		btn.type = "button";
		btn.className = "btn-3d tile-btn-3d" + (tile.used ? " used" : "");
		btn.textContent = formatTextCase(tile.value);
		btn.disabled = tile.used;
		btn.addEventListener("click", () => handleTileSelect(tile));
		tilesPool.appendChild(btn);
	});
}

function handleTileSelect(tile) {
	if (state.isTransitioning || tile.used) return;

	const playableTargets = state.targetUnits.filter(u => !u.isSpace);
	const nextIndex = state.placedUnits.length;
	if (nextIndex >= playableTargets.length) return;

	const expectedValue = playableTargets[nextIndex].value;

	if (state.unitMode === "syllables") {
		SyllableAudioPlayer.play(tile.value, 0.9);
	} else {
		speakText(toSafeLetterPhonetic(tile.value), 0.9);
	}

	if (tile.value.toLowerCase() === expectedValue.toLowerCase()) {
		SoundFX.pop();
		tile.used = true;
		state.placedUnits.push(tile);
		hideFeedback();
		renderModeBElements();

		if (state.placedUnits.length === playableTargets.length) {
			triggerSuccess();
		}
	} else {
		SoundFX.nudge();
		showFeedback("¡Casi! Intenta con otra ficha 🌟", "warn");
	}
}

function removePlacedTileAt(index) {
	if (state.isTransitioning) return;
	const removed = state.placedUnits.splice(index);
	removed.forEach(t => { t.used = false; });
	SoundFX.pop();
	renderModeBElements();
}

/* ==========================================================================
   8.5 LÓGICA DEL NIVEL 4: FRASES MÁGICAS (3 MODOS + PROGRESIÓN)
   ========================================================================== */
function getLevel4Stage() {
	const safeTarget = Math.max(1, state.targetStars || 100);
	const ratio = state.stars / safeTarget;
	if (ratio < 0.33) return 1;
	if (ratio < 0.66) return 2;
	return 3;
}

function stripOuterPunctuation(word) {
	return String(word || "").replace(/^[¿¡"'«(]+|[?!.,;:)"'»]+$/g, "").trim();
}

function tokenizePhrase(text) {
	return String(text || "")
		.replace(/[¿¡?!.,;:]/g, "")
		.trim()
		.split(/\s+/)
		.filter(Boolean);
}

function pickPhraseForLevel4(mode) {
	const sourcePool = activePhrasesPool.length > 0 ? activePhrasesPool : FALLBACK_PHRASE_BANK;
	const requiresSensible = (mode === "read" || mode === "order");

	let candidates = requiresSensible
		? sourcePool.filter(p => p.is_sensible)
		: sourcePool;

	if (!candidates.length) candidates = sourcePool;

	// En modo "¿Tiene sentido?", balancear 50% reales / 50% locas
	if (mode === "sense") {
		const wantSensible = Math.random() < 0.5;
		const filteredSense = candidates.filter(p => p.is_sensible === wantSensible);
		if (filteredSense.length > 0) {
			candidates = filteredSense;
		}
	}

	// Progresión automática según porcentaje hacia la meta
	const targetStars = Math.max(1, state.targetStars || 100);
	let stageCandidates = candidates;
	if (state.stars < targetStars) {
		const currentStage = getLevel4Stage();
		if (currentStage === 1) {
			const s1 = candidates.filter(p => p.stage === 1);
			if (s1.length > 0) stageCandidates = s1;
		} else if (currentStage === 2) {
			const preferCurrent = Math.random() < 0.75;
			const preferred = candidates.filter(p => preferCurrent ? p.stage === 2 : p.stage === 1);
			if (preferred.length > 0) stageCandidates = preferred;
		} else {
			const preferCurrent = Math.random() < 0.75;
			const preferred = candidates.filter(p => preferCurrent ? p.stage === 3 : p.stage < 3);
			if (preferred.length > 0) stageCandidates = preferred;
		}
	}

	// Evitar repetir la misma frase de manera consecutiva si hay más opciones
	let finalPool = stageCandidates;
	if (finalPool.length > 1 && state.lastPhraseId !== null) {
		const withoutLast = finalPool.filter(p => p.id !== state.lastPhraseId);
		if (withoutLast.length > 0) finalPool = withoutLast;
	}

	return finalPool[Math.floor(Math.random() * finalPool.length)] || sourcePool[0];
}

function speakWordHint(word, btnEl = null) {
	const cleanWord = stripOuterPunctuation(word);
	if (!cleanWord) return;
	SoundFX.pop();
	speakPlainSpanish(cleanWord, 0.85);
	if (btnEl) {
		document.querySelectorAll(".phrase-word-btn.word-hint-active").forEach(el => {
			el.classList.remove("word-hint-active");
		});
		btnEl.classList.add("word-hint-active");
		setTimeout(() => {
			btnEl.classList.remove("word-hint-active");
		}, 750);
	}
}

function speakPhraseSlow() {
	if (!state.currentPhraseObj) return;
	clearSlowTimers();
	SyllableAudioPlayer.stop();
	if ("speechSynthesis" in window) window.speechSynthesis.cancel();

	const words = tokenizePhrase(state.currentPhraseObj.text);
	const stepDelay = 720;

	words.forEach((word, idx) => {
		const cleanWord = stripOuterPunctuation(word);
		if (!cleanWord) return;
		const timerId = setTimeout(() => {
			speakPlainSpanish(cleanWord, 0.82);
		}, idx * stepDelay);
		state.slowTimers.push(timerId);
	});
}

function renderLevel4Exercise() {
	const badge = document.getElementById("mode-badge");
	const emojiBtn = document.getElementById("emoji-btn");
	const emojiEl = document.getElementById("word-emoji");
	const emojiSpeakerBadge = document.getElementById("emoji-speaker-badge");
	const audioRow = document.getElementById("audio-controls-row");
	const sectionRead = document.getElementById("section-phrases-read");
	const sectionOrder = document.getElementById("section-phrases-order");
	const sectionSense = document.getElementById("section-phrases-sense");

	if (emojiEl) emojiEl.classList.remove("emoji-reveal-anim");
	if (emojiBtn) emojiBtn.classList.remove("scene-emoji");

	if (state.currentLevel4Mode === "read") {
		if (emojiEl) emojiEl.textContent = "❓";
		if (emojiBtn) {
			emojiBtn.classList.add("mystery");
			emojiBtn.style.cursor = "default";
		}
		if (emojiSpeakerBadge) emojiSpeakerBadge.classList.add("hidden");
		if (audioRow) audioRow.classList.add("hidden");
		if (badge) {
			badge.textContent = "🎤 LEO LA FRASE";
			badge.className = "px-3.5 py-1 rounded-full text-xs font-extrabold tracking-wide bg-rose-100 text-rose-700";
		}
		if (sectionRead) sectionRead.classList.remove("hidden");

		state.level4MatchedIndices = new Set();
		renderLevel4ReadPhrase();
		const statusText = document.getElementById("mic-status-phrases");
		if (statusText) statusText.textContent = "TOCA EL MICRÓFONO Y LEE EN VOZ ALTA";
	} else if (state.currentLevel4Mode === "order") {
		if (emojiEl) emojiEl.textContent = state.currentPhraseObj.emoji;
		if (emojiBtn) {
			emojiBtn.classList.remove("mystery");
			emojiBtn.classList.add("scene-emoji");
			emojiBtn.style.cursor = "pointer";
		}
		if (emojiSpeakerBadge) emojiSpeakerBadge.classList.remove("hidden");
		if (audioRow) audioRow.classList.remove("hidden");
		if (badge) {
			badge.textContent = "🧩 ORDENA LA FRASE";
			badge.className = "px-3.5 py-1 rounded-full text-xs font-extrabold tracking-wide bg-sky-100 text-sky-700";
		}
		if (sectionOrder) sectionOrder.classList.remove("hidden");

		setupAndRenderLevel4Order();

		setTimeout(() => {
			if (state.currentLevel === 4 && state.currentLevel4Mode === "order" && state.currentPhraseObj) {
				speakPlainSpanish(state.currentPhraseObj.text, 0.88);
			}
		}, 180);
	} else {
		// MODO C: ¿Tiene sentido? (sin audio automático)
		if (emojiEl) emojiEl.textContent = "❓";
		if (emojiBtn) {
			emojiBtn.classList.add("mystery");
			emojiBtn.style.cursor = "default";
		}
		if (emojiSpeakerBadge) emojiSpeakerBadge.classList.add("hidden");
		if (audioRow) audioRow.classList.add("hidden");
		if (badge) {
			badge.textContent = "🤪 ¿TIENE SENTIDO?";
			badge.className = "px-3.5 py-1 rounded-full text-xs font-extrabold tracking-wide bg-amber-100 text-amber-800";
		}
		if (sectionSense) sectionSense.classList.remove("hidden");

		renderLevel4SensePhrase();
		const btnYes = document.getElementById("btn-sense-yes");
		const btnNo = document.getElementById("btn-sense-no");
		[btnYes, btnNo].forEach(b => {
			if (b) {
				b.classList.remove("correct", "wrong");
				b.disabled = false;
			}
		});
	}
}

function renderLevel4ReadPhrase() {
	const container = document.getElementById("phrase-read-display");
	if (!container || !state.currentPhraseObj) return;
	container.innerHTML = "";

	const tokens = tokenizePhrase(state.currentPhraseObj.text);
	tokens.forEach((token, idx) => {
		const wordEl = document.createElement("span");
		wordEl.className = "phrase-word-btn phrase-word-static" + (state.level4MatchedIndices.has(idx) ? " word-matched" : "");
		wordEl.dataset.wordIdx = String(idx);
		wordEl.textContent = formatTextCase(token);
		container.appendChild(wordEl);
	});
}

function renderLevel4SensePhrase() {
	const container = document.getElementById("phrase-sense-display");
	if (!container || !state.currentPhraseObj) return;
	container.innerHTML = "";

	const tokens = tokenizePhrase(state.currentPhraseObj.text);
	tokens.forEach(token => {
		const wordEl = document.createElement("span");
		wordEl.className = "phrase-word-btn phrase-word-static";
		wordEl.textContent = formatTextCase(token);
		container.appendChild(wordEl);
	});
}

/* ---- Nivel 4 Modo A: Micrófono tolerante a pausas para frases ---- */
let level4Recognition = null;

function initLevel4SpeechRecognition() {
	const SpeechRec = window.SpeechRecognition || window.webkitSpeechRecognition;
	if (!SpeechRec) return null;

	const rec = new SpeechRec();
	rec.lang = "es-MX";
	rec.continuous = true;
	rec.interimResults = true;
	rec.maxAlternatives = 3;

	rec.onstart = () => {
		state.isListeningL4 = true;
		state.level4FinalTranscript = "";
		const micBtn = document.getElementById("btn-mic-phrases");
		const statusText = document.getElementById("mic-status-phrases");
		if (micBtn) micBtn.classList.add("listening");
		if (statusText) statusText.textContent = "👂 ¡TE ESCUCHO! LEE LA FRASE...";
		hideFeedback();

		if (state.level4RecognitionTimer) clearTimeout(state.level4RecognitionTimer);
		state.level4RecognitionTimer = setTimeout(() => {
			if (state.isListeningL4 && !state.isTransitioning) {
				stopLevel4Microphone();
				showFeedback("¡Casi! Inténtalo otra vez 🌟", "warn");
			}
		}, 12000);
	};

	rec.onresult = (event) => {
		if (!state.currentPhraseObj || state.isTransitioning) return;
		let interim = "";
		let finalText = "";
		for (let i = 0; i < event.results.length; i++) {
			const res = event.results[i];
			const part = (res[0] && res[0].transcript) ? res[0].transcript : "";
			if (res.isFinal) {
				finalText += " " + part;
			} else {
				interim += " " + part;
			}
		}
		state.level4FinalTranscript = (finalText + " " + interim).trim();
		const completed = evaluateLevel4Speech(state.level4FinalTranscript);
		if (completed) {
			stopLevel4Microphone();
			triggerSuccess();
		}
	};

	rec.onerror = () => {
		const wasTransitioning = state.isTransitioning;
		stopLevel4Microphone();
		if (!wasTransitioning) {
			showFeedback("¡Casi! Inténtalo otra vez 🌟", "warn");
		}
	};

	rec.onend = () => {
		const wasListening = state.isListeningL4;
		const wasTransitioning = state.isTransitioning;
		stopLevel4Microphone();
		if (wasListening && !wasTransitioning) {
			showFeedback("¡Casi! Inténtalo otra vez 🌟", "warn");
		}
	};

	return rec;
}

function stopLevel4Microphone() {
	if (state.level4RecognitionTimer) {
		clearTimeout(state.level4RecognitionTimer);
		state.level4RecognitionTimer = null;
	}
	state.isListeningL4 = false;
	const micBtn = document.getElementById("btn-mic-phrases");
	const statusText = document.getElementById("mic-status-phrases");
	if (micBtn) micBtn.classList.remove("listening");
	if (statusText) statusText.textContent = "TOCA EL MICRÓFONO Y LEE EN VOZ ALTA";
	if (level4Recognition) {
		try { level4Recognition.abort(); } catch (e) { }
	}
}

function toggleLevel4Microphone() {
	if (state.isTransitioning) return;
	SoundFX.pop();

	if (state.isListeningL4) {
		stopLevel4Microphone();
		return;
	}

	if (!level4Recognition) {
		level4Recognition = initLevel4SpeechRecognition();
	}

	if (!level4Recognition) {
		showFeedback("Tu navegador no tiene micrófono activo. Usa el enlace de abajo para avanzar 🌟", "warn");
		return;
	}

	try {
		level4Recognition.start();
	} catch (e) {
		stopLevel4Microphone();
	}
}

function isWordMatchedInSpeech(targetPhon, spokenTokens) {
	if (!targetPhon) return false;
	for (let i = 0; i < spokenTokens.length; i++) {
		const sp = spokenTokens[i];
		if (!sp) continue;
		if (sp === targetPhon) return true;
		// Sílabas partidas contiguas (ej. "ga" + "to" -> "gato")
		if (i + 1 < spokenTokens.length && (sp + spokenTokens[i + 1]) === targetPhon) {
			return true;
		}
		if (i + 2 < spokenTokens.length && (sp + spokenTokens[i + 1] + spokenTokens[i + 2]) === targetPhon) {
			return true;
		}
		if (targetPhon.length >= 4 && Math.abs(sp.length - targetPhon.length) <= 1) {
			const dist = levenshteinDistance(sp, targetPhon);
			const sameStart = sp[0] === targetPhon[0];
			const sameEnd = sp[sp.length - 1] === targetPhon[targetPhon.length - 1];
			if (dist <= 1 && (sameStart || sameEnd)) return true;
		}
	}
	return false;
}

function evaluateLevel4Speech(transcript) {
	if (!state.currentPhraseObj) return false;
	const targetTokens = tokenizePhrase(state.currentPhraseObj.text);
	const spokenRaw = normalizeString(transcript);
	if (!spokenRaw) return false;

	const spokenTokens = spokenRaw.split(/\s+/).filter(Boolean).map(t => toSpanishPhoneticKey(t));
	let matchedCount = 0;
	let contentTotal = 0;
	let contentMatched = 0;

	targetTokens.forEach((rawToken, idx) => {
		const clean = stripOuterPunctuation(rawToken);
		const targetPhon = toSpanishPhoneticKey(clean);
		const isContent = targetPhon.length >= 3;
		if (isContent) contentTotal++;

		if (state.level4MatchedIndices.has(idx) || isWordMatchedInSpeech(targetPhon, spokenTokens)) {
			state.level4MatchedIndices.add(idx);
			matchedCount++;
			if (isContent) contentMatched++;
			const btn = document.querySelector(`#phrase-read-display .phrase-word-btn[data-word-idx="${idx}"]`);
			if (btn) btn.classList.add("word-matched");
		}
	});

	if (targetTokens.length <= 3) {
		return matchedCount >= targetTokens.length;
	}
	return contentMatched >= contentTotal && (matchedCount / targetTokens.length) >= 0.8;
}

/* ---- Nivel 4 Modo B: Ordena la Frase (siempre con 2 palabras distractoras) ---- */
function pickPhraseDistractors(targetTokens, stage, count = 2) {
	const targetNormSet = new Set(
		targetTokens.map(t => normalizeString(stripOuterPunctuation(t))).filter(Boolean)
	);

	const sameStageWords = [];
	const otherWords = [];
	const sourcePool = activePhrasesPool.length > 0 ? activePhrasesPool : FALLBACK_PHRASE_BANK;

	sourcePool.forEach(p => {
		const targetList = p.stage === stage ? sameStageWords : otherWords;
		tokenizePhrase(p.text).forEach(tok => {
			const clean = stripOuterPunctuation(tok).toUpperCase();
			const norm = normalizeString(clean);
			if (clean && norm.length >= 2 && !targetNormSet.has(norm)) {
				targetList.push(clean);
			}
		});
	});

	const fallbackWords = PHRASE_DISTRACTOR_FALLBACK.filter(w => {
		const norm = normalizeString(w);
		return norm && !targetNormSet.has(norm);
	});

	const seen = new Set();
	const picked = [];
	const orderedCandidates = [
		...shuffleArray(sameStageWords),
		...shuffleArray(otherWords),
		...shuffleArray(fallbackWords)
	];

	for (const candidate of orderedCandidates) {
		const norm = normalizeString(candidate);
		if (!seen.has(norm)) {
			seen.add(norm);
			picked.push(candidate);
			if (picked.length >= count) break;
		}
	}

	return picked;
}

function setupAndRenderLevel4Order() {
	if (!state.currentPhraseObj) return;
	const tokens = tokenizePhrase(state.currentPhraseObj.text);
	state.level4WordTargets = tokens;
	state.level4PlacedWords = [];

	const distractors = pickPhraseDistractors(tokens, state.currentPhraseObj.stage || 1, 2);
	const combined = [...tokens, ...distractors];

	state.level4TilePool = shuffleArray(combined).map((val, idx) => ({
		id: "pword-" + idx + "-" + Math.random().toString(36).slice(2, 6),
		value: val,
		used: false
	}));

	renderLevel4OrderElements();
}

function renderLevel4OrderElements() {
	const slotsContainer = document.getElementById("phrase-slots-container");
	const tilesPool = document.getElementById("phrase-tiles-pool");
	if (!slotsContainer || !tilesPool) return;

	slotsContainer.innerHTML = "";
	tilesPool.innerHTML = "";

	state.level4WordTargets.forEach((_, idx) => {
		const placed = state.level4PlacedWords[idx];
		const slotEl = document.createElement("div");
		if (placed) {
			slotEl.className = "phrase-slot-filled";
			slotEl.textContent = formatTextCase(placed.value);
			slotEl.title = "Toca para quitar";
			slotEl.addEventListener("click", () => removePlacedPhraseWordAt(idx));
		} else {
			slotEl.className = "phrase-slot-empty";
			slotEl.textContent = "?";
		}
		slotsContainer.appendChild(slotEl);
	});

	state.level4TilePool.forEach(tile => {
		const btn = document.createElement("button");
		btn.type = "button";
		btn.className = "btn-3d phrase-tile-btn" + (tile.used ? " used" : "");
		btn.textContent = formatTextCase(tile.value);
		btn.disabled = tile.used;
		btn.addEventListener("click", () => handlePhraseTileSelect(tile));
		tilesPool.appendChild(btn);
	});
}

function handlePhraseTileSelect(tile) {
	if (state.isTransitioning || tile.used) return;
	const nextIndex = state.level4PlacedWords.length;
	if (nextIndex >= state.level4WordTargets.length) return;

	speakPlainSpanish(stripOuterPunctuation(tile.value), 0.9);

	const expected = state.level4WordTargets[nextIndex];
	if (tile.value.toLowerCase() === expected.toLowerCase()) {
		SoundFX.pop();
		tile.used = true;
		state.level4PlacedWords.push(tile);
		hideFeedback();
		renderLevel4OrderElements();

		if (state.level4PlacedWords.length === state.level4WordTargets.length) {
			triggerSuccess();
		}
	} else {
		SoundFX.nudge();
		showFeedback("¡Casi! Intenta con otra palabra 🌟", "warn");
	}
}

function removePlacedPhraseWordAt(index) {
	if (state.isTransitioning) return;
	const removed = state.level4PlacedWords.splice(index);
	removed.forEach(t => { t.used = false; });
	SoundFX.pop();
	renderLevel4OrderElements();
}

/* ---- Nivel 4 Modo C: ¿Tiene sentido? ---- */
function handleLevel4SenseChoice(userSaysSensible) {
	if (state.isTransitioning || !state.currentPhraseObj) return;

	const btnYes = document.getElementById("btn-sense-yes");
	const btnNo = document.getElementById("btn-sense-no");
	const chosenBtn = userSaysSensible ? btnYes : btnNo;

	if (userSaysSensible === Boolean(state.currentPhraseObj.is_sensible)) {
		if (chosenBtn) chosenBtn.classList.add("correct");
		if (btnYes) btnYes.disabled = true;
		if (btnNo) btnNo.disabled = true;

		const defaultMsg = state.currentPhraseObj.is_sensible
			? "¡Muy bien! Eso sí tiene sentido."
			: "¡Jaja! ¡Qué frase tan loca!";
		showFeedback(state.currentPhraseObj.fun_feedback || defaultMsg, "success");
		triggerSuccess();
	} else {
		SoundFX.nudge();
		if (chosenBtn) {
			chosenBtn.classList.remove("wrong");
			void chosenBtn.offsetWidth;
			chosenBtn.classList.add("wrong");
			setTimeout(() => {
				chosenBtn.classList.remove("wrong");
			}, 450);
		}
		showFeedback("¡Mmm, léelo despacito otra vez! 😉", "warn");
	}
}

/* ==========================================================================
   9. SINCRONIZACIÓN CON BASE DE DATOS Y CELEBRACIÓN
   ========================================================================== */
function getLivewireGameComponent() {
	if (typeof window.Livewire === "undefined") return null;

	// 1. Livewire.first() en Livewire 3/4 devuelve el proxy $wire del componente
	if (typeof window.Livewire.first === "function") {
		try {
			const first = window.Livewire.first();
			if (first) return first;
		} catch (e) {}
	}

	// 2. Livewire.all() devuelve array de componentes; cada componente tiene su .$wire
	if (typeof window.Livewire.all === "function") {
		try {
			const all = window.Livewire.all();
			if (all && all.length > 0 && all[0].$wire) {
				return all[0].$wire;
			}
		} catch (e) {}
	}

	// 3. Buscar elemento con atributo wire:id
	const rootEl = document.querySelector("[wire\\:id]");
	if (rootEl && typeof window.Livewire.find === "function") {
		try {
			const found = window.Livewire.find(rootEl.getAttribute("wire:id"));
			if (found) return found;
		} catch (e) {}
	}

	return null;
}

/* ==========================================================================
   9. ACTUALIZACIÓN Y ANIMACIÓN DE LA BARRA DE PROGRESO DENTRO DEL JUEGO
   ========================================================================== */
function updateGameProgressBar(stars, target = state.targetStars || 100, animate = true) {
	const fillEl = document.getElementById("game-progress-fill");
	const starsEl = document.getElementById("game-progress-stars");
	const targetEl = document.getElementById("game-progress-target");
	const starIconEl = document.getElementById("game-progress-star-icon");
	const floaterEl = document.getElementById("game-progress-floater");
	const shimmerEl = document.getElementById("game-progress-shimmer");

	const safeTarget = Math.max(1, target || 100);
	const percent = Math.min(100, Math.max(0, Math.round((stars / safeTarget) * 100)));

	if (starsEl) starsEl.textContent = String(stars);
	if (targetEl) targetEl.textContent = String(safeTarget);

	if (fillEl) {
		fillEl.style.width = `${percent}%`;
		if (state.currentLevel === 1) {
			fillEl.style.background = "linear-gradient(90deg, #818cf8 0%, #6366f1 100%)";
		} else if (state.currentLevel === 2) {
			fillEl.style.background = "linear-gradient(90deg, #34d399 0%, #10b981 100%)";
		} else if (state.currentLevel === 3) {
			fillEl.style.background = "linear-gradient(90deg, #fbbf24 0%, #f59e0b 100%)";
		} else if (state.currentLevel === 4) {
			fillEl.style.background = "linear-gradient(90deg, #38bdf8 0%, #0ea5e9 100%)";
		} else {
			fillEl.style.background = "linear-gradient(90deg, #fb7185 0%, #f43f5e 100%)";
		}
		if (percent === 0) {
			fillEl.classList.add("is-empty");
		} else {
			fillEl.classList.remove("is-empty");
		}
	}

	if (animate) {
		// 1. Pop y salto visual del número de estrellas
		if (starsEl) {
			starsEl.classList.remove("progress-number-pop");
			void starsEl.offsetWidth;
			starsEl.classList.add("progress-number-pop");
		}

		// 2. Giro y escala de la estrella
		if (starIconEl) {
			starIconEl.classList.remove("progress-star-spin");
			void starIconEl.offsetWidth;
			starIconEl.classList.add("progress-star-spin");
		}

		// 3. Brillo y pulso de avance en el relleno de la barra
		if (fillEl) {
			fillEl.classList.remove("progress-fill-advancing");
			void fillEl.offsetWidth;
			fillEl.classList.add("progress-fill-advancing");
		}

		// 4. Destello luminoso que recorre la barra
		if (shimmerEl) {
			shimmerEl.classList.remove("active-shimmer");
			void shimmerEl.offsetWidth;
			shimmerEl.classList.add("active-shimmer");
		}

		// 5. +1 ⭐ flotante que sube hacia arriba
		if (floaterEl) {
			floaterEl.classList.remove("progress-float-anim");
			void floaterEl.offsetWidth;
			floaterEl.classList.add("progress-float-anim");
		}
	}
}

function syncStarWithBackend(level = 1) {
	const wire = getLivewireGameComponent();
	if (!wire) {
		console.warn("Livewire no detectado aún en el cliente para registrar la estrella.");
		return;
	}

	try {
		const callPromise = typeof wire.recordStar === "function" 
			? wire.recordStar(level) 
			: (typeof wire.call === "function" ? wire.call("recordStar", level) : null);

		if (callPromise && typeof callPromise.then === "function") {
			callPromise.then(res => {
				if (res && typeof res.stars === "number") {
					state.stars = res.stars;
					const starEl = document.getElementById("star-count");
					if (starEl) starEl.textContent = String(res.stars);
					localStorage.setItem("aventura_letras_stars", String(res.stars));
					updateGameProgressBar(state.stars, state.targetStars || 100, false);
				}

				if (res && res.unlockedNextLevel) {
					if (state.unlockModalTimer) clearTimeout(state.unlockModalTimer);
					state.unlockModalTimer = setTimeout(() => {
						state.unlockModalTimer = null;
						const gameArena = document.getElementById("game-arena");
						if (gameArena && gameArena.classList.contains("hidden")) return;
						if (state.currentLevel !== level) return;
						const unlockModal = document.getElementById("unlock-modal");
						if (unlockModal) unlockModal.classList.remove("hidden");
						if (typeof confetti === "function") {
							confetti({
								particleCount: 160,
								spread: 100,
								origin: { y: 0.55 }
							});
						}
					}, 1400);
				}
			}).catch(err => {
				console.error("Error al persistir estrella en base de datos:", err);
			});
		}
	} catch (err) {
		console.error("Excepción al llamar recordStar:", err);
	}
}

function triggerSuccess() {
	if (state.isTransitioning) return;
	state.isTransitioning = true;

	clearSlowTimers();
	clearTransitionTimers();
	if ("speechSynthesis" in window) window.speechSynthesis.cancel();

	state.stars += 1;
	localStorage.setItem("aventura_letras_stars", String(state.stars));
	const starEl = document.getElementById("star-count");
	if (starEl) starEl.textContent = String(state.stars);

	// Actualizar barra de progreso adentro del juego con animación de avance
	updateGameProgressBar(state.stars, state.targetStars || 100, true);

	// Sincronización en segundo plano con Livewire v4 y base de datos MySQL
	syncStarWithBackend(state.currentLevel || 1);

	// Si venía del modo de lectura (hablar) y hay emoji, revelarlo con animación
	const emojiEl = document.getElementById("word-emoji");
	const emojiBtn = document.getElementById("emoji-btn");

	if (state.currentLevel === 4 && state.currentPhraseObj && emojiEl) {
		emojiEl.textContent = state.currentPhraseObj.emoji;
		if (emojiBtn) {
			emojiBtn.classList.remove("mystery");
			emojiBtn.classList.add("scene-emoji");
		}
		emojiEl.classList.remove("emoji-reveal-anim");
		void emojiEl.offsetWidth;
		emojiEl.classList.add("emoji-reveal-anim");
	} else if (state.currentLevel !== 1 && !(state.currentLevel === 3 && state.currentMode === "listen") && state.currentWordObj && state.currentWordObj.emoji && emojiEl) {
		emojiEl.textContent = state.currentWordObj.emoji;
		if (emojiBtn) emojiBtn.classList.remove("mystery");
		emojiEl.classList.remove("emoji-reveal-anim");
		// Forzar reflow para reiniciar la animación
		void emojiEl.offsetWidth;
		emojiEl.classList.add("emoji-reveal-anim");
	}

	SoundFX.fanfare();
	fireQuickConfetti();

	// Transición directa y fluida a la siguiente sílaba, palabra o frase
	let delayBeforeNext = 800;
	if (state.currentLevel === 1 || (state.currentLevel === 3 && state.currentMode === "listen")) {
		delayBeforeNext = 750;
	} else if (state.currentLevel === 4) {
		if (state.currentLevel4Mode === "sense") {
			delayBeforeNext = 1900;
		} else if (state.currentLevel4Mode === "read") {
			delayBeforeNext = 1350;
		} else {
			delayBeforeNext = 1000;
		}
	} else if (state.currentMode === "speak") {
		delayBeforeNext = 1200;
	}

	const t1 = setTimeout(() => {
		nextExercise();
	}, delayBeforeNext);

	state.transitionTimers.push(t1);
}

/* ==========================================================================
   10. EVENTOS DE INTERFAZ E INICIALIZACIÓN
   ========================================================================== */
function updateModeButtonsUI() {
	const btnToggleMode = document.getElementById("btn-toggle-mode");
	const iconEl = document.getElementById("mode-toggle-icon");
	const labelEl = document.getElementById("mode-toggle-label");

	if (state.currentLevel === 3) {
		const l3Configs = {
			random: { icon: "🎲", label: "Aleatorio", classNames: "bg-indigo-100 text-indigo-800 border-indigo-300", shadow: "#818cf8" },
			speak: { icon: "🎤", label: "Hablar", classNames: "bg-rose-100 text-rose-800 border-rose-300", shadow: "#fb7185" },
			build: { icon: "🧩", label: "Armar", classNames: "bg-sky-100 text-sky-800 border-sky-300", shadow: "#38bdf8" },
			listen: { icon: "👂", label: "Sílabas", classNames: "bg-amber-100 text-amber-800 border-amber-300", shadow: "#f59e0b" }
		};
		const currentCfg = l3Configs[state.level3ModeFilter] || l3Configs.random;
		if (iconEl) iconEl.textContent = currentCfg.icon;
		if (labelEl) labelEl.textContent = currentCfg.label;
		if (btnToggleMode) {
			btnToggleMode.className = `btn-3d btn-pill ${currentCfg.classNames}`;
			btnToggleMode.style.setProperty("--btn-shadow", currentCfg.shadow);
			btnToggleMode.style.boxShadow = `0 3px 0 ${currentCfg.shadow}`;
		}
		return;
	}

	if (state.currentLevel === 4) {
		const l4Configs = {
			random: { icon: "🎲", label: "Aleatorio", classNames: "bg-indigo-100 text-indigo-800 border-indigo-300", shadow: "#818cf8" },
			read: { icon: "🎤", label: "Hablar", classNames: "bg-rose-100 text-rose-800 border-rose-300", shadow: "#fb7185" },
			order: { icon: "🧩", label: "Ordenar", classNames: "bg-sky-100 text-sky-800 border-sky-300", shadow: "#38bdf8" },
			sense: { icon: "🤪", label: "¿Sentido?", classNames: "bg-amber-100 text-amber-800 border-amber-300", shadow: "#f59e0b" }
		};
		const currentCfg = l4Configs[state.level4ModeFilter] || l4Configs.random;
		if (iconEl) iconEl.textContent = currentCfg.icon;
		if (labelEl) labelEl.textContent = currentCfg.label;
		if (btnToggleMode) {
			btnToggleMode.className = `btn-3d btn-pill ${currentCfg.classNames}`;
			btnToggleMode.style.setProperty("--btn-shadow", currentCfg.shadow);
			btnToggleMode.style.boxShadow = `0 3px 0 ${currentCfg.shadow}`;
		}
		return;
	}

	const modeConfigs = {
		random: { icon: "🎲", label: "Aleatorio", classNames: "bg-indigo-100 text-indigo-800 border-indigo-300", shadow: "#818cf8" },
		speak: { icon: "🎤", label: "Hablar", classNames: "bg-rose-100 text-rose-800 border-rose-300", shadow: "#fb7185" },
		build: { icon: "🔤", label: "Armar", classNames: "bg-sky-100 text-sky-800 border-sky-300", shadow: "#38bdf8" }
	};

	const currentCfg = modeConfigs[state.gameModeFilter] || modeConfigs.random;
	if (iconEl) iconEl.textContent = currentCfg.icon;
	if (labelEl) labelEl.textContent = currentCfg.label;

	if (btnToggleMode) {
		btnToggleMode.className = `btn-3d btn-pill ${currentCfg.classNames}`;
		btnToggleMode.style.setProperty("--btn-shadow", currentCfg.shadow);
		btnToggleMode.style.boxShadow = `0 3px 0 ${currentCfg.shadow}`;
	}
}

window.addEventListener("DOMContentLoaded", () => {
	SyllableAudioPlayer.init();
	const gameArena = document.getElementById("game-arena");

	// 1. Leer nivel, metas y estrellas inyectadas por el servidor en dataset
	if (gameArena) {
		if (gameArena.dataset.level) {
			state.currentLevel = parseInt(gameArena.dataset.level, 10) || 1;
		}
		if (gameArena.dataset.target) {
			const targetFromAttr = parseInt(gameArena.dataset.target, 10);
			if (!isNaN(targetFromAttr) && targetFromAttr > 0) {
				state.targetStars = targetFromAttr;
			}
		}
		if (gameArena.dataset.stars !== undefined && gameArena.dataset.stars !== "") {
			const starsFromAttr = parseInt(gameArena.dataset.stars, 10);
			if (!isNaN(starsFromAttr)) {
				state.stars = starsFromAttr;
				localStorage.setItem("aventura_letras_stars", String(state.stars));
			}
		}
		if (gameArena.dataset.words) {
			try {
				const initialWords = JSON.parse(gameArena.dataset.words);
				if (Array.isArray(initialWords) && initialWords.length > 0) {
					updateWordsPool(initialWords);
				}
			} catch (e) {
				console.error("Error parseando data-words:", e);
			}
		}
		if (gameArena.dataset.phrases) {
			try {
				const initialPhrases = JSON.parse(gameArena.dataset.phrases);
				if (Array.isArray(initialPhrases) && initialPhrases.length > 0) {
					updatePhrasesPool(initialPhrases);
				}
			} catch (e) {
				console.error("Error parseando data-phrases:", e);
			}
		}
	}

	updateLevelBadge();

	// 2. Fallbacks si state.stars es 0 (leer del HTML del progreso o localStorage)
	if (state.stars === 0) {
		const progressStarsEl = document.getElementById("game-progress-stars");
		if (progressStarsEl && progressStarsEl.textContent.trim()) {
			const parsed = parseInt(progressStarsEl.textContent.trim(), 10);
			if (!isNaN(parsed) && parsed > 0) {
				state.stars = parsed;
			}
		}
		if (state.stars === 0) {
			const saved = localStorage.getItem("aventura_letras_stars");
			if (saved !== null) {
				const parsedSaved = parseInt(saved, 10);
				state.stars = isNaN(parsedSaved) ? 0 : parsedSaved;
			}
		}
	}

	const starEl = document.getElementById("star-count");
	if (starEl) {
		starEl.textContent = String(state.stars);
	}

	// 3. Inicializar la barra de progreso dentro del juego con las estrellas reales
	updateGameProgressBar(state.stars, state.targetStars || 100, false);

	window.addEventListener("level-started", (event) => {
		hideUnlockModal();
		const detail = event.detail?.[0] || event.detail || {};
		if (detail.level !== undefined) {
			state.currentLevel = parseInt(detail.level, 10) || 1;
		}
		updateLevelBadge();
		if (detail.target !== undefined) {
			state.targetStars = parseInt(detail.target, 10) || 100;
		}
		if (detail.stars !== undefined) {
			state.stars = parseInt(detail.stars, 10) || 0;
			const currentStarEl = document.getElementById("star-count");
			if (currentStarEl) currentStarEl.textContent = String(state.stars);
			localStorage.setItem("aventura_letras_stars", String(state.stars));
		}
		updateGameProgressBar(state.stars, state.targetStars || 100, false);
		if (Array.isArray(detail.words) && detail.words.length > 0) {
			updateWordsPool(detail.words);
		}
		if (Array.isArray(detail.phrases) && detail.phrases.length > 0) {
			updatePhrasesPool(detail.phrases);
		}
		updateModeButtonsUI();
		nextExercise();
	});

	document.getElementById("btn-reset-stars")?.addEventListener("click", () => {
		state.stars = 0;
		localStorage.setItem("aventura_letras_stars", "0");
		if (starEl) starEl.textContent = "0";
		updateGameProgressBar(0, state.targetStars || 100, false);
		SoundFX.pop();
		const wire = getLivewireGameComponent();
		if (wire && typeof wire.resetStars === "function") {
			wire.resetStars(state.currentLevel || 1);
		}
	});

	document.getElementById("btn-toggle-case")?.addEventListener("click", () => {
		state.isUppercase = !state.isUppercase;
		const labelCaseDesktop = document.getElementById("label-case-desktop");
		const labelCaseMobile = document.getElementById("label-case-mobile");
		if (labelCaseDesktop) labelCaseDesktop.textContent = state.isUppercase ? "MAYÚSCULAS" : "minúsculas";
		if (labelCaseMobile) labelCaseMobile.textContent = state.isUppercase ? "MAY" : "min";
		SoundFX.pop();

		if (state.currentLevel === 1 || (state.currentLevel === 3 && state.currentMode === "listen")) {
			// Actualizar en vivo las tarjetas de sílabas sin recargar el ejercicio
			document.querySelectorAll(".syllable-card-btn").forEach(btn => {
				const syl = btn.dataset.syllable;
				if (syl) btn.textContent = formatTextCase(syl);
			});
		} else if (state.currentLevel === 4) {
			if (state.currentLevel4Mode === "read") {
				renderLevel4ReadPhrase();
			} else if (state.currentLevel4Mode === "order") {
				renderLevel4OrderElements();
			} else {
				renderLevel4SensePhrase();
			}
		} else if (state.currentLevel === 5) {
			// Próximamente
		} else if (state.currentMode === "speak") {
			renderModeA();
		} else {
			renderModeBElements();
		}
	});

	// Nivel 1: Por defecto siempre sílabas. El botón está deshabilitado.

	const modesCycle = ["random", "speak", "build"];
	const l3ModesCycle = ["random", "speak", "build", "listen"];
	const l4ModesCycle = ["random", "read", "order", "sense"];
	document.getElementById("btn-toggle-mode")?.addEventListener("click", () => {
		if (state.currentLevel === 3) {
			const nextIndex = (l3ModesCycle.indexOf(state.level3ModeFilter) + 1) % l3ModesCycle.length;
			state.level3ModeFilter = l3ModesCycle[nextIndex];
		} else if (state.currentLevel === 4) {
			const nextIndex = (l4ModesCycle.indexOf(state.level4ModeFilter) + 1) % l4ModesCycle.length;
			state.level4ModeFilter = l4ModesCycle[nextIndex];
		} else {
			const nextIndex = (modesCycle.indexOf(state.gameModeFilter) + 1) % modesCycle.length;
			state.gameModeFilter = modesCycle[nextIndex];
		}
		SoundFX.pop();
		updateModeButtonsUI();
		nextExercise();
	});
	updateModeButtonsUI();

	const handleReturnToMenu = () => {
		hideUnlockModal();
		clearSlowTimers();
		clearTransitionTimers();
		stopMicrophone();
		stopLevel4Microphone();
		SyllableAudioPlayer.stop();
		if ("speechSynthesis" in window) window.speechSynthesis.cancel();
	};
	document.getElementById("btn-return-menu")?.addEventListener("click", handleReturnToMenu);
	document.getElementById("btn-unlock-return-menu")?.addEventListener("click", handleReturnToMenu);

	document.getElementById("btn-replay-syllable")?.addEventListener("click", () => {
		if (state.currentLevel === 3 && state.currentMode === "listen" && state.level3CurrentSyllable) {
			SoundFX.pop();
			SyllableAudioPlayer.play(state.level3CurrentSyllable, 0.9);
		} else if (state.currentWordObj) {
			SoundFX.pop();
			SyllableAudioPlayer.play(state.currentWordObj.word, 0.9);
		}
	});

	document.getElementById("btn-listen-word")?.addEventListener("click", () => {
		if (state.currentLevel === 4 && state.currentPhraseObj) {
			speakPlainSpanish(state.currentPhraseObj.text, 0.88);
		} else if (state.currentWordObj) {
			speakText(state.currentWordObj.phonetic, 0.9);
		}
	});
	document.getElementById("btn-listen-slow")?.addEventListener("click", () => {
		if (state.currentLevel === 4) {
			speakPhraseSlow();
		} else {
			speakSlowSyllables();
		}
	});
	document.getElementById("emoji-btn")?.addEventListener("click", () => {
		if (state.currentLevel === 4 && state.currentLevel4Mode === "order" && state.currentPhraseObj) {
			speakPlainSpanish(state.currentPhraseObj.text, 0.88);
		} else if (state.currentLevel !== 4 && state.currentMode === "build" && state.currentWordObj) {
			speakText(state.currentWordObj.phonetic, 0.9);
		}
	});

	document.getElementById("btn-mic")?.addEventListener("click", toggleMicrophone);
	document.getElementById("btn-parent-approve")?.addEventListener("click", (e) => {
		e.preventDefault();
		triggerSuccess();
	});

	document.getElementById("btn-mic-phrases")?.addEventListener("click", toggleLevel4Microphone);
	document.getElementById("btn-parent-approve-phrases")?.addEventListener("click", (e) => {
		e.preventDefault();
		stopLevel4Microphone();
		triggerSuccess();
	});
	document.getElementById("btn-sense-yes")?.addEventListener("click", () => handleLevel4SenseChoice(true));
	document.getElementById("btn-sense-no")?.addEventListener("click", () => handleLevel4SenseChoice(false));

	document.getElementById("btn-skip")?.addEventListener("click", () => {
		SoundFX.pop();
		nextExercise();
	});

	// Solo iniciar automáticamente si el arena de juego está visible en pantalla (ej: recarga de página dentro del nivel)
	if (gameArena && !gameArena.classList.contains("hidden")) {
		nextExercise();
	}
});