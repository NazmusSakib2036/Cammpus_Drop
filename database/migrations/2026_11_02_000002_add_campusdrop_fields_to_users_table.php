<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('customer')->after('email')->index(); // super_admin, admin, customer, club_rep, designer, supplier
            $table->string('phone')->nullable()->after('role');
            $table->string('avatar')->nullable()->after('phone');
            $table->foreignId('university_id')->nullable()->after('avatar')->constrained()->nullOnDelete();
            $table->foreignId('department_id')->nullable()->after('university_id')->constrained()->nullOnDelete();
            $table->string('student_id')->nullable()->after('department_id');
            $table->text('bio')->nullable()->after('student_id');
            $table->string('status')->default('active')->after('bio'); // active, suspended, pending
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['university_id']);
            $table->dropForeign(['department_id']);
            $table->dropColumn([
                'role',
                'phone',
                'avatar',
                'university_id',
                'department_id',
                'student_id',
                'bio',
                'status',
            ]);
        });
    }
};

