<?php

namespace Tests\Feature;

use App\Models\ProviderApplication;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProviderDirectoryTest extends TestCase
{
    use RefreshDatabase;

    private function providerApplication(string $status = ProviderApplication::STATUS_APPROVED): ProviderApplication
    {
        $user = User::factory()->create();

        return ProviderApplication::create([
            'user_id' => $user->id,
            'phone' => '+90 555 111 2233',
            'service_category' => 'Plumbing',
            'experience_years' => 5,
            'district' => 'Şişli',
            'bio' => 'Experienced plumbing professional serving homes across Istanbul.',
            'status' => $status,
        ]);
    }

    public function test_public_directory_only_lists_approved_providers(): void
    {
        $approved = $this->providerApplication();
        $this->providerApplication(ProviderApplication::STATUS_PENDING);

        $this->get(route('providers.index'))
            ->assertOk()
            ->assertSee($approved->user->name);
    }

    public function test_pending_provider_profile_is_not_public(): void
    {
        $pending = $this->providerApplication(ProviderApplication::STATUS_PENDING);

        $this->get(route('providers.show', $pending))->assertNotFound();
    }

    public function test_approved_provider_profile_shows_active_services_in_its_category(): void
    {
        $provider = $this->providerApplication();

        $service = Service::create([
            'name' => 'Pipe Repair',
            'category' => 'Plumbing',
            'description' => 'Repair leaking pipes and fixtures.',
            'price' => 75,
            'rating' => 4.8,
            'is_active' => true,
        ]);

        $provider->services()->attach($service);

        $this->get(route('providers.show', $provider))
            ->assertOk()
            ->assertSee($provider->user->name)
            ->assertSee($service->name);
    }

    public function test_admin_can_assign_active_category_services_to_an_approved_provider(): void
    {
        $provider = $this->providerApplication();
        $service = Service::create([
            'name' => 'Tap Installation',
            'category' => 'Plumbing',
            'description' => 'Install and replace taps.',
            'price' => 55,
            'rating' => 4.5,
            'is_active' => true,
        ]);

        $admin = User::factory()->create();
        $admin->forceFill(['role' => User::ROLE_ADMIN])->save();

        $this->actingAs($admin)
            ->put(route('admin.providers.services', $provider), ['service_ids' => [$service->id]])
            ->assertRedirect();

        $this->assertDatabaseHas('provider_application_service', [
            'provider_application_id' => $provider->id,
            'service_id' => $service->id,
        ]);
    }

    public function test_customer_cannot_assign_provider_services(): void
    {
        $provider = $this->providerApplication();
        $service = Service::create([
            'name' => 'Tap Installation',
            'category' => 'Plumbing',
            'description' => 'Install and replace taps.',
            'price' => 55,
            'rating' => 4.5,
            'is_active' => true,
        ]);

        $customer = User::factory()->create();
        $customer->forceFill(['role' => User::ROLE_CUSTOMER])->save();

        $this->actingAs($customer)
            ->put(route('admin.providers.services', $provider), ['service_ids' => [$service->id]])
            ->assertForbidden();
    }

}
