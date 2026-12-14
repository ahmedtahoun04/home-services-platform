<?php

namespace Tests\Feature;

use App\Models\ProviderApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProviderApplicationTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role = User::ROLE_CUSTOMER): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => $role])->save();

        return $user;
    }

    private function payload(): array
    {
        return [
            'phone' => '+90 555 111 2233',
            'service_category' => 'Plumbing',
            'experience_years' => 5,
            'district' => 'Şişli',
            'bio' => 'Experienced plumbing professional serving homes across Istanbul.',
        ];
    }

    public function test_guest_cannot_open_provider_application(): void
    {
        $this->get(route('provider-application.create'))->assertRedirect(route('login'));
    }

    public function test_customer_can_submit_provider_application(): void
    {
        $customer = $this->makeUser();

        $this->actingAs($customer)
            ->post(route('provider-application.store'), $this->payload())
            ->assertRedirect(route('provider-application.create'));

        $this->assertDatabaseHas('provider_applications', [
            'user_id' => $customer->id,
            'service_category' => 'Plumbing',
            'status' => ProviderApplication::STATUS_PENDING,
        ]);
    }

    public function test_admin_can_review_provider_application(): void
    {
        $customer = $this->makeUser();
        $admin = $this->makeUser(User::ROLE_ADMIN);
        $application = ProviderApplication::create(array_merge(
            $this->payload(),
            ['user_id' => $customer->id]
        ));

        $this->actingAs($admin)
            ->patch(route('admin.providers.update', $application), ['status' => 'approved'])
            ->assertRedirect();

        $this->assertDatabaseHas('provider_applications', [
            'id' => $application->id,
            'status' => ProviderApplication::STATUS_APPROVED,
            'reviewed_by' => $admin->id,
        ]);
    }

    public function test_customer_cannot_review_provider_applications(): void
    {
        $customer = $this->makeUser();
        $applicant = $this->makeUser();
        $application = ProviderApplication::create(array_merge(
            $this->payload(),
            ['user_id' => $applicant->id]
        ));

        $this->actingAs($customer)
            ->patch(route('admin.providers.update', $application), ['status' => 'approved'])
            ->assertForbidden();
    }
}
