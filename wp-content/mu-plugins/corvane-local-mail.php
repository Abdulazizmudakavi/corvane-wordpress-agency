<?php
/**
 * Plugin Name: Corvane Local Mail
 * Description: In local development, route all WordPress email to Mailpit so contact forms can be tested without a real mail server.
 * Version: 1.0.0
 * Author: Abdulajeej Mudakavi
 * License: GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'phpmailer_init',
	static function ( $phpmailer ) {
		if ( ! defined( 'CORVANE_SMTP_HOST' ) ) {
			return; // Not configured (e.g. imported into LocalWP, which has its own mail catcher).
		}
		$phpmailer->isSMTP();
		$phpmailer->Host     = CORVANE_SMTP_HOST;
		$phpmailer->Port     = 1025;
		$phpmailer->SMTPAuth = false;
	}
);
