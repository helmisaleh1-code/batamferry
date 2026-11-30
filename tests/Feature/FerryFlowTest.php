<?php
namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FerryFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_complete_demo_booking(): void
    {
        $this->get('/')->assertOk()->assertSee('Cari tiket');
        $this->get(route('search',['route'=>'bc-hf','date'=>now()->toDateString(),'count'=>2]))->assertOk()->assertSee('OceanLink Demo');
        $this->get('/trip/1')->assertOk();
        $this->get('/passengers/1')->assertOk();
        $this->post('/checkout',['trip_id'=>'1','passengers'=>['Demo A','Demo B'],'consent'=>1])->assertRedirect('/checkout');
        $this->get('/checkout')->assertOk()->assertSee('Rp700.000');
        $token=session('ferry.draft.token');
        $response=$this->post('/confirm',['token'=>$token,'payment'=>'simulation']);
        $response->assertRedirect();
        $code=array_key_first(session('ferry.bookings'));
        $this->get('/success/'.$code)->assertOk();
        $this->get('/ticket/'.$code)->assertOk()->assertSee('TIDAK BERLAKU UNTUK NAIK KAPAL');
        $this->get('/history')->assertOk()->assertSee($code);
        $this->get('/ticket/unknown')->assertNotFound();
    }

    public function test_register_demo_account(): void
    {
        $this->post('/register',['name'=>'Demo','email'=>'demo@example.test','password'=>'demo-only-1234','password_confirmation'=>'demo-only-1234'])->assertRedirect('/');
        $this->assertAuthenticated();
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }
}
