<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Brings the schema in line with the PesaPal-only subscription flow.
 * Every step is guarded, so it is safe to run on a database that already has some of these.
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->preparePlans();
        $this->prepareSubscriptions();
        $this->createSubscriptionPayments();
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_payments');

        if (Schema::hasColumn('subscriptions', 'billing_period')) {
            Schema::table('subscriptions', function (Blueprint $table) {
                $table->dropColumn('billing_period');
            });
        }
        // subscription_plans columns and the plan enum->varchar change are left in place on purpose.
    }

    private function preparePlans(): void
    {
        if (!Schema::hasTable('subscription_plans')) {
            Schema::create('subscription_plans', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->text('description')->nullable();
                $table->decimal('monthly_price', 12, 2)->default(0);
                $table->decimal('quarterly_price', 12, 2)->nullable();
                $table->decimal('semi_annual_price', 12, 2)->nullable();
                $table->decimal('annual_price', 12, 2)->nullable();
                $table->unsignedInteger('max_users')->nullable();
                $table->unsignedInteger('max_books')->nullable();
                $table->json('features')->nullable();
                $table->boolean('is_active')->default(true);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });

            return;
        }

        $columns = [
            'name'              => fn (Blueprint $t) => $t->string('name')->nullable(),
            'slug'              => fn (Blueprint $t) => $t->string('slug')->nullable(),
            'description'       => fn (Blueprint $t) => $t->text('description')->nullable(),
            'monthly_price'     => fn (Blueprint $t) => $t->decimal('monthly_price', 12, 2)->default(0),
            'quarterly_price'   => fn (Blueprint $t) => $t->decimal('quarterly_price', 12, 2)->nullable(),
            'semi_annual_price' => fn (Blueprint $t) => $t->decimal('semi_annual_price', 12, 2)->nullable(),
            'annual_price'      => fn (Blueprint $t) => $t->decimal('annual_price', 12, 2)->nullable(),
            'max_users'         => fn (Blueprint $t) => $t->unsignedInteger('max_users')->nullable(),
            'max_books'         => fn (Blueprint $t) => $t->unsignedInteger('max_books')->nullable(),
            'features'          => fn (Blueprint $t) => $t->json('features')->nullable(),
            'is_active'         => fn (Blueprint $t) => $t->boolean('is_active')->default(true),
            'sort_order'        => fn (Blueprint $t) => $t->unsignedInteger('sort_order')->default(0),
        ];

        foreach ($columns as $name => $definition) {
            if (!Schema::hasColumn('subscription_plans', $name)) {
                Schema::table('subscription_plans', fn (Blueprint $table) => $definition($table));
            }
        }

        // Old schema had a single "price": keep it as the monthly price.
        if (Schema::hasColumn('subscription_plans', 'price')) {
            DB::table('subscription_plans')
                ->where('monthly_price', 0)
                ->update(['monthly_price' => DB::raw('price')]);
        }
    }

    private function prepareSubscriptions(): void
    {
        if (!Schema::hasColumn('subscriptions', 'billing_period')) {
            Schema::table('subscriptions', function (Blueprint $table) {
                $table->string('billing_period', 20)->default('monthly')->after('payment_method');
            });
        }

        // enum('basic','premium','enterprise') would reject any plan slug added later.
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE subscriptions MODIFY plan VARCHAR(50) NOT NULL');
        }
    }

    private function createSubscriptionPayments(): void
    {
        if (Schema::hasTable('subscription_payments')) {
            return;
        }

        Schema::create('subscription_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subscription_id')->constrained('subscriptions')->cascadeOnDelete();
            $table->string('invoice_number', 50)->unique();   // also the PesaPal merchant reference
            $table->decimal('amount', 12, 2);
            $table->string('currency', 3)->default('TZS');
            $table->string('status', 20)->default('pending')->index();
            $table->date('billing_period_start')->nullable();
            $table->date('billing_period_end')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->string('payment_method', 50)->nullable();
            $table->string('transaction_reference')->nullable()->index(); // PesaPal OrderTrackingId
            $table->text('notes')->nullable();                // JSON snapshot of what was bought
            $table->timestamps();
        });
    }
};
