@extends('../layout')

@section('content')
<style>
    /* ... (CSS giữ nguyên như bạn đã cung cấp) ... */
    .profile-card {
        background: var(--card-bg, #ffffff);
        border-radius: 12px;
        border: 1px solid var(--border-color, #FADAE5); /* Sửa border */
        box-shadow: 0 8px 30px rgba(0,0,0,0.07);
        padding: 2rem;
    }
    .profile-header {
        text-align: center;
        margin-bottom: 2rem;
    }
    .profile-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid var(--primary-color, #E75480); /* <-- SỬA MÀU HỒNG */
        padding: 4px;
        background-color: white;
        margin-bottom: 1rem;
    }
    .info-list { list-style: none; padding: 0; }
    .info-list li {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 0;
        border-bottom: 1px solid #f0f0f0;
    }
    .info-label { font-weight: 600; color: var(--text-light, #6c757d); }
    .info-value { font-weight: 500; color: var(--text-dark, #212529); }
    .section-title { font-size: 1.8rem; font-weight: 700; margin-top: 3rem; margin-bottom: 1.5rem; }
    .story-card { background: var(--card-bg); border-radius: 12px; border: 1px solid var(--border-color); box-shadow: 0 5px 15px rgba(0,0,0,0.04); transition: all 0.3s ease; height: 100%; display: flex; flex-direction: column; } /* Sửa lại display */
    .story-card:hover { transform: translateY(-8px); box-shadow: 0 12px 28px rgba(0,0,0,0.08); border-color: var(--primary-color, #E75480); } /* <-- SỬA MÀU HỒNG */
    .story-card .card-img-wrapper { position: relative; overflow: hidden; border-radius: 12px 12px 0 0; }
    .story-card .card-img-top { height: 260px; object-fit: cover; width: 100%;} /* Thêm width 100% */
    .story-card .card-body { padding: 1rem; flex-grow: 1; } /* Thêm flex-grow */
    .story-card .card-title a { text-decoration: none; color: var(--text-dark); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; } /* Giới hạn 2 dòng */
    .story-card .card-footer { background: none; border-top: 1px solid #f0f0f0; padding: 0.75rem 1rem; display: flex; justify-content: space-between; align-items: center; } /* Thêm display flex */
</style>

<div class="row justify-content-center mt-4">
    <div class="col-md-8">
        <div class="profile-card">
            {{-- Kiểm tra xem biến $user có tồn tại không --}}
            @if(isset($user))
                <div class="profile-header">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->fullname) }}&background=0D8ABC&color=fff&size=128" alt="Avatar" class="profile-avatar">
                    <h3>{{ $user->fullname }}</h3>
                    <p class="text-muted">{{ '@'.$user->username }}</p>
                </div>

                <ul class="info-list">
                    <li><span class="info-label">Email</span> <span class="info-value">{{ $user->email }}</span></li>
                    <li><span class="info-label">Số điện thoại</span> <span class="info-value">{{ $user->sodienthoai }}</span></li>
                    {{-- Giả sử bạn có cột date_created trong tbl_nguoidangtruyen --}}
                    @if($user->date_created)
                    <li><span class="info-label">Ngày tham gia</span> <span class="info-value">{{ \Carbon\Carbon::parse($user->date_created)->format('d/m/Y') }}</span></li>
                    @endif
                </ul>
                <div class="text-center mt-4">
                 <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary">Chỉnh sửa thông tin</a>
            </div>
            @else
                <p class="text-center text-danger">Không thể tải thông tin người dùng.</p>
            @endif
        </div>
    </div>
</div>
{{-- ... (Phần thông tin cá nhân) ... --}}

{{-- ✨ BẮT ĐẦU HIỂN THỊ THÔNG BÁO (ĐÃ CẬP NHẬT) ✨ --}}
<hr class="my-5">
<h3 class="section-title">Thông Báo Gần Đây</h3>

<div class="list-group" id="notification-list"> {{-- ✨ THÊM ID CHO LIST GROUP ✨ --}}
    @forelse ($notifications as $notification)
        {{-- ✨ THÊM data-id VÀ class CHO ITEM ✨ --}}
        <div class="list-group-item list-group-item-action {{ $notification->read_at ? '' : 'list-group-item-primary fw-bold' }} notification-item" data-id="{{ $notification->id }}">
            <div class="d-flex w-100 justify-content-between">
                {{-- Link bao bọc tiêu đề và nội dung --}}
                <a href="{{ $notification->data['chapter_url'] ?? '#' }}" class="text-decoration-none text-reset flex-grow-1 me-3">
                    <h5 class="mb-1 small">{{ $notification->data['truyen_ten'] ?? 'Thông báo' }}</h5>
                    <p class="mb-1">{{ $notification->data['message'] ?? 'Bạn có thông báo mới.' }}</p>
                    @if(isset($notification->data['chapter_tieu_de']))
                        <small>Chương: {{ $notification->data['chapter_tieu_de'] }}</small>
                    @endif
                </a>
                {{-- Phần thời gian và nút xóa --}}
                <div class="text-end flex-shrink-0">
                    <small class="d-block mb-2">{{ $notification->created_at->diffForHumans() }}</small>
                    {{-- ✨ NÚT XÓA THÔNG BÁO ✨ --}}
                    <button class="btn btn-sm btn-outline-danger btn-delete-notification" title="Xóa thông báo này">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                    {{-- ✨ KẾT THÚC NÚT XÓA ✨ --}}
                </div>
            </div>
        </div>
    @empty
        <div class="list-group-item">
            <p class="text-muted text-center mb-0">Bạn chưa có thông báo nào.</p>
        </div>
    @endforelse
</div>
{{-- ✨ KẾT THÚC HIỂN THỊ THÔNG BÁO ✨ --}}

{{-- ... (Phần yêu thích) ... --}}
<h3 class="section-title">Truyện Đã Yêu Thích</h3>
{{-- Div này sẽ được JavaScript trong layout.blade.php tự động điền vào --}}
<div class="row" id="danh-sach-yeu-thich">
    {{-- JavaScript sẽ điền danh sách truyện yêu thích vào đây --}}
    <div class="col-12 text-center">
        <p>Đang tải danh sách yêu thích...</p>
    </div>
</div>
@endsection {{-- ✨✨✨ KẾT THÚC SECTION CONTENT Ở ĐÂY ✨✨✨ --}}

{{-- ✨✨✨ BẮT ĐẦU PUSH SCRIPT VÀO STACK ✨✨✨ --}}
@push('scripts_custom')
<script>
$(document).ready(function() {

    // =============================================
    // ✨ BẮT ĐẦU CODE XỬ LÝ XÓA THÔNG BÁO ✨
    // =============================================
    $('#notification-list').on('click', '.btn-delete-notification', function() {
        var button = $(this);
        var notificationItem = button.closest('.notification-item'); // Tìm div cha chứa thông báo
        var notificationId = notificationItem.data('id'); // Lấy ID từ data-id
        var url = "{{ url('/notifications') }}/" + notificationId; // Tạo URL
        var _token = "{{ csrf_token() }}";

        if (confirm('Bạn có chắc muốn xóa thông báo này?')) {
            button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>'); // Trạng thái loading

            $.ajax({
                url: url,
                type: 'POST', // Dùng POST nhưng gửi _method: 'DELETE'
                data: {
                    _token: _token,
                    _method: 'DELETE' // Gửi phương thức DELETE
                },
                success: function(response) {
                    // Xóa thành công, ẩn item đi với hiệu ứng mờ dần
                    notificationItem.fadeOut(300, function() {
                        $(this).remove(); // Xóa hẳn khỏi DOM sau khi mờ
                        // Kiểm tra xem còn thông báo nào không
                        if ($('#notification-list .notification-item').length === 0) {
                            $('#notification-list').html(
                                '<div class="list-group-item"><p class="text-muted text-center mb-0">Bạn chưa có thông báo nào.</p></div>'
                            );
                        }
                    });
                     // (Tùy chọn) Hiển thị thông báo thành công ngắn gọn
                     // showAlert('success', response.success); // Nếu bạn có hàm showAlert
                },
                error: function(xhr) {
                    alert('Lỗi: ' + (xhr.responseJSON.error || 'Không thể xóa thông báo.'));
                    button.prop('disabled', false).html('<i class="fas fa-trash-alt"></i>'); // Reset nút
                }
            });
        }
    });
    // =============================================
    // ✨ KẾT THÚC CODE XỬ LÝ XÓA THÔNG BÁO ✨
    // =============================================

}); // Kết thúc $(document).ready()
</script>
@endpush {{-- ✨✨✨ KẾT THÚC PUSH SCRIPT ✨✨✨ --}}