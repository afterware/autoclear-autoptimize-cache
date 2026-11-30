<?php
if ( class_exists( 'autoptimizeCache' ) ) {
    delete_option( 'autoclear_autoptimize_cache_settings_option_name' );
    if ( ! autoptimizeCache::cacheavail() ) throw new RuntimeException( 'Cannot prepare test cache.' );
    $cached_file = trailingslashit( AUTOPTIMIZE_CACHE_DIR ) . 'js/' . AUTOPTIMIZE_CACHEFILE_PREFIX . '_fixture.js';
    if ( file_put_contents( $cached_file, '/* cached fixture */' ) === false ) throw new RuntimeException( 'Could not write test cache file.' );
    set_transient( 'autoptimize_stats', array( 20, 2 * MB_IN_BYTES, time() ) );
    autoclear_autoptimize_cache();
    if ( ! file_exists( $cached_file ) ) throw new RuntimeException( 'A small cache was cleared before a limit was configured.' );
    update_option( 'autoclear_autoptimize_cache_settings_option_name', array( 'maximum_autoptimize_cache_file_size_0' => '96' ) );
    set_transient( 'autoptimize_stats', array( 100, 96 * MB_IN_BYTES + 1, time() ) );
    autoclear_autoptimize_cache();
    if ( file_exists( $cached_file ) ) throw new RuntimeException( 'The configured limit did not trigger the Autoptimize purge.' );
    echo "PASS dependency integration: Autoptimize cache limits\n";
}
