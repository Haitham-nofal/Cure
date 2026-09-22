<?php

namespace Tests\Unit;

use App\Models\User;
use App\Services\GetUserService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
 

class GetUserAuthDataTest extends TestCase
{
    use RefreshDatabase;

    /* @test */
    public function test_get_user_authenticated(): void
    {
        $user = User::factory()->create(['password' => 'Password123!']);


        $this->actingAs($user, 'api')
            ->getJson("api/user/notifications")
            ->assertOk();

        $service = new GetUserService();

        $result = $service->authUser($user);

        $this->assertEquals($user->id, $result->id);
    }
public function test_user_cannot_access_another_user_data(): void
{
    $user1 = User::factory()->create(['password' => 'Password123!']);
    $user2 = User::factory()->create(['password' => 'Password123!']);
    $this->actingAs($user1, 'api');
    $service = new GetUserService();
    $exception = rescue(fn() => $service->authUser($user2), fn($e) => $e); 
    $this->assertInstanceOf(\Exception::class, $exception);

    $this->assertEquals('You are not authorized to perform this action.', $exception->getMessage());

}
 


}
