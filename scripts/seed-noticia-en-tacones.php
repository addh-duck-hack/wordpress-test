<?php
/**
 * Contenido de demostración para los sitios de prueba (pensado para las
 * propuestas de La Noticia en Tacones, temas dixie-*).
 *
 * Crea las notas en el SITIO PRINCIPAL, en las 8 secciones del periódico, con
 * imágenes destacadas tomadas de sus Medios, y las replica a los subsitios con
 * la API del plugin Broadcast, igual que hacerlo desde el panel. Después
 * revisa cada copia y, si Broadcast no copió la categoría, las etiquetas o la
 * imagen, las completa en el subsitio (con sus propios Medios). También crea
 * 3 columnistas ficticias para la sección de Opinión.
 *
 * Todo lo que crea queda marcado con el meta `_dixie_seed`, así que se puede
 * borrar sin tocar el contenido real. Si se corre dos veces no duplica.
 *
 * Uso (desde la carpeta del repo, en el servidor):
 *   docker exec -i wordpress-multisite php < scripts/seed-noticia-en-tacones.php
 *
 * Variables opcionales (con -e, antes del nombre del contenedor):
 *   SEED_SITES=2,3,4   subsitios a los que se replica. Por defecto: todos
 *                      menos el principal.
 *   SEED_TARGET=6      deja de crear en una sección al llegar a ese número de
 *                      notas (contando las existentes). Por defecto crea todo.
 *   SEED_MODE=clean    borra las notas (y sus copias) y las columnistas.
 *   SEED_HOST=...      dominio principal, si no se puede leer de
 *                      WORDPRESS_CONFIG_EXTRA.
 */

if ( PHP_SAPI !== 'cli' ) {
	exit;
}

// --- Arranque de WordPress multisitio desde la línea de comandos ----------
$dixie_host = getenv( 'SEED_HOST' );
if ( ! $dixie_host && preg_match( "/DOMAIN_CURRENT_SITE'\s*,\s*'([^']+)'/", (string) getenv( 'WORDPRESS_CONFIG_EXTRA' ), $dixie_m ) ) {
	$dixie_host = $dixie_m[1];
}
if ( ! $dixie_host ) {
	fwrite( STDERR, "No se pudo determinar el dominio principal. Pásalo con -e SEED_HOST=dominio\n" );
	exit( 1 );
}
$_SERVER['HTTP_HOST']       = $dixie_host;
$_SERVER['SERVER_NAME']     = $dixie_host;
$_SERVER['REQUEST_URI']     = '/';
$_SERVER['SERVER_PROTOCOL'] = 'HTTP/1.1';

require '/var/www/html/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/user.php';
require_once ABSPATH . 'wp-admin/includes/ms.php';

const DIXIE_SEED_META = '_dixie_seed';

// --- Secciones (mismos slugs que inc/setup.php de los temas) --------------
$dixie_sections = [
	'politica'           => [ 'Política', 'Gobierno, Congreso, partidos, elecciones, alcaldías, INE y procesos electorales.' ],
	'ciudad-de-mexico'   => [ 'Ciudad de México', 'Jefatura de Gobierno, alcaldías, seguridad, movilidad, servicios públicos y ciudadanía.' ],
	'nacional'           => [ 'Nacional', 'Lo que pasa en los estados y en el país: gobierno federal, economía y sociedad.' ],
	'mundo'              => [ 'Mundo', 'Política internacional, conflictos, diplomacia y México en el exterior.' ],
	'seguridad'          => [ 'Seguridad', 'Justicia, fiscalías, crimen, derechos humanos y personas desaparecidas.' ],
	'mujeres-y-sociedad' => [ 'Mujeres y Sociedad', 'Igualdad, derechos, violencia de género, liderazgo femenino y causas sociales.' ],
	'cultura'            => [ 'Cultura', 'Libros, arte, cine, música, patrimonio y agenda cultural.' ],
	'opinion'            => [ 'Opinión', 'Columnas, análisis y voces con carácter.' ],
];

// Columnistas ficticias para Opinión: login => nombre visible.
$dixie_columnists = [
	'columnista-demo-1' => 'Valeria Montes',
	'columnista-demo-2' => 'Renata Olvera',
	'columnista-demo-3' => 'Sofía Arriaga',
];

