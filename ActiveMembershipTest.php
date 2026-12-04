<?php

declare(strict_types=1);

namespace LaravelExamples\DatabaseExistenceChecks\Tests;

use LaravelExamples\DatabaseExistenceChecks\ActiveMembership;
use Illuminate\Database\ConnectionInterface;
use PHPUnit\Framework\TestCase;

final class ActiveMembershipTest extends TestCase
{
    private \Illuminate\Database\Connection $db;

    protected function setUp(): void
    {
        $manager = new \Illuminate\Database\Capsule\Manager();
        $manager->addConnection(['driver' => 'sqlite', 'database' => ':memory:']);
        $this->db = $manager->getConnection();
        $this->db->getPdo()->exec("CREATE TABLE workspace_members (workspace_id INTEGER NOT NULL, user_id INTEGER NOT NULL, revoked_at TEXT NULL)");
    }

    public function test_ignores_revoked_and_other_workspace_memberships(): void
    {
        $this->db->table('workspace_members')->insert([
            ['workspace_id' => 1, 'user_id' => 20, 'revoked_at' => null],
            ['workspace_id' => 2, 'user_id' => 20, 'revoked_at' => '2026-01-01'],
        ]);
        $members = new ActiveMembership($this->db);
        self::assertTrue($members->exists(1, 20));
        self::assertFalse($members->exists(2, 20));
        self::assertFalse($members->exists(1, 21));
    }
}
