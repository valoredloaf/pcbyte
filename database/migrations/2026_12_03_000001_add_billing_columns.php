<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->enum('status', ['active', 'overdue', 'suspended', 'cancelled'])->default('active')->after('discount');
            // Due date of the next bill to generate. Starts on the activation date, then moves one month at a time.
            $table->date('next_billing_date')->nullable()->after('status');
        });

        Schema::table('service_requests', function (Blueprint $table) {
            $table->foreignId('assigned_to')->nullable()->after('user_id')->constrained('users')->nullOnDelete();
            $table->dateTime('scheduled_at')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('service_requests', function (Blueprint $table) {
            $table->dropConstrainedForeignId('assigned_to');
            $table->dropColumn('scheduled_at');
        });

        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropColumn(['status', 'next_billing_date']);
        });
    }
};