// --- Banco de notas -------------------------------------------------------
// t: título, e: extracto, p: párrafos, tags: slugs de etiqueta,
// a: índice de columnista (solo Opinión).
$dixie_posts = [
	'politica'           => [
		[
			't'    => 'El Congreso aprueba en lo general la reforma de transparencia en compras públicas',
			'e'    => 'La iniciativa obliga a publicar en tiempo real los contratos de gobierno y fue aprobada tras doce horas de debate.',
			'p'    => [
				'Después de una sesión que se extendió hasta la madrugada, el pleno aprobó en lo general la reforma que obliga a dependencias federales y estatales a publicar sus contratos en una plataforma abierta en un plazo máximo de 48 horas.',
				'Las bancadas de oposición votaron a favor en lo general, pero reservaron una veintena de artículos. Señalan que la reforma deja fuera a los fideicomisos y a las compras por adjudicación directa de menor monto.',
				'La discusión en lo particular continuará la próxima semana. Organizaciones civiles pidieron que el reglamento incluya sanciones claras para los funcionarios que no cumplan.',
			],
			'tags' => [ 'ultima-hora' ],
		],
		[
			't' => 'Partidos alistan sus métodos de selección rumbo a la elección intermedia',
			'e' => 'Encuestas, consultas a la militancia y convenciones: cada fuerza política define cómo elegirá a sus candidaturas.',
			'p' => [
				'A menos de un año del arranque formal del proceso electoral, las dirigencias nacionales comenzaron a presentar ante la autoridad electoral los métodos con los que definirán sus candidaturas a diputaciones y alcaldías.',
				'Algunos partidos apuestan por encuestas abiertas a la ciudadanía; otros mantendrán convenciones de delegados. En todos los casos, la paridad de género será obligatoria en la integración de las listas.',
				'Especialistas advierten que la falta de reglas claras en las encuestas internas ha generado impugnaciones en procesos anteriores y piden mayor transparencia en sus resultados.',
			],
		],
		[
			't' => 'Autoridad electoral presenta presupuesto austero para el próximo proceso',
			'e' => 'El organismo pide recursos para instalar casillas y capacitar funcionarios, pero recorta gasto operativo.',
			'p' => [
				'El consejo general aprobó un anteproyecto de presupuesto que reduce en 8 por ciento el gasto operativo respecto al proceso anterior, aunque mantiene intactos los rubros de instalación de casillas y capacitación electoral.',
				'Consejeras y consejeros insistieron en que un recorte mayor pondría en riesgo la organización de la jornada, sobre todo en zonas rurales de difícil acceso.',
				'La propuesta será enviada a la Cámara de Diputados, que tendrá la última palabra en la discusión del Presupuesto de Egresos.',
			],
		],
		[
			't' => 'Gobernadoras impulsan agenda común de seguridad y salud en reunión nacional',
			'e' => 'Las mandatarias firmaron un acuerdo para compartir protocolos de atención a víctimas y de abasto de medicamentos.',
			'p' => [
				'En un encuentro inédito, las gobernadoras en funciones firmaron un acuerdo de colaboración que incluye protocolos homologados para la atención a víctimas de violencia y un mecanismo de compra consolidada de medicamentos.',
				'El documento también contempla un intercambio de información entre fiscalías estatales para dar seguimiento a casos de personas desaparecidas que cruzan fronteras entre entidades.',
				'La siguiente reunión será dentro de seis meses, cuando presentarán los primeros resultados del acuerdo.',
			],
		],
		[
			't' => 'Comisión de Hacienda abre parlamento abierto sobre el paquete fiscal',
			'e' => 'Especialistas, empresarios y organizaciones expondrán durante cinco días sus propuestas antes de la votación.',
			'p' => [
				'La comisión legislativa anunció cinco días de audiencias públicas en las que participarán académicos, cámaras empresariales y organizaciones sociales antes de dictaminar el paquete económico.',
				'Entre los temas más discutidos están los nuevos impuestos a productos ultraprocesados y el aumento en los recursos para programas sociales.',
				'Las sesiones se transmitirán en vivo por el canal legislativo y en las redes sociales del Congreso.',
			],
		],
	],
	'ciudad-de-mexico'   => [
		[
			't'    => 'Nueva línea de trolebús conectará el oriente de la ciudad con el Centro Histórico',
			'e'    => 'La ruta tendrá 22 estaciones y reducirá hasta en 40 minutos los traslados desde las alcaldías del oriente.',
			'p'    => [
				'El gobierno capitalino presentó el proyecto de una nueva línea de trolebús que recorrerá 18 kilómetros entre el oriente de la ciudad y el Centro Histórico, con carril confinado en todo su trayecto.',
				'Vecinas y vecinos de las colonias por donde pasará la ruta pidieron que las obras se realicen por etapas para no afectar el comercio local.',
				'Las autoridades estiman que la línea comenzará a operar a finales del próximo año y beneficiará a más de 200 mil usuarios diarios.',
			],
			'tags' => [ 'ultima-hora' ],
		],
		[
			't' => 'Alcaldías reportan avance en la recuperación de espacios públicos',
			'e' => 'Parques, bajo puentes y camellones rehabilitados se convierten en zonas de deporte y convivencia.',
			'p' => [
				'Al menos once alcaldías reportaron la rehabilitación de más de 60 espacios públicos en lo que va del año, entre parques de bolsillo, canchas y bajo puentes que antes estaban abandonados.',
				'Colectivos vecinales destacan que la participación de la comunidad en el diseño de los espacios ha sido clave para que se mantengan en buen estado.',
				'El siguiente paso, dicen, es garantizar iluminación y vigilancia para que las mujeres puedan usarlos con seguridad también de noche.',
			],
		],
		[
			't' => 'Temporada de lluvias: la ciudad refuerza el desazolve en 300 puntos de riesgo',
			'e' => 'Brigadas trabajan en colonias con historial de encharcamientos para prevenir inundaciones.',
			'p' => [
				'Ante el pronóstico de una temporada de lluvias intensa, el gobierno capitalino desplegó brigadas de desazolve en 300 puntos identificados como de alto riesgo de encharcamiento.',
				'Protección Civil recomendó no tirar basura en la vía pública, pues buena parte de las inundaciones se deben a coladeras tapadas.',
				'La ciudadanía puede reportar encharcamientos a través de la línea de atención ciudadana y la aplicación oficial.',
			],
		],
		[
			't' => 'Mercados públicos estrenan pago digital y horarios extendidos',
			'e' => 'Locatarios de 40 mercados aceptarán pagos con tarjeta y transferencias como parte de un programa piloto.',
			'p' => [
				'Cuarenta mercados públicos de la capital comenzaron un programa piloto que permite a los locatarios aceptar pagos con tarjeta y transferencias sin costo de comisión durante el primer año.',
				'Algunos mercados extenderán su horario hasta las 21:00 horas los fines de semana para atraer a nuevos clientes.',
				'Las y los locatarios recibirán capacitación gratuita para usar las terminales y llevar el registro de sus ventas.',
			],
		],
		[
			't' => 'Ciclovías: proponen ampliar la red en 50 kilómetros',
			'e' => 'Colectivos ciclistas y autoridades revisan el trazo de nuevas rutas que conectarían con el transporte masivo.',
			'p' => [
				'La Secretaría de Movilidad presentó una propuesta para ampliar la red de ciclovías en 50 kilómetros, priorizando las conexiones con estaciones de Metro, Metrobús y trolebús.',
				'Colectivos ciclistas celebraron la propuesta, pero pidieron que las nuevas vías tengan separación física y no solo pintura en el pavimento.',
				'El proyecto se someterá a consulta vecinal antes de iniciar las obras.',
			],
		],
	],
	'nacional'           => [
		[
			't' => 'La inflación anual baja por tercer mes consecutivo',
			'e' => 'Los precios de alimentos frescos y energéticos explican la moderación, aunque los servicios siguen al alza.',
			'p' => [
				'La inflación general anual se moderó por tercer mes consecutivo, impulsada por la baja en los precios de frutas, verduras y gasolinas.',
				'Sin embargo, el componente de servicios, que incluye renta, restaurantes y educación, se mantiene por encima del objetivo del banco central.',
				'Analistas esperan que la tendencia abra la puerta a nuevos recortes en la tasa de interés en los próximos meses.',
			],
		],
		[
			't' => 'Estados del norte enfrentan sequía severa; piden apoyo federal',
			'e' => 'Productores agrícolas reportan pérdidas y municipios aplican tandeos de agua.',
			'p' => [
				'Más de la mitad de los municipios de cinco estados del norte del país se encuentran en condición de sequía severa o extrema, de acuerdo con el monitor nacional.',
				'Productores de granos y ganaderos reportan pérdidas importantes, mientras que varias ciudades aplican tandeos en el suministro de agua potable.',
				'Las autoridades estatales solicitaron recursos extraordinarios para la perforación de pozos y la entrega de pipas a comunidades rurales.',
			],
			'tags' => [ 'ultima-hora' ],
		],
		[
			't' => 'Arranca la inscripción a becas para estudiantes de preparatoria',
			'e' => 'El registro se hará en línea y en módulos en escuelas; el apoyo se entregará de forma bimestral.',
			'p' => [
				'La Secretaría de Educación abrió el periodo de inscripción a las becas para estudiantes de nivel medio superior, que podrán registrarse en línea o en módulos instalados en sus planteles.',
				'Madres, padres o tutores deberán acompañar el trámite en el caso de estudiantes menores de edad.',
				'El primer depósito se realizará a partir del próximo bimestre.',
			],
		],
		[
			't' => 'Turismo nacional rompe récord durante el último fin de semana largo',
			'e' => 'Destinos de playa y pueblos mágicos registraron ocupación hotelera superior al 85 por ciento.',
			'p' => [
				'El último fin de semana largo dejó una derrama económica récord, con una ocupación hotelera promedio superior al 85 por ciento en destinos de playa y pueblos mágicos.',
				'Las carreteras registraron un aumento del 20 por ciento en el aforo vehicular respecto al año anterior.',
				'Prestadores de servicios piden mejorar la infraestructura carretera y la seguridad en las rutas turísticas.',
			],
		],
		[
			't' => 'Hospitales públicos amplían horarios de consulta de especialidad',
			'e' => 'La medida busca reducir las listas de espera en ginecología, cardiología y oncología.',
			'p' => [
				'Una veintena de hospitales públicos ampliaron sus horarios de consulta de especialidad hasta las 20:00 horas y abrirán turnos los sábados.',
				'La medida busca reducir las listas de espera, que en algunas especialidades superan los seis meses.',
				'Pacientes y organizaciones celebraron el anuncio, aunque advierten que también se necesita más personal y abasto suficiente de medicamentos.',
			],
		],
	],
	'mundo'              => [
		[
			't'    => 'Cumbre climática cierra con un acuerdo sobre financiamiento para países en desarrollo',
			'e'    => 'Las naciones se comprometieron a movilizar nuevos fondos para adaptación, aunque sin metas obligatorias.',
			'p'    => [
				'Tras dos semanas de negociaciones, la cumbre climática concluyó con un acuerdo para movilizar nuevos recursos destinados a la adaptación de los países más vulnerables al cambio climático.',
				'Organizaciones ambientalistas consideraron insuficiente el compromiso, pues no establece metas obligatorias de reducción de emisiones.',
				'La delegación mexicana destacó la inclusión de un capítulo sobre el papel de las mujeres en la gestión de recursos naturales.',
			],
			'tags' => [ 'ultima-hora' ],
		],
		[
			't' => 'México y países de la región acuerdan corredor humanitario para personas migrantes',
			'e' => 'El acuerdo incluye albergues, atención médica y regularización temporal en rutas de tránsito.',
			'p' => [
				'Representantes de una decena de países de América Latina firmaron un acuerdo para establecer un corredor humanitario que garantice atención básica a las personas migrantes en tránsito.',
				'El plan contempla albergues, atención médica y mecanismos de regularización temporal, con especial atención a mujeres, niñas y niños.',
				'Organismos internacionales ofrecieron apoyo técnico para su implementación.',
			],
		],
		[
			't' => 'Elecciones en Europa: avanza la participación de mujeres en los parlamentos',
			'e' => 'Por primera vez, varios congresos europeos superan el 45 por ciento de legisladoras.',
			'p' => [
				'Los resultados de los procesos electorales recientes en varios países europeos muestran un avance histórico en la representación de mujeres en los parlamentos.',
				'Analistas atribuyen el cambio a las leyes de cuotas y a una nueva generación de liderazgos jóvenes.',
				'Sin embargo, la presencia de mujeres en los gabinetes y en las presidencias de los partidos sigue siendo minoritaria.',
			],
		],
		[
			't' => 'Organismos internacionales alertan por crisis alimentaria en el Cuerno de África',
			'e' => 'Millones de personas enfrentan inseguridad alimentaria severa tras tres temporadas sin lluvias.',
			'p' => [
				'Agencias humanitarias alertaron que millones de personas en el Cuerno de África enfrentan inseguridad alimentaria severa después de tres temporadas consecutivas sin lluvias suficientes.',
				'Las mujeres y las niñas son las más afectadas, pues suelen ser las últimas en recibir alimento en los hogares.',
				'Los organismos hicieron un llamado urgente a la comunidad internacional para financiar la ayuda humanitaria.',
			],
		],
		[
			't' => 'Cancillería fortalece red consular en Estados Unidos',
			'e' => 'Se abrirán nuevas ventanillas de asesoría legal y atención a mujeres en situación de violencia.',
			'p' => [
				'La Cancillería anunció la apertura de nuevas ventanillas de asesoría legal gratuita en consulados de Estados Unidos, con prioridad para casos de deportación y separación familiar.',
				'También se ampliará el programa de atención a mujeres mexicanas en situación de violencia en el extranjero.',
				'Las y los connacionales pueden agendar cita a través del sistema consular en línea.',
			],
		],
	],
	'seguridad'          => [
		[
			't' => 'Fiscalía crea unidad especializada en búsqueda de mujeres desaparecidas',
			'e' => 'El equipo contará con analistas, peritas y acompañamiento psicológico para las familias.',
			'p' => [
				'La fiscalía estatal anunció la creación de una unidad especializada en la búsqueda de mujeres y niñas desaparecidas, que operará las 24 horas del día.',
				'El equipo estará integrado por analistas de información, peritas en genética y personal de acompañamiento psicológico para las familias.',
				'Colectivos de madres buscadoras pidieron ser incluidos en el diseño de los protocolos de actuación.',
			],
			'tags' => [ 'ultima-hora' ],
		],
		[
			't' => 'Aumentan las denuncias por fraude telefónico; autoridades emiten recomendaciones',
			'e' => 'Las llamadas de falsos familiares y supuestos funcionarios bancarios son las modalidades más comunes.',
			'p' => [
				'Las denuncias por fraude telefónico crecieron en lo que va del año, de acuerdo con datos de las autoridades de seguridad.',
				'Las modalidades más comunes son las llamadas de supuestos familiares en problemas y de falsos ejecutivos bancarios que piden datos de tarjetas.',
				'Se recomienda no compartir información personal por teléfono, colgar y verificar directamente con el familiar o el banco.',
			],
		],
		[
			't' => 'Juezas y jueces reciben capacitación en perspectiva de género',
			'e' => 'El programa busca evitar la revictimización en casos de violencia contra las mujeres.',
			'p' => [
				'El poder judicial inició un programa de capacitación obligatoria en perspectiva de género para juezas y jueces de materia penal y familiar.',
				'El objetivo es evitar la revictimización y garantizar que las resoluciones consideren el contexto de violencia que enfrentan muchas mujeres.',
				'Organizaciones de defensa de derechos humanos acompañarán la evaluación del programa.',
			],
		],
		[
			't' => 'Operativo carretero reduce asaltos al transporte de carga',
			'e' => 'Transportistas reportan menos incidentes en los tramos con mayor vigilancia.',
			'p' => [
				'Un operativo coordinado entre corporaciones federales y estatales logró reducir los asaltos al transporte de carga en las principales carreteras del centro del país.',
				'Transportistas reconocieron la mejora, pero piden que la vigilancia se mantenga de forma permanente y se extienda a tramos secundarios.',
				'Las autoridades anunciaron la instalación de nuevos arcos de videovigilancia.',
			],
		],
	],
	'mujeres-y-sociedad' => [
		[
			't'    => 'Crece el número de mujeres al frente de empresas medianas',
			'e'    => 'Un estudio muestra que uno de cada cuatro negocios medianos ya es dirigido por una mujer.',
			'p'    => [
				'Un estudio de una organización empresarial reveló que una de cada cuatro empresas medianas en el país ya es dirigida por una mujer, el doble que hace una década.',
				'Las empresarias señalan que el acceso al crédito sigue siendo el principal obstáculo para hacer crecer sus negocios.',
				'El estudio recomienda programas de financiamiento con perspectiva de género y redes de mentoría.',
			],
			'tags' => [ 'ultima-hora' ],
		],
		[
			't' => 'Aprueban licencias de cuidados para padres y madres por igual',
			'e' => 'La reforma busca repartir las tareas de cuidado y reducir la brecha laboral entre mujeres y hombres.',
			'p' => [
				'El Congreso aprobó una reforma que establece licencias de cuidados con la misma duración para madres y padres trabajadores tras el nacimiento o la adopción de un hijo o hija.',
				'Especialistas consideran que la medida ayudará a repartir de forma más equitativa las tareas de cuidado, que hoy recaen mayormente en las mujeres.',
				'La reforma entrará en vigor de forma gradual a partir del próximo año.',
			],
		],
		[
			't' => 'Colectivas lanzan red de acompañamiento para mujeres víctimas de violencia digital',
			'e' => 'La red ofrece asesoría legal, apoyo psicológico y orientación para denunciar.',
			'p' => [
				'Un grupo de colectivas feministas lanzó una red nacional de acompañamiento para mujeres que enfrentan violencia digital, como la difusión de imágenes íntimas sin consentimiento.',
				'La red ofrece asesoría legal gratuita, apoyo psicológico y orientación para presentar denuncias ante las autoridades.',
				'Las organizadoras recuerdan que este tipo de violencia está tipificada como delito en todo el país.',
			],
		],
		[
			't' => 'Científicas mexicanas reciben reconocimiento internacional',
			'e' => 'Tres investigadoras fueron premiadas por sus aportaciones en biotecnología, clima y salud pública.',
			'p' => [
				'Tres investigadoras mexicanas recibieron un reconocimiento internacional por sus aportaciones en biotecnología agrícola, estudios del clima y salud pública.',
				'Las científicas destacaron la importancia de que más niñas se interesen por las ciencias y pidieron más presupuesto para la investigación.',
				'El premio incluye recursos para continuar sus proyectos durante los próximos dos años.',
			],
		],
		[
			't' => 'Mujeres rurales impulsan cooperativas de café y artesanía',
			'e' => 'Las cooperativas venden directamente a consumidores y mejoran los ingresos de sus integrantes.',
			'p' => [
				'En comunidades de la sierra, cooperativas integradas por mujeres rurales han logrado vender su café y su artesanía directamente a consumidores de las ciudades y del extranjero.',
				'Las integrantes aseguran que sus ingresos han mejorado y que ahora participan en las decisiones de sus comunidades.',
				'Piden apoyo para mejorar los caminos y el acceso a internet, que siguen siendo un obstáculo para sus ventas.',
			],
		],
	],
	'cultura'            => [
		[
			't' => 'La Feria del Libro dedica su edición a las escritoras latinoamericanas',
			'e' => 'Más de 200 autoras participarán en presentaciones, mesas de diálogo y talleres.',
			'p' => [
				'La próxima edición de la Feria del Libro estará dedicada a las escritoras latinoamericanas, con la participación de más de 200 autoras de una docena de países.',
				'El programa incluye presentaciones de libros, mesas de diálogo y talleres de escritura gratuitos para jóvenes.',
				'La entrada será libre y habrá actividades especiales para niñas y niños los fines de semana.',
			],
		],
		[
			't' => 'Museo reabre sus salas con una exposición de mujeres muralistas',
			'e' => 'La muestra reúne obra poco conocida de artistas que participaron en el movimiento muralista.',
			'p' => [
				'Después de un año de remodelación, el museo reabrió sus salas con una exposición dedicada a las mujeres que participaron en el movimiento muralista y cuya obra ha sido poco difundida.',
				'La muestra incluye bocetos, fotografías y fragmentos de murales que fueron restaurados para la ocasión.',
				'La exposición estará abierta durante seis meses y tendrá visitas guiadas los domingos.',
			],
			'tags' => [ 'ultima-hora' ],
		],
		[
			't' => 'Cine mexicano dirigido por mujeres gana terreno en festivales',
			'e' => 'Cuatro películas de directoras mexicanas compiten este año en festivales internacionales.',
			'p' => [
				'Cuatro largometrajes dirigidos por cineastas mexicanas fueron seleccionados para competir en festivales internacionales este año, una cifra sin precedentes.',
				'Las directoras coinciden en que los fondos públicos y las coproducciones han sido clave para que sus proyectos salgan adelante.',
				'Las películas llegarán a salas comerciales del país a finales de año.',
			],
		],
		[
			't' => 'Orquesta juvenil lleva conciertos gratuitos a plazas públicas',
			'e' => 'La gira recorrerá 15 ciudades con un repertorio de música mexicana y latinoamericana.',
			'p' => [
				'Una orquesta integrada por jóvenes de entre 14 y 24 años iniciará una gira de conciertos gratuitos en plazas públicas de 15 ciudades del país.',
				'El repertorio incluye obras de compositoras y compositores mexicanos y latinoamericanos.',
				'Las fechas y sedes se publicarán en las redes sociales de la orquesta.',
			],
		],
		[
			't' => 'Rescatan archivo fotográfico de un periódico de principios del siglo XX',
			'e' => 'Más de 10 mil negativos serán digitalizados y puestos a disposición del público.',
			'p' => [
				'Un equipo de restauradoras rescató el archivo fotográfico de un periódico de principios del siglo XX, con más de 10 mil negativos en vidrio y película.',
				'Las imágenes documentan la vida cotidiana, la política y la participación de las mujeres en la vida pública de la época.',
				'El archivo será digitalizado y podrá consultarse en línea de forma gratuita.',
			],
		],
	],
	'opinion'            => [
		[
			'a' => 0,
			't' => 'La paridad no es un favor',
			'e' => 'Que haya más mujeres en el poder no es una concesión: es la corrección de una deuda histórica.',
			'p' => [
				'Cada vez que una mujer ocupa un cargo de alto nivel, aparece la misma pregunta: ¿llegó por mérito o por cuota? Nadie se hace esa pregunta cuando el cargo lo ocupa un hombre.',
				'La paridad no es un favor ni una moda. Es la corrección de una deuda histórica que dejó fuera de las decisiones públicas a la mitad de la población durante siglos.',
				'El reto ahora es que la paridad no se quede en los números. Que las mujeres que llegan tengan presupuesto, equipo y voz para decidir.',
			],
		],
		[
			'a' => 1,
			't' => 'La ciudad que caminamos de noche',
			'e' => 'Una ciudad segura para las mujeres es una ciudad segura para todos.',
			'p' => [
				'Basta preguntarle a cualquier mujer cómo regresa a casa de noche para entender el mapa real de la ciudad: calles que se evitan, rutas más largas, llaves entre los dedos.',
				'La seguridad no se resuelve solo con más patrullas. Se resuelve con luminarias que funcionen, transporte que llegue a tiempo y espacios públicos vivos.',
				'Una ciudad pensada para que las mujeres caminen tranquilas de noche es, al final, una ciudad mejor para todas y todos.',
			],
		],
		[
			'a' => 2,
			't' => 'Periodismo con tacones: firmeza sin estridencia',
			'e' => 'Informar con rigor y con carácter no está peleado con informar con elegancia.',
			'p' => [
				'Durante años se nos dijo que el periodismo serio tenía que ser gris, solemne y, de preferencia, masculino. No es así.',
				'El buen periodismo se mide por la verdad de lo que cuenta y por la firmeza con la que lo sostiene, no por el tono de voz de quien lo escribe.',
				'Pasos firmes, palabras libres: esa es la apuesta. Informar con rigor, con carácter y sin pedir permiso.',
			],
		],
		[
			'a' => 0,
			't' => 'El presupuesto también tiene género',
			'e' => 'Lo que un gobierno decide gastar dice más de sus prioridades que cualquier discurso.',
			'p' => [
				'Los discursos sobre igualdad abundan; los presupuestos que los respaldan, no tanto. Basta revisar cuánto se destina a refugios, guarderías y atención a víctimas.',
				'Un presupuesto con perspectiva de género no es un gasto adicional, es una forma distinta de decidir en qué se invierte.',
				'La próxima discusión del paquete económico es una oportunidad para pasar de las palabras a los hechos.',
			],
		],
		[
			'a' => 1,
			't' => 'Cuidar también es trabajar',
			'e' => 'Millones de mujeres sostienen la economía con un trabajo que nadie paga ni cuenta.',
			'p' => [
				'Cocinar, limpiar, cuidar a hijas, hijos y personas mayores: millones de mujeres dedican a estas tareas más horas que a cualquier empleo remunerado.',
				'Ese trabajo sostiene la economía, pero no aparece en las estadísticas ni da derecho a una pensión.',
				'Un sistema nacional de cuidados no es un lujo: es la condición para que las mujeres puedan estudiar, trabajar y decidir sobre su propio tiempo.',
			],
		],
	],
];

