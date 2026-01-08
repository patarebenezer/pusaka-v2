<?php

namespace App\Repositories;

use App\Models\LogSyncSimbaProposal;
use Illuminate\Http\Request;

class LogSyncSimbaProposalRepository extends BaseRepository
{
    /**
     * @param LogSyncSimbaProposal $model
     */
    public function __construct(LogSyncSimbaProposal $model)
    {
        parent::__construct($model);
    }

}