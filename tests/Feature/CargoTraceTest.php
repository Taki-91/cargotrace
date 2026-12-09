<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;

class CargoTraceTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $customer;
    private User $otherCustomer;
    private Carrier $carrier;
    private Location $origin;
    private Location $destination;
    private Shipment $shipment;

    protected function setUp(): void
    {
        parent::setUp();

        Notification::fake();

        $this->admin = User::factory()->create([
            'role' => 'administrator',
        ]);

        $this->customer = User::factory()->create([
            'role' => 'customer',
        ]);

        $this->otherCustomer = User::factory()->create([
            'role' => 'customer',
        ]);

        $this->carrier = Carrier::create([
            'name' => 'DHL Express',
            'code' => 'DHL',
            'service_type' => 'air',
            'is_active' => true,
        ]);

        $this->origin = Location::create([
            'name' => 'Jakarta Hub',
            'city' => 'Jakarta',
            'country' => 'Indonesia',
        ]);

        $this->destination = Location::create([
            'name' => 'Berlin Hub',
            'city' => 'Berlin',
            'country' => 'Germany',
        ]);

        $this->shipment = $this->createShipment();
    }

    private function createShipment(array $overrides = []): Shipment
    {
        return Shipment::create(array_merge([
            'tracking_number' => 'CT-' . strtoupper(uniqid()),
            'user_id' => $this->customer->id,
            'carrier_id' => $this->carrier->id,
            'origin_location_id' => $this->origin->id,
            'destination_location_id' => $this->destination->id,
            'recipient_name' => 'Test Recipient',
            'recipient_phone' => '08123456789',
            'recipient_address' => 'Berlin, Germany',
            'status' => 'CREATED',
            'shipping_cost' => 100000,
            'currency_code' => 'IDR',
            'weight' => 2.5,
        ], $overrides));
    }

    private function shipmentPayload(): array
    {
        return [
            'user_id' => $this->customer->id,
            'carrier_id' => $this->carrier->id,
            'origin_location_id' => $this->origin->id,
            'destination_location_id' => $this->destination->id,
            'recipient_name' => 'New Recipient',
            'recipient_phone' => '08123456789',
            'recipient_address' => 'Berlin, Germany',
            'weight' => 3,
            'shipping_cost' => 150000,
            'currency_code' => 'IDR',
        ];
    }

    public function test_customer_can_only_see_own_shipments(): void
    {
        $this->createShipment([
            'user_id' => $this->otherCustomer->id,
        ]);

        $this->actingAs($this->customer, 'sanctum')
            ->getJson('/api/shipments')
            ->assertOk()
            ->assertJsonCount(1, 'data');
    }

    public function test_customer_cannot_view_another_customers_shipment(): void
    {
        $shipment = $this->createShipment([
            'user_id' => $this->otherCustomer->id,
        ]);

        $this->actingAs($this->customer, 'sanctum')
            ->getJson("/api/shipments/{$shipment->id}")
            ->assertForbidden();
    }

    public function test_admin_can_create_shipment(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/shipments', $this->shipmentPayload())
            ->assertCreated()
            ->assertJsonPath('message', 'Shipment created successfully.');

        $this->assertDatabaseHas('shipments', [
            'recipient_name' => 'New Recipient',
        ]);
    }

    public function test_shipment_creation_rejects_invalid_data(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->postJson('/api/shipments', [])
            ->assertUnprocessable();
    }

    public function test_admin_can_update_shipment(): void
    {
        $payload = $this->shipmentPayload();

        $this->actingAs($this->admin, 'sanctum')
            ->putJson("/api/shipments/{$this->shipment->id}", $payload)
            ->assertOk()
            ->assertJsonPath('message', 'Shipment updated successfully.');

        $this->assertDatabaseHas('shipments', [
            'id' => $this->shipment->id,
            'recipient_name' => 'New Recipient',
        ]);
    }

    public function test_admin_can_delete_shipment(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->deleteJson("/api/shipments/{$this->shipment->id}")
            ->assertOk();

        $this->assertDatabaseMissing('shipments', [
            'id' => $this->shipment->id,
        ]);
    }

    public function test_customer_can_view_own_tracking_history(): void
    {
        $this->actingAs($this->customer, 'sanctum')
            ->getJson("/api/shipments/{$this->shipment->id}/tracking")
            ->assertOk();
    }

    public function test_shipment_status_can_be_updated(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/shipments/{$this->shipment->id}/tracking", [
                'status' => 'BOOKED',
                'location_id' => $this->origin->id,
                'description' => 'Shipment booked.',
            ])
            ->assertOk()
            ->assertJsonPath('shipment.new_status', 'BOOKED');

        $this->assertDatabaseHas('shipments', [
            'id' => $this->shipment->id,
            'status' => 'BOOKED',
        ]);
    }

    public function test_invalid_status_transition_is_rejected(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/shipments/{$this->shipment->id}/tracking", [
                'status' => 'DELIVERED',
                'location_id' => $this->origin->id,
                'description' => 'Invalid transition.',
            ])
            ->assertUnprocessable();
    }

    public function test_admin_can_create_shipment_exception(): void
    {
        $this->actingAs($this->admin, 'sanctum')
            ->postJson("/api/shipments/{$this->shipment->id}/exceptions", [
                'exception_type' => 'CUSTOMS_DELAY',
                'description' => 'Shipment delayed at customs.',
                'severity' => 'MEDIUM',
            ])
            ->assertCreated();

        $this->assertDatabaseHas('shipment_exceptions', [
            'shipment_id' => $this->shipment->id,
            'exception_type' => 'CUSTOMS_DELAY',
        ]);
    }

    public function test_exception_status_can_be_updated(): void
    {
        $exception = ShipmentException::create([
            'shipment_id' => $this->shipment->id,
            'exception_type' => 'CUSTOMS_DELAY',
            'description' => 'Customs inspection.',
            'severity' => 'MEDIUM',
            'status' => 'OPEN',
            'reported_at' => now(),
        ]);

        $this->actingAs($this->admin, 'sanctum')
            ->patchJson("/api/exceptions/{$exception->id}", [
                'status' => 'RESOLVED',
            ])
            ->assertOk()
            ->assertJsonPath(
                'message',
                'Exception status updated successfully.'
            );

        $this->assertDatabaseHas('shipment_exceptions', [
            'id' => $exception->id,
            'status' => 'RESOLVED',
        ]);
    }

    public function test_invalid_exception_status_is_rejected(): void
    {
        $exception = ShipmentException::create([
            'shipment_id' => $this->shipment->id,
            'exception_type' => 'CUSTOMS_DELAY',
            'description' => 'Customs inspection.',
            'severity' => 'MEDIUM',
            'status' => 'OPEN',
            'reported_at' => now(),
        ]);

        $this->actingAs($this->admin, 'sanctum')
            ->patchJson("/api/exceptions/{$exception->id}", [
                'status' => 'INVALID',
            ])
            ->assertUnprocessable();
    }

    public function test_customer_cannot_create_carrier(): void
    {
        $this->actingAs($this->customer, 'sanctum')
            ->postJson('/api/carriers', [
                'name' => 'Unauthorized Carrier',
                'code' => 'UNAUTH',
            ])
            ->assertForbidden();
    }

    public function test_guest_cannot_access_shipments_api(): void
    {
        $this->getJson('/api/shipments')
            ->assertUnauthorized();
    }

    public function test_customer_cannot_view_another_customers_exceptions(): void
    {
        $shipment = $this->createShipment([
            'user_id' => $this->otherCustomer->id,
        ]);

        $this->actingAs($this->customer, 'sanctum')
            ->getJson("/api/shipments/{$shipment->id}/exceptions")
            ->assertForbidden();
    }
}
