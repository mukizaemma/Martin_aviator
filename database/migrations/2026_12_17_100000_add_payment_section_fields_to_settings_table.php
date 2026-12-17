<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->string('payment_heading')->nullable();
            $table->text('payment_intro')->nullable();
            $table->text('payment_methods')->nullable();
            $table->string('payment_support_text')->nullable();
            $table->text('payment_policies')->nullable();
        });

        // Keep what the site showed before (it was hard-coded in the template).
        DB::table('settings')->whereNull('payment_heading')->update([
            'payment_heading' => Setting::DEFAULT_PAYMENT_HEADING,
            'payment_intro' => Setting::DEFAULT_PAYMENT_INTRO,
            'payment_methods' => json_encode(Setting::defaultPaymentMethods()),
            'payment_support_text' => Setting::DEFAULT_PAYMENT_SUPPORT_TEXT,
            'payment_policies' => json_encode(Setting::defaultPaymentPolicies()),
        ]);
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'payment_heading',
                'payment_intro',
                'payment_methods',
                'payment_support_text',
                'payment_policies',
            ]);
        });
    }
};
