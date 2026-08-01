<?php

namespace App\Http\Controllers;

use App\Enums\ContentType;
use App\Http\Requests\StoreContentRequest;
use App\Http\Requests\UpdateContentRequest;
use App\Models\Content;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ContentController extends Controller
{
    public function store(StoreContentRequest $request): RedirectResponse
    {
        $unit = Unit::findOrFail($request->input('unit_id'));

        Gate::authorize('create', [Content::class, new Content(['unit_id' => $unit->id])]);

        $data = $request->validated();
        unset($data['file']);

        if ($request->input('type') === ContentType::FILE->value && $request->hasFile('file')) {
            $path = $request->file('file')->store('academic_files', 'local');
            $data['file_path'] = $path;
        }

        $data['published_at'] = now();

        Content::create($data);

        return back()->with('success', 'Contenido creado correctamente.');
    }

    public function update(UpdateContentRequest $request, Content $content): RedirectResponse
    {
        Gate::authorize('update', $content);

        $data = $request->validated();
        unset($data['file']);

        if ($request->input('type') === ContentType::FILE->value && $request->hasFile('file')) {
            if ($content->file_path && Storage::disk('local')->exists($content->file_path)) {
                Storage::disk('local')->delete($content->file_path);
            }
            $path = $request->file('file')->store('academic_files', 'local');
            $data['file_path'] = $path;
        }

        $content->update($data);

        return back()->with('success', 'Contenido actualizado correctamente.');
    }

    public function download(Content $content): StreamedResponse|RedirectResponse
    {
        Gate::authorize('view', $content);

        if (! $content->file_path || ! Storage::disk('local')->exists($content->file_path)) {
            return back()->withErrors(['error' => 'El archivo solicitado no se encuentra disponible.']);
        }

        return Storage::disk('local')->download($content->file_path, $content->title);
    }

    public function destroy(Content $content): RedirectResponse
    {
        Gate::authorize('delete', $content);

        if ($content->progress()->count() > 0) {
            return back()->withErrors(['error' => 'No es posible eliminar un contenido que posee registro de progreso estudiantil.']);
        }

        if ($content->file_path && Storage::disk('local')->exists($content->file_path)) {
            Storage::disk('local')->delete($content->file_path);
        }

        $content->delete();

        return back()->with('success', 'Contenido eliminado correctamente.');
    }
}
