<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVirtualAttendeeTables extends Migration
{
    public function up()
    {
        // ── Events ────────────────────────────────────────────────────────────
        Schema::create('va_events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('tagline')->nullable();
            $table->text('description')->nullable();
            $table->string('cover_image')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('status')->default('draft'); // draft, upcoming, live, ended
            $table->string('location')->default('Virtual');
            $table->string('organizer')->nullable();
            $table->decimal('ticket_price', 12, 2)->default(0);
            $table->string('currency', 10)->default('NGN');
            $table->json('tags')->nullable();
            $table->timestamps();
        });

        // ── Sessions ──────────────────────────────────────────────────────────
        Schema::create('va_sessions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('va_event_id');
            $table->string('title');
            $table->string('speaker')->nullable();
            $table->string('speaker_title')->nullable();
            $table->string('speaker_avatar')->nullable();
            $table->text('description')->nullable();
            $table->string('youtube_id')->nullable();
            $table->date('date')->nullable();
            $table->string('start_time', 10)->nullable();
            $table->string('end_time', 10)->nullable();
            $table->string('status')->default('upcoming'); // upcoming, live, ended
            $table->string('track')->nullable();
            $table->json('tags')->nullable();
            $table->timestamps();

            $table->index('va_event_id');
        });

        // ── Delegates ─────────────────────────────────────────────────────────
        Schema::create('va_delegates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('va_event_id')->nullable();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('password');
            $table->string('status')->default('pending'); // pending, verified, paid, active, completed
            $table->boolean('verified')->default(false);
            $table->boolean('paid')->default(false);
            $table->timestamp('paid_at')->nullable();
            $table->string('qr_code')->nullable()->unique();
            $table->string('role')->default('delegate'); // delegate, speaker
            $table->string('company')->nullable();
            $table->string('job_title')->nullable();
            $table->string('avatar_initials', 5)->nullable();
            $table->string('email_verification_token')->nullable();
            $table->string('payment_reference')->nullable();
            $table->timestamps();

            $table->index('va_event_id');
            $table->index('status');
        });

        // ── Questions (Q&A per session) ───────────────────────────────────────
        Schema::create('va_questions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('va_session_id');
            $table->unsignedBigInteger('va_delegate_id');
            $table->string('delegate_name');
            $table->text('body');
            $table->unsignedInteger('upvotes')->default(0);
            $table->boolean('is_answered')->default(false);
            $table->timestamps();

            $table->index('va_session_id');
            $table->index('va_delegate_id');
        });

        // ── Polls ─────────────────────────────────────────────────────────────
        Schema::create('va_polls', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('va_session_id');
            $table->text('question');
            $table->timestamp('ends_at')->nullable();
            $table->string('status')->default('active'); // active, closed
            $table->timestamps();

            $table->index('va_session_id');
        });

        // ── Poll Options ──────────────────────────────────────────────────────
        Schema::create('va_poll_options', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('va_poll_id');
            $table->string('label');
            $table->unsignedInteger('votes')->default(0);
            $table->timestamps();

            $table->index('va_poll_id');
        });

        // ── Poll Votes (one per delegate per poll) ────────────────────────────
        Schema::create('va_poll_votes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('va_poll_id');
            $table->unsignedBigInteger('va_poll_option_id');
            $table->unsignedBigInteger('va_delegate_id');
            $table->timestamps();

            $table->unique(['va_poll_id', 'va_delegate_id']); // one vote per delegate per poll
            $table->index('va_poll_id');
            $table->index('va_delegate_id');
        });

        // ── Attendances ───────────────────────────────────────────────────────
        Schema::create('va_attendances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('va_delegate_id');
            $table->unsignedBigInteger('va_session_id');
            $table->timestamp('joined_at')->nullable();
            $table->timestamp('left_at')->nullable();
            $table->unsignedInteger('duration_minutes')->nullable();
            $table->timestamps();

            $table->index('va_delegate_id');
            $table->index('va_session_id');
        });

        // ── Certificates ──────────────────────────────────────────────────────
        Schema::create('va_certificates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('va_delegate_id');
            $table->unsignedBigInteger('va_event_id');
            $table->string('delegate_name');
            $table->string('event_title');
            $table->unsignedInteger('sessions_attended')->default(0);
            $table->timestamp('issued_at')->nullable();
            $table->string('credential_id')->unique();
            $table->timestamps();

            $table->unique(['va_delegate_id', 'va_event_id']);
            $table->index('va_delegate_id');
            $table->index('va_event_id');
        });

        // ── Delegate Logs (audit trail) ───────────────────────────────────────
        Schema::create('va_delegate_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('va_delegate_id');
            $table->unsignedBigInteger('admin_user_id')->nullable();
            $table->string('action');
            $table->json('details')->nullable();
            $table->timestamps();

            $table->index('va_delegate_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('va_delegate_logs');
        Schema::dropIfExists('va_certificates');
        Schema::dropIfExists('va_attendances');
        Schema::dropIfExists('va_poll_votes');
        Schema::dropIfExists('va_poll_options');
        Schema::dropIfExists('va_polls');
        Schema::dropIfExists('va_questions');
        Schema::dropIfExists('va_delegates');
        Schema::dropIfExists('va_sessions');
        Schema::dropIfExists('va_events');
    }
}
