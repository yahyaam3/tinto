<?php

namespace Tests\Feature;

use App\Models\Albaran;
use App\Models\Cliente;
use App\Models\Factura;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DocumentNumberSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_number_settings_require_authentication_outside_local_and_can_change_future_numbers(): void
    {
        $this->get(route('ajustes.index'))->assertRedirect(route('login'));

        $user = User::factory()->create();
        $cliente = Cliente::create(['nombre' => 'Cliente de numeración', 'telefono' => '600123456']);
        Factura::create([
            'cliente_id' => $cliente->id,
            'numero' => 'FAC000010',
            'fecha' => now()->toDateString(),
            'estado' => 'pendiente',
            'subtotal' => 0,
            'iva' => 0,
            'total' => 0,
            'precios_albaran_incluyen_iva' => true,
        ]);
        Albaran::create([
            'numero' => 'ALB000020',
            'cliente_id' => $cliente->id,
            'fecha' => now()->toDateString(),
            'estado' => 'pendiente',
            'total' => 0,
        ]);

        $this->actingAs($user)
            ->put(route('ajustes.update'), ['factura' => 11, 'albaran' => 21])
            ->assertRedirect(route('ajustes.index'))
            ->assertSessionHas('success');

        $producto = Producto::create(['nombre' => 'Servicio', 'precio' => 10]);
        $this->post(route('albaranes.store'), [
            'cliente_id' => $cliente->id,
            'fecha' => now()->toDateString(),
            'estado' => 'pendiente',
            'productos' => [['producto_id' => $producto->id, 'cantidad' => 1]],
        ])->assertRedirect(route('albaranes.index'));

        $nuevoAlbaran = Albaran::where('numero', 'ALB000021')->firstOrFail();
        $this->post(route('facturas.store'), [
            'cliente_id' => $cliente->id,
            'fecha' => now()->toDateString(),
            'fecha_vencimiento' => now()->toDateString(),
            'albaran_ids' => [$nuevoAlbaran->id],
        ])->assertRedirect(route('facturas.index'));

        $this->assertDatabaseHas('facturas', ['numero' => 'FAC000011']);
        $this->assertDatabaseHas('albaranes', ['numero' => 'ALB000021']);
    }

    public function test_number_settings_cannot_reuse_existing_numbers(): void
    {
        $cliente = Cliente::create(['nombre' => 'Cliente de numeración', 'telefono' => '600123456']);
        Factura::create([
            'cliente_id' => $cliente->id,
            'numero' => 'FAC000010',
            'fecha' => now()->toDateString(),
            'estado' => 'pendiente',
            'subtotal' => 0,
            'iva' => 0,
            'total' => 0,
            'precios_albaran_incluyen_iva' => true,
        ]);

        $this->actingAs(User::factory()->create())
            ->from(route('ajustes.index'))
            ->put(route('ajustes.update'), ['factura' => 10, 'albaran' => 1])
            ->assertRedirect(route('ajustes.index'))
            ->assertSessionHasErrors('factura');

        $this->assertDatabaseHas('app_settings', [
            'key' => 'next_invoice_number',
            'value' => 1,
        ]);
    }

    public function test_local_users_can_open_and_save_number_settings_without_logging_in(): void
    {
        $this->app['env'] = 'local';
        $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1']);

        $this->get(route('ajustes.index'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page->component('Ajustes/Index'));

        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class)
            ->put(route('ajustes.update'), ['factura' => 8, 'albaran' => 12])
            ->assertRedirect(route('ajustes.index'))
            ->assertSessionHas('success');
    }
}
