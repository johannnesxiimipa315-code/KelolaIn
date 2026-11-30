<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_categories(): void
    {
        $user = User::factory()->create();
        Category::create(['nama_kategori' => 'Makan', 'jenis' => 'pengeluaran']);
        Category::create(['nama_kategori' => 'Gaji', 'jenis' => 'pemasukan']);

        $this->actingAs($user)
            ->get(route('categories.index'))
            ->assertOk()
            ->assertSee('Makan')
            ->assertSee('Gaji');
    }

    public function test_authenticated_user_can_create_category(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('categories.store'), [
                'nama_kategori' => 'Belanja',
                'jenis' => 'pengeluaran',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('categories', [
            'nama_kategori' => 'Belanja',
            'jenis' => 'pengeluaran',
        ]);
    }

    public function test_duplicate_category_name_and_type_is_rejected(): void
    {
        $user = User::factory()->create();
        Category::create(['nama_kategori' => 'Makan', 'jenis' => 'pengeluaran']);

        $this->actingAs($user)
            ->post(route('categories.store'), [
                'nama_kategori' => 'Makan',
                'jenis' => 'pengeluaran',
            ])
            ->assertSessionHasErrors('nama_kategori');

        $this->assertDatabaseCount('categories', 1);
    }

    public function test_authenticated_user_can_edit_category(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['nama_kategori' => 'Makan', 'jenis' => 'pengeluaran']);

        $this->actingAs($user)
            ->put(route('categories.update', $category), [
                'nama_kategori' => 'Makanan',
                'jenis' => 'pengeluaran',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('categories', [
            'id_kategori' => $category->id_kategori,
            'nama_kategori' => 'Makanan',
        ]);
    }

    public function test_cannot_delete_category_used_in_transactions(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['nama_kategori' => 'Transportasi', 'jenis' => 'pengeluaran']);
        $user->transactions()->create([
            'kategori_id' => $category->id_kategori,
            'jumlah' => 20000,
            'tanggal' => '2026-11-20',
            'keterangan' => 'Bus',
        ]);

        $this->actingAs($user)
            ->delete(route('categories.destroy', $category))
            ->assertSessionHasErrors('kategori');

        $this->assertDatabaseHas('categories', ['id_kategori' => $category->id_kategori]);
    }

    public function test_can_delete_unused_category(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['nama_kategori' => 'Lainnya', 'jenis' => 'pengeluaran']);

        $this->actingAs($user)
            ->delete(route('categories.destroy', $category))
            ->assertRedirect();

        $this->assertDatabaseMissing('categories', ['id_kategori' => $category->id_kategori]);
    }
}