<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\Roles;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Cambio de estado (activo/inactivo) de las cuentas desde el panel de
 * administración y filtrado del listado por situación de acceso.
 */
class UsuariosEstadoTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_admin_puede_desactivar_a_otro_usuario(): void
    {
        $admin = User::factory()->role(Roles::ADMIN)->create();
        $docente = User::factory()->role(Roles::DOCENTE)->create();

        $this->actingAs($admin)
            ->patchJson("/api/usuarios/{$docente->id_usuario}/estado", ['activo' => false])
            ->assertOk()
            ->assertJsonPath('activo', false);

        $this->assertDatabaseHas('users', [
            'id_usuario' => $docente->id_usuario,
            'activo' => false,
        ]);
    }

    public function test_el_admin_puede_reactivar_a_un_usuario(): void
    {
        $admin = User::factory()->role(Roles::ADMIN)->create();
        $docente = User::factory()->role(Roles::DOCENTE)->create(['activo' => false]);

        $this->actingAs($admin)
            ->patchJson("/api/usuarios/{$docente->id_usuario}/estado", ['activo' => true])
            ->assertOk()
            ->assertJsonPath('activo', true);

        $this->assertDatabaseHas('users', [
            'id_usuario' => $docente->id_usuario,
            'activo' => true,
        ]);
    }

    public function test_el_admin_no_puede_desactivar_su_propia_cuenta(): void
    {
        $admin = User::factory()->role(Roles::ADMIN)->create();

        $this->actingAs($admin)
            ->patchJson("/api/usuarios/{$admin->id_usuario}/estado", ['activo' => false])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('activo');

        $this->assertDatabaseHas('users', [
            'id_usuario' => $admin->id_usuario,
            'activo' => true,
        ]);
    }

    public function test_solo_el_admin_puede_cambiar_el_estado(): void
    {
        $docente = User::factory()->role(Roles::DOCENTE)->create();
        $estudiante = User::factory()->role(Roles::ESTUDIANTE)->create();

        $this->actingAs($docente)
            ->patchJson("/api/usuarios/{$estudiante->id_usuario}/estado", ['activo' => false])
            ->assertForbidden();
    }

    public function test_el_listado_filtra_por_estado_de_acceso(): void
    {
        $admin = User::factory()->role(Roles::ADMIN)->create();
        $activo = User::factory()->role(Roles::DOCENTE)->create();
        $inactivo = User::factory()->role(Roles::DOCENTE)->create(['activo' => false]);

        $this->actingAs($admin)
            ->getJson('/api/usuarios?estado=todos')
            ->assertOk()
            ->assertJsonCount(3, 'data');

        $this->actingAs($admin)
            ->getJson('/api/usuarios?estado=activo')
            ->assertOk()
            ->assertJsonCount(2, 'data');

        $soloInactivos = $this->actingAs($admin)
            ->getJson('/api/usuarios?estado=inactivo')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->json('data');

        $this->assertSame($inactivo->id_usuario, $soloInactivos[0]['id_usuario']);

        $this->actingAs($admin)
            ->getJson('/api/usuarios')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonMissing(['id_usuario' => $inactivo->id_usuario]);
    }
}
