<?php

use App\Models\User;
use App\Models\LlistaCompra;
use App\Models\Etiqueta;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('creates an etiqueta and returns to the list-scoped etiquetas index when id_llista is present', function () {
    $user = User::factory()->create();

    // create a list owned by the user
    $llista = LlistaCompra::create(['nom' => 'Prova', 'user_id' => $user->id]);

    $this->actingAs($user)
        ->post(route('etiquetas.store'), [
            'etiqueta_producte' => 'Etiqueta prova',
            'id_llista' => $llista->id_llista_compra,
        ])
        ->assertRedirect(route('llistes.etiquetas.index', $llista->id_llista_compra));
});

it('updates an etiqueta and stays in the list-scoped etiquetas index when id_llista is present', function () {
    $user = User::factory()->create();
    $llista = LlistaCompra::create(['nom' => 'Prova', 'user_id' => $user->id]);

    // Create a global etiqueta
    $etiqueta = Etiqueta::create(['etiqueta_producte' => 'Global', 'user_id' => null, 'id_llista_compra' => null]);

    $this->actingAs($user)
        ->put(route('etiquetas.actualitzar', $etiqueta->id_etiqueta), [
            'etiqueta_producte' => 'Global mod',
            'id_llista' => $llista->id_llista_compra,
        ])
        ->assertRedirect(route('llistes.etiquetas.index', $llista->id_llista_compra));
});

it('deletes an etiqueta and returns to the list-scoped etiquetas index when id_llista is present', function () {
    $user = User::factory()->create();
    $llista = LlistaCompra::create(['nom' => 'Prova', 'user_id' => $user->id]);

    // Create etiqueta linked to list
    $etiqueta = Etiqueta::create(['etiqueta_producte' => 'Per borrar', 'user_id' => $user->id, 'id_llista_compra' => $llista->id_llista_compra]);

    $this->actingAs($user)
        ->delete(route('etiquetas.destroy', $etiqueta->id_etiqueta), ['id_llista' => $llista->id_llista_compra])
        ->assertRedirect(route('llistes.etiquetas.index', $llista->id_llista_compra));
});
