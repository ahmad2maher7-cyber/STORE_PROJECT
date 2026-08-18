@extends('cms.parent')

@section('title','Index City')
@section('main_title','Index City')
@section('sub_title','Manage Cities')

@section('styles')

@endsection

@section('content')
<div class="app-content pt-3">
  <!--begin::Container-->
  <div class="container-fluid">
    <!--begin::Row-->
    <div class="row justify-content-center">
      <div class="col-md-10">
        
        <!-- رسائل النجاح أو التنبيهات -->
        @if (session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif

        <div class="card card-primary card-outline shadow-sm mb-4">
          
          <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title fw-bold">قائمة المدن</h3>
            <a href="{{ route('cities.create') }}" class="btn btn-primary btn-sm">
              <i class="bi bi-plus-lg me-1"></i> إضافة مدينة جديدة
            </a>
          </div>
          
          <!-- /.card-header -->
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-light">
                  <tr>
                    <th style="width: 60px" class="text-center">#</th>
                    <th>اسم المدينة</th>
                    <th class="text-center" style="width: 160px">الحالة</th>
                    <th class="text-center" style="width: 200px">العمليات</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse ($cities as $city)
                    <tr>
                      <td class="text-center fw-semibold">{{ $city->id }}</td>
                      <td class="fw-bold">{{ $city->name }}</td>
                      <td class="text-center">
                        @if ($city->status === 'available' || $city->status === 'valiable')
                          <span class="badge bg-success px-3 py-2">متاحة</span>
                        @else
                          <span class="badge bg-danger px-3 py-2">غير متاحة</span>
                        @endif
                      </td>
                      <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group" aria-label="City Actions">
                          
                          <!-- عرض -->
                          <a href="{{ route('cities.show', $city->id) }}" class="btn btn-outline-info" title="عرض">
                            <i class="bi bi-eye"></i>
                          </a>

                          <!-- تعديل -->
                          <a href="{{ route('cities.edit', $city->id) }}" class="btn btn-outline-warning" title="تعديل">
                            <i class="bi bi-pencil"></i>
                          </a>

                          <!-- حذف -->
                          <form action="{{ route('cities.destroy', $city->id) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت تأكد من رغبتك في حذف هذه المدينة؟');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger" title="حذف">
                              <i class="bi bi-trash"></i>
                            </button>
                          </form>

                        </div>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="4" class="text-center py-4 text-muted">
                        لا توجد مدن مضافة حتى الآن.
                      </td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
          <!-- /.card-body -->

          <!-- Pagination Footer -->
          @if ($cities->hasPages())
            <div class="card-footer bg-light d-flex justify-content-center">
              {{ $cities->links() }}
            </div>
          @endif

        </div>
        <!-- /.card -->

      </div>
      <!-- /.col -->
    </div>
    <!--end::Row-->
  </div>
  <!--end::Container-->
</div>
@endsection


@section('scripts')

@endsection