<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RolesPanelTest extends TestCase
{
    use RefreshDatabase;

    private function conRol(?string $rol): User
    {
        $user = User::factory()->create();
        $user->rol = $rol;
        $user->save();

        return $user;
    }

    /** Sección => URL de su listado */
    private const SECCIONES = [
        'productos'     => '/admin/productos',
        'cotizaciones'  => '/admin/cotizaciones',
        'postulaciones' => '/admin/postulaciones',
        'usuarios'      => '/admin/usuarios',
    ];

    public static function permisos(): array
    {
        return [
            'admin'  => ['admin',  ['productos', 'cotizaciones', 'postulaciones', 'usuarios']],
            'ventas' => ['ventas', ['productos', 'cotizaciones']],
            'rrhh'   => ['rrhh',   ['postulaciones', 'usuarios']],
        ];
    }

    #[DataProvider('permisos')]
    public function test_cada_rol_solo_entra_a_sus_secciones(string $rol, array $permitidas): void
    {
        $user = $this->conRol($rol);

        $this->actingAs($user)->get('/admin')->assertOk();
        $this->actingAs($user)->get('/admin/perfil')->assertOk();

        foreach (self::SECCIONES as $seccion => $url) {
            $respuesta = $this->actingAs($user)->get($url);

            in_array($seccion, $permitidas, true)
                ? $respuesta->assertOk()
                : $respuesta->assertForbidden();
        }
    }

    #[DataProvider('permisos')]
    public function test_el_sidebar_solo_muestra_sus_secciones(string $rol, array $permitidas): void
    {
        $html = $this->actingAs($this->conRol($rol))->get('/admin')->assertOk()->getContent();

        foreach (array_keys(self::SECCIONES) as $seccion) {
            $enlace = 'href="'.route("admin.$seccion.index").'"';

            in_array($seccion, $permitidas, true)
                ? $this->assertStringContainsString($enlace, $html, "$rol debería ver $seccion")
                : $this->assertStringNotContainsString($enlace, $html, "$rol no debería ver $seccion");
        }
    }

    public function test_usuario_externo_no_entra_al_panel(): void
    {
        $this->actingAs($this->conRol(null))->get('/admin')->assertRedirect('/');
    }

    public function test_trabajadores_inician_sesion_en_el_panel_y_clientes_en_su_dashboard(): void
    {
        foreach (['admin', 'ventas', 'rrhh'] as $rol) {
            $user = $this->conRol($rol);
            $this->post('/login', ['email' => $user->email, 'password' => 'password'])
                ->assertRedirect(route('admin.index'));
            $this->post('/logout');
        }

        $cliente = $this->conRol(null);
        $this->post('/login', ['email' => $cliente->email, 'password' => 'password'])
            ->assertRedirect(route('dashboard'));
    }

    public function test_solo_admin_cambia_roles(): void
    {
        $objetivo = $this->conRol(null);

        foreach (['ventas', 'rrhh'] as $rol) {
            $this->actingAs($this->conRol($rol))
                ->patch(route('admin.usuarios.rol', $objetivo), ['rol' => 'admin'])
                ->assertForbidden();
        }
        $this->assertNull($objetivo->fresh()->rol);

        foreach (['ventas', 'rrhh', 'admin', 'usuario'] as $nuevo) {
            $this->actingAs($this->conRol('admin'))
                ->patch(route('admin.usuarios.rol', $objetivo), ['rol' => $nuevo])
                ->assertSessionHas('success');
            $this->assertSame($nuevo === 'usuario' ? null : $nuevo, $objetivo->fresh()->rol);
        }
    }

    public function test_rol_invalido_se_rechaza(): void
    {
        $objetivo = $this->conRol(null);

        $this->actingAs($this->conRol('admin'))
            ->patch(route('admin.usuarios.rol', $objetivo), ['rol' => 'superadmin'])
            ->assertSessionHasErrors('rol');

        $this->assertNull($objetivo->fresh()->rol);
    }

    public function test_rrhh_elimina_clientes_pero_no_trabajadores(): void
    {
        $rrhh = $this->conRol('rrhh');
        $bot = $this->conRol(null);
        $vendedor = $this->conRol('ventas');

        $this->actingAs($rrhh)->delete(route('admin.usuarios.destroy', $bot))->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $bot->id]);

        $this->actingAs($rrhh)->delete(route('admin.usuarios.destroy', $vendedor))->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $vendedor->id]);
    }

    public function test_ventas_no_puede_eliminar_usuarios(): void
    {
        $bot = $this->conRol(null);

        $this->actingAs($this->conRol('ventas'))
            ->delete(route('admin.usuarios.destroy', $bot))
            ->assertForbidden();

        $this->assertDatabaseHas('users', ['id' => $bot->id]);
    }

    public function test_rrhh_no_ve_selector_de_roles_y_admin_si(): void
    {
        $this->conRol(null);

        $this->actingAs($this->conRol('rrhh'))->get('/admin/usuarios')
            ->assertOk()->assertDontSee('class="select-rol"', false);

        $this->actingAs($this->conRol('admin'))->get('/admin/usuarios')
            ->assertOk()->assertSee('class="select-rol"', false);
    }
}
