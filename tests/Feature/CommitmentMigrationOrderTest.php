<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CommitmentMigrationOrderTest extends TestCase
{
    public function test_commitments_reference_prayer_requests_after_migrations_run(): void
    {
        $this->assertTrue(Schema::hasTable('prayer_requests'));
        $this->assertTrue(Schema::hasColumn('commitments', 'prayer_request_id'));
        $this->assertTrue(Schema::hasForeignKey('commitments', ['prayer_request_id']));
    }
}