// --- Utilidades -------------------------------------------------------------

function dixie_seed_log( $msg ) {
	fwrite( STDOUT, $msg . "\n" );
}

/** Crea (una sola vez, a nivel red) una columnista y la agrega al subsitio. */
function dixie_seed_columnist( $login, $name, $blog_id ) {
	$user = get_user_by( 'login', $login );
	if ( $user ) {
		$user_id = $user->ID;
	} else {
		$user_id = wpmu_create_user( $login, wp_generate_password( 24 ), $login . '@example.com' );
		if ( ! $user_id ) {
			return 0;
		}
		$parts = explode( ' ', $name, 2 );
		wp_update_user( [
			'ID'           => $user_id,
			'display_name' => $name,
			'nickname'     => $name,
			'first_name'   => $parts[0],
			'last_name'    => $parts[1] ?? '',
		] );
		update_user_meta( $user_id, DIXIE_SEED_META, 1 );
	}
	if ( ! is_user_member_of_blog( $user_id, $blog_id ) ) {
		add_user_to_blog( $blog_id, $user_id, 'author' );
	}
	return $user_id;
}

function dixie_seed_paragraphs( array $paragraphs ) {
	$out = [];
	foreach ( $paragraphs as $p ) {
		$out[] = "<!-- wp:paragraph -->\n<p>" . esc_html( $p ) . "</p>\n<!-- /wp:paragraph -->";
	}
	return implode( "\n\n", $out );
}

