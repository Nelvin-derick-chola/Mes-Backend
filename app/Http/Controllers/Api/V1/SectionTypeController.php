<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\SectionType;
use App\Http\Resources\SectionTypeResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SectionTypeController extends Controller
{
    use ApiResponseTrait;
    
    public function index(): JsonResponse
    {
        $types = SectionType::where('is_active', true)->get();
        return $this->success(
            SectionTypeResource::collection($types),
            'Section types retrieved successfully'
        );
    }
    
    public function show(SectionType $sectionType): JsonResponse
    {
        return $this->success(
            new SectionTypeResource($sectionType),
            'Section type retrieved successfully'
        );
    }
}