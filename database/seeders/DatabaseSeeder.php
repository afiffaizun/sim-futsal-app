<?php

namespace Database\Seeders;

use App\Models\Addon;
use App\Models\Announcement;
use App\Models\Faq;
use App\Models\Field;
use App\Models\Setting;
use App\Models\Tariff;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->settings();
        $this->users();
        $this->fields();
        $this->tariffs();
        $this->addons();
        $this->vouchers();
        $this->content();
    }

    private function settings(): void
    {
        $settings = [
            'brand' => 'Telaga Futsal 1',
            'hero_title' => 'Sekarang Giliranmu',
            'hero_highlight' => '#MainSemakinMudah',
            'hero_description' => 'Pesan lapangan futsal favoritmu dalam hitungan detik. Empat lapangan, buka setiap hari pukul 07.00-23.59 di Condongcatur, Sleman.',
            'address' => 'Jl. Perumnas No. 89, Dabag, Condongcatur, Sleman, Yogyakarta',
            'phone' => '0818-278-300',
            'whatsapp' => '0817-9430-031',
            'instagram' => '@telaga_futsal_1',
            'email' => 'halo@telagafutsal1.id',
            'homepage_image' => '',
            'logo' => '',
            'open_hour' => '07',
            'close_hour' => '23',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }

    private function users(): void
    {
        $users = [
            ['name' => 'Admin Telaga', 'email' => 'admin@telagafutsal.id', 'role' => 'admin', 'phone' => '0812-3456-7890'],
            ['name' => 'Pemilik Telaga', 'email' => 'owner@telagafutsal.id', 'role' => 'owner', 'phone' => '0812-3456-7891'],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                array_merge($user, ['password' => Hash::make($this->passwordFor($user['role']))])
            );
        }
    }

    private function passwordFor(string $role): string
    {
        return match ($role) {
            'admin' => 'admin123',
            'owner' => 'owner123',
            default => 'member123',
        };
    }

    private function fields(): void
    {
        $fields = [
            ['code' => 'A', 'name' => 'Lapangan A', 'description' => null],
            ['code' => 'B', 'name' => 'Lapangan B', 'description' => null],
            ['code' => 'C', 'name' => 'Lapangan C', 'description' => null],
            ['code' => 'D', 'name' => 'Lapangan D', 'description' => null],
        ];

        foreach ($fields as $field) {
            Field::updateOrCreate(['code' => $field['code']], array_merge($field, ['is_active' => true]));
        }
    }

    private function tariffs(): void
    {
        $tariffs = [
            ['day_type' => 'weekday', 'time_type' => 'day', 'price' => 100000],
            ['day_type' => 'weekday', 'time_type' => 'night', 'price' => 120000],
            ['day_type' => 'weekend', 'time_type' => 'day', 'price' => 100000],
            ['day_type' => 'weekend', 'time_type' => 'night', 'price' => 120000],
        ];

        foreach ($tariffs as $tariff) {
            Tariff::updateOrCreate(
                ['day_type' => $tariff['day_type'], 'time_type' => $tariff['time_type']],
                $tariff
            );
        }
    }

    private function addons(): void
    {
        $addons = [
            ['name' => 'Sewa rompi (1 set)', 'price' => 10000],
            ['name' => 'Sewa bola', 'price' => 15000],
            ['name' => 'Air mineral (1 dus)', 'price' => 30000],
        ];

        foreach ($addons as $addon) {
            Addon::updateOrCreate(['name' => $addon['name']], array_merge($addon, ['is_active' => true]));
        }
    }

    private function vouchers(): void
    {
        Voucher::query()->whereIn('code', ['FUTSAL10', 'MALAM20'])->delete();

        Voucher::updateOrCreate(['code' => 'GRATIS1'], ['discount' => 100000, 'is_active' => true]);
    }

    private function content(): void
    {
        Announcement::updateOrCreate(
            ['title' => 'Loyalitas Telaga Futsal 1'],
            ['body' => 'Setiap 10 jam akumulasi main, member mendapat voucher GRATIS1 untuk sewa lapangan gratis 1 jam pada booking berikutnya.', 'is_active' => true]
        );

        Announcement::updateOrCreate(
            ['title' => 'Lapangan D perawatan'],
            ['body' => 'Lapangan D akan menjalani perawatan rumput pada akhir bulan ini. Mohon maaf atas ketidaknyamanannya.', 'is_active' => false]
        );

        $faqs = [
            ['question' => 'Bagaimana cara memesan lapangan?', 'answer' => 'Daftar sebagai member, pilih tanggal dan lapangan, tentukan jam, lalu selesaikan pembayaran melalui QRIS atau tunai di lokasi.'],
            ['question' => 'Metode pembayaran apa saja yang tersedia?', 'answer' => 'Kami menerima pembayaran QRIS (online) dan tunai di kasir sebelum bermain. Setelah pembayaran QRIS dikonfirmasi, pesanan langsung berstatus lunas dan pelanggan wajib menunjukkan bukti pemesanan saat datang.'],
            ['question' => 'Bagaimana pembayaran dilakukan setelah booking?', 'answer' => 'Sistem langsung menerbitkan bukti pemesanan saat booking dikonfirmasi, tanpa timer. Pembayaran dapat dilakukan melalui QRIS atau tunai di kasir sebelum bermain.'],
            ['question' => 'Bisakah saya membatalkan atau mengubah jadwal?', 'answer' => 'Bisa, paling lambat 24 jam sebelum jam main. Durasi pesanan tetap sama saat jadwal diubah.'],
            ['question' => 'Bagaimana mekanisme voucher loyalitas?', 'answer' => 'Akumulasi durasi penyewaan 10 jam, setelahnya member mendapat voucher GRATIS1 untuk sewa lapangan gratis 1 jam pada booking berikutnya.'],
        ];

        foreach ($faqs as $faq) {
            Faq::updateOrCreate(['question' => $faq['question']], $faq);
        }
    }
}
