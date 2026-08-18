@extends('cms.parent')

@section('title', 'Edit City')
@section('main_title', 'Cities')
@section('sub_title', 'Edit City')

@section('styles')

@endsection

@section('content')
<div class="app-content pt-3">
  <div class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card card-primary card-outline shadow-sm mb-4">
          
          <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title fw-bold">تعديل بيانات المدينة</h3>
            <a href="{{ route('cities.index') }}" class="btn btn-sm btn-outline-secondary">
              <i class="bi bi-arrow-right"></i> العودة للقائمة
            </a>
          </div>

          <form action="{{ route('cities.update', $cities->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="card-body">
              
              <!-- عرض أخطاء التحقق إن وجدت -->
              @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                  <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                      <li>{{ $error }}</li>
                    @endforeach
                  </ul>
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
              @endif

              <!-- اسم المدينة -->
              <div class="mb-3">
                <label for="name" class="form-label fw-semibold">اسم المدينة <span class="text-danger">*</span></label>
                <input 
                  type="text" 
                  name="name" 
                  class="form-control @error('name') is-invalid @enderror" 
                  id="name" 
                  value="{{ $cities->name }}" 
                  placeholder="أدخل اسم المدينة" 
                  required
                >
                @error('name')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <!-- حالة المدينة -->
              <div class="mb-3">
                <label for="status" class="form-label fw-semibold">حالة التوفر <span class="text-danger">*</span></label>
                <select 
                  name="status" 
                  id="status" 
                  class="form-select @error('status') is-invalid @enderror" 
                  required
                >
                  <option value="" disabled>اختر حالة المدينة...</option>
                  <option value="available" {{ old('status', $cities->status) == 'available' || old('status', $cities->status) == 'valiable' ? 'selected' : '' }}>
                    متاحة (Available)
                  </option>
                  <option value="unavailable" {{ old('status', $cities->status) == 'unavailable' || old('status', $cities->status) == 'unvaliable' ? 'selected' : '' }}>
                    غير متاحة (Unavailable)
                  </option>
                </select>
                @error('status')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

            </div>

            <!-- أزرار الإجراءات -->
            <div class="card-footer bg-light d-flex justify-content-end gap-2">
              <a href="{{ route('cities.index') }}" class="btn btn-secondary px-4">إلغاء</a>
              <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-check-lg me-1"></i> تحديث البيانات
              </button>
            </div>
            
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')

@endsection