/** Asigna una imagen destacada si el post no tiene una (en el sitio actual). */
function dixie_seed_ensure_thumbnail( $post_id, array $images, &$img_i ) {
	if ( $images && ! has_post_thumbnail( $post_id ) ) {
		set_post_thumbnail( $post_id, $images[ $img_i % count( $images ) ] );
		$img_i++;
	}
}

function dixie_seed_images() {
	$images = get_posts( [
		'post_type'      => 'attachment',
		'post_mime_type' => 'image',
		'post_status'    => 'inherit',
		'numberposts'    => -1,
		'fields'         => 'ids',
	] );
	shuffle( $images );
	return $images;
}

/** ID de la categoría con ese slug en el sitio actual; la crea si falta. */
function dixie_seed_category( $slug, array $section ) {
	$term = get_category_by_slug( $slug );
	if ( $term ) {
		return (int) $term->term_id;
	}
	$res = wp_insert_term( $section[0], 'category', [ 'slug' => $slug, 'description' => $section[1] ] );
	return is_wp_error( $res ) ? 0 : (int) $res['term_id'];
}

/** [ blog_id => post_id ] de las copias de Broadcast de un post del sitio principal. */
function dixie_seed_linked_children( $blog_id, $post_id ) {
	if ( ! function_exists( 'ThreeWP_Broadcast' ) ) {
		return [];
	}
	$bd = ThreeWP_Broadcast()->get_post_broadcast_data( $blog_id, $post_id );
	return $bd ? (array) $bd->get_linked_children() : [];
}

