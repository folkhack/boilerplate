<?php
$bp_search_form_id = empty( $args['bp_search_form_id'] )
    ? wp_unique_id( 'searchform_input_' )
    : $args['bp_search_form_id'];

$bp_search_form_class = empty( $args['bp_search_form_class'] )
    ? 'search_form'
    : $args['bp_search_form_class'];

$bp_search_input_group_class = empty( $args['bp_search_input_group_class'] )
    ? 'input-group'
    : $args['bp_search_input_group_class'];

$bp_search_button_class = empty( $args['bp_search_button_class'] )
    ? 'btn btn-secondary'
    : $args['bp_search_button_class'];

$bp_search_icon_class = empty( $args['bp_search_icon_class'] )
    ? 'bi bi-search'
    : $args['bp_search_icon_class'];

$bp_search_button_text = ! empty( $args['bp_search_button_text'] );
?>

<form role="search" method="get" class="<?php echo esc_attr( $bp_search_form_class ); ?>" action="<?php echo esc_url( home_url( '/' ) ); ?>">

    <div class="<?php echo esc_attr( $bp_search_input_group_class ); ?>">

        <label class="visually-hidden" for="<?php echo esc_attr( $bp_search_form_id ); ?>">
            <?php esc_html_e( 'Search Website', BP_TEXT_DOMAIN ); ?>
        </label>

        <input
            id="<?php echo esc_attr( $bp_search_form_id ); ?>"
            type="search"
            class="form-control"
            value="<?php echo esc_attr( get_search_query() ); ?>"
            name="s"
            placeholder="<?php echo esc_attr__( 'Search Website', BP_TEXT_DOMAIN ); ?>"
        />

        <button type="submit" class="<?php echo esc_attr( $bp_search_button_class ); ?>" aria-label="<?php echo esc_attr__( 'Search', BP_TEXT_DOMAIN ); ?>">
            <span class="<?php echo esc_attr( $bp_search_icon_class ); ?>" aria-hidden="true"></span>
            <span class="bp_navbar_search_button_text<?php echo $bp_search_button_text ? '' : ' visually-hidden'; ?>">
                <?php esc_html_e( 'Search', BP_TEXT_DOMAIN ); ?>
            </span>
        </button>

    </div>

</form>
