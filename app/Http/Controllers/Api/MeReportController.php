<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\ResolvesOrganization;
use App\Http\Requests\ReportFilterRequest;
use App\Services\ReportService;


class MeReportController extends Controller
{

    use ResolvesOrganization;

    public function __construct(
        private ReportService $reportService
    ) {}

    /*
    |--------------------------------------------------------------------------
    | SUMMARY
    |--------------------------------------------------------------------------
    */
    public function summary(ReportFilterRequest $request)
    {

        $organization = $this->getOrganization($request);
        $branch = $request->attributes->get('branch');
        //$subsystem = $request->attributes->get('subsystem');

        $data = $this->reportService->summary(
            $organization,
            $branch,
            $request->validated()
        );

        return response()->json([
            'data' => $data,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | APPOINTMENTS
    |--------------------------------------------------------------------------
    */
    public function appointments(ReportFilterRequest $request)
    {
        $organization = $this->getOrganization($request);
        $branch = $request->attributes->get('branch');
        //$subsystem = $request->attributes->get('subsystem');


        $data = $this->reportService->appointments(
            $organization,
            $branch,
            $request->validated()
        );

        return response()->json([
            'data' => $data,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | REVENUE
    |--------------------------------------------------------------------------
    */
    public function revenue(ReportFilterRequest $request)
    {
        $organization = $this->getOrganization($request);
        $branch = $request->attributes->get('branch');
        //$subsystem = $request->attributes->get('subsystem');


        $data = $this->reportService->revenue(
            $organization,
            $branch,
            $request->validated()
        );

        return response()->json([
            'data' => $data,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | CLIENTS
    |--------------------------------------------------------------------------
    */
    public function clients(ReportFilterRequest $request)
    {
        $organization = $this->getOrganization($request);
        $branch = $request->attributes->get('branch');
        //$subsystem = $request->attributes->get('subsystem');

        $data = $this->reportService->clients(
            $organization,
            $branch,
            $request->validated()
        );

        return response()->json([
            'data' => $data,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | SERVICES
    |--------------------------------------------------------------------------
    */
    public function services(ReportFilterRequest $request)
    {
        $organization = $this->getOrganization($request);
        $branch = $request->attributes->get('branch');
        //$subsystem = $request->attributes->get('subsystem');

        $data = $this->reportService->services(
            $organization,
            $branch,
            $request->validated()
        );

        return response()->json([
            'data' => $data,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | BRANCHES
    |--------------------------------------------------------------------------
    */
    public function branches(ReportFilterRequest $request)
    {
        $organization = $this->getOrganization($request);
        $branch = $request->attributes->get('branch');
        //$subsystem = $request->attributes->get('subsystem');

        $data = $this->reportService->branches(
            $organization,
            $branch,
            $request->validated()
        );

        return response()->json([
            'data' => $data,
        ]);
    }
}
