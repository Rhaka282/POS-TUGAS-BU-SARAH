<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\Loan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoanSystemTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function a_visitor_can_borrow_an_item_when_stock_is_available()
    {
        $user = User::factory()->create(['role' => 'pengunjung']);
        $item = Item::create([
            'nama_barang' => 'Laptop ASUS ROG',
            'kode_barang' => 'LP-ROG-001',
            'stok' => 5,
        ]);

        $response = $this->postJson('/api/loans', [
            'user_id' => $user->id,
            'item_id' => $item->id,
            'tanggal_pinjam' => now()->toDateString(),
        ]);

        $response->assertStatus(201);
        $response->assertJson([
            'success' => true,
            'message' => 'Peminjaman barang berhasil diproses.',
        ]);

        // Cek data loan di database
        $this->assertDatabaseHas('loans', [
            'user_id' => $user->id,
            'item_id' => $item->id,
            'status' => 'dipinjam',
        ]);

        // Cek stok item berkurang 1
        $this->assertEquals(4, $item->refresh()->stok);
    }

    /** @test */
    public function a_visitor_cannot_borrow_an_item_when_stock_is_zero()
    {
        $user = User::factory()->create(['role' => 'pengunjung']);
        $item = Item::create([
            'nama_barang' => 'Laptop ASUS ROG',
            'kode_barang' => 'LP-ROG-001',
            'stok' => 0,
        ]);

        $response = $this->postJson('/api/loans', [
            'user_id' => $user->id,
            'item_id' => $item->id,
            'tanggal_pinjam' => now()->toDateString(),
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
            'message' => 'Stok barang habis',
        ]);

        // Cek data loan TIDAK dibuat di database
        $this->assertDatabaseMissing('loans', [
            'user_id' => $user->id,
            'item_id' => $item->id,
        ]);

        // Cek stok item tetap 0
        $this->assertEquals(0, $item->refresh()->stok);
    }

    /** @test */
    public function a_visitor_can_return_a_borrowed_item()
    {
        $user = User::factory()->create(['role' => 'pengunjung']);
        $item = Item::create([
            'nama_barang' => 'Laptop ASUS ROG',
            'kode_barang' => 'LP-ROG-001',
            'stok' => 4,
        ]);

        $loan = Loan::create([
            'user_id' => $user->id,
            'item_id' => $item->id,
            'tanggal_pinjam' => now()->toDateString(),
            'status' => 'dipinjam',
        ]);

        $response = $this->postJson("/api/loans/{$loan->id}/return");

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Barang berhasil dikembalikan, stok ter-update.',
        ]);

        // Cek status loan berubah
        $this->assertDatabaseHas('loans', [
            'id' => $loan->id,
            'status' => 'kembali',
            'tanggal_kembali' => now()->toDateString(),
        ]);

        // Cek stok bertambah 1
        $this->assertEquals(5, $item->refresh()->stok);
    }

    /** @test */
    public function admin_can_view_monthly_loan_reports_for_current_month()
    {
        $user = User::factory()->create(['role' => 'pengunjung']);
        $item = Item::create([
            'nama_barang' => 'Laptop ASUS ROG',
            'kode_barang' => 'LP-ROG-001',
            'stok' => 5,
        ]);

        // Peminjaman bulan berjalan
        $currentMonthLoan = Loan::create([
            'user_id' => $user->id,
            'item_id' => $item->id,
            'tanggal_pinjam' => now()->toDateString(),
            'status' => 'dipinjam',
        ]);

        // Peminjaman bulan lalu
        $lastMonthLoan = Loan::create([
            'user_id' => $user->id,
            'item_id' => $item->id,
            'tanggal_pinjam' => now()->subMonth()->toDateString(),
            'status' => 'dipinjam',
        ]);

        $response = $this->getJson('/api/admin/loans/report');

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('data.0.id', $currentMonthLoan->id);
    }
}
