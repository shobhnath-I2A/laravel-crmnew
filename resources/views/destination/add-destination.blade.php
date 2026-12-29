<style>
   .crm-popup { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 9999; } .popup-box { position: relative; max-width: 400px; background: #fff; margin: 8% auto; border-radius: 5px; overflow: hidden; } .popup-box { transform: scale(0.9); transition: 0.3s ease; } .crm-popup.show .popup-box { transform: scale(1); }
</style>
<div class="modal-body">
    @if (isset($destination))
    <form class="custom-validation ajax-form" method="POST"
            action="{{ route('destinations.update', $destination->id) }}">
            @method('PUT')
        @else
        <form class="custom-validation ajax-form" method="POST" action="{{ route('destinations.store') }}">
        @endif
        @csrf
        <div class="modal-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="validationCustom02">Name<span class="redmtext">*</span> </label>
                        <input type="text" class="form-control @error('name') is-invalide @enderror"  name="name" value="{{ old('name', $destination->name ?? '') }}" aria-required="true" required="">
                        @error('name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="type">Type<span class="redmtext">*</span></label>
                        <select id="type" name="type" class="form-control" required>
                            <option value="">Select type</option>
                            <option value="domestic" {{ old('type', $destination->type ?? '') === 'domestic' ? 'selected' : '' }}>Domestic</option>
                            <option value="international" {{ old('type', $destination->type ?? '') === 'international' ? 'selected' : '' }}>International</option>
                        </select>
                        @error('type')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <div class="text-end mb-3">
                <button type="submit" class="crm-btn crm-btn-info crm-btn-animated">
                  <span class="crm-btn-content">
                        <i class="fa fa-save"></i> Save
                    </span>
                </button>
            </div>
        </div>
    </form>
</div>
