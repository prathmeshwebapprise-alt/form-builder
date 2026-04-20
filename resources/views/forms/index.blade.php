@extends('layouts.app', ['title' => 'Forms'])

@section('content')
    <section class="panel" style="padding: 28px;">
        <div style="display: flex; justify-content: space-between; gap: 16px; align-items: center; flex-wrap: wrap; margin-bottom: 18px;">
            <div>
                <p class="chip">Supported domains: Domain A and Domain B</p>
                <h2 style="margin: 14px 0 6px; font-size: clamp(1.8rem, 3vw, 2.4rem);">Forms</h2>
                <p style="margin: 0; color: var(--muted);">Create, manage, preview, and export form schemas stored as ordered JSON.</p>
            </div>
            <a href="{{ route('forms.create') }}" class="btn btn-primary">Create Form</a>
        </div>

        @if ($forms->isEmpty())
            <div class="empty-state">
                <p style="margin: 0 0 10px; font-size: 1.15rem; color: var(--text);">No forms yet.</p>
                <p style="margin: 0;">Use the builder to create your first multi-domain form.</p>
            </div>
        @else
            <div style="display: grid; gap: 16px;">
                @foreach ($forms as $form)
                    <article style="padding: 20px; border: 1px solid var(--line); border-radius: 22px; background: rgba(255, 255, 255, 0.72); display: grid; gap: 14px;">
                        <div style="display: flex; justify-content: space-between; gap: 16px; align-items: flex-start; flex-wrap: wrap;">
                            <div>
                                <p class="chip">{{ $form->domain }}</p>
                                <h3 style="margin: 12px 0 4px; font-size: 1.5rem;">{{ $form->name }}</h3>
                                <p style="margin: 0; color: var(--muted);">{{ count($form->sortedSchema()) }} fields in schema</p>
                            </div>
                            <p class="helper" style="margin: 0;">Updated {{ $form->updated_at->diffForHumans() }}</p>
                        </div>

                        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                            <a href="{{ route('forms.show', $form) }}" class="btn btn-ghost">Preview</a>
                            <a href="{{ route('forms.edit', $form) }}" class="btn btn-primary">Edit Builder</a>
                            <form method="post" action="{{ route('forms.export', $form) }}">
                                @csrf
                                <button type="submit" class="btn btn-ghost">Export Blade</button>
                            </form>
                            <form method="post" action="{{ route('forms.destroy', $form) }}" onsubmit="return confirm('Delete this form?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
