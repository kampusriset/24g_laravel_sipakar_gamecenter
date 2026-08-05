<?php

namespace App\Services;

/**
 * Mesin inferensi Sistem Pakar Rekomendasi Komputer Gaming.
 *
 * Metode: Forward Chaining (mencocokkan fakta input pengguna ke rule base
 * IF-THEN) dikombinasikan dengan Certainty Factor (menghitung persentase
 * keyakinan/kecocokan tiap rule yang aktif).
 *
 * Rule base & rumus CF diambil persis dari AI_REKOMENDASI_KOMPUTER.pdf.
 */
class RekomendasiKomputerService
{
    // Bobot pakar (Measure of Belief) per nilai fakta.
    // Contoh di slide: Gaming Berat=1.00, Budget Tinggi=0.90,
    // Performa Maksimal=0.95, Durasi >5 Jam=0.85 — nilai lain dilengkapi
    // dengan proporsi yang sama (silakan disesuaikan oleh pakar/dosen kamu).
    private const MB_AKTIVITAS = [
        'Gaming Ringan' => 0.70,
        'Gaming Berat' => 1.00,
        'Editing Video' => 0.90,
        'Desain Grafis' => 0.85,
        'Streaming' => 0.80,
    ];

    private const MB_BUDGET = [
        'Rendah' => 0.60,
        'Menengah' => 0.75,
        'Tinggi' => 0.90,
    ];

    private const MB_PERFORMA = [
        'Standar' => 0.65,
        'Tinggi' => 0.85,
        'Maksimal' => 0.95,
    ];

    private const MB_DURASI = [
        '<2 Jam' => 0.60,
        '2-5 Jam' => 0.75,
        '>5 Jam' => 0.85,
    ];

    /**
     * 15 rule dari slide "Rule Base Sistem Pakar".
     * 'aktivitas' berupa array karena rule 13-15 menggabungkan 2 aktivitas.
     */
    
    private const RULES = [
        ['id'=>1,'aktivitas'=>['Gaming Ringan'],'budget'=>'Rendah','performa'=>'Standar','durasi'=>'<2 Jam','pc'=>'PC Reguler','ruang'=>'Reguler','spek'=>['Ryzen 5 5600','RAM 32 GB','RTX 3050','SSD 1 TB']],
        ['id'=>2,'aktivitas'=>['Gaming Ringan'],'budget'=>'Menengah','performa'=>'Standar','durasi'=>'2-5 Jam','pc'=>'PC Reguler','ruang'=>'Reguler','spek'=>['Ryzen 5 5600','RAM 32 GB','RTX 3050','SSD 1 TB']],
        ['id'=>3,'aktivitas'=>['Gaming Ringan'],'budget'=>'Tinggi','performa'=>'Tinggi','durasi'=>'>5 Jam','pc'=>'PC Reguler','ruang'=>'Reguler','spek'=>['Ryzen 5 5600','RAM 32 GB','RTX 3050','SSD 1 TB']],
        ['id'=>4,'aktivitas'=>['Gaming Berat'],'budget'=>'Rendah','performa'=>'Standar','durasi'=>'<2 Jam','pc'=>'PC Reguler','ruang'=>'Reguler','spek'=>['Ryzen 5 5600','RAM 32 GB','RTX 3050','SSD 1 TB']],
        ['id'=>5,'aktivitas'=>['Gaming Berat'],'budget'=>'Menengah','performa'=>'Tinggi','durasi'=>'2-5 Jam','pc'=>'PC Reguler','ruang'=>'Reguler','spek'=>['Ryzen 5 5600','RAM 32 GB','RTX 3050','SSD 1 TB']],
        ['id'=>6,'aktivitas'=>['Gaming Berat'],'budget'=>'Tinggi','performa'=>'Maksimal','durasi'=>'>5 Jam','pc'=>'PC Premium','ruang'=>'VIP','spek'=>['Ryzen 9 7900X','RAM 32 GB','RTX 4070','SSD 1 TB']],
        ['id'=>7,'aktivitas'=>['Editing Video'],'budget'=>'Menengah','performa'=>'Tinggi','durasi'=>'2-5 Jam','pc'=>'PC Premium','ruang'=>'VIP','spek'=>['Ryzen 9 7900X','RAM 32 GB','RTX 4070','SSD 1 TB']],
        ['id'=>8,'aktivitas'=>['Editing Video'],'budget'=>'Tinggi','performa'=>'Maksimal','durasi'=>'>5 Jam','pc'=>'PC Premium','ruang'=>'VIP','spek'=>['Ryzen 9 7900X','RAM 32 GB','RTX 4070','SSD 1 TB']],
        ['id'=>9,'aktivitas'=>['Desain Grafis'],'budget'=>'Menengah','performa'=>'Tinggi','durasi'=>'2-5 Jam','pc'=>'PC Premium','ruang'=>'VIP','spek'=>['Ryzen 9 7900X','RAM 32 GB','RTX 4070','SSD 1 TB']],
        ['id'=>10,'aktivitas'=>['Desain Grafis'],'budget'=>'Tinggi','performa'=>'Maksimal','durasi'=>'>5 Jam','pc'=>'PC Premium','ruang'=>'VIP','spek'=>['Ryzen 9 7900X','RAM 32 GB','RTX 4070','SSD 1 TB']],
        ['id'=>11,'aktivitas'=>['Streaming'],'budget'=>'Menengah','performa'=>'Tinggi','durasi'=>'2-5 Jam','pc'=>'PC Premium','ruang'=>'VIP','spek'=>['Ryzen 9 7900X','RAM 32 GB','RTX 4070','SSD 1 TB']],
        ['id'=>12,'aktivitas'=>['Streaming'],'budget'=>'Tinggi','performa'=>'Maksimal','durasi'=>'>5 Jam','pc'=>'PC Premium','ruang'=>'VIP','spek'=>['Ryzen 9 7900X','RAM 32 GB','RTX 4070','SSD 1 TB']],
        ['id'=>13,'aktivitas'=>['Gaming Berat','Streaming'],'budget'=>'Tinggi','performa'=>'Maksimal','durasi'=>null,'pc'=>'PC Premium','ruang'=>'VIP','spek'=>['Ryzen 9 7900X','RAM 32 GB','RTX 4070','SSD 1 TB']],
        ['id'=>14,'aktivitas'=>['Editing Video','Desain Grafis'],'budget'=>'Tinggi','performa'=>'Maksimal','durasi'=>null,'pc'=>'PC Premium','ruang'=>'VIP','spek'=>['Ryzen 9 7900X','RAM 32 GB','RTX 4070','SSD 1 TB']],
        ['id'=>15,'aktivitas'=>['Gaming Ringan','Streaming'],'budget'=>'Menengah','performa'=>'Tinggi','durasi'=>'2-5 Jam','pc'=>'PC Reguler','ruang'=>'Reguler','spek'=>['Ryzen 5 5600','RAM 32 GB','RTX 3050','SSD 1 TB']],
    ];


