<?php
/**
 * Mail récapitulatif envoyé au client après une commande (bloc « Commande »).
 * Mise en page en tableaux et styles en ligne : c'est ce que les messageries (Gmail, Outlook, Apple Mail) affichent de façon fiable.
 *
 * $args : name, people [ { label, formula, price, dishes { service => plat } } ], total, notes, note, site, phone, email, address
 */

defined( 'ABSPATH' ) || exit;

$name		= isset($args['name']) ? $args['name'] : '';
$people		= isset($args['people']) ? $args['people'] : array();
$total		= isset($args['total']) ? $args['total'] : '';
$notes		= isset($args['notes']) ? $args['notes'] : '';
$note		= isset($args['note']) ? $args['note'] : '';
$site		= isset($args['site']) ? $args['site'] : '';
$phone		= isset($args['phone']) ? $args['phone'] : '';
$mail		= isset($args['email']) ? $args['email'] : '';
$address	= isset($args['address']) ? trim(wp_strip_all_tags(str_ireplace(array('<br>', '<br/>', '<br />'), "\n", $args['address']))) : '';
$knife		= get_template_directory_uri() . '/library/img/signature/logo-the-french-pantry.png';

// Couleurs de la charte
$navy		= '#003058';
$ink		= '#182743';
$yellow		= '#EDBE5A';
$cream		= '#FDF8EF';
$muted		= '#5B6B80';
$font		= "Arial, Helvetica, sans-serif";
$display	= "Barbaro, 'Arial Narrow', Arial, sans-serif";

?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="color-scheme" content="light">
	<title><?php echo esc_html('Your order — ' . $site); ?></title>
