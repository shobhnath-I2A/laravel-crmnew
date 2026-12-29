<style>
    .popup-box {
        max-width: 25%;
    }
</style>
<div class="wrapper" style="margin-top: 0px; padding:15px;">
   <form class="custom-validation ajax-form" action="{{ isset($leadSource) ? route('lead-source.update', $leadSource->id) : route('lead-source.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if (isset($leadSource))
            @method('PUT')
        @endif
        <div class="container-fluid">
            <div class="card-body">
                <div class="row">
                    {{-- NAME --}}
                    <div class="col-md-12">
                        <label>Name <span class="redmtext">*</span></label>
                        <input type="text" name="name"
                            class="form-control reqfield @error('name') is-invalid @enderror"
                            value="{{ old('name', $leadSource->name ?? '') }}">
                        @error('name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- STATUS --}}
                    <div class="col-md-6">
                        <label>Status</label>
                        <select name="status" class="form-control reqfield @error('status') is-invalid @enderror">
                            <option value="">Select</option>
                            <option value="1" {{ old('status', $leadSource->status ?? '') == 1 ? 'selected' : '' }}>
                                Active
                            </option>
                            <option value="0" {{ old('status', $leadSource->status ?? '') == 0 ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                        @error('status')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            {{-- Buttons --}}
            <div class="text-end mb-3">
                <button type="button" onclick="closePopup()" class="crm-btn crm-btn-secondary crm-btn-animated">
                   <span class="crm-btn-content">
                        <i class="fa fa-times"></i> Cancel
                    </span>
                </button>
                <button type="submit" class="crm-btn crm-btn-info crm-btn-animated">
                  <span class="crm-btn-content">
                        <i class="fa fa-save"></i> Save
                    </span>
                </button>
            </div>
        </div>
    </form>
</div>
