<?php

namespace Tests\Feature;

use App\Models\Albaran;
use App\Models\Cliente;
use App\Models\Factura;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class BusinessWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_is_private_and_available_to_authenticated_users(): void
    {
        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Dashboard'));

        $this->get(route('home'))->assertRedirect(route('dashboard'));
    }

    public function test_local_work_area_is_open_without_login_but_dashboard_stays_private(): void
    {
        $this->app['env'] = 'local';
        $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1']);

        $this->get(route('home'))
            ->assertRedirect(route('productos.index'));
        $this->get(route('productos.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Productos/Index')
                ->where('canManage', true));

        foreach ([
            'clientes.index',
            'clientes.create',
            'productos.create',
            'albaranes.index',
            'albaranes.create',
            'facturas.index',
            'facturas.create',
        ] as $routeName) {
            $this->get(route($routeName))->assertOk();
        }

        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class)
            ->post(route('productos.store'), [
            'nombre' => 'Producto sin sesión',
            'precio' => 22.50,
            ])->assertRedirect(route('productos.index'));

        $this->assertDatabaseHas('productos', ['nombre' => 'Producto sin sesión']);
    }

    public function test_local_work_area_requires_login_from_remote_hosts(): void
    {
        $this->app['env'] = 'local';
        $this->withServerVariables([
            'REMOTE_ADDR' => '192.168.1.20',
            'HTTP_X_FORWARDED_FOR' => '127.0.0.1',
        ]);

        $this->get(route('productos.index'))->assertRedirect(route('login'));
        $this->get(route('clientes.index'))->assertRedirect(route('login'));
    }

    public function test_non_local_work_area_requires_login(): void
    {
        $this->app['env'] = 'production';

        $this->get(route('productos.index'))->assertRedirect(route('login'));
        $this->get(route('albaranes.index'))->assertRedirect(route('login'));
    }

    public function test_successful_login_opens_the_dashboard(): void
    {
        $user = User::factory()->create();
        $this->get(route('facturas.index'))->assertRedirect(route('login'));

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));
    }

    public function test_dashboard_shows_current_business_totals_and_full_chart_ranges(): void
    {
        $cliente = Cliente::create([
            'nombre' => 'Cliente del panel',
            'telefono' => '600123456',
        ]);
        $today = now()->toDateString();

        Factura::create([
            'cliente_id' => $cliente->id,
            'numero' => 'FAC000001',
            'fecha' => $today,
            'estado' => 'pagada',
            'subtotal' => 100,
            'iva' => 21,
            'total' => 121,
            'precios_albaran_incluyen_iva' => true,
        ]);
        Factura::create([
            'cliente_id' => $cliente->id,
            'numero' => 'FAC000002',
            'fecha' => $today,
            'estado' => 'pendiente',
            'subtotal' => 50,
            'iva' => 0,
            'total' => 50,
            'precios_albaran_incluyen_iva' => true,
        ]);
        Albaran::create([
            'numero' => 'ALB000001',
            'cliente_id' => $cliente->id,
            'fecha' => $today,
            'total' => 20,
            'estado' => 'pendiente',
        ]);
        Albaran::create([
            'numero' => 'ALB000002',
            'cliente_id' => $cliente->id,
            'fecha' => $today,
            'total' => 30,
            'estado' => 'completado',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('dashboard'))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Dashboard')
                ->where('totalClientes', 1)
                ->where('facturasMes', 2)
                ->where('ingresosMes', 121)
                ->where('facturasPendientes', 1)
                ->where('totalPendiente', 50)
                ->where('albaranesPendientesCount', 1)
                ->where('albaranesPendientesTotal', 20)
                ->where('albaranesCompletadosMes', 1)
                ->where('ultimasFacturas.0.numero', 'FAC000002')
                ->has('ventasDiarias', now()->daysInMonth)
                ->has('ventasMensuales', 12));
    }

    public function test_dashboard_creation_shortcuts_open_their_forms_when_authenticated(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (['albaranes.create', 'facturas.create', 'clientes.create', 'productos.create'] as $routeName) {
            $this->get(route($routeName))->assertOk();
        }
    }

    public function test_customer_creation_form_creates_and_persists_a_customer(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('clientes.create'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Clientes/Form')
                ->where('cliente', null));

        $this->post(route('clientes.store'), [
            'nombre' => 'Cliente de prueba',
            'email' => 'cliente@example.test',
            'telefono' => '600123456',
            'nif' => '12345678A',
            'direccion' => 'Calle de prueba',
        ])->assertRedirect(route('clientes.index'));

        $this->assertDatabaseHas('clientes', [
            'nombre' => 'Cliente de prueba',
            'email' => 'cliente@example.test',
            'telefono' => '600123456',
            'nif' => '12345678A',
            'direccion' => 'Calle de prueba',
            'estado' => 'activo',
        ]);
    }

    public function test_customer_can_be_created_without_a_phone_number(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('clientes.store'), [
                'nombre' => 'Cliente sin teléfono',
            ])
            ->assertRedirect(route('clientes.index'));

        $this->assertDatabaseHas('clientes', [
            'nombre' => 'Cliente sin teléfono',
            'telefono' => null,
        ]);
    }

    public function test_products_can_be_searched_by_number_or_name(): void
    {
        $this->actingAs(User::factory()->create());

        $producto = Producto::create([
            'nombre' => 'Limpieza de alfombra',
            'precio' => 20,
        ]);
        Producto::create([
            'nombre' => 'Limpieza de camisa',
            'precio' => 5,
        ]);

        $this->get(route('productos.index', ['search' => (string) $producto->id]))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Productos/Index')
                ->has('productos.data', 1)
                ->where('productos.data.0.id', $producto->id));

        $this->get(route('productos.index', ['search' => 'alfombra']))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Productos/Index')
                ->has('productos.data', 1)
                ->where('productos.data.0.nombre', 'Limpieza de alfombra'));
    }

    public function test_invoice_picker_returns_only_active_orders_for_the_selected_customer(): void
    {
        $cliente = Cliente::create([
            'nombre' => 'Cliente con pedidos',
            'telefono' => '600123456',
        ]);
        $otroCliente = Cliente::create([
            'nombre' => 'Otro cliente',
            'telefono' => '600654321',
        ]);

        $pendiente = Albaran::create([
            'numero' => 'ALB-TEST-1001',
            'cliente_id' => $cliente->id,
            'fecha' => '2026-01-15',
            'total' => 12.50,
            'estado' => 'pendiente',
        ]);
        $completado = Albaran::create([
            'numero' => 'ALB-TEST-1002',
            'cliente_id' => $cliente->id,
            'fecha' => '2026-01-16',
            'total' => 20,
            'estado' => 'completado',
        ]);
        Albaran::create([
            'numero' => 'ALB-TEST-1003',
            'cliente_id' => $cliente->id,
            'fecha' => '2026-01-17',
            'total' => 10,
            'estado' => 'facturado',
        ]);
        $archivado = Albaran::create([
            'numero' => 'ALB-TEST-1004',
            'cliente_id' => $cliente->id,
            'fecha' => '2026-01-18',
            'total' => 8,
            'estado' => 'pendiente',
        ]);
        $archivado->delete();
        Albaran::create([
            'numero' => 'ALB-TEST-1005',
            'cliente_id' => $otroCliente->id,
            'fecha' => '2026-01-19',
            'total' => 7,
            'estado' => 'pendiente',
        ]);

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.10'])
            ->getJson("/api/clientes/{$cliente->id}/albaranes-sin-facturar")
            ->assertUnauthorized();

        $this->app['env'] = 'local';
        $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1'])
            ->getJson("/api/clientes/{$cliente->id}/albaranes-sin-facturar")
            ->assertOk()
            ->assertJsonCount(2)
            ->assertJsonFragment(['id' => $pendiente->id, 'estado' => 'pendiente'])
            ->assertJsonFragment(['id' => $completado->id, 'estado' => 'completado'])
            ->assertJsonMissing(['numero' => 'ALB-TEST-1003'])
            ->assertJsonMissing(['numero' => 'ALB-TEST-1004'])
            ->assertJsonMissing(['numero' => 'ALB-TEST-1005']);
    }

    public function test_order_can_be_invoiced_paid_and_downloaded_as_a_pdf(): void
    {
        $this->actingAs(User::factory()->create());

        $cliente = Cliente::create([
            'nombre' => 'Cliente de prueba',
            'telefono' => '600123456',
            'email' => 'cliente@example.test',
        ]);
        $producto = Producto::create([
            'nombre' => 'Limpieza de abrigo',
            'precio' => 22.50,
        ]);

        $this->get(route('albaranes.index'))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Albaranes/Index')
                ->has('albaranes.data', 0));

        $this->post(route('albaranes.store'), [
            'cliente_id' => $cliente->id,
            'fecha' => '2026-01-15',
            'estado' => 'pendiente',
            'notas' => 'Recoger por la tarde',
            'productos' => [
                ['producto_id' => $producto->id, 'cantidad' => 2],
            ],
        ])->assertRedirect(route('albaranes.index'));

        $albaran = Albaran::firstOrFail();
        $this->assertSame('45.00', $albaran->total);
        $this->assertSame('Recoger por la tarde', $albaran->notas);
        $this->assertSame(22.5, (float) $albaran->productos()->first()->pivot->precio_unitario);
        $this->assertSame(45.0, (float) $albaran->productos()->first()->pivot->subtotal);
        $albaranHtml = view('pdf.albaran-ticket', [
            'albaran' => $albaran->load('cliente', 'productos'),
        ])->render();
        $this->assertStringContainsString('P.Unit<br>(IVA incl.)', $albaranHtml);
        $this->assertStringNotContainsString('tintoreria-logo.jpg', $albaranHtml);
        $marcaPosition = strpos($albaranHtml, "TINTORERIA 7'S PRO-ECOLOGICA");
        $nombrePosition = strpos($albaranHtml, 'MAXIMO AMBROSSIO');
        $this->assertNotFalse($marcaPosition);
        $this->assertNotFalse($nombrePosition);
        $this->assertLessThan($nombrePosition, $marcaPosition);
        $this->assertStringContainsString('MAXIMO AMBROSSIO', $albaranHtml);
        $this->assertStringContainsString('Total albarán (IVA incluido): 45.00 €', $albaranHtml);
        $this->assertStringNotContainsString('Subtotal (IVA incluido):', $albaranHtml);
        $this->assertStringNotContainsString('Descuento', $albaranHtml);
        $this->assertStringNotContainsString('Entregado a cuenta', $albaranHtml);
        $this->assertSame(1, substr_count($albaranHtml, 'Total albarán (IVA incluido):'));

        $this->get(route('albaranes.index'))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Albaranes/Index')
                ->where('albaranes.data.0.id', $albaran->id)
                ->where('albaranes.data.0.cliente.nombre', $cliente->nombre)
                ->where('albaranes.data.0.productos.0.nombre', $producto->nombre));

        $this->get(route('albaranes.ticket', $albaran))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $albaranPdf = $this->get(route('albaranes.pdf', $albaran))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
        $this->assertStringContainsString('/MediaBox [0.000 0.000 419.530 595.280]', $albaranPdf->getContent());

        $this->get(route('facturas.index'))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Facturas/Index')
                ->has('facturas.data', 0));

        $this->post(route('facturas.store'), [
            'cliente_id' => $cliente->id,
            'fecha' => '2026-01-15',
            'fecha_vencimiento' => '2026-02-15',
            'albaran_ids' => [$albaran->id],
        ])->assertRedirect(route('facturas.index'));

        $factura = Factura::firstOrFail();
        $this->assertSame(37.19, (float) $factura->subtotal);
        $this->assertSame(7.81, (float) $factura->iva);
        $this->assertSame('45.00', $factura->total);
        $this->assertTrue($factura->precios_albaran_incluyen_iva);

        $this->put(route('facturas.update', $factura), [
            'cliente_id' => $cliente->id,
            'fecha' => '2026-01-15',
            'estado' => 'pendiente',
            'productos' => [
                ['producto_id' => $producto->id, 'cantidad' => 2],
            ],
        ])->assertStatus(409);
        $this->delete(route('facturas.destroy', $factura))->assertStatus(409);
        $this->get("/facturas/{$factura->id}/edit")->assertNotFound();

        $factura->refresh();
        $this->assertFalse($factura->trashed());
        $this->assertSame(37.19, (float) $factura->subtotal);
        $this->assertSame(7.81, (float) $factura->iva);
        $this->assertSame('45.00', $factura->total);
        $this->assertTrue($factura->precios_albaran_incluyen_iva);
        $this->assertSame(18.6, (float) $factura->productos()->first()->pivot->precio_unitario);
        $this->assertSame(37.19, (float) $factura->productos()->first()->pivot->subtotal);
        $facturaHtml = view('pdf.factura-ticket', [
            'factura' => $factura->load('cliente'),
            'productos' => collect([[
                'albaran_numero' => $albaran->numero,
                'nombre' => $producto->nombre,
                'cantidad' => 2,
                'precio_unitario' => 18.60,
                'subtotal' => 37.19,
            ]]),
        ])->render();
        $this->assertStringContainsString('tintoreriaecoroses@gmail.com', $facturaHtml);
        $this->assertStringNotContainsString('Maria Teresa Vila Gabarro', $facturaHtml);
        $this->assertStringNotContainsString('40510501Y', $facturaHtml);
        $this->assertStringContainsString('PRECIO UNIT.<br>(SIN IVA)', $facturaHtml);
        $this->assertStringContainsString('IMPORTE<br>(SIN IVA)', $facturaHtml);
        $this->assertStringContainsString('18.60 €', $facturaHtml);
        $this->assertStringContainsString('37.19 €', $facturaHtml);
        $this->assertStringContainsString('Base imponible (sin IVA): 37.19 €', $facturaHtml);
        $this->assertStringContainsString('IVA (21%): 7.81 €', $facturaHtml);
        $this->assertStringContainsString('TOTAL (IVA incluido): 45.00 €', $facturaHtml);

        $this->get(route('facturas.index'))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Facturas/Index')
                ->where('facturas.data.0.id', $factura->id)
                ->where('facturas.data.0.cliente.nombre', $cliente->nombre));
        $this->assertSame('facturado', $albaran->fresh()->estado);
        $this->assertSame($factura->id, $albaran->fresh()->factura_id);

        $this->patch(route('facturas.marcarPagada', $factura))
            ->assertRedirect(route('facturas.index'));
        $this->assertSame('pagada', $factura->fresh()->estado);

        $albaran->delete();
        $this->assertSame(1, $factura->fresh()->albaranes()->count());

        $this->get(route('facturas.pdf', $factura))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_existing_albaran_edit_loads_and_updates_products_and_notes(): void
    {
        $this->actingAs(User::factory()->create());

        $cliente = Cliente::create([
            'nombre' => 'Cliente edición',
            'telefono' => '600123456',
        ]);
        $producto = Producto::create([
            'nombre' => 'Servicio de prueba',
            'precio' => 15,
        ]);
        $albaran = Albaran::create([
            'numero' => 'ALB-EDIT-0001',
            'cliente_id' => $cliente->id,
            'fecha' => '2026-01-15',
            'estado' => 'pendiente',
            'total' => 30,
            'notas' => 'Nota original',
        ]);
        $albaran->productos()->attach($producto->id, [
            'cantidad' => 2,
            'precio_unitario' => 15,
            'subtotal' => 30,
        ]);

        $this->get(route('albaranes.edit', $albaran))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Albaranes/Form')
                ->where('albaran.productos.0.id', $producto->id)
                ->where('albaran.productos.0.pivot.cantidad', 2)
                ->where('albaran.notas', 'Nota original'));

        $this->put(route('albaranes.update', $albaran), [
            'cliente_id' => $cliente->id,
            'fecha' => '2026-01-16',
            'estado' => 'completado',
            'notas' => 'Nota actualizada',
            'productos' => [
                ['producto_id' => $producto->id, 'cantidad' => 3],
            ],
        ])->assertRedirect('/albaranes');

        $albaran->refresh();
        $this->assertSame('Nota actualizada', $albaran->notas);
        $this->assertSame('45.00', $albaran->total);
        $this->assertSame(3, (int) $albaran->productos()->first()->pivot->cantidad);
    }

    public function test_an_order_cannot_be_invoiced_to_another_customer_or_twice(): void
    {
        $this->actingAs(User::factory()->create());

        $cliente = Cliente::create([
            'nombre' => 'Cliente propietario',
            'telefono' => '600123456',
        ]);
        $otroCliente = Cliente::create([
            'nombre' => 'Otro cliente',
            'telefono' => '600654321',
        ]);
        $producto = Producto::create([
            'nombre' => 'Limpieza de camisa',
            'precio' => 5,
        ]);
        $albaran = Albaran::create([
            'numero' => 'ALB000001',
            'cliente_id' => $cliente->id,
            'fecha' => '2026-01-15',
            'total' => 5,
            'estado' => 'pendiente',
        ]);
        $albaran->productos()->attach($producto->id, [
            'cantidad' => 1,
            'precio_unitario' => 5,
            'subtotal' => 5,
        ]);

        $this->from(route('facturas.create'))
            ->post(route('facturas.store'), [
                'cliente_id' => $otroCliente->id,
                'fecha' => '2026-01-15',
                'fecha_vencimiento' => '2026-02-15',
                'albaran_ids' => [$albaran->id],
            ])
            ->assertRedirect(route('facturas.create'))
            ->assertSessionHasErrors('albaran_ids');

        $this->assertDatabaseCount('facturas', 0);
        $this->assertNull($albaran->fresh()->factura_id);

        $datosFactura = [
            'cliente_id' => $cliente->id,
            'fecha' => '2026-01-15',
            'fecha_vencimiento' => '2026-02-15',
            'albaran_ids' => [$albaran->id],
        ];

        $this->post(route('facturas.store'), $datosFactura)
            ->assertRedirect(route('facturas.index'));

        $this->from(route('facturas.create'))
            ->post(route('facturas.store'), $datosFactura)
            ->assertRedirect(route('facturas.create'))
            ->assertSessionHasErrors('albaran_ids');

        $this->assertDatabaseCount('facturas', 1);
    }

    public function test_customer_with_history_can_be_archived_without_losing_documents(): void
    {
        $this->actingAs(User::factory()->create());

        $cliente = Cliente::create([
            'nombre' => 'Cliente con historial',
            'telefono' => '600123456',
        ]);
        $albaran = Albaran::create([
            'numero' => 'ALB000002',
            'cliente_id' => $cliente->id,
            'fecha' => '2026-01-15',
            'total' => 10,
            'estado' => 'pendiente',
        ]);
        $albaran->delete();

        $this->delete(route('clientes.destroy', $cliente))
            ->assertRedirect(route('clientes.index'))
            ->assertSessionHas('success', fn ($message) => str_contains($message, 'se conservan'));

        $archivedClient = Cliente::withTrashed()->findOrFail($cliente->id);
        $this->assertNotNull($archivedClient->deleted_at);
        $historicalOrder = Albaran::withTrashed()->with('cliente')->findOrFail($albaran->id);
        $this->assertSame($cliente->id, $historicalOrder->cliente->id);
        $this->assertNotNull(Albaran::withTrashed()->findOrFail($albaran->id)->deleted_at);
    }

    public function test_customer_creation_returns_visible_validation_errors_for_invalid_fields(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('clientes.create'))
            ->post(route('clientes.store'), [
                'nombre' => '',
                'email' => 'no-es-un-correo',
            ])
            ->assertRedirect(route('clientes.create'))
            ->assertSessionHasErrors(['nombre', 'email']);

        $this->assertDatabaseCount('clientes', 0);
    }
}
