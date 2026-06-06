<x-app-layout>
    @section('page-title', 'Site Highlights')
    @section('page-slug', 'Why Choose Us / Mission / Vision')

    <div class="tile">
        <div class="tile-body">
            <form method="POST" action="{{ route('admin.site-highlights.edit') }}">
                @csrf
                @method('PUT')

                @foreach ($highlights as $highlight)
                    <div class="card mb-4 border">
                        <div class="card-header bg-main text-light">
                            <strong><span class="number-circle">0{{ $highlight->order }} </span></strong>
                        </div>
                        <div class="card-body">
                            <input type="hidden" name="highlights[{{ $loop->index }}][id]" value="{{ $highlight->id }}">

                            <div class="form-group">
                                <label>Title</label>
                                <input
                                    class="form-control @error("highlights.{$loop->index}.title") is-invalid @enderror"
                                    type="text" name="highlights[{{ $loop->index }}][title]"
                                    value="{{ old("highlights.{$loop->index}.title", $highlight->title) }}">
                                @error("highlights.{$loop->index}.title")
                                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Body</label>
                                <textarea class="form-control @error("highlights.{$loop->index}.body") is-invalid @enderror"
                                    name="highlights[{{ $loop->index }}][body]" rows="5">{{ old("highlights.{$loop->index}.body", $highlight->body) }}</textarea>
                                @error("highlights.{$loop->index}.body")
                                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>
                    </div>
                @endforeach

                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-check-circle"></i> Update All
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
