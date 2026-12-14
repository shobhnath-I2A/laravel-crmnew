<div class="modal-body" id="popcontent2">
    <script src="tinymce/tinymce.min.js"></script>
    <script type="text/javascript">
        tinymce.init({
            selector: ".editorclass",
            themes: "modern",
            plugins: [
                "advlist autolink lists link image charmap print preview anchor",
                "searchreplace visualblocks code fullscreen"
            ],
            toolbar: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image"
        });
    </script>

<div class="modal-body" id="popcontent2">
    <form class="custom-validation"
          action="{{ isset($destination) ? route('admin.website.destinations.update', $destination->id) : route('admin.website.destinations.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        @if(isset($destination))
            @method('PUT')
        @endif

        <div class="modal-body">
            <div class="row">
                {{-- Destination --}}
                <div class="col-md-12">
                    <div class="form-group">
                        <label>Destination</label>
                        <select name="destination_id"
                                class="select2 form-control"
                                style="width:100%;">

                            <option value="">Select Destination</option>

                            @foreach($destinationList as $item)
                                <option value="{{ $item->id }}"
                                    {{ old('destination_id', $destination->destination_id ?? '') == $item->id ? 'selected' : '' }}>
                                    {{ $item->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('destination_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- Title --}}
                <div class="col-md-12">
                    <div class="form-group">
                        <label>Title</label>

                        <input name="title"
                               type="text"
                               class="form-control"
                               value="{{ old('title', $destination->title ?? '') }}"
                               required>

                        @error('title')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                {{-- Description --}}
                <div class="col-md-12">
                    <div class="form-group">
                        <label>Description</label>

                        <textarea name="description" rows="10" class="form-control editorclass">{{ old('description', $destination->description ?? '') }}</textarea>

                        @error('description')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- Photo --}}
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Photo</label>
                        <input name="image" type="file" class="form-control">
                        @if(!empty($destination->image))
                            <img src="{{ asset('storage/'.$destination->image) }}" width="100" class="mt-2">
                        @endif
                        @error('image')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                {{-- Status --}}
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="1" {{ old('status', $destination->status ?? 1) == 1 ? 'selected' : '' }}>
                                Active
                            </option>
                            <option value="0" {{ old('status', $destination->status ?? 1) == 0 ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <a href="{{ route('admin.website.destinations.index') }}" class="btn btn-secondary">  Cancel </a>
            <button type="submit" class="btn btn-primary">
                {{ isset($destination) ? 'Update' : 'Save' }}
            </button>
        </div>
    </form>
</div>
<script src="{{ asset('tinymce/tinymce.min.js') }}"></script>
<script>
    tinymce.init({
        selector: '.editorclass',
        height: 300,
        plugins: 'advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen',
        toolbar: 'undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist | link image'
    });
</script>
</div>
