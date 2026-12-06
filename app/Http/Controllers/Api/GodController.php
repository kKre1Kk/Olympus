<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GodResource;
use App\Models\God;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class GodController extends Controller
{
    public function index()
    {
        return GodResource::collection(God::with('user')->latest()->get());
    }

    public function show(God $god)
    {
        return new GodResource($god->load('user'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data['recorded_at'] = today()->toDateString();

        $god = $request->user()->gods()->create($data);

        return (new GodResource($god->load('user')))
            ->response()->setStatusCode(201);
    }

    public function update(Request $request, God $god)
    {
        Gate::authorize('update-god', $god);

        $god->update($request->validate($this->rules(true)));

        return new GodResource($god->load('user'));
    }

    private function rules(bool $updating = false): array
    {
        $required = $updating ? 'sometimes|required|string' : 'required|string';

        return [
            'name' => $required.'|max:255',
            'badge' => $required.'|max:255',
            'sphere' => $required.'|max:255',
            'description' => $required,
            'symbols' => 'sometimes|nullable|string',
            'parents' => 'sometimes|nullable|string',
            'siblings' => 'sometimes|nullable|string',
            'spouse' => 'sometimes|nullable|string',
            'children' => 'sometimes|nullable|string',
            'temple' => 'sometimes|nullable|string',
            'myth' => 'sometimes|nullable|string',
        ];
    }
}
