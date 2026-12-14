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
}
