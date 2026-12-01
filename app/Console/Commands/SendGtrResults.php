<?php

namespace App\Console\Commands;

use App\Models\GtrRegistration;
use App\Models\GtrSetting;
use Illuminate\Console\Command;

/**
 * Blast email hasil lomba ke peserta FINISHER / DNF / DQ (yang punya halaman hasil).
 * Hanya setelah hasil dipublikasikan. Tiap peserta hanya dikirimi sekali (result_email_sent_at).
 */
class SendGtrResults extends Command
{
    protected $signature = 'gtr:send-results
        {--dry-run : Tampilkan jumlah penerima tanpa mengirim}
        {--test= : Kirim satu contoh ke email ini (tidak menandai terkirim)}
        {--bib= : Peserta untuk contoh --test}
        {--resend : Kirim ulang juga ke yang sudah pernah dikirimi}
        {--sleep=2 : Jeda detik antar email (batas SMTP Gmail)}';

    protected $description = 'Kirim email hasil lomba GTR ke masing-masing peserta';

    public function handle(): int
    {
        if (! GtrSetting::first()?->results_published) {
            $this->error('Hasil belum dipublikasikan.');

            return self::FAILURE;
        }

        $query = GtrRegistration::with(['category', 'result'])
            ->where('payment_status', 'paid')
            ->whereNotNull('bib_number')
            ->whereNotNull('email')->where('email', '!=', '')
            ->whereHas('result', fn ($q) => $q->whereIn('status', ['finisher', 'dnf', 'dq']))
            ->when(! $this->option('resend'), fn ($q) => $q->whereNull('result_email_sent_at'));

        if ($email = $this->option('test')) {
            $reg = $this->option('bib')
                ? GtrRegistration::with(['category', 'result'])->where('bib_number', $this->option('bib'))->first()
                : (clone $query)->first();
            if (! $reg) {
                $this->error('Peserta contoh tidak ditemukan.');

                return self::FAILURE;
            }
            $reg->email = $email; // hanya di memori, tidak disimpan
            $ok = $reg->sendRaceResult();
            $this->info($ok ? "Contoh (BIB {$reg->bib_number}) terkirim ke {$email}." : 'Gagal mengirim contoh (cek log mail).');

            return $ok ? self::SUCCESS : self::FAILURE;
        }

        $total = (clone $query)->count();
        if ($this->option('dry-run')) {
            $this->info("[dry-run] {$total} penerima.");

            return self::SUCCESS;
        }

        $sent = 0;
        $failed = [];
        $sleep = max(0, (int) $this->option('sleep'));
        $query->chunkById(50, function ($regs) use (&$sent, &$failed, $sleep) {
            foreach ($regs as $reg) {
                if ($reg->sendRaceResult()) {
                    $reg->forceFill(['result_email_sent_at' => now()])->saveQuietly();
                    $sent++;
                } else {
                    $failed[] = $reg->bib_number;
                }
                if ($sleep) {
                    sleep($sleep);
                }
            }
        });

        $this->info("{$sent} dari {$total} email hasil terkirim.");
        if ($failed) {
            $this->warn('Gagal BIB: '.implode(', ', $failed));
        }

        return self::SUCCESS;
    }
}