</head>
<body style="margin:0; padding:0; background:<?php echo $cream; ?>;">
	<!-- Aperçu affiché dans la boîte de réception -->
	<div style="display:none; max-height:0; overflow:hidden; opacity:0;">
		Thank you <?php echo esc_html($name); ?>, here is your order: <?php echo esc_html($total); ?>.
	</div>

	<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:<?php echo $cream; ?>;">
		<tr>
			<td align="center" style="padding:32px 16px;">

				<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:600px; background:#ffffff; border-radius:10px; overflow:hidden;">

					<!-- En-tête -->
					<tr>
						<td align="center" style="background:<?php echo $navy; ?>; padding:28px 32px; font-family:<?php echo $font; ?>; font-size:14px; font-weight:bold; letter-spacing:4px; text-transform:uppercase; color:#ffffff;">
							<?php echo esc_html($site); ?>
						</td>
					</tr>
					<tr>
						<td style="height:4px; line-height:4px; font-size:0; background:<?php echo $yellow; ?>;">&nbsp;</td>
					</tr>

					<!-- Remerciement -->
					<tr>
						<td align="center" style="padding:44px 40px 8px 40px;">
							<h1 style="margin:0; font-family:<?php echo $display; ?>; font-size:34px; line-height:1.1; font-weight:bold; text-transform:uppercase; color:<?php echo $navy; ?>;">
								Thank you, <?php echo esc_html($name); ?>!
							</h1>
						</td>
					</tr>
					<tr>
						<td align="center" style="padding:12px 48px 0 48px; font-family:<?php echo $font; ?>; font-size:16px; line-height:1.6; color:<?php echo $ink; ?>;">
							Your order is in. Here is your summary &mdash; we will confirm it shortly.
						</td>
					</tr>
					<tr>
						<td align="center" style="padding:28px 40px 8px 40px;">
							<img src="<?php echo esc_url($knife); ?>" width="160" height="22" alt="" style="display:block; width:160px; height:auto; border:0;">
						</td>
					</tr>

					<!-- Commande -->
					<tr>
						<td style="padding:24px 40px 0 40px;">
							<p style="margin:0 0 12px 0; font-family:<?php echo $font; ?>; font-size:13px; font-weight:bold; letter-spacing:2px; text-transform:uppercase; color:<?php echo $navy; ?>;">Your order</p>

							<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-top:2px solid <?php echo $yellow; ?>;">
								<?php foreach ( $people as $person ) : ?>
									<tr>
										<td style="padding:18px 0 4px 0; font-family:<?php echo $font; ?>; font-size:16px; font-weight:bold; color:<?php echo $navy; ?>;">
											<?php echo esc_html($person['label']); ?>
											<span style="font-weight:normal; color:<?php echo $muted; ?>;">&nbsp;&middot;&nbsp;<?php echo esc_html($person['formula']); ?></span>
										</td>
										<td align="right" valign="bottom" style="padding:18px 0 4px 0; font-family:<?php echo $font; ?>; font-size:16px; font-weight:bold; color:<?php echo $navy; ?>; white-space:nowrap;">
											<?php echo esc_html($person['price']); ?>
										</td>
									</tr>
									<?php foreach ( $person['dishes'] as $course => $dish ) : ?>
										<tr>
											<td colspan="2" style="padding:2px 0; font-family:<?php echo $font; ?>; font-size:15px; line-height:1.5; color:<?php echo $ink; ?>;">
												<span style="display:inline-block; min-width:90px; color:<?php echo $muted; ?>;"><?php echo esc_html($course); ?></span>
												<?php echo esc_html($dish); ?>
											</td>
										</tr>
									<?php endforeach; ?>
									<tr>
										<td colspan="2" style="padding-top:16px; border-bottom:1px dashed #C9D1DC; font-size:0; line-height:0;">&nbsp;</td>
									</tr>
								<?php endforeach; ?>

								<!-- Total -->
								<tr>
									<td style="padding:20px 0 0 0; font-family:<?php echo $font; ?>; font-size:16px; font-weight:bold; color:<?php echo $navy; ?>;">
										Total
									</td>
									<td align="right" style="padding:20px 0 0 0; font-family:<?php echo $display; ?>; font-size:36px; line-height:1; font-weight:bold; color:<?php echo $navy; ?>; white-space:nowrap;">
										<?php echo esc_html($total); ?>
									</td>
								</tr>
								<?php if($note): ?>
									<tr>
										<td colspan="2" style="padding:10px 0 0 0; font-family:<?php echo $font; ?>; font-size:14px; line-height:1.5; color:<?php echo $muted; ?>;">
											<?php echo esc_html($note); ?>
										</td>
									</tr>
								<?php endif; ?>
							</table>
						</td>
					</tr>

					<?php if($notes): ?>
						<!-- Notes du client -->
						<tr>
							<td style="padding:28px 40px 0 40px;">
								<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:<?php echo $cream; ?>; border-radius:5px;">
									<tr>
										<td style="padding:16px 20px; font-family:<?php echo $font; ?>; font-size:15px; line-height:1.6; color:<?php echo $ink; ?>;">
											<strong style="color:<?php echo $navy; ?>;">Your notes</strong><br>
											<?php echo nl2br(esc_html($notes)); ?>
										</td>
									</tr>
								</table>
							</td>
						</tr>
					<?php endif; ?>

					<!-- Contact -->
					<tr>
						<td align="center" style="padding:36px 40px 40px 40px; font-family:<?php echo $font; ?>; font-size:15px; line-height:1.6; color:<?php echo $ink; ?>;">
							Need to change something? Just reply to this email<?php echo $phone ? ' or call us at <a href="' . esc_url('tel:' . preg_replace('/[^0-9+]/', '', $phone)) . '" style="color:' . $navy . '; font-weight:bold; text-decoration:underline;">' . esc_html($phone) . '</a>' : ''; ?>.
							<br><br>
							See you soon,<br>
							<strong style="color:<?php echo $navy; ?>;"><?php echo esc_html($site); ?></strong>
						</td>
					</tr>

					<!-- Pied -->
					<tr>
						<td align="center" style="background:<?php echo $navy; ?>; padding:22px 32px; font-family:<?php echo $font; ?>; font-size:13px; line-height:1.6; color:#ffffff;">
							<?php if($address): ?>
								<?php echo nl2br(esc_html($address)); ?><br>
							<?php endif; ?>
							<?php if($mail): ?>
								<a href="<?php echo esc_url('mailto:' . $mail); ?>" style="color:<?php echo $yellow; ?>; text-decoration:none;"><?php echo esc_html($mail); ?></a>
							<?php endif; ?>
						</td>
					</tr>
				</table>

			</td>
		</tr>
	</table>
</body>
</html>
