<?php global $page, $numpages, $multipage, $more, $pagenow; ?>

<?php if( $multipage ): ?>

    <ul id="post_pagination" class="pagination">

        <?php if( $page > 1 ): ?>

            <li class="page-item">
                <?php echo str_replace( 'class="', 'class="page-link ', _wp_link_page( $page - 1 ) ); ?>
                    <span class="visually-hidden"><?php esc_html_e( 'Previous', BP_TEXT_DOMAIN ); ?></span>
                    <i class="bi bi-chevron-left" aria-hidden="true"></i>
                </a>
            </li>

        <?php endif; ?>

        <?php for( $i = 1; $i < ( $numpages + 1 ); $i++ ): ?>

            <?php $active_class = $i === $page ? 'active' : ''; ?>

            <li class="page-item <?php echo esc_attr( $active_class ); ?>">
                <?php echo str_replace( 'class="', 'class="page-link ', _wp_link_page( $i ) ); ?>
                <?php echo esc_html( $i ); ?>
                </a>
            </li>

        <?php endfor; ?>

        <?php if( $page < $numpages ): ?>

            <li class="page-item">
                <?php echo str_replace( 'class="', 'class="page-link ', _wp_link_page( $page + 1 ) ); ?>
                    <span class="visually-hidden"><?php esc_html_e( 'Previous', BP_TEXT_DOMAIN ); ?></span>
                    <i class="bi bi-chevron-right" aria-hidden="true"></i>
                </a>
            </li>

        <?php endif; ?>

    </ul>

<?php endif; ?>
