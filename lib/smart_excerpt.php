<?php

// Remove the default WordPress excerpt trim function
remove_filter( 'get_the_excerpt', 'wp_trim_excerpt' );

// Attach our custom, smarter function
add_filter( 'get_the_excerpt', 'custom_smart_trim_excerpt', 10, 2 );

function custom_smart_trim_excerpt( $text, $post = null ) {

    // If there is already a manual custom excerpt, just return it
    if ( '' !== $text ) {
        return $text;
    }

    $post = get_post( $post );
    $text = $post->post_content;

    // Strip shortcodes and Gutenberg blocks
    $text = strip_shortcodes( $text );
    $text = excerpt_remove_blocks( $text );

    // Apply the standard content filters (this is where WordPress normally adds <br> and <p> tags)
    $text = apply_filters( 'the_content', $text );
    $text = str_replace( ']]>', ']]&gt;', $text );

    // Replace <br> tags with a space BEFORE stripping the rest of the HTML
    $text = preg_replace( '/<br\s*\/?>/i', ' ', $text );

    // Also replace closing block-level tags with a space,
    //    otherwise consecutive paragraphs (<p>One</p><p>Two</p>) will mash together
    $text = preg_replace( '/<\/(p|div|h[1-6]|li|ul|ol)>/i', ' ', $text );

    // Get the standard excerpt length and "read more" string
    $excerpt_length = apply_filters( 'excerpt_length', 55 );
    $excerpt_more   = apply_filters( 'excerpt_more', ' ' . '[&hellip;]' );

    // Finally, trim the words. The remaining tags will be stripped safely.
    return wp_trim_words( $text, $excerpt_length, $excerpt_more );
}