// --- Sitios -----------------------------------------------------------------

$dixie_mode   = getenv( 'SEED_MODE' ) ?: 'seed';
$dixie_target = (int) ( getenv( 'SEED_TARGET' ) ?: 0 ); // 0 = crear todo el banco.
$dixie_main   = (int) get_main_site_id();

if ( getenv( 'SEED_SITES' ) ) {
	$dixie_sites = array_filter( array_map( 'intval', explode( ',', getenv( 'SEED_SITES' ) ) ) );
} else {
	$dixie_sites = array_map( 'intval', get_sites( [ 'number' => 0, 'fields' => 'ids', 'site__not_in' => [ $dixie_main ] ] ) );
}
$dixie_sites = array_values( array_diff( $dixie_sites, [ $dixie_main ] ) );

$dixie_has_broadcast = function_exists( 'ThreeWP_Broadcast' )
	&& method_exists( ThreeWP_Broadcast(), 'api' )
	&& method_exists( ThreeWP_Broadcast()->api(), 'broadcast_children' );

// Broadcast revisa permisos del usuario actual: se trabaja como superadmin.
$dixie_supers = get_super_admins();
$dixie_super  = $dixie_supers ? get_user_by( 'login', $dixie_supers[0] ) : null;
$dixie_author = $dixie_super ? (int) $dixie_super->ID : 1;
wp_set_current_user( $dixie_author );

