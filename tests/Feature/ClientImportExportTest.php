<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ClientImportExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_clients_can_be_exported_with_their_contact_fields(): void
    {
        Cliente::create([
            'nombre' => 'Cliente CSV',
            'email' => 'cliente@example.test',
            'telefono' => '600123456',
            'direccion' => 'Calle Mayor 1',
            'nif' => '12345678A',
        ]);

        $response = $this->actingAs(User::factory()->create())
            ->get(route('clientes.export'))
            ->assertDownload('clientes.csv');

        $this->assertStringContainsString('cliente@example.test', $response->streamedContent());
        $this->assertStringContainsString('Calle Mayor 1', $response->streamedContent());
    }

    public function test_client_csv_import_updates_existing_ids_and_creates_new_clients(): void
    {
        $cliente = Cliente::create([
            'nombre' => 'Nombre antiguo',
            'telefono' => '600000000',
        ]);
        $csv = "id;nombre;email;telefono;direccion;nif;estado\r\n".
            "{$cliente->id};Cliente actualizado;actualizado@example.test;600123456;Calle Nueva 2;12345678A;inactivo\r\n".
            ";Cliente nuevo;;;;;activo\r\n";

        $this->actingAs(User::factory()->create())
            ->post(route('clientes.import'), [
                'archivo' => UploadedFile::fake()->createWithContent('clientes.csv', $csv),
            ])
            ->assertRedirect(route('clientes.index'))
            ->assertSessionHas('success', '2 clientes importados correctamente.');

        $this->assertDatabaseCount('clientes', 2);
        $this->assertDatabaseHas('clientes', [
            'id' => $cliente->id,
            'nombre' => 'Cliente actualizado',
            'email' => 'actualizado@example.test',
            'telefono' => '600123456',
            'direccion' => 'Calle Nueva 2',
            'nif' => '12345678A',
            'estado' => 'inactivo',
        ]);
        $this->assertDatabaseHas('clientes', [
            'nombre' => 'Cliente nuevo',
            'email' => null,
            'telefono' => null,
            'estado' => 'activo',
        ]);
    }

    public function test_invalid_client_csv_is_rejected_without_partial_import(): void
    {
        $csv = "nombre;telefono;email\r\nCliente válido;600111222;valido@example.test\r\nCliente inválido;;email-no-valido\r\n";

        $this->actingAs(User::factory()->create())
            ->from(route('clientes.index'))
            ->post(route('clientes.import'), [
                'archivo' => UploadedFile::fake()->createWithContent('clientes.csv', $csv),
            ])
            ->assertRedirect(route('clientes.index'))
            ->assertSessionHasErrors('archivo');

        $this->assertDatabaseCount('clientes', 0);
    }
}
