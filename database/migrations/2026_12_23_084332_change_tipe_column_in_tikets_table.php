
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tikets', function (Blueprint $table) {
            $table->string('tipe')->change();
        });
    }

    public function down(): void
    {
        $tipeBaru = DB::table('tikets')
            ->whereNotIn('tipe', ['reguler', 'premium'])
            ->exists();

        if ($tipeBaru) {
            throw new RuntimeException(
                'Tidak dapat mengembalikan enum karena masih ada tipe tiket baru.'
            );
        }

        Schema::table('tikets', function (Blueprint $table) {
            $table->enum('tipe', ['reguler', 'premium'])->change();
        });
    }
};
