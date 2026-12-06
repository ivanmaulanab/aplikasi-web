<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('bookings', 'date') && ! Schema::hasColumn('bookings', 'booking_date')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->renameColumn('date', 'booking_date');
            });
        }

        Schema::table('bookings', function (Blueprint $table) {
            if (! Schema::hasColumn('bookings', 'borrower_name')) {
                $table->string('borrower_name', 150)->nullable()->after('room_id');
            }
            if (! Schema::hasColumn('bookings', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable()->after('status');
            }
            if (! Schema::hasColumn('bookings', 'supporting_document_path')) {
                $table->string('supporting_document_path')->nullable()->after('rejection_reason');
            }
            if (! Schema::hasColumn('bookings', 'supporting_document_name')) {
                $table->string('supporting_document_name')->nullable()->after('supporting_document_path');
            }
            if (! Schema::hasColumn('bookings', 'reviewed_by')) {
                $table->foreignId('reviewed_by')->nullable()->after('supporting_document_name')->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('bookings', 'reviewed_at')) {
                $table->timestamp('reviewed_at')->nullable()->after('reviewed_by');
            }
            if (! Schema::hasColumn('bookings', 'cancelled_at')) {
                $table->timestamp('cancelled_at')->nullable()->after('reviewed_at');
            }
        });

        Schema::table('rooms', function (Blueprint $table) {
            if (! Schema::hasColumn('rooms', 'description')) {
                $table->text('description')->nullable()->after('facilities');
            }
            if (! Schema::hasColumn('rooms', 'image_path')) {
                $table->string('image_path')->nullable()->after('description');
            }
        });

        Schema::table('peminjamans', function (Blueprint $table) {
            if (! Schema::hasColumn('peminjamans', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('peminjamans', 'document_path')) {
                $table->string('document_path')->nullable()->after('keperluan');
            }
            if (! Schema::hasColumn('peminjamans', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable()->after('document_path');
            }
        });
    }

    public function down(): void
    {
        Schema::table('peminjamans', function (Blueprint $table) {
            if (Schema::hasColumn('peminjamans', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }
            $columns = array_values(array_filter(
                ['document_path', 'rejection_reason'],
                fn (string $col) => Schema::hasColumn('peminjamans', $col),
            ));
            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });

        Schema::table('rooms', function (Blueprint $table) {
            $columns = array_values(array_filter(
                ['description', 'image_path'],
                fn (string $col) => Schema::hasColumn('rooms', $col),
            ));
            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });

        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'reviewed_by')) {
                $table->dropConstrainedForeignId('reviewed_by');
            }
            $columns = array_values(array_filter(
                [
                    'borrower_name',
                    'rejection_reason',
                    'supporting_document_path',
                    'supporting_document_name',
                    'reviewed_at',
                    'cancelled_at',
                ],
                fn (string $col) => Schema::hasColumn('bookings', $col),
            ));
            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });

        if (Schema::hasColumn('bookings', 'booking_date') && ! Schema::hasColumn('bookings', 'date')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->renameColumn('booking_date', 'date');
            });
        }
    }
};
