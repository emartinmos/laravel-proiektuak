<?php

namespace Tests\Feature;

use App\Models\Pokemon;
use App\Models\Tipo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PokemonCrudMediaTest extends TestCase
{
    use RefreshDatabase;

    public function test_pokemon_crud_and_spatie_image_upload_flow(): void
    {
        Storage::fake('public');

        $fuego = Tipo::create(['nombre_tipo' => 'Fuego']);
        $volador = Tipo::create(['nombre_tipo' => 'Volador']);
        $psiquico = Tipo::create(['nombre_tipo' => 'Psíquico']);

        $base = Pokemon::create([
            'nombre' => 'Charmander',
            'altura_m' => 0.60,
            'peso_kg' => 8.50,
            'id_evolucion_de' => null,
        ]);

        $this->get(route('pokemon.index'))
            ->assertOk()
            ->assertSee('P O K E D E X')
            ->assertSee('Charmander');

        $this->get(route('pokemon.create'))->assertOk();

        $image1 = UploadedFile::fake()->image('mew.png', 300, 300);

        $this->post(route('pokemon.store'), [
            'nombre' => 'Mew',
            'altura_m' => '0.40',
            'peso_kg' => '4.00',
            'id_evolucion_de' => $base->id_pokemon,
            'tipos' => [$psiquico->id_tipo],
            'descripcion' => 'Pokémon singular psíquico.',
            'tasa_captura' => 45,
            'imagen' => $image1,
        ])->assertRedirect(route('pokemon.index'))
            ->assertSessionHas('success');

        $mew = Pokemon::where('nombre', 'Mew')->firstOrFail();
        $media = $mew->getFirstMedia('pokemon_images');
        $this->assertNotNull($media);
        $this->assertTrue($media->hasGeneratedConversion('thumb'));

        $this->get(route('pokemon.show', $mew->id_pokemon))
            ->assertOk()
            ->assertSee('Mew')
            ->assertSee('Charmander')
            ->assertSee($media->getUrl());

        $this->get(route('pokemon.edit', $mew->id_pokemon))
            ->assertOk()
            ->assertSee($media->getUrl('thumb'));

        $image2 = UploadedFile::fake()->image('mew-new.png', 400, 400);

        $this->put(route('pokemon.update', $mew->id_pokemon), [
            'nombre' => 'Mewtwo',
            'altura_m' => '2.00',
            'peso_kg' => '122.00',
            'id_evolucion_de' => '',
            'tipos' => [$fuego->id_tipo, $volador->id_tipo],
            'descripcion' => 'Pokémon genético actualizado.',
            'tasa_captura' => 3,
            'imagen' => $image2,
        ])->assertRedirect(route('pokemon.index'))
            ->assertSessionHas('success');

        $mew->refresh();
        $this->assertSame('Mewtwo', $mew->nombre);
        $this->assertCount(1, $mew->getMedia('pokemon_images'));
        $this->assertSame('mew-new.png', $mew->getFirstMedia('pokemon_images')->file_name);
        $this->assertEquals([$fuego->id_tipo, $volador->id_tipo], $mew->tipos->pluck('id_tipo')->all());

        $this->delete(route('pokemon.destroy', $mew->id_pokemon))
            ->assertRedirect(route('pokemon.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('pokemon', ['id_pokemon' => $mew->id_pokemon]);
    }
}
