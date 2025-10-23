@extends('../layout')

@section('content')

{{-- =================================================================
✨ BẮT ĐẦU KHỐI CSS "READING MODE" CHO TRANG ĐỌC TRUYỆN ✨
================================================================== --}}
<style>
    /* --- Breadcrumb --- */
    .breadcrumb {
        background-color: var(--card-bg, #ffffff);
        padding: 0.85rem 1.25rem;
        border-radius: 8px;
        border: 1px solid var(--border-color, #e9ecef);
        font-size: 0.9rem;
    }
    .breadcrumb-item a {
        text-decoration: none;
        color: var(--text-light, #6c757d);
    }

    /* --- Khung đọc truyện chính --- */
    .reading-container {
        background: var(--card-bg, #ffffff);
        border-radius: 12px;
        border: 1px solid var(--border-color, #e9ecef);
        margin-top: 1.5rem;
        box-shadow: 0 5px 25px rgba(0,0,0,0.05);
    }

    /* --- Tiêu đề chương --- */
    .chapter-header {
        padding: 1.5rem 2rem;
        text-align: center;
        border-bottom: 1px solid var(--border-color, #e9ecef);
    }
    .chapter-header h2 {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }
    .chapter-header h4 {
        font-size: 1.2rem;
        color: var(--text-light, #6c757d);
        font-weight: 500;
    }

    /* --- Thanh điều hướng chương (Sticky) --- */
    .chapter-nav {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 0.75rem 1rem;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border-bottom: 1px solid var(--border-color, #e9ecef);
        position: sticky;
        top: 65px; /* Điều chỉnh chiều cao dựa trên navbar của bạn */
        z-index: 1000;
        gap: 10px;
    }
    .chapter-nav .btn {
        min-width: 120px;
    }
    .chapter-nav .select-chapter {
        max-width: 300px;
    }
    .isDisabled {
        pointer-events: none;
        opacity: 0.5;
    }

    /* --- Khu vực nội dung chương --- */
    .chapter-content {
        padding: 2rem 1rem;
        max-width: 800px; /* Giới hạn chiều rộng để dễ đọc */
        margin: 0 auto;
        /* font-size và line-height sẽ được JS thêm class để điều chỉnh */
        color: var(--text-dark, #212529);
        transition: background-color 0.3s ease, color 0.3s ease, font-size 0.2s ease, line-height 0.2s ease; /* Thêm transition */
    }

    /* --- Khu vực bình luận và chia sẻ --- */
    .chapter-footer {
        padding: 2rem;
        text-align: center;
        border-top: 1px solid var(--border-color, #e9ecef);
        background-color: #f8f9fa; /* Giữ màu nền sáng nhẹ */
    }
    .social-share a {
        font-size: 1.5rem;
        margin: 0 10px;
        color: var(--text-light, #6c757d);
        transition: color 0.3s ease;
    }
    .social-share a:hover {
        color: var(--primary-color, #E75480);
    }

    /* ==================================== */
    /* ✨ CSS CHO TÙY CHỈNH GIAO DIỆN ĐỌC ✨ */
    /* ==================================== */

    /* --- Tùy chỉnh Font Size --- */
    .reading-options .btn-group .btn {
        min-width: 40px;
    }
    .chapter-content.font-size-small { font-size: 0.9rem; line-height: 1.7; }
    .chapter-content.font-size-medium { font-size: 1.1rem; line-height: 1.8; } /* Mặc định */
    .chapter-content.font-size-large { font-size: 1.3rem; line-height: 1.9; }

    /* --- Tùy chỉnh Font Family --- */
    .chapter-content.font-family-sans { font-family: var(--bs-font-sans-serif, 'Inter', sans-serif); } /* Font mặc định */
    .chapter-content.font-family-serif { font-family: 'Times New Roman', Times, serif; }

    /* --- Tùy chỉnh Màu Nền --- */
    .chapter-content.bg-light { background-color: transparent; color: var(--text-dark, #212529); } /* Mặc định: Nền trong suốt để lấy màu của .reading-container */
    .chapter-content.bg-sepia { background-color: #fbf0d9; color: #5b4636; }
    .chapter-content.bg-dark { background-color: #222222; color: #e0e0e0; }

    /* --- Style cho thanh cài đặt --- */
    .reading-settings-bar {
        background: var(--card-bg, #ffffff);
        padding: 0.75rem 1rem;
        border-bottom: 1px solid var(--border-color, #e9ecef);
        display: flex;
        justify-content: space-around; /* Căn đều các nhóm nút */
        align-items: center;
        flex-wrap: wrap; /* Cho phép xuống dòng trên màn hình nhỏ */
        gap: 15px; /* Khoảng cách giữa các nhóm */
    }
    .reading-settings-bar .setting-group {
        display: flex;
        align-items: center;
    }
    .reading-settings-bar .setting-label {
        font-size: 0.9rem;
        color: var(--text-light);
        margin-right: 10px;
        font-weight: 500;
    }
    .reading-settings-bar .btn-group .btn {
        padding: 0.25rem 0.6rem;
        font-size: 0.85rem;
    }
    .reading-settings-bar .btn.active {
        background-color: var(--primary-color, #E75480) !important;
        color: white !important;
        border-color: var(--primary-color, #E75480) !important;
    }

    /* Dark mode compatibility */
    :root.dark-mode-active .reading-container {
        background: var(--card-bg, #2a2a4e); /* Nền container tối */
        border-color: var(--border-color, #3a3a5e);
    }
     :root.dark-mode-active .chapter-header,
     :root.dark-mode-active .chapter-nav,
     :root.dark-mode-active .reading-settings-bar,
     :root.dark-mode-active .chapter-footer {
        border-color: var(--border-color, #3a3a5e);
    }
     :root.dark-mode-active .reading-settings-bar {
        background: var(--card-bg, #2a2a4e);
    }
     :root.dark-mode-active .reading-settings-bar .setting-label {
        color: var(--text-light, #a9a9d4);
    }
    /* Style nền tối khi Dark Mode được bật */
    :root.dark-mode-active .chapter-content.bg-dark {
         background-color: var(--bg-body); /* Dùng nền body tối của dark mode */
         color: var(--text-dark);
    }
    :root.dark-mode-active .chapter-content.bg-light {
         background-color: var(--card-bg); /* Dùng nền card tối của dark mode */
         color: var(--text-dark);
    }
    :root.dark-mode-active .chapter-content.bg-sepia {
         background-color: #3e3124; /* Sepia tối */
         color: #d1c6b0;
    }
     :root.dark-mode-active .chapter-footer {
        background-color: var(--bg-body); /* Nền footer tối */
    }

</style>
{{-- =================================================================
✨ KẾT THÚC KHỐI CSS ✨
================================================================== --}}

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Trang chủ</a></li>
        <li class="breadcrumb-item"><a href="{{ url('xem-truyen/'.$truyen_breadcrumb->slugtruyen) }}">{{ $truyen_breadcrumb->tentruyen }}</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $chapter->tieude_chapter }}</li>
    </ol>
</nav>

<div class="reading-container">
    <div class="chapter-header">
        <h2>{{ $truyen_breadcrumb->tentruyen }}</h2>
        <h4>{{ $chapter->tieude_chapter }}</h4>
    </div>

    {{-- Thanh điều hướng dính --}}
    <div class="chapter-nav">
        <a class="btn btn-outline-secondary {{ $chapter->id == $min_id->id ? 'isDisabled' : '' }}" href="{{ $chapter->id == $min_id->id ? '#' : url('xem-chapter/'.$truyen_breadcrumb->slugtruyen.'/'.$previous_chapter) }}">
            <i class="fas fa-arrow-left"></i> Trước
        </a>
        <select name="select-chapter" class="form-select select-chapter">
            @foreach ($all_chapter as $chap)
                {{-- Tự động chọn chương hiện tại --}}
                <option value="{{ url('xem-chapter/'.$truyen_breadcrumb->slugtruyen.'/'.$chap->slug_chapter) }}" {{ $chap->id == $chapter->id ? 'selected' : '' }}>
                    {{ $chap->tieude_chapter }}
                </option>
            @endforeach
        </select>
        <a class="btn btn-outline-secondary {{ $chapter->id == $max_id->id ? 'isDisabled' : '' }}" href="{{ $chapter->id == $max_id->id ? '#' : url('xem-chapter/'.$truyen_breadcrumb->slugtruyen.'/'.$next_chapter) }}">
            Sau <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    {{-- ✨✨✨ BẮT ĐẦU THANH CÀI ĐẶT GIAO DIỆN ĐỌC ✨✨✨ --}}
    <div class="reading-settings-bar">
        {{-- Cỡ chữ --}}
        <div class="setting-group">
            <span class="setting-label">Cỡ chữ:</span>
            <div class="btn-group" role="group" aria-label="Font Size">
                <button type="button" class="btn btn-outline-secondary setting-btn" data-setting="fontSize" data-value="small">Nhỏ</button>
                <button type="button" class="btn btn-outline-secondary setting-btn active" data-setting="fontSize" data-value="medium">Vừa</button> {{-- Mặc định --}}
                <button type="button" class="btn btn-outline-secondary setting-btn" data-setting="fontSize" data-value="large">Lớn</button>
            </div>
        </div>

        {{-- Font chữ --}}
        <div class="setting-group">
            <span class="setting-label">Font chữ:</span>
            <div class="btn-group" role="group" aria-label="Font Family">
                <button type="button" class="btn btn-outline-secondary setting-btn active" data-setting="fontFamily" data-value="sans">Mặc định</button> {{-- Mặc định --}}
                <button type="button" class="btn btn-outline-secondary setting-btn" data-setting="fontFamily" data-value="serif">Serif</button>
            </div>
        </div>

        {{-- Màu nền --}}
        <div class="setting-group">
            <span class="setting-label">Màu nền:</span>
            <div class="btn-group" role="group" aria-label="Background Color">
                <button type="button" class="btn btn-outline-secondary setting-btn active" data-setting="bgColor" data-value="light" title="Sáng"><i class="fas fa-sun"></i></button> {{-- Mặc định --}}
                <button type="button" class="btn btn-outline-secondary setting-btn" data-setting="bgColor" data-value="sepia" title="Vàng nhạt"><i class="fas fa-leaf"></i></button>
                <button type="button" class="btn btn-outline-secondary setting-btn" data-setting="bgColor" data-value="dark" title="Tối"><i class="fas fa-moon"></i></button>
            </div>
        </div>
    </div>
    {{-- ✨✨✨ KẾT THÚC THANH CÀI ĐẶT GIAO DIỆN ĐỌC ✨✨✨ --}}

    {{-- Nội dung chương --}}
    {{-- Thêm các class mặc định ban đầu, JS sẽ load từ localStorage và ghi đè nếu có --}}
    <div class="chapter-content font-size-medium font-family-sans bg-light">
        {!! $chapter->noidung_chapter !!}
    </div>

    {{-- Điều hướng cuối trang --}}
    <div class="chapter-nav" style="position: static; border-top: 1px solid var(--border-color, #e9ecef); border-bottom: none;">
         <a class="btn btn-outline-secondary {{ $chapter->id == $min_id->id ? 'isDisabled' : '' }}" href="{{ $chapter->id == $min_id->id ? '#' : url('xem-chapter/'.$truyen_breadcrumb->slugtruyen.'/'.$previous_chapter) }}">
            <i class="fas fa-arrow-left"></i> Trước
        </a>
        <a class="btn btn-outline-secondary {{ $chapter->id == $max_id->id ? 'isDisabled' : '' }}" href="{{ $chapter->id == $max_id->id ? '#' : url('xem-chapter/'.$truyen_breadcrumb->slugtruyen.'/'.$next_chapter) }}">
            Sau <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    <div class="chapter-footer">
        <h5>Lưu và chia sẻ truyện:</h5>
        <div class="social-share my-3">
           <a href="#"><i class="fab fa-facebook"></i></a>
           <a href="#"><i class="fab fa-twitter"></i></a>
           <a href="#"><i class="fab fa-pinterest"></i></a>
           <a href="#"><i class="fab fa-whatsapp"></i></a>
        </div>
        {{-- Thêm div container cho Facebook comments nếu cần --}}
        {{-- <div class="fb-comments" data-href="{{ \URL::current() }}" data-width="100%" data-numposts="10"></div> --}}
    </div>
</div>

@endsection

{{-- ✨✨✨ BẮT ĐẦU PUSH SCRIPT VÀO STACK ✨✨✨ --}}
@push('scripts_custom')
<script>
$(document).ready(function() {
    // Lắng nghe sự kiện 'change' trên dropdown chọn chương
    $('.select-chapter').on('change', function() {
        const url = $(this).val();
        if (url) {
            window.location.href = url;
        }
    });

    // =============================================
    // ✨ BẮT ĐẦU CODE TÙY CHỈNH GIAO DIỆN ĐỌC ✨
    // =============================================
    const chapterContent = $('.chapter-content');
    const settingsButtons = $('.reading-settings-bar .setting-btn');
    const settingsPrefixes = {
        fontSize: 'font-size-',
        fontFamily: 'font-family-',
        bgColor: 'bg-'
    };

    // --- 1. Hàm áp dụng cài đặt ---
    function applySetting(settingType, value) {
        const prefix = settingsPrefixes[settingType];

        // Loại bỏ các class cũ cùng loại
        chapterContent.removeClass(function (index, className) {
            return (className.match(new RegExp('\\b' + prefix + '\\S+', 'g')) || []).join(' ');
        });

        // Thêm class mới
        chapterContent.addClass(prefix + value);

        // Cập nhật trạng thái 'active' cho nút
        $(`.setting-btn[data-setting="${settingType}"]`).removeClass('active');
        $(`.setting-btn[data-setting="${settingType}"][data-value="${value}"]`).addClass('active');

        // Lưu vào localStorage
        saveSettings();
    }

    // --- 2. Hàm lưu tất cả cài đặt vào localStorage ---
    function saveSettings() {
        // Lấy class hiện tại một cách an toàn hơn
        const currentClasses = chapterContent.attr('class') || '';
        const currentSettings = {
            fontSize: (currentClasses.match(/\bfont-size-(\S+)\b/) || [])[1] || 'medium',
            fontFamily: (currentClasses.match(/\bfont-family-(\S+)\b/) || [])[1] || 'sans',
            bgColor: (currentClasses.match(/\bbg-(\S+)\b/) || [])[1] || 'light'
        };
        localStorage.setItem('readingSettings', JSON.stringify(currentSettings));
    }


    // --- 3. Hàm tải và áp dụng cài đặt đã lưu ---
    function loadSettings() {
        try { // Thêm try-catch để phòng lỗi JSON parse
            const savedSettingsJSON = localStorage.getItem('readingSettings');
            if (savedSettingsJSON) {
                const savedSettings = JSON.parse(savedSettingsJSON);
                applySetting('fontSize', savedSettings.fontSize || 'medium');
                applySetting('fontFamily', savedSettings.fontFamily || 'sans');
                applySetting('bgColor', savedSettings.bgColor || 'light');
            } else {
                 // Áp dụng cài đặt mặc định nếu chưa có gì được lưu
                 applySetting('fontSize', 'medium');
                 applySetting('fontFamily', 'sans');
                 applySetting('bgColor', 'light');
                 // Không cần saveSettings() ở đây vì applySetting đã gọi nó
            }
        } catch (e) {
            console.error("Error loading reading settings:", e);
             // Áp dụng cài đặt mặc định nếu có lỗi
             applySetting('fontSize', 'medium');
             applySetting('fontFamily', 'sans');
             applySetting('bgColor', 'light');
        }
    }

    // --- 4. Gắn sự kiện click cho các nút cài đặt ---
    settingsButtons.on('click', function() {
        const settingType = $(this).data('setting');
        const value = $(this).data('value');
        applySetting(settingType, value);
    });

    // --- 5. Tải cài đặt khi trang được load ---
    loadSettings();

    // =============================================
    // ✨ KẾT THÚC CODE TÙY CHỈNH GIAO DIỆN ĐỌC ✨
    // =============================================
@auth('nguoidangtruyen')
        // Lấy thông tin cần thiết từ trang (đảm bảo các biến này tồn tại trong view)
        const currentTruyenId = {{ $truyen_breadcrumb->id ?? 'null' }};
        const currentChapterId = {{ $chapter->id ?? 'null' }};
        const csrfTokenProgress = "{{ csrf_token() }}";

        if (currentTruyenId && currentChapterId) {
            // Gửi AJAX khi trang chapter tải xong
            $.ajax({
                url: "{{ route('reading.progress.update') }}",
                type: 'POST',
                data: {
                    _token: csrfTokenProgress,
                    truyen_id: currentTruyenId,
                    chapter_id: currentChapterId
                },
                success: function(response) {
                    console.log('Reading progress updated.'); // Log thành công (có thể xóa)
                },
                error: function(xhr) {
                    console.error('Error updating reading progress:', xhr.responseText);
                }
            });
        }
    @endauth
}); // Kết thúc $(document).ready()
</script>
@endpush
{{-- ✨✨✨ KẾT THÚC PUSH SCRIPT ✨✨✨ --}}