<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('order_automations', function (Blueprint $table) {
        $table->string('customer_response')->nullable(); // e.g. 'approved' or 'changes_requested'
        $table->text('response_note')->nullable(); // if they add a comment
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_automations', function (Blueprint $table) {
            //
        });
    }
};
