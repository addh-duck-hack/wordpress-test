<?php
/**
 * Secciones del periódico (categorías) — compartidas por las 3 propuestas
 * de La Noticia en Tacones (dixie-*), cada tema con su propio prefijo.
 *
 * dixie_conservadora_sections() es la única fuente de verdad del orden, slug,
 * nombre y descripción de las 8 secciones: la usan el menú de respaldo, la
 * portada y la creación automática de categorías de abajo.
 */
function dixie_conservadora_sections() {
	return [
		'politica'           => [ 'Política', 'Gobierno, Congreso, partidos, elecciones, alcaldías, INE y procesos electorales.' ],
		'ciudad-de-mexico'   => [ 'Ciudad de México', 'Jefatura de Gobierno, alcaldías, seguridad, movilidad, servicios públicos y ciudadanía.' ],
		'nacional'           => [ 'Nacional', 'Lo que pasa en los estados y en el país: gobierno federal, economía y sociedad.' ],
		'mundo'              => [ 'Mundo', 'Política internacional, conflictos, diplomacia y México en el exterior.' ],
		'seguridad'          => [ 'Seguridad', 'Justicia, fiscalías, crimen, derechos humanos y personas desaparecidas.' ],
		'mujeres-y-sociedad' => [ 'Mujeres y Sociedad', 'Igualdad, derechos, violencia de género, liderazgo femenino y causas sociales.' ],
		'cultura'            => [ 'Cultura', 'Libros, arte, cine, música, patrimonio y agenda cultural.' ],
		'opinion'            => [ 'Opinión', 'Columnas, análisis y voces con carácter.' ],
	];
}

/**
 * Al activar el tema, crea las 8 categorías que faltan (no toca las que ya
 * existen ni su nombre/descripción). Así un subsitio nuevo queda con la
 * estructura del periódico lista con solo activar el tema.
 */
add_action( 'after_switch_theme', function () {
	foreach ( dixie_conservadora_sections() as $slug => $section ) {
		if ( ! term_exists( $slug, 'category' ) ) {
			wp_insert_term( $section[0], 'category', [
				'slug'        => $slug,
				'description' => $section[1],
			] );
		}
	}
} );
