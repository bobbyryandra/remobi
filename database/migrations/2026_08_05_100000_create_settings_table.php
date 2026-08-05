<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('group', 50)->default('company');
            $table->string('key', 100);
            $table->text('value')->nullable();
            $table->string('type', 20)->default('string');
            $table->string('label', 100)->nullable();
            $table->timestamps();

            $table->unique(['group', 'key']);
        });

        // Seed default settings
        $defaults = [
            ['company', 'nama_perusahaan', 'Remobi', 'string', 'Nama Perusahaan'],
            ['company', 'nama_legal', 'PT Remobi Indonesia', 'string', 'Nama Legal'],
            ['company', 'npwp', '', 'string', 'NPWP'],
            ['company', 'alamat', '', 'text', 'Alamat'],
            ['company', 'kota', '', 'string', 'Kota'],
            ['company', 'kode_pos', '', 'string', 'Kode Pos'],
            ['company', 'telp', '', 'string', 'Telepon'],
            ['company', 'email', '', 'string', 'Email'],
            ['company', 'website', '', 'string', 'Website'],
            ['company', 'logo', '', 'string', 'Logo URL'],

            ['tarif', 'tarif_default_harian', '500000', 'number', 'Tarif Harian Default'],
            ['tarif', 'tarif_default_mingguan', '3000000', 'number', 'Tarif Mingguan Default'],
            ['tarif', 'tarif_default_bulanan', '12000000', 'number', 'Tarif Bulanan Default'],
            ['tarif', 'ppn_rate', '11', 'number', 'PPN (%)'],
            ['tarif', 'dp_percent', '30', 'number', 'DP Minimum (%)'],
            ['tarif', 'deposit_amount', '200000', 'number', 'Deposit'],

            ['policy', 'overtime_rate_per_hour', '50000', 'number', 'Overtime per Jam'],
            ['policy', 'late_return_penalty', '100000', 'number', 'Denda Telat (per hari)'],
            ['policy', 'delivery_fee', '50000', 'number', 'Biaya Antar/Jemput'],
            ['policy', 'extra_km_rate', '2000', 'number', 'Tarif Extra KM'],
            ['policy', 'max_km_per_day', '300', 'number', 'Limit KM per Hari'],
            ['policy', 'cancel_fee_percent', '10', 'number', 'Fee Pembatalan (%)'],

            ['midtrans', 'merchant_id', '', 'string', 'Midtrans Merchant ID'],
            ['midtrans', 'server_key', '', 'string', 'Midtrans Server Key'],
            ['midtrans', 'client_key', '', 'string', 'Midtrans Client Key'],
            ['midtrans', 'snap_url', 'https://app.midtrans.com/snap/v1/transactions', 'string', 'Snap URL'],
            ['midtrans', 'is_production', '0', 'boolean', 'Mode Production'],
            ['midtrans', 'enable_payment', '0', 'boolean', 'Aktifkan Midtrans'],

            ['whatsapp', 'fonnte_token', '', 'string', 'Fonnte API Token'],
            ['whatsapp', 'sender_number', '', 'string', 'Nomor Sender'],
            ['whatsapp', 'enable_wa', '0', 'boolean', 'Aktifkan WhatsApp'],
            ['whatsapp', 'notif_booking_confirm', '1', 'boolean', 'Notif Booking Confirm'],
            ['whatsapp', 'notif_invoice', '1', 'boolean', 'Notif Invoice'],
            ['whatsapp', 'notif_reminder', '1', 'boolean', 'Notif Reminder'],
            ['whatsapp', 'notif_serah_terima', '1', 'boolean', 'Notif Serah Terima'],

            ['kledo', 'client_id', '', 'string', 'Kledo Client ID'],
            ['kledo', 'client_secret', '', 'string', 'Kledo Client Secret'],
            ['kledo', 'subdomain', '', 'string', 'Kledo Subdomain'],
            ['kledo', 'access_token', '', 'string', 'Kledo Access Token'],
            ['kledo', 'enable_sync', '0', 'boolean', 'Aktifkan Kledo Sync'],
        ];

        foreach ($defaults as $d) {
            DB::table('settings')->insert([
                'group'      => $d[0],
                'key'        => $d[1],
                'value'      => $d[2],
                'type'       => $d[3],
                'label'      => $d[4],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