// --- Modo limpieza ----------------------------------------------------------

if ( 'clean' === $dixie_mode ) {
	switch_to_blog( $dixie_main );
	$parents = get_posts( [
		'post_type'   => 'post',
		'post_status' => 'any',
		'numberposts' => -1,
		'fields'      => 'ids',
		'meta_key'    => DIXIE_SEED_META,
	] );
	$deleted_children = 0;
	foreach ( $parents as $pid ) {
		foreach ( dixie_seed_linked_children( $dixie_main, $pid ) as $child_blog => $child_id ) {
			switch_to_blog( $child_blog );
			wp_delete_post( $child_id, true );
			restore_current_blog();
			$deleted_children++;
		}
		wp_delete_post( $pid, true );
	}
	restore_current_blog();
	dixie_seed_log( sprintf( 'Sitio principal: %d notas borradas; %d copias borradas en subsitios.', count( $parents ), $deleted_children ) );

	// Copias sueltas que hayan quedado con la marca (p. ej. de la versión anterior del script).
	foreach ( $dixie_sites as $dixie_blog ) {
		switch_to_blog( $dixie_blog );
		$ids = get_posts( [
			'post_type'   => 'post',
			'post_status' => 'any',
			'numberposts' => -1,
			'fields'      => 'ids',
			'meta_key'    => DIXIE_SEED_META,
		] );
		foreach ( $ids as $id ) {
			wp_delete_post( $id, true );
		}
		if ( $ids ) {
			dixie_seed_log( sprintf( 'Sitio %d: %d notas sueltas borradas.', $dixie_blog, count( $ids ) ) );
		}
		restore_current_blog();
	}

	foreach ( get_users( [ 'blog_id' => 0, 'meta_key' => DIXIE_SEED_META, 'fields' => 'ID' ] ) as $uid ) {
		wpmu_delete_user( $uid );
		dixie_seed_log( "Columnista $uid borrada." );
	}
	exit( 0 );
}

