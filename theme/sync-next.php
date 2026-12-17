<?php
/**
 * SP Sync: keeps this site's content (and theme files) in step with a GitHub branch,
 * so updates go live without uploading anything in WordPress.
 *
 * Source: https://github.com/mohssinelaouade-neo/neo (branch site-iptvsmartersproservice)
 * Status: https://<site>/?sp_sync=status   Run now: https://<site>/?sp_sync=run
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

if ( ! defined( 'SP_SYNC_BASE' ) ) define( 'SP_SYNC_BASE', 'https://raw.githubusercontent.com/mohssinelaouade-neo/neo/site-iptvsmartersproservice/' );

add_filter( 'cron_schedules', function ( $s ) {
	$s['sp_ten_minutes'] = array( 'interval' => 600, 'display' => 'Every 10 minutes' );
	return $s;
} );
add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'sp_sync_event' ) ) {
		wp_schedule_event( time() + 60, 'sp_ten_minutes', 'sp_sync_event' );
	}
} );
add_action( 'sp_sync_event', 'sp_sync_run' );

// Manual trigger and status (rate limited, read-only for visitors otherwise).
add_action( 'init', function () {
	if ( empty( $_GET['sp_sync'] ) ) {
		return;
	}
	$mode = sanitize_key( wp_unslash( $_GET['sp_sync'] ) );
	if ( 'run' === $mode && ! get_transient( 'sp_sync_lock_manual' ) ) {
		set_transient( 'sp_sync_lock_manual', 1, 45 );
		sp_sync_run( true );
	}
	if ( in_array( $mode, array( 'run', 'status' ), true ) ) {
		nocache_headers();
		wp_send_json( array(
			'version' => (int) get_option( 'sp_sync_version', 0 ),
			'log'     => array_slice( (array) get_option( 'sp_sync_log', array() ), -8 ),
		) );
	}
}, 1 );

function sp_sync_log( $msg ) {
	$log   = (array) get_option( 'sp_sync_log', array() );
	$log[] = gmdate( 'Y-m-d H:i:s' ) . ' ' . $msg;
	update_option( 'sp_sync_log', array_slice( $log, -30 ), false );
}

function sp_sync_get( $path, $binary = false ) {
	$r = wp_remote_get( SP_SYNC_BASE . $path . '?t=' . time(), array( 'timeout' => 15, 'headers' => array( 'Cache-Control' => 'no-cache' ) ) );
	if ( is_wp_error( $r ) || 200 !== wp_remote_retrieve_response_code( $r ) ) {
		return null;
	}
	return wp_remote_retrieve_body( $r );
}

// Atomic lock: only one request can insert the row, so two syncs can never run at once.
function sp_sync_lock() {
	global $wpdb;
	$now = time();
	$got = $wpdb->query( $wpdb->prepare( "INSERT IGNORE INTO {$wpdb->options} (option_name, option_value, autoload) VALUES ('sp_sync_lock', %s, 'no')", $now ) );
	if ( $got ) {
		return true;
	}
	$t = (int) $wpdb->get_var( "SELECT option_value FROM {$wpdb->options} WHERE option_name = 'sp_sync_lock'" );
	if ( $t && $now - $t > 300 ) {
		$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name = 'sp_sync_lock' AND option_value = %s", $t ) );
		return (bool) $wpdb->query( $wpdb->prepare( "INSERT IGNORE INTO {$wpdb->options} (option_name, option_value, autoload) VALUES ('sp_sync_lock', %s, 'no')", $now ) );
	}
	return false;
}

function sp_sync_unlock() {
	global $wpdb;
	$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name = 'sp_sync_lock'" );
	wp_cache_delete( 'sp_sync_lock', 'options' );
}

function sp_sync_run( $force = false ) {
	if ( ! sp_sync_lock() ) {
		return;
	}
	$raw = sp_sync_get( 'manifest.json' );
	$m   = $raw ? json_decode( $raw, true ) : null;
	if ( ! is_array( $m ) || empty( $m['version'] ) ) {
		sp_sync_log( 'manifest unavailable' );
		sp_sync_unlock();
		return;
	}
	$current = (int) get_option( 'sp_sync_version', 0 );
	if ( (int) $m['version'] <= $current ) {
		sp_sync_unlock();
		return;
	}
	$changed = 0;
	// 1. Theme files (verified by SHA-256 from the manifest).
	if ( ! empty( $m['files'] ) && is_array( $m['files'] ) ) {
		foreach ( $m['files'] as $rel => $sha ) {
			if ( ! preg_match( '#^[a-z0-9_\-]+(/[a-z0-9_\-]+)*\.(php|css|js|png|svg|json)$#', $rel ) || 'sync.php' === $rel ) {
				continue;
			}
			$dest = get_template_directory() . '/' . $rel;
			if ( file_exists( $dest ) && hash_file( 'sha256', $dest ) === $sha ) {
				continue;
			}
			$body = sp_sync_get( 'theme/' . $rel, true );
			if ( null === $body || hash( 'sha256', $body ) !== $sha ) {
				sp_sync_log( 'file skipped (download/hash): ' . $rel );
				continue;
			}
			wp_mkdir_p( dirname( $dest ) );
			file_put_contents( $dest, $body ); // phpcs:ignore
			$changed++;
		}
	}
	// 2. Content.
	if ( ! empty( $m['content'] ) ) {
		$c = json_decode( (string) sp_sync_get( $m['content'] ), true );
		if ( is_array( $c ) ) {
			$changed += sp_sync_apply_content( $c );
		} else {
			sp_sync_log( 'content.json unreadable' );
			sp_sync_unlock();
			return;
		}
	}
	update_option( 'sp_sync_version', (int) $m['version'] );
	do_action( 'litespeed_purge_all' );
	sp_sync_log( 'applied v' . (int) $m['version'] . ' (' . $changed . ' changes)' );
	sp_sync_unlock();
}

function sp_sync_find( $slug, $type, $parent_slug = '' ) {
	$path = $parent_slug ? $parent_slug . '/' . $slug : $slug;
	return get_page_by_path( $path, OBJECT, $type );
}

function sp_sync_upsert( $item, $type ) {
	$parent = 0;
	if ( ! empty( $item['parent'] ) ) {
		$p      = sp_sync_find( $item['parent'], 'page' );
		$parent = $p ? $p->ID : 0;
	}
	$existing = sp_sync_find( $item['slug'], $type, empty( $item['parent'] ) ? '' : $item['parent'] );
	$data     = array(
		'post_title'     => $item['title'],
		'post_name'      => $item['slug'],
		'post_content'   => $item['content'],
		'post_excerpt'   => isset( $item['excerpt'] ) ? $item['excerpt'] : '',
		'post_status'    => 'publish',
		'post_type'      => $type,
		'post_parent'    => $parent,
		'menu_order'     => isset( $item['order'] ) ? (int) $item['order'] : 0,
		'comment_status' => 'closed',
		'ping_status'    => 'closed',
	);
	if ( ! empty( $item['date'] ) && ! $existing ) {
		$data['post_date'] = $item['date'];
	}
	if ( $existing ) {
		// Pages first built with Elementor would keep showing the old Elementor layout.
		if ( get_post_meta( $existing->ID, '_elementor_edit_mode', true ) ) {
			delete_post_meta( $existing->ID, '_elementor_edit_mode' );
			delete_post_meta( $existing->ID, '_elementor_data' );
			delete_post_meta( $existing->ID, '_wp_page_template' );
		}
		$same = $existing->post_title === $data['post_title'] && $existing->post_content === $data['post_content'] && $existing->post_excerpt === $data['post_excerpt'] && (int) $existing->post_parent === $parent && 'publish' === $existing->post_status;
		$data['ID'] = $existing->ID;
		$id         = $same ? $existing->ID : wp_update_post( wp_slash( $data ) );
	} else {
		$same = false;
		$id   = wp_insert_post( wp_slash( $data ) );
	}
	if ( ! $id || is_wp_error( $id ) ) {
		sp_sync_log( 'failed: ' . $item['slug'] );
		return 0;
	}
	if ( ! empty( $item['seo'] ) ) {
		update_post_meta( $id, 'rank_math_title', $item['seo']['title'] );
		update_post_meta( $id, 'rank_math_description', $item['seo']['desc'] );
		update_post_meta( $id, 'rank_math_focus_keyword', $item['seo']['kw'] );
	}
	empty( $item['faq'] ) ? delete_post_meta( $id, '_sp_faq' ) : update_post_meta( $id, '_sp_faq', wp_slash( wp_json_encode( $item['faq'] ) ) );
	empty( $item['offer'] ) ? delete_post_meta( $id, '_sp_offer' ) : update_post_meta( $id, '_sp_offer', $item['offer'] );
	if ( isset( $item['card'] ) ) {
		update_post_meta( $id, '_sp_card', $item['card'] );
	}
	return $same ? 0 : 1;
}

function sp_sync_apply_content( $c ) {
	$n = 0;
	foreach ( array( 'page', 'post' ) as $type ) {
		$key = $type . 's';
		if ( empty( $c[ $key ] ) ) {
			continue;
		}
		// Parents first.
		usort( $c[ $key ], function ( $a, $b ) {
			return ( empty( $a['parent'] ) ? 0 : 1 ) - ( empty( $b['parent'] ) ? 0 : 1 );
		} );
		foreach ( $c[ $key ] as $item ) {
			$n += sp_sync_upsert( $item, $type );
		}
	}
	// Duplicates removed by post ID (trash, recoverable).
	if ( ! empty( $c['remove_ids'] ) ) {
		foreach ( (array) $c['remove_ids'] as $rid ) {
			$p = get_post( (int) $rid );
			if ( $p && 'page' === $p->post_type && 'trash' !== $p->post_status ) {
				wp_trash_post( $p->ID );
				$n++;
			}
		}
	}
	// Removals go to the trash (recoverable).
	if ( ! empty( $c['remove'] ) ) {
		foreach ( $c['remove'] as $r ) {
			$p = sp_sync_find( $r['slug'], $r['type'], isset( $r['parent'] ) ? $r['parent'] : '' );
			if ( $p && 'trash' !== $p->post_status ) {
				wp_trash_post( $p->ID );
				$n++;
			}
		}
	}
	if ( isset( $c['redirects'] ) && is_array( $c['redirects'] ) ) {
		update_option( 'sp_redirects', $c['redirects'] );
	}
	if ( ! empty( $c['settings'] ) ) {
		$s = $c['settings'];
		foreach ( array( 'blogname', 'blogdescription' ) as $opt ) {
			if ( isset( $s[ $opt ] ) ) {
				update_option( $opt, $s[ $opt ] );
			}
		}
		if ( ! empty( $s['front_page'] ) && ( $f = sp_sync_find( $s['front_page'], 'page' ) ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $f->ID );
		}
		if ( ! empty( $s['posts_page'] ) && ( $b = sp_sync_find( $s['posts_page'], 'page' ) ) ) {
			update_option( 'page_for_posts', $b->ID );
		}
	}
	if ( ! empty( $c['menus'] ) ) {
		$locs = array();
		foreach ( $c['menus'] as $loc => $items ) {
			$name = 'SP ' . ucfirst( $loc );
			$old  = wp_get_nav_menu_object( $name );
			if ( $old ) {
				wp_delete_nav_menu( $old->term_id );
			}
			$mid = wp_create_nav_menu( $name );
			if ( is_wp_error( $mid ) ) {
				continue;
			}
			foreach ( $items as $it ) {
				$p = sp_sync_find( $it[0], 'page', isset( $it[2] ) ? $it[2] : '' );
				if ( ! $p ) {
					continue;
				}
				wp_update_nav_menu_item( $mid, 0, array(
					'menu-item-title'     => $it[1],
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $p->ID,
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				) );
			}
			$locs[ $loc ] = $mid;
		}
		set_theme_mod( 'nav_menu_locations', array_merge( (array) get_theme_mod( 'nav_menu_locations', array() ), $locs ) );
		$n++;
	}
	flush_rewrite_rules( false );
	return $n;
}

// 301 redirects managed from GitHub.
add_action( 'template_redirect', function () {
	$map = get_option( 'sp_redirects', array() );
	if ( empty( $map ) ) {
		return;
	}
	$path = trailingslashit( wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/', PHP_URL_PATH ) );
	if ( isset( $map[ $path ] ) ) {
		wp_safe_redirect( home_url( $map[ $path ] ), 301 );
		exit;
	}
}, 1 );
