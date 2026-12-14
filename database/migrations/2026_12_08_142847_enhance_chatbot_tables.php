<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('chatbot_knowledge')) {
            Schema::table('chatbot_knowledge', function (Blueprint $table) {
                if (!Schema::hasColumn('chatbot_knowledge', 'bot_type')) {
                    $table->string('bot_type', 20)->default('umum');
                }
            });
            Schema::table('chatbot_knowledge', function (Blueprint $table) {
                if (!Schema::hasColumn('chatbot_knowledge', 'kategori')) {
                    $table->string('kategori', 60)->nullable();
                }
            });
            Schema::table('chatbot_knowledge', function (Blueprint $table) {
                if (!Schema::hasColumn('chatbot_knowledge', 'prioritas')) {
                    $table->unsignedInteger('prioritas')->default(0);
                }
            });
        }

        if (Schema::hasTable('chatbot_logs')) {
            Schema::table('chatbot_logs', function (Blueprint $table) {
                if (!Schema::hasColumn('chatbot_logs', 'bot_type')) {
                    $table->string('bot_type', 20)->default('keuangan');
                }
            });
            Schema::table('chatbot_logs', function (Blueprint $table) {
                if (!Schema::hasColumn('chatbot_logs', 'status')) {
                    $table->string('status', 20)->default('answered');
                }
            });
            Schema::table('chatbot_logs', function (Blueprint $table) {
                if (!Schema::hasColumn('chatbot_logs', 'metadata')) {
                    $table->text('metadata')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('chatbot_logs')) {
            Schema::table('chatbot_logs', function (Blueprint $table) {
                if (Schema::hasColumn('chatbot_logs', 'metadata')) $table->dropColumn('metadata');
            });
            Schema::table('chatbot_logs', function (Blueprint $table) {
                if (Schema::hasColumn('chatbot_logs', 'status')) $table->dropColumn('status');
            });
            Schema::table('chatbot_logs', function (Blueprint $table) {
                if (Schema::hasColumn('chatbot_logs', 'bot_type')) $table->dropColumn('bot_type');
            });
        }
        if (Schema::hasTable('chatbot_knowledge')) {
            Schema::table('chatbot_knowledge', function (Blueprint $table) {
                if (Schema::hasColumn('chatbot_knowledge', 'prioritas')) $table->dropColumn('prioritas');
            });
            Schema::table('chatbot_knowledge', function (Blueprint $table) {
                if (Schema::hasColumn('chatbot_knowledge', 'kategori')) $table->dropColumn('kategori');
            });
            Schema::table('chatbot_knowledge', function (Blueprint $table) {
                if (Schema::hasColumn('chatbot_knowledge', 'bot_type')) $table->dropColumn('bot_type');
            });
        }
    }
};
