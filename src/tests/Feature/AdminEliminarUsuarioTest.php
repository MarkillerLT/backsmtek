<?php

namespace Tests\Feature;

use App\Models\Cotizacion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminEliminarUsuarioTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $admin = User::factory()->create();
        $admin->rol = 'admin';
        $admin->save();

        return $admin;
    }

    public function test_admin_puede_eliminar_un_usuario(): void
    {
        $admin = $this->admin();
        $bot = User::factory()->unverified()->create();

        $this->actingAs($admin)
            ->delete(route('admin.usuarios.destroy', $bot))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id' => $bot->id]);
    }

    public function test_las_cotizaciones_del_usuario_se_conservan(): void
    {
        $admin = $this->admin();
        $usuario = User::factory()->create();
        $cotizacion = Cotizacion::create([
            'user_id'   => $usuario->id,
            'nombre'    => 'Cliente',
            'correo'    => 'cliente@example.com',
            'telefono'  => '0000000000',
            'asunto'    => 'Prueba',
            'mensaje'   => 'Prueba',
            'localidad' => 'Toluca',
            'estado'    => 'pendiente',
        ]);

        $this->actingAs($admin)->delete(route('admin.usuarios.destroy', $usuario));

        $this->assertDatabaseHas('cotizaciones', ['id' => $cotizacion->id, 'user_id' => null]);
    }

    public function test_admin_no_puede_eliminarse_a_si_mismo(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->delete(route('admin.usuarios.destroy', $admin))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_no_se_puede_eliminar_a_otro_admin(): void
    {
        $admin = $this->admin();
        $otroAdmin = $this->admin();

        $this->actingAs($admin)
            ->delete(route('admin.usuarios.destroy', $otroAdmin))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $otroAdmin->id]);
    }

    public function test_usuario_normal_no_puede_eliminar_usuarios(): void
    {
        $usuario = User::factory()->create();
        $otro = User::factory()->create();

        $this->actingAs($usuario)->delete(route('admin.usuarios.destroy', $otro));

        $this->assertDatabaseHas('users', ['id' => $otro->id]);
    }

    public function test_listado_muestra_boton_eliminar(): void
    {
        $admin = $this->admin();
        User::factory()->unverified()->create(['name' => 'Bot Fantasma']);

        $this->actingAs($admin)
            ->get(route('admin.usuarios.index'))
            ->assertOk()
            ->assertSee('Bot Fantasma')
            ->assertSee('¿Eliminar usuario?');
    }
}
