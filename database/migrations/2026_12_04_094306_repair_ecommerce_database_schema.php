
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Update Products Table
        |--------------------------------------------------------------------------
        */

        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'category_id')) {
                $table->foreignId('category_id')
                    ->nullable()
                    ->constrained('categories')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('products', 'is_available')) {
                $table->boolean('is_available')->default(true);
            }
        });

        /*
        |--------------------------------------------------------------------------
        | 2. Update Users Table
        |--------------------------------------------------------------------------
        */

        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role', 20)->default('customer');
            }

            if (!Schema::hasColumn('users', 'loyalty_points')) {
                $table->unsignedInteger('loyalty_points')->default(0);
            }
        });

        /*
        |--------------------------------------------------------------------------
        | 3. Ingredients Table
        |--------------------------------------------------------------------------
        */

        if (!Schema::hasTable('ingredients')) {
            Schema::create('ingredients', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('unit', 30);
                $table->decimal('stock_qty', 10, 2)->default(0);
                $table->decimal('reorder_threshold', 10, 2)->default(0);
                $table->timestamps();
            });
        }

        /*
        |--------------------------------------------------------------------------
        | 4. Orders Table
        |--------------------------------------------------------------------------
        */

        if (!Schema::hasTable('orders')) {
            Schema::create('orders', function (Blueprint $table) {
                $table->id();

                $table->foreignId('customer_id')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();

                $table->foreignId('handled_by_staff_id')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();

                $table->string('status', 30)->default('pending');
                $table->decimal('total_amount', 10, 2)->default(0);

                $table->timestamps();
            });
        }

        /*
        |--------------------------------------------------------------------------
        | 5. Product Recipes Table
        |--------------------------------------------------------------------------
        */

        if (!Schema::hasTable('product_recipes')) {
            Schema::create('product_recipes', function (Blueprint $table) {
                $table->id();

                $table->foreignId('product_id')
                    ->constrained('products')
                    ->cascadeOnDelete();

                $table->foreignId('ingredient_id')
                    ->constrained('ingredients')
                    ->cascadeOnDelete();

                $table->decimal('quantity_required', 10, 2);

                $table->timestamps();

                $table->unique(['product_id', 'ingredient_id']);
            });
        }

        /*
        |--------------------------------------------------------------------------
        | 6. Order Items Table
        |--------------------------------------------------------------------------
        */

        if (!Schema::hasTable('order_items')) {
            Schema::create('order_items', function (Blueprint $table) {
                $table->id();

                $table->foreignId('order_id')
                    ->constrained('orders')
                    ->cascadeOnDelete();

                $table->foreignId('product_id')
                    ->constrained('products')
                    ->restrictOnDelete();

                $table->unsignedInteger('quantity')->default(1);
                $table->decimal('unit_price', 10, 2);

                $table->string('sugar_level', 20)->nullable();
                $table->string('ice_level', 30)->nullable();
                $table->text('toppings_note')->nullable();

                $table->timestamps();
            });
        }

        /*
        |--------------------------------------------------------------------------
        | 7. Payments Table
        |--------------------------------------------------------------------------
        */

        if (!Schema::hasTable('payments')) {
            Schema::create('payments', function (Blueprint $table) {
                $table->id();

                $table->foreignId('order_id')
                    ->unique()
                    ->constrained('orders')
                    ->cascadeOnDelete();

                $table->string('method', 50);
                $table->decimal('amount', 10, 2);
                $table->string('status', 30)->default('pending');
                $table->timestamp('paid_at')->nullable();

                $table->timestamps();
            });
        }

        /*
        |--------------------------------------------------------------------------
        | 8. Stock Logs Table
        |--------------------------------------------------------------------------
        */

        if (!Schema::hasTable('stock_logs')) {
            Schema::create('stock_logs', function (Blueprint $table) {
                $table->id();

                $table->foreignId('ingredient_id')
                    ->constrained('ingredients')
                    ->restrictOnDelete();

                $table->foreignId('user_id')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();

                $table->foreignId('order_id')
                    ->nullable()
                    ->constrained('orders')
                    ->nullOnDelete();

                $table->string('change_type', 30);
                $table->decimal('quantity_delta', 10, 2);
                $table->text('notes')->nullable();

                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_logs');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('product_recipes');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('ingredients');

        if (Schema::hasColumn('products', 'category_id')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropForeign(['category_id']);
                $table->dropColumn('category_id');
            });
        }

        if (Schema::hasColumn('products', 'is_available')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('is_available');
            });
        }

        Schema::table('users', function (Blueprint $table) {
            $columns = [];

            if (Schema::hasColumn('users', 'role')) {
                $columns[] = 'role';
            }

            if (Schema::hasColumn('users', 'loyalty_points')) {
                $columns[] = 'loyalty_points';
            }

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};

