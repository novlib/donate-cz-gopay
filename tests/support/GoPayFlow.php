<?php
/**
 * Configured GoPay gateway over the Donate CZ test flow.
 *
 * @package DonateCZ
 */

declare(strict_types=1);

namespace DonateCZ\GoPay\Tests\Support;

use DonateCZ\Domain\Mode;
use DonateCZ\Tests\Support\DonationFlow;
use DonateCZ\GoPay\GoPayGateway;

/**
 * Replaces DonationFlow::with_gopay() of Donate CZ 1.0.7.
 */
final class GoPayFlow {

	public const GOID = '8123456789';

	/**
	 * Registers a configured GoPay gateway and routes cards and bank buttons to it.
	 *
	 * @param DonationFlow $f    Flow.
	 * @param Mode         $mode Gateway mode.
	 */
	public static function with_gopay( DonationFlow $f, Mode $mode = Mode::Test ): GoPayGateway {
		$names = GoPayGateway::secret_names( $mode );
		$f->settings->set_secret( $names['goid'], self::GOID );
		$f->settings->set_secret( $names['client_id'], 'gopay-client' );
		$f->settings->set_secret( $names['client_secret'], 'gopay-' . 'secret' );
		$settings = $f->settings;
		return $f->with_gateway( new GoPayGateway( $f->http, $f->token_cache, $mode, static fn( string $name ): string => $settings->get_secret( $name ), static fn(): int => DonationFlow::NOW ), array( 'card', 'bank_button' ) );
	}
}