// --- Modo carga -------------------------------------------------------------

if ( ! $dixie_has_broadcast ) {
	dixie_seed_log( 'Aviso: no se encontró la API de Broadcast; las notas solo se crearán en el sitio principal.' );
}

// Columnistas: miembros del sitio principal y de los subsitios destino.
$dixie_columnist_ids = [];
foreach ( $dixie_columnists as $login => $name ) {
	$uid = dixie_seed_columnist( $login, $name, $dixie_main );
	foreach ( $dixie_sites as $dixie_blog ) {
		if ( $uid && ! is_user_member_of_blog( $uid, $dixie_blog ) ) {
			add_user_to_blog( $dixie_blog, $uid, 'author' );
		}
	}
	$dixie_columnist_ids[] = $uid;
}

// Imágenes de cada subsitio, para reparar copias que lleguen sin imagen destacada.
$dixie_child_images = [];
foreach ( $dixie_sites as $dixie_blog ) {
	switch_to_blog( $dixie_blog );
	$dixie_child_images[ $dixie_blog ] = dixie_seed_images();
	restore_current_blog();
}
$dixie_child_img_i = array_fill_keys( $dixie_sites, 0 );

switch_to_blog( $dixie_main );
dixie_seed_log( sprintf( '== Sitio principal %d: %s', $dixie_main, get_bloginfo( 'name' ) ) );
dixie_seed_log( '   Se replicará a: ' . ( $dixie_has_broadcast && $dixie_sites ? implode( ', ', $dixie_sites ) : '(ninguno)' ) );

