<?php
/**
 * Creates (or updates) the "Project enquiry" Contact Form 7 form and prints its ID.
 * Run with: wp eval-file /scripts/cf7-form.php
 */

if ( ! class_exists( 'WPCF7_ContactForm' ) ) {
	fwrite( STDERR, "Contact Form 7 is not active.\n" );
	exit( 1 );
}

$form_markup = <<<'FORM'
<p><label for="cv-name">Your name</label>
[text* your-name id:cv-name autocomplete:name placeholder "Jane Doe"]</p>

<p><label for="cv-email">Email address</label>
[email* your-email id:cv-email autocomplete:email placeholder "you@company.com"]</p>

<p><label for="cv-company">Company (optional)</label>
[text your-company id:cv-company autocomplete:organization]</p>

<p><label for="cv-service">What do you need help with?</label>
[select* your-service id:cv-service first_as_label "Choose a service" "Website design" "WordPress development" "WooCommerce store" "Speed & SEO" "Care plan" "Something else"]</p>

<p><label for="cv-message">Tell us about your project</label>
[textarea* your-message id:cv-message x5 minlength:20 placeholder "Goals, timeline, anything we should know"]</p>

<p>[submit "Send enquiry"]</p>
FORM;

$mail = array(
	'active'             => true,
	'subject'            => '[Corvane] New enquiry from [your-name]',
	'sender'             => 'Corvane Website <wordpress@corvane.example>',
	'recipient'          => 'hello@corvane.example',
	'body'               => "Name: [your-name]\nEmail: [your-email]\nCompany: [your-company]\nService: [your-service]\n\n[your-message]\n\n--\nSent from the contact form on [_site_title] ([_site_url])",
	'additional_headers' => 'Reply-To: [your-email]',
	'attachments'        => '',
	'use_html'           => false,
	'exclude_blank'      => false,
);

$existing = get_posts(
	array(
		'post_type'   => 'wpcf7_contact_form',
		'title'       => 'Project enquiry',
		'numberposts' => 1,
		'post_status' => 'any',
	)
);

$form = $existing ? WPCF7_ContactForm::get_instance( $existing[0]->ID ) : WPCF7_ContactForm::get_template();
$form->set_title( 'Project enquiry' );
$form->set_properties(
	array(
		'form' => $form_markup,
		'mail' => $mail,
	)
);
$form->save();

// Remove the default form CF7 creates on activation, so the admin stays tidy.
foreach ( get_posts( array( 'post_type' => 'wpcf7_contact_form', 'title' => 'Contact form 1', 'numberposts' => -1 ) ) as $default ) {
	wp_delete_post( $default->ID, true );
}

echo $form->id();
