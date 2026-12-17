<?php

namespace Tests\Feature;

use App\Models\Produktua;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProduktuaCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_crud_flow_works(): void
    {
        // Index
        $this->get(route('produktuak.index'))
            ->assertOk()
            ->assertSee('Produktuen Zerrenda');

        // Create
        $this->get(route('produktuak.create'))
            ->assertOk()
            ->assertSee('Produktu Berria Sortu');

        // Store
        $this->post(route('produktuak.store'), [
            'izena' => 'Teklatu Mekanikoa',
            'deskribapena' => 'RGB argiztapena',
            'prezioa' => '59.95',
            'stock' => 12,
            'aktibo' => '1',
        ])->assertRedirect(route('produktuak.index'));

        $produktua = Produktua::firstOrFail();
        $this->assertSame('Teklatu Mekanikoa', $produktua->izena);
        $this->assertTrue((bool) $produktua->aktibo);

        // Show
        $this->get(route('produktuak.show', $produktua->id))
            ->assertOk()
            ->assertSee('Teklatu Mekanikoa');

        // Edit
        $this->get(route('produktuak.edit', $produktua->id))
            ->assertOk()
            ->assertSee('Teklatu Mekanikoa');

        // Update
        $this->put(route('produktuak.update', $produktua->id), [
            'izena' => 'Teklatu Pro',
            'prezioa' => '79.90',
            'stock' => 8,
        ])->assertRedirect(route('produktuak.index'));

        $this->assertDatabaseHas('produktuas', [
            'id' => $produktua->id,
            'izena' => 'Teklatu Pro',
            'stock' => 8,
        ]);

        // Destroy
        $this->delete(route('produktuak.destroy', $produktua->id))
            ->assertRedirect(route('produktuak.index'));

        $this->assertDatabaseMissing('produktuas', ['id' => $produktua->id]);
    }
}
