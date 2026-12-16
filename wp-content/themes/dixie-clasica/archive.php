<?php
/**
 * Archivo — Clásica. Cubre secciones (categorías), etiquetas y autores.
 */
get_header();

$dixie_clasica_kind = is_author() ? 'Autora / Autor' : ( is_tag() ? 'Tema' : ( is_category() ? 'Sección' : '' ) );
$dixie_clasica_title = is_author()
	? get_the_author_meta( 'display_name', get_queried_object_id() )
	: ( ( is_category() || is_tag() ) ? single_term_title( '', false ) : get_the_archive_title() );
$dixie_clasica_desc = is_author()
	? get_the_author_meta( 'description', get_queried_object_id() )
	: term_description();

get_template_part( 'template-parts/post-list', null, [
	'title'       => $dixie_clasica_title,
	'kind'        => $dixie_clasica_kind,
	'description' => $dixie_clasica_desc,
] );

get_footer();
