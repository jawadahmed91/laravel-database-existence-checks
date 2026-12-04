<?php

declare(strict_types=1);

namespace LaravelExamples\DatabaseExistenceChecks;

use Illuminate\Database\ConnectionInterface;

final class ActiveMembership
{
    public function __construct(private readonly ConnectionInterface $db)
    {
    }

    public function exists(int $workspace, int $user): bool
    {
        return $this->db->table('workspace_members')->where('workspace_id', $workspace)
            ->where('user_id', $user)->whereNull('revoked_at')->exists();
    }
}
