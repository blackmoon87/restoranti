<?php

namespace Modules\Printer\Services\AgentPoll;

use Exception;
use Illuminate\Support\Collection;
use Modules\Printer\Enum\PrintJobStatus;
use Modules\Printer\Models\PrintAgent;
use Modules\Printer\Models\PrintJob;

class AgentPollService implements AgentPollServiceInterface
{
    /** @inheritDoc */
    public function poll(PrintAgent $agent, int $branchId): Collection
    {
        throw_if($branchId !== $agent->branch_id, new Exception('Branch mismatch'));

        return PrintJob::query()
            ->where('branch_id', $agent->branch_id)
            ->where('status', 'pending')
            ->orderBy('created_at')
            ->take(5)
            ->get()
            ->map(function ($job) {
                return [
                    'job_id' => $job->id,
                    'branch_id' => $job->branch_id,
                    'printer' => $job->printer_config,
                    'rendered_bytes' => $job->rendered_bytes,
                ];
            });
    }

    /** @inheritDoc */
    public function report(PrintAgent $agent, string $jobId, PrintJobStatus $status, ?string $error = null): void
    {
        $job = PrintJob::query()->find($jobId);

        throw_if(!$job || $job->branch_id !== $agent->branch_id, new Exception('Job not found'));

        $job->update([
            'status' => $status,
            'error_message' => $error,
            'completed_at' => now(),
        ]);
    }
}
