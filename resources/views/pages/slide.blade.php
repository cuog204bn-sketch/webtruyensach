{{-- ====================================================== --}}
{{-- ✨ BẮT ĐẦU KHỐI CSS TÙY CHỈNH CHO SLIDER ✨ --}}
{{-- ====================================================== --}}
{{-- ====================================================== --}}
{{-- ✨ BẮT ĐẦU KHỐI CSS TÙY CHỈNH CHO SLIDER ✨ --}}
{{-- ====================================================== --}}
<style>
    .slide-section {
        margin-bottom: 2rem;
    }
    .slide-item {
        background: var(--card-bg, #ffffff); /* ✨ ĐÃ SỬA: Dùng biến CSS */
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid var(--border-color);
        transition: all 0.3s ease;
    }
    .slide-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    }
    .slide-item img {
        height: 200px;
        object-fit: cover;
        width: 100%;
    }
    .slide-item-body {
        padding: 1rem;
    }
    .slide-item-body h5 {
        font-size: 1rem;
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-bottom: 0.75rem;
    }
    .slide-item-body h5 a {
        text-decoration: none;
        color: var(--text-dark); /* Dòng này đã đúng, nó sẽ tự đổi màu */
    }
    .slide-item-body p {
        margin-bottom: 0;
        font-size: 0.875rem;
        color: var(--text-light); /* Dòng này cũng đã đúng */
    }
</style>

{{-- ====================================================== --}}
{{-- ✨ SLIDER HOÀN CHỈNH - SỬ DỤNG BIẾN $truyen_moi ✨ --}}
{{-- ====================================================== --}}
<div class="slide-section">
    <h3 class="section-title"><i class="fa-solid fa-bolt"></i> Truyện Mới Cập Nhập</h3>
    <div class="owl-carousel owl-theme">
        {{-- Kiểm tra xem biến $truyen_moi có tồn tại và có dữ liệu không --}}
        @if(isset($truyen_moi) && !$truyen_moi->isEmpty())
            @foreach($truyen_moi as $key => $slide)
                <div class="item">
                    <div class="slide-item">
                        <a href="{{ url('xem-truyen/'.$slide->slugtruyen) }}">
                            <img src="{{ asset('public/uploads/truyen/'.$slide->hinhanhtruyen) }}" alt="{{ $slide->tentruyen }}">
                        </a>
                        <div class="slide-item-body">
                            <h5>
                                <a href="{{ url('xem-truyen/'.$slide->slugtruyen) }}" title="{{ $slide->tentruyen }}">{{ $slide->tentruyen }}</a>
                            </h5>
                            <p><i class="fas fa-eye me-1"></i> {{ $slide->views }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <p>Chưa có truyện mới nào để hiển thị.</p>
        @endif
    </div>
</div>