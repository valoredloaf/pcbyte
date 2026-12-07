<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // What a technician collected from a customer's PisoWiFi unit during a harvest job.
        Schema::create('harvest_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('technician_id')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('amount_collected', 10, 2);
            $table->dateTime('collected_at');
            $table->string('notes')->nullable();
            $table->timestamps();
        });

        // Listed / Unlisted switch for the storefront. The products themselves stay in the POS database.
        Schema::create('product_listings', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('product_id')->unique();
            $table->boolean('is_listed')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_listings');
        Schema::dropIfExists('harvest_records');
    }
};