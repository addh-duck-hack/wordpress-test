<?php
/**
 * Archivo — Conservadora. Secciones, etiquetas y autores.
 */
get_header();

get_template_part( 'template-parts/archive-grid', null, [
	'kind'        => is_author() ? 'Columnista' : ( is_tag() ? 'Tema' : ( is_category() ? 'Sección' : '' ) ),
	'title'       => is_author()
		? get_the_author_meta( 'display_name', get_queried_object_id() )
		: ( ( is_category() || is_tag() ) ? single_term_title( '', false ) : get_the_archive_title() ),
	'description' => is_author() ? get_the_author_meta( 'description', get_queried_object_id() ) : term_description(),
	'avatar'      => is_author() ? get_queried_object_id() : 0,
] );

get_footer();
