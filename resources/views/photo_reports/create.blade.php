@extends('layouts.app')
@section('title', __('messages.add'))
@push('scripts')
<script>
    let photoIndex = 0;
    function addPhotoField() {
        photoIndex++;
        const div = document.createElement('div');
        div.className = 'photo-entry mb-2';
        div.innerHTML = `
            <div class="row">
                <div class="col-md-6"><input type="file" name="photos[]" class="form-control" accept="image/*"></div>
                <div class="col-md-5"><input type="text" name="captions[]" class="form-control" placeholder="{{ __('messages.caption') }}"></div>
                <div class="col-md-1"><button type="button" class="btn btn-danger" onclick="this.parentElement.parentElement.remove()">×</button></div>
            </div>
        `;
        document.getElementById('photo-fields').appendChild(div);
    }
</script>
@endpush
@section('content')
<div class="card">
    <div class="card-header">{{ __('messages.add') }} {{ __('messages.photo_reports') }}</div>
    <div class="card-body">
        <form method="POST" action="{{ route('photo_reports.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label>受注</label>
                <select name="order_id" class="form-control" required>
                    <option value="">選択してください</option>
                    @foreach($orders as $order)
                    <option value="{{ $order->id }}">{{ $order->contract_no }} - {{ $order->project_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label>{{ __('messages.description') }}</label>
                <textarea name="description" class="form-control" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label>{{ __('messages.upload_photos') }}</label>
                <div id="photo-fields">
                    <div class="photo-entry mb-2">
                        <div class="row">
                            <div class="col-md-6"><input type="file" name="photos[]" class="form-control" accept="image/*"></div>
                            <div class="col-md-5"><input type="text" name="captions[]" class="form-control" placeholder="{{ __('messages.caption') }}"></div>
                            <div class="col-md-1"></div>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn btn-secondary mt-2" onclick="addPhotoField()">写真追加</button>
            </div>
            <button type="submit" class="btn btn-primary">{{ __('messages.save') }}</button>
            <a href="{{ route('photo_reports.index') }}" class="btn btn-secondary">{{ __('messages.cancel') }}</a>
        </form>
    </div>
</div>
@endsection