    /**
     * @param array $input ['aktivitas' => string[], 'budget' => string, 'performa' => string, 'durasi' => string]
     * @return array daftar rekomendasi terurut dari persentase kecocokan tertinggi
     */
    public function rekomendasikan(array $input): array
    {
        $aktivitasUser = $input['aktivitas'] ?? [];
        $budgetUser = $input['budget'] ?? null;
        $performaUser = $input['performa'] ?? null;
        $durasiUser = $input['durasi'] ?? null;

        $hasil = [];

        foreach (self::RULES as $rule) {
            $aktivitasCocok = count(array_intersect($rule['aktivitas'], $aktivitasUser)) > 0;
            $budgetCocok = $rule['budget'] === $budgetUser;
            $performaCocok = $rule['performa'] === $performaUser;
            $durasiCocok = $rule['durasi'] === null || $rule['durasi'] === $durasiUser;

            if (! ($aktivitasCocok && $budgetCocok && $performaCocok && $durasiCocok)) {
                continue;
            }

            $cf = $this->hitungCertaintyFactor($rule, $budgetUser, $performaUser, $durasiUser);

            $hasil[] = [
                'rule_id' => $rule['id'],
                'pc' => $rule['pc'],
                'ruang' => $rule['ruang'],
                'spek' => $rule['spek'],
                'alasan' => $this->buatAlasan($rule),
                'persentase' => round($cf * 100),
            ];
        }

        // Urutkan dari persentase kecocokan tertinggi ke terendah (poin "Hasil Rekomendasi AI")
        usort($hasil, fn ($a, $b) => $b['persentase'] <=> $a['persentase']);

        return $hasil;
    }

    /**
     * CFcombine = CF1 + CF2 × (1 − CF1), diterapkan berurutan untuk tiap
     * fakta yang match pada rule (aktivitas, budget, performa, durasi).
     * Asumsi tingkat keyakinan user (User) = 1.00 untuk tiap fakta yang
     * dia pilih sendiri di form.
     */
    private function hitungCertaintyFactor(array $rule, ?string $budget, ?string $performa, ?string $durasi): float
    {
        $cfList = [];

        foreach ($rule['aktivitas'] as $aktivitas) {
            if (isset(self::MB_AKTIVITAS[$aktivitas])) {
                $cfList[] = self::MB_AKTIVITAS[$aktivitas] * 1.00;
            }
        }

        if ($budget && isset(self::MB_BUDGET[$budget])) {
            $cfList[] = self::MB_BUDGET[$budget] * 1.00;
        }

        if ($performa && isset(self::MB_PERFORMA[$performa])) {
            $cfList[] = self::MB_PERFORMA[$performa] * 1.00;
        }

        if ($rule['durasi'] !== null && $durasi && isset(self::MB_DURASI[$durasi])) {
            $cfList[] = self::MB_DURASI[$durasi] * 1.00;
        }

        if (empty($cfList)) {
            return 0.0;
        }

        $cfCombine = array_shift($cfList);
        foreach ($cfList as $cf) {
            $cfCombine = $cfCombine + $cf * (1 - $cfCombine);
        }

        return min($cfCombine, 1.0);
    }

    private function buatAlasan(array $rule): string
    {
        $aktivitas = implode(' + ', $rule['aktivitas']);
        $durasi = $rule['durasi'] ? " durasi bermain {$rule['durasi']}," : '';

        return "Cocok untuk aktivitas {$aktivitas} dengan budget {$rule['budget']},"
            . " kebutuhan performa {$rule['performa']},{$durasi} direkomendasikan"
            . " di ruang {$rule['ruang']}.";
    }

    public static function daftarAktivitas(): array
    {
        return array_keys(self::MB_AKTIVITAS);
    }

    public static function daftarBudget(): array
    {
        return array_keys(self::MB_BUDGET);
    }

    public static function daftarPerforma(): array
    {
        return array_keys(self::MB_PERFORMA);
    }

    public static function daftarDurasi(): array
    {
        return array_keys(self::MB_DURASI);
    }
}
