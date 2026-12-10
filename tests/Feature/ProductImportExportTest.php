<?php

namespace Tests\Feature;

use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ProductImportExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_can_be_exported_as_an_excel_compatible_csv(): void
    {
        Producto::create(['nombre' => 'Limpieza de abrigo', 'precio' => 12.5]);

        $response = $this->actingAs(User::factory()->create())
            ->get(route('productos.export'))
            ->assertDownload('productos.csv');

        $this->assertStringContainsString('Limpieza de abrigo', $response->streamedContent());
        $this->assertStringContainsString('12,50', $response->streamedContent());
    }

    public function test_csv_import_updates_exported_ids_and_creates_rows_without_an_id(): void
    {
        $producto = Producto::create(['nombre' => 'Nombre antiguo', 'precio' => 5]);
        $csv = "id;nombre;precio\r\n{$producto->id};Abrigo limpio;12,50\r\n;Plancha;8,25\r\n";

        $this->actingAs(User::factory()->create())
            ->post(route('productos.import'), [
                'archivo' => UploadedFile::fake()->createWithContent('productos.csv', $csv),
            ])
            ->assertRedirect(route('productos.index'))
            ->assertSessionHas('success', '2 productos importados correctamente.');

        $this->assertDatabaseCount('productos', 2);
        $this->assertDatabaseHas('productos', [
            'id' => $producto->id,
            'nombre' => 'Abrigo limpio',
            'precio' => 12.5,
        ]);
        $this->assertDatabaseHas('productos', [
            'nombre' => 'Plancha',
            'precio' => 8.25,
        ]);
    }

    public function test_invalid_csv_does_not_import_any_products(): void
    {
        $csv = "nombre;precio\r\nProducto válido;10\r\nProducto sin precio;no-es-numero\r\n";

        $this->actingAs(User::factory()->create())
            ->from(route('productos.index'))
            ->post(route('productos.import'), [
                'archivo' => UploadedFile::fake()->createWithContent('productos.csv', $csv),
            ])
            ->assertRedirect(route('productos.index'))
            ->assertSessionHasErrors('archivo');

        $this->assertDatabaseCount('productos', 0);
    }
}
