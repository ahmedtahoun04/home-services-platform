<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServiceRequest;
use App\Http\Resources\ServiceResource;
use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    /** GET /admin/services (includes inactive services) */
    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
        ]);

        $services = Service::query()
            ->search($filters['search'] ?? null)
            ->category($filters['category'] ?? null)
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return ServiceResource::collection($services);
    }

    /** POST /admin/services */
    public function store(ServiceRequest $request): JsonResponse
    {
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('services', 'public');
        }

        $service = Service::create($data)->refresh();

        return (new ServiceResource($service))
            ->additional(['message' => 'Service created successfully.'])
            ->response()
            ->setStatusCode(201);
    }

    /** GET /admin/services/{service} */
    public function show(Service $service): ServiceResource
    {
        return new ServiceResource($service);
    }

    /** PUT/PATCH /admin/services/{service} */
    public function update(ServiceRequest $request, Service $service): ServiceResource
    {
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            if ($service->image_path) {
                Storage::disk('public')->delete($service->image_path);
            }

            $data['image_path'] = $request->file('image')->store('services', 'public');
        }

        $service->update($data);

        return (new ServiceResource($service->refresh()))
            ->additional(['message' => 'Service updated successfully.']);
    }

    /** DELETE /admin/services/{service} (204, empty body) */
    public function destroy(Service $service): Response
    {
        // A service that has bookings must be kept (bookings point to it).
        if (Booking::where('service_id', $service->id)->exists()) {
            abort(409, 'This service has bookings and cannot be deleted. Set it to inactive instead.');
        }

        if ($service->image_path) {
            Storage::disk('public')->delete($service->image_path);
        }

        $service->delete();

        return response()->noContent();
    }
}
