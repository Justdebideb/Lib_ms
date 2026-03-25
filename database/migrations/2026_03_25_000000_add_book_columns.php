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
        Schema::table('books', function (Blueprint $table) {
            $table->string('title')->nullable()->after('id');
            $table->string('isbn')->nullable()->after('title');
            $table->text('description')->nullable()->after('isbn');
            $table->foreignId('author_id')->nullable()->constrained()->onDelete('set null')->after('description');
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('set null')->after('author_id');
            $table->integer('total_copies')->default(1)->after('category_id');
            $table->integer('available_copies')->default(1)->after('total_copies');
            $table->enum('status', ['available', 'borrowed', 'unavailable'])->default('available')->after('available_copies');
            $table->string('publisher')->nullable()->after('status');
            $table->date('published_date')->nullable()->after('publisher');
            $table->integer('pages')->nullable()->after('published_date');
            $table->string('language')->default('English')->after('pages');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn([
                'title', 'isbn', 'description', 'author_id', 'category_id',
                'total_copies', 'available_copies', 'status', 'publisher',
                'published_date', 'pages', 'language'
            ]);
        });
    }
};
