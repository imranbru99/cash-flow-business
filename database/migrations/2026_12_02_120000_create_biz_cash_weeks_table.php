<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('biz_cash_weeks', function (Blueprint $table) {
            $table->id();
            $table->date('week_of')->nullable();
            $table->decimal('in_amount', 12, 2)->default(0);
            $table->decimal('out_amount', 12, 2)->default(0);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('biz_cash_weeks');
    }
};
