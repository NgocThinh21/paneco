@php($isEditing = $employee->exists)
<form action="{{ $isEditing ? route('admin.employees.update', $employee) : route('admin.employees.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5 rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
    @csrf
    @if ($isEditing) @method('PUT') @endif
    <div class="grid gap-5 md:grid-cols-2">
        <div><label class="mb-1 block text-sm font-semibold" for="full_name">Họ và tên <span class="text-red-600">*</span></label><input class="w-full rounded-lg border border-slate-300 px-3 py-2.5" id="full_name" name="full_name" value="{{ old('full_name', $employee->full_name) }}" required maxlength="255"></div>
        <div><label class="mb-1 block text-sm font-semibold" for="position">Chức vụ / vị trí <span class="text-red-600">*</span></label><input class="w-full rounded-lg border border-slate-300 px-3 py-2.5" id="position" name="position" value="{{ old('position', $employee->position) }}" required maxlength="255"></div>
        <div><label class="mb-1 block text-sm font-semibold" for="department">Phòng ban (nếu cần)</label><input class="w-full rounded-lg border border-slate-300 px-3 py-2.5" id="department" name="department" value="{{ old('department', $employee->department) }}" maxlength="255"></div>
        <div><label class="mb-1 block text-sm font-semibold" for="sort_order">Thứ tự hiển thị</label><input class="w-full rounded-lg border border-slate-300 px-3 py-2.5" id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $employee->sort_order ?? 0) }}"></div>
        <div class="md:col-span-2"><label class="mb-1 block text-sm font-semibold" for="photo">Ảnh chân dung (không bắt buộc)</label>@if($employee->photo)<img class="mb-2 h-28 w-[84px] rounded-lg border border-slate-200 object-cover object-top" src="{{ asset('storage/'.$employee->photo) }}" alt="Ảnh hiện tại">@endif<input class="block w-full text-sm" id="photo" name="photo" type="file" accept="image/*"><p class="mt-1 text-xs text-slate-500">Khuyến nghị ảnh dọc tỉ lệ 3:4 (ví dụ 600×800 px), tối đa 2 MB. Để trống khi sửa để giữ ảnh hiện tại.</p></div>
    </div>
    <label class="flex items-center gap-2 text-sm font-semibold"><input name="is_visible" type="checkbox" value="1" @checked(old('is_visible', $employee->exists ? $employee->is_visible : true))> Hiển thị trên website</label>
    <div class="flex flex-wrap gap-3"><button class="rounded-lg bg-slate-900 px-5 py-3 font-semibold text-white hover:bg-slate-700" type="submit">{{ $isEditing ? 'Lưu thay đổi' : 'Thêm nhân sự' }}</button><a class="rounded-lg bg-slate-200 px-5 py-3 font-semibold text-slate-700 hover:bg-slate-300" href="{{ route('admin.employees.index') }}">Quay lại danh sách</a></div>
</form>
