<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\CustomerTestimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CustomerTestimonialController extends Controller
{
    /**
     * Retrieve a paginated list of customer testimonials with optional search and filters.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $query = CustomerTestimonial::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('designation', 'like', "%{$search}%")
                    ->orWhere('quote', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', (int) $request->input('status'));
        }

        $perPage = (int) $request->input('per_page', 10);
        $testimonials = $query->orderBy('sort_order', 'asc')
            ->latest('id')
            ->paginate($perPage);

        return ApiResponse::success($testimonials, 'Customer testimonials retrieved successfully');
    }

    /**
     * Retrieve a single customer testimonial by ID.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $testimonial = CustomerTestimonial::findOrFail($id);
        return ApiResponse::success($testimonial, 'Customer testimonial retrieved successfully');
    }

    /**
     * Store a new customer testimonial.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'rating'      => 'required|integer|min:1|max:5',
            'quote'       => 'required|string',
            'avatar'      => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:4096',
            'status'      => 'required|in:0,1',
            'sort_order'  => 'nullable|integer|min:0',
        ]);

        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $validated['rating'] = (int) ($validated['rating'] ?? 5);
        $validated['status'] = (int) ($validated['status'] ?? 1);
        $validated['created_by'] = Auth::id() ?? 1;
        $validated['updated_by'] = Auth::id() ?? 1;

        // Remove avatar from array initially so it can be handled via file upload
        unset($validated['avatar']);

        $testimonial = CustomerTestimonial::create($validated);

        if ($request->hasFile('avatar')) {
            $extension = $request->file('avatar')->getClientOriginalExtension();
            $filename = 'avatar_' . uniqid() . '.' . $extension;
            $path = $request->file('avatar')->storeAs("testimonials/{$testimonial->id}", $filename, 'public');
            $testimonial->update(['avatar' => $path]);
        }

        return ApiResponse::success($testimonial, 'Customer testimonial created successfully', 201);
    }

    /**
     * Update an existing customer testimonial.
     *
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        $testimonial = CustomerTestimonial::findOrFail($id);

        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'designation'   => 'nullable|string|max:255',
            'rating'        => 'required|integer|min:1|max:5',
            'quote'         => 'required|string',
            'avatar'        => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:4096',
            'status'        => 'required|in:0,1',
            'sort_order'    => 'nullable|integer|min:0',
            'remove_avatar' => 'nullable|in:0,1,true,false',
        ]);

        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $validated['rating'] = (int) ($validated['rating'] ?? 5);
        $validated['status'] = (int) ($validated['status'] ?? 1);
        $validated['updated_by'] = Auth::id() ?? 1;

        if ($request->boolean('remove_avatar')) {
            if ($testimonial->avatar && Storage::disk('public')->exists($testimonial->avatar)) {
                Storage::disk('public')->delete($testimonial->avatar);
            }
            $validated['avatar'] = null;
        }

        if ($request->hasFile('avatar')) {
            if ($testimonial->avatar && Storage::disk('public')->exists($testimonial->avatar)) {
                Storage::disk('public')->delete($testimonial->avatar);
            }

            $extension = $request->file('avatar')->getClientOriginalExtension();
            $filename = 'avatar_' . uniqid() . '.' . $extension;
            $validated['avatar'] = $request->file('avatar')->storeAs("testimonials/{$testimonial->id}", $filename, 'public');
        } else {
            unset($validated['avatar']);
        }

        unset($validated['remove_avatar']);
        $testimonial->update($validated);

        return ApiResponse::success($testimonial, 'Customer testimonial updated successfully');
    }

    /**
     * Toggle active/inactive status of a customer testimonial.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function toggleStatus($id)
    {
        $testimonial = CustomerTestimonial::findOrFail($id);
        $testimonial->status = $testimonial->status == 1 ? 0 : 1;
        $testimonial->updated_by = Auth::id();
        $testimonial->save();

        return ApiResponse::success([
            'status' => $testimonial->status,
        ], $testimonial->status == 1 ? 'Customer testimonial activated' : 'Customer testimonial deactivated');
    }

    /**
     * Delete a customer testimonial along with its stored avatar (if any).
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $testimonial = CustomerTestimonial::findOrFail($id);

        if ($testimonial->avatar && Storage::disk('public')->exists($testimonial->avatar)) {
            Storage::disk('public')->delete($testimonial->avatar);
        }

        $testimonial->delete();

        return ApiResponse::success(null, 'Customer testimonial deleted successfully');
    }
}
