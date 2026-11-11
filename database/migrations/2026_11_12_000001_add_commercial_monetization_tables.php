<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Add financial revenue split columns to orders table
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'platform_commission')) {
                $table->decimal('platform_commission', 10, 2)->default(0.00)->after('total');
            }
            if (!Schema::hasColumn('orders', 'creator_royalty')) {
                $table->decimal('creator_royalty', 10, 2)->default(0.00)->after('platform_commission');
            }
            if (!Schema::hasColumn('orders', 'supplier_payout')) {
                $table->decimal('supplier_payout', 10, 2)->default(0.00)->after('creator_royalty');
            }
            if (!Schema::hasColumn('orders', 'royalty_recipient_id')) {
                $table->foreignId('royalty_recipient_id')->nullable()->after('supplier_payout')->constrained('users')->nullOnDelete();
            }
        });

        // 2. Bulk & Corporate Quote Requests (High-Ticket B2B / Club Leads)
        if (!Schema::hasTable('bulk_quotes')) {
            Schema::create('bulk_quotes', function (Blueprint $table) {
                $table->id();
                $table->string('quote_number')->unique();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('contact_name');
                $table->string('phone');
                $table->string('email')->nullable();
                $table->string('university');
                $table->string('organization_name');
                $table->string('product_type')->default('hoodie');
                $table->string('fabric_preference')->nullable();
                $table->integer('quantity')->default(50);
                $table->decimal('estimated_unit_price', 10, 2)->default(0.00);
                $table->decimal('quoted_unit_price', 10, 2)->nullable();
                $table->date('event_date')->nullable();
                $table->text('notes')->nullable();
                $table->text('admin_response')->nullable();
                $table->string('status')->default('pending'); // pending, quoted, approved, converted, closed
                $table->timestamps();
            });
        }

        // 3. Supplier Payout Settlements Ledger
        if (!Schema::hasTable('supplier_payouts')) {
            Schema::create('supplier_payouts', function (Blueprint $table) {
                $table->id();
                $table->string('payout_reference')->unique();
                $table->foreignId('supplier_id')->constrained()->cascadeOnDelete();
                $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
                $table->decimal('amount', 10, 2);
                $table->string('payment_method')->default('bank_transfer'); // bkash, nagad, bank_transfer
                $table->string('account_details')->nullable();
                $table->string('status')->default('completed'); // pending, completed
                $table->text('notes')->nullable();
                $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();
            });
        }

        // 4. Seed commercial monetization rate settings
        $now = now();
        $defaults = [
            [
                'key' => 'platform_commission_percent',
                'value' => '15.00',
                'group' => 'monetization',
                'type' => 'decimal',
                'label' => 'Platform Commission Rate (%)',
                'description' => 'Percentage commission retained by CampusDrop as net profit on every merchandise order.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'creator_royalty_percent',
                'value' => '8.00',
                'group' => 'monetization',
                'type' => 'decimal',
                'label' => 'Community Designer Royalty (%)',
                'description' => 'Royalty percentage credited to creators when shoppers order a community-published design.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        foreach ($defaults as $row) {
            DB::table('settings')->updateOrInsert(['key' => $row['key']], $row);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier_payouts');
        Schema::dropIfExists('bulk_quotes');

        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'royalty_recipient_id')) {
                $table->dropForeign(['royalty_recipient_id']);
                $table->dropColumn('royalty_recipient_id');
            }
            foreach (['platform_commission', 'creator_royalty', 'supplier_payout'] as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
