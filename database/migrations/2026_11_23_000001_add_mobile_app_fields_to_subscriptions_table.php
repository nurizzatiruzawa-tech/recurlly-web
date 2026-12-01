<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->string('currency')->default('USD')->after('price');
            $table->string('category')->default('Entertainment')->after('currency');
            $table->date('renewal_date')->nullable()->after('billing_cycle');
            $table->boolean('is_active')->default(true)->after('renewal_date');
            $table->integer('remind_days_before')->default(3)->after('is_active');
            $table->string('payment_method')->default('Visa •••• 4242')->after('remind_days_before');
            $table->string('card_color')->default('#F7D267')->after('payment_method');
            $table->string('icon_color')->default('#6366f1')->after('card_color');
            $table->string('logo_type')->default('generic')->after('icon_color');
            $table->text('notes')->nullable()->after('logo_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropColumn([
                'currency',
                'category',
                'renewal_date',
                'is_active',
                'remind_days_before',
                'payment_method',
                'card_color',
                'icon_color',
                'logo_type',
                'notes',
            ]);
        });
    }
};
