<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Claim;
use App\Models\Location;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApprovedClaimantContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_approved_claimant_can_contact_reporter_from_item_detail()
    {
        [$owner, $report, $claimant] = $this->createClaimedReport();

        Claim::create([
            'report_id' => $report->id,
            'user_id' => $claimant->id,
            'claim_description' => 'Permohonan verifikasi kepemilikan.',
            'proof_description' => 'Ciri khusus sesuai dengan barang.',
            'whatsapp' => '081111111111',
            'status' => 'approved',
        ]);

        $this->actingAs($claimant)
            ->get(route('barang.detail', $report))
            ->assertOk()
            ->assertSee('Klaim Anda disetujui. Hubungi pelapor untuk mengatur serah terima.')
            ->assertSee('href="https://wa.me/6281234567890"', false)
            ->assertSee('15 Oktober 2026')
            ->assertDontSee($owner->phone);
    }

    public function test_reporter_phone_is_hidden_from_guests_and_other_users()
    {
        [$owner, $report, $approvedClaimant] = $this->createClaimedReport();
        $otherUser = User::factory()->create();

        Claim::create([
            'report_id' => $report->id,
            'user_id' => $approvedClaimant->id,
            'claim_description' => 'Permohonan verifikasi kepemilikan.',
            'proof_description' => 'Ciri khusus sesuai dengan barang.',
            'whatsapp' => $approvedClaimant->phone,
            'status' => 'approved',
        ]);
        $this->get(route('barang.detail', $report))
            ->assertOk()
            ->assertSee('Barang Sudah Diklaim')
            ->assertDontSee($owner->phone)
            ->assertDontSee('6281234567890');

        $this->actingAs($otherUser)
            ->get(route('barang.detail', $report))
            ->assertOk()
            ->assertSee('Barang Sudah Diklaim')
            ->assertDontSee($owner->phone)
            ->assertDontSee('6281234567890');
    }

    public function test_only_approved_claims_show_reporter_contact_in_claim_history()
    {
        [$owner, $report, $approvedClaimant] = $this->createClaimedReport();
        $rejectedClaimant = User::factory()->create();

        foreach ([
            [$approvedClaimant, 'approved'],
            [$rejectedClaimant, 'rejected'],
        ] as [$claimant, $status]) {
            Claim::create([
                'report_id' => $report->id,
                'user_id' => $claimant->id,
                'claim_description' => 'Permohonan verifikasi kepemilikan.',
                'proof_description' => 'Ciri khusus sesuai dengan barang.',
                'whatsapp' => $claimant->phone,
                'status' => $status,
            ]);
        }

        $this->actingAs($approvedClaimant)
            ->get(route('riwayat'))
            ->assertOk()
            ->assertSee('Klaim Anda disetujui. Hubungi pelapor untuk mengatur serah terima.')
            ->assertSee('href="https://wa.me/6281234567890"', false);

        $this->actingAs($rejectedClaimant)
            ->get(route('riwayat'))
            ->assertOk()
            ->assertDontSee('6281234567890')
            ->assertDontSee('Klaim Anda disetujui. Hubungi pelapor untuk mengatur serah terima.');

        $this->assertSame('0812 3456 7890', $owner->phone);
    }

    public function test_approved_claim_without_reporter_phone_does_not_render_a_contact_link()
    {
        [, $report, $claimant] = $this->createClaimedReport(null);

        Claim::create([
            'report_id' => $report->id,
            'user_id' => $claimant->id,
            'claim_description' => 'Permohonan verifikasi kepemilikan.',
            'proof_description' => 'Ciri khusus sesuai dengan barang.',
            'whatsapp' => $claimant->phone,
            'status' => 'approved',
        ]);

        $this->actingAs($claimant)
            ->get(route('barang.detail', $report))
            ->assertOk()
            ->assertSee('Nomor WhatsApp pelapor belum tersedia.')
            ->assertDontSee('Hubungi pelapor via WhatsApp');
    }

    private function createClaimedReport(?string $ownerPhone = '0812 3456 7890'): array
    {
        $owner = User::factory()->create(['phone' => $ownerPhone]);
        $claimant = User::factory()->create();
        $category = Category::create(['name' => 'Elektronik']);
        $location = Location::create(['name' => 'Gedung A']);
        $report = Report::create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'location_id' => $location->id,
            'type' => 'found',
            'item_name' => 'Ponsel hitam',
            'description' => 'Ponsel hitam dengan casing bening.',
            'event_date' => '2026-10-15',
            'status' => 'claimed',
        ]);

        return [$owner, $report, $claimant];
    }
}
