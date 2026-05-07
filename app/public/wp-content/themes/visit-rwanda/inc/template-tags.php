<?php
/**
 * Custom template tags for Visit Rwanda theme.
 *
 * @package Visit_Rwanda
 */

if ( ! function_exists( 'visit_rwanda_posted_on' ) ) :
	/**
	 * Prints HTML with meta information for the current post-date/time.
	 */
	function visit_rwanda_posted_on() {
		$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time>';

		$time_string = sprintf(
			$time_string,
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date() )
		);

		echo '<span class="posted-on">' . $time_string . '</span>';
	}
endif;

if ( ! function_exists( 'visit_rwanda_posted_by' ) ) :
	/**
	 * Prints HTML with meta information for the current author.
	 */
	function visit_rwanda_posted_by() {
		echo '<span class="byline"> by <a href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span>';
	}
endif;
