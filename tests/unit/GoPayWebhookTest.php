<?php
/**
 * GoPay notifies with GET (spec 23.1: forged notification, the state is
 * always queried).
 *
 * @package DonateCZ
 */

declare(strict_types=1);

namespace DonateCZ\GoPay\Tests;

use DonateCZ\Rest\WebhookController;
use DonateCZ\Tests\Support\DonationFlow;
use DonateCZ\GoPay\Tests\Support\GoPayFlow;
use DonateCZ\Tests\Support\WpTestCase;

final class GoPayWebhookTest extends WpTestCase {

	private DonationFlow $f;
	private WebhookController $webhooks;

	protected function setUp(): void {
		parent::setUp();
		$this->f        = new DonationFlow();
		$this->webhooks = new WebhookController( $this->f->gateways, $this->f->processor, $this->f->logger, $this->f->limiter, static fn(): string => str_repeat( 'b', 64 ), static fn(): int => DonationFlow::NOW );
	}

	public function test_gopay_get_notification_is_checked_by_a_status_query(): void {
		GoPayFlow::with_gopay( $this->f );
		$this->f->http->reply(
			array(
				'access_token' => 'tok',
				'expires_in'   => 1800,
			)
		);
		$this->f->http->reply( array( 'errors' => array( array( 'error_name' => 'PAYMENT_NOT_FOUND' ) ) ), 404 );
		$request = new \WP_REST_Request( 'GET', '/donate-cz/v1/webhook/gopay' );
		$request->set_param( 'gateway', 'gopay' );
		$request->set_param( 'id', '3000006529' );
		$this->assertSame( 400, $this->webhooks->handle( $request )->get_status(), 'No content type needed for GET; unknown payment refused.' );
		$this->assertSame( 'GET', end( $this->f->http->requests )['method'] );

		// A GET with a body still needs a JSON or form content type.
		$request->set_body( 'x' );
		$this->assertSame( 415, $this->webhooks->handle( $request )->get_status() );
	}
}
