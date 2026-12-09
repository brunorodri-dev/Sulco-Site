<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('code')->unique();
            $table->string('customer_name');
            $table->string('email')->nullable();
            $table->string('zip', 12);
            $table->string('address');
            $table->string('city');
            $table->string('region', 2);
            $table->string('payment_method', 20)->default('credit');
            $table->decimal('subtotal', 8, 2)->default(0);
            $table->decimal('shipping', 8, 2)->default(0);
            $table->decimal('total', 8, 2)->default(0);
            $table->string('status', 20)->default('preparing');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