$dixie_images = dixie_seed_images();
if ( ! $dixie_images ) {
	dixie_seed_log( '   Aviso: el sitio principal no tiene imágenes en Medios; las notas quedarán sin imagen destacada.' );
}
$dixie_img_i = 0;

foreach ( $dixie_sections as $slug => $section ) {
	$cat_id = dixie_seed_category( $slug, $section );
	if ( ! $cat_id ) {
		dixie_seed_log( "   No se pudo crear la categoría $slug" );
		continue;
	}

	$existing = ( new WP_Query( [
		'cat'            => $cat_id,
		'post_status'    => 'publish',
		'posts_per_page' => 1,
		'fields'         => 'ids',
	] ) )->found_posts;

	$created    = 0;
	$replicated = 0;
	foreach ( $dixie_posts[ $slug ] ?? [] as $i => $entry ) {
		if ( $dixie_target && $existing + $created >= $dixie_target ) {
			break;
		}
		$key = $slug . ':' . $i;
		if ( get_posts( [ 'post_type' => 'post', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => DIXIE_SEED_META, 'meta_value' => $key ] ) ) {
			continue;
		}

		// Fechas repartidas en los últimos 20 días.
		$ts        = time() - wp_rand( 2, 20 * 24 ) * HOUR_IN_SECONDS;
		$post_auth = isset( $entry['a'] ) && ! empty( $dixie_columnist_ids[ $entry['a'] ] ) ? $dixie_columnist_ids[ $entry['a'] ] : $dixie_author;

		$post_id = wp_insert_post( [
			'post_type'     => 'post',
			'post_status'   => 'publish',
			'post_title'    => $entry['t'],
			'post_excerpt'  => $entry['e'],
			'post_content'  => dixie_seed_paragraphs( $entry['p'] ),
			'post_author'   => $post_auth,
			'post_date'     => wp_date( 'Y-m-d H:i:s', $ts ),
			'post_date_gmt' => gmdate( 'Y-m-d H:i:s', $ts ),
			'post_category' => [ $cat_id ],
			'tags_input'    => $entry['tags'] ?? [],
			'meta_input'    => [ DIXIE_SEED_META => $key ],
		], true );

		if ( is_wp_error( $post_id ) ) {
			dixie_seed_log( '   Error en "' . $entry['t'] . '": ' . $post_id->get_error_message() );
			continue;
		}
		dixie_seed_ensure_thumbnail( $post_id, $dixie_images, $dixie_img_i );
		$created++;

		if ( ! $dixie_has_broadcast || ! $dixie_sites ) {
			continue;
		}

		ThreeWP_Broadcast()->api()->broadcast_children( $post_id, $dixie_sites );

		// Revisa cada copia: categoría, etiquetas, imagen y marca, por si la
		// configuración de Broadcast no copió alguno de esos datos.
		foreach ( dixie_seed_linked_children( $dixie_main, $post_id ) as $child_blog => $child_id ) {
			switch_to_blog( $child_blog );
			$child_cat = dixie_seed_category( $slug, $section );
			if ( $child_cat && ! has_category( $child_cat, $child_id ) ) {
				wp_set_post_categories( $child_id, [ $child_cat ], true );
			}
			if ( ! empty( $entry['tags'] ) ) {
				wp_set_post_tags( $child_id, $entry['tags'], true );
			}
			if ( isset( $dixie_child_images[ $child_blog ] ) ) {
				dixie_seed_ensure_thumbnail( $child_id, $dixie_child_images[ $child_blog ], $dixie_child_img_i[ $child_blog ] );
			}
			update_post_meta( $child_id, DIXIE_SEED_META, $key );
			restore_current_blog();
			$replicated++;
		}
	}

	dixie_seed_log( sprintf( '   %-20s %2d existentes, %2d nuevas, %3d copias en subsitios', $section[0], $existing, $created, $replicated ) );
}

restore_current_blog();
dixie_seed_log( 'Listo.' );
