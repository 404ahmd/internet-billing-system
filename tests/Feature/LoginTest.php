<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;

use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // // ROUTE DEFINITION
        // Route::get('/dashboard/admin', fn() => 'admin')->name('dashboard.admin');
        // Route::get('/operator/dashboard', fn() => 'operator')->name('operator.dashboard');
        // Route::get('/finance/dashboard', fn() => 'finance')->name('finance.dashboard');

        // // POST METHOD FOR LOGIN
        // Route::post('/login', function(Request $request){
        //     return app(\App\Http\Controllers\AuthController::class)->login($request);
        // })->name('login');
    }

    // protected function createUserWithRole(string $role): User{
    //     return User::factory()->create([
    //         'password' => Hash::make('secret'),
    //         'role' => $role
    //     ]);
    // }

    public function admin_can_view_login_form(){
        $response = $this->get('/login');
        $response->assertSuccessful();
        $response->assertViewIs('auth/login');
    }

    public function test_operator_redirect_to_operator_dashboard(){
        $operator = User::factory()->create([
            'email' => 'operator@example.com',
            'password' => bcrypt('Password123'),
            'role' => 'operator'
        ]);

        $response = $this->post('/login', [
            'email' => 'operator@example.com',
            'password' => 'Password123'
        ]);

        if ($response->status()===500) {
            dd($response->getContent());
        }

        $response->assertStatus(302);
        $response->assertRedirect('/operator/dashboard');
        $this->assertAuthenticatedAs($operator);
    }

     public function test_admin_redirect_to_admin_dashboard(){
        $administrator = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => bcrypt('Password123'),
            'role' => 'administrator'
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'Password123'
        ]);

        if ($response->status()===500) {
            dd($response->getContent());
        }

        $response->assertStatus(302);
        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($administrator);
    }

     public function test_finance_redirect_to_finance_dashboard(){
        $finance = User::factory()->create([
            'email' => 'finance@example.com',
            'password' => bcrypt('Password123'),
            'role' => 'finance'
        ]);

        $response = $this->post('/login', [
            'email' => 'finance@example.com',
            'password' => 'Password123'
        ]);

        if ($response->status()===500) {
            dd($response->getContent());
        }

        $response->assertStatus(302);
        $response->assertRedirect('/finance/dashboard');
        $this->assertAuthenticatedAs($finance);
    }

    public function user_failed_login_with_wrong_password(){
        $administrator = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => bcrypt('Password123'),
            'role' => 'administrator'
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'asal-asalan'
        ]);

        $response->assertSessionHas('error', 'Email dan password tidak cocok');
        $response->assertStatus(302);
        $this->assertGuest();
    }

    public function user_logout_success(){
        $user = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => bcrypt('Password123'),
            'role' => 'administrator'
        ]);

        $this->actingAs($user);

        $this->assertAuthenticatedAs($user);

        $response = $this->post('/logout');

        $response->assertRedirect('/');

        $this->assertGuest();
    }

}
