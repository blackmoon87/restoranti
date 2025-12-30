<?php

namespace Modules\Printer\Http\Controllers\Api\V1;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Core\Http\Controllers\Controller;
use Modules\Printer\Enum\PrintJobStatus;
use Modules\Printer\Services\AgentPoll\AgentPollServiceInterface;
use Throwable;

class AgentPollController extends Controller
{
    /**
     * Create a new instance of AgentPollController
     *
     * @param AgentPollServiceInterface $service
     */
    public function __construct(protected AgentPollServiceInterface $service)
    {
    }

    /**
     * Poll
     *
     * @param Request $request
     * @return JsonResponse
     * @throws Throwable
     */
    public function poll(Request $request): JsonResponse
    {
        try {
            return response()
                ->json([
                    'jobs' => $this->service->poll($request->agent, $request->input('branch_id'))
                ]);
        } catch (Exception $exception) {
            return response()->json(['error' => $exception->getMessage()], 403);
        }
    }

    /**
     * Report
     *
     * @param Request $request
     * @return JsonResponse
     * @throws Throwable
     */
    public function report(Request $request)
    {
        try {
            $this->service->report(
                $request->agent,
                $request->job_id,
                PrintJobStatus::from($request->status),
                $request->error
            );
        } catch (Exception $exception) {
            return response()->json(['error' => $exception->getMessage()], 403);
        }

        return response()->json(['success' => true]);
    }
}
