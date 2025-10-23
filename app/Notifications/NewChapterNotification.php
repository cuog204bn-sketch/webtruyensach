<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\ChapterModels; // <-- THÊM DÒNG NÀY

class NewChapterNotification extends Notification
{
    use Queueable;

    // Thêm biến để lưu thông tin chapter mới
    public $chapter;

    /**
     * Create a new notification instance.
     * Sửa constructor để nhận chapter mới
     */
    public function __construct(ChapterModels $chapter) // <-- SỬA DÒNG NÀY
    {
        $this->chapter = $chapter; // <-- THÊM DÒNG NÀY
    }

    /**
     * Get the notification's delivery channels.
     * Chỉ định kênh gửi (ở đây là database)
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database']; // <-- SỬA DÒNG NÀY (chỉ dùng database)
    }

    /**
     * Get the mail representation of the notification. 
     * (Bạn có thể xóa hàm toMail nếu không dùng email)
     */
    // public function toMail(object $notifiable): MailMessage
    // {
    //     return (new MailMessage)
    //                 ->line('The introduction to the notification.')
    //                 ->action('Notification Action', url('/'))
    //                 ->line('Thank you for using our application!');
    // }

    /**
     * Get the array representation of the notification.
     * Định dạng dữ liệu lưu vào CSDL
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array // <-- SỬA TÊN HÀM (từ toArray -> toDatabase)
    {
        // Lấy tên truyện từ quan hệ (đảm bảo bạn đã định nghĩa quan hệ 'truyen' trong ChapterModels)
        $truyenTen = $this->chapter->truyen ? $this->chapter->truyen->tentruyen : 'Truyện không xác định';
        $truyenSlug = $this->chapter->truyen ? $this->chapter->truyen->slugtruyen : '#';

        // Tạo URL để người dùng click vào
        $chapterUrl = url('xem-chapter/' . $truyenSlug . '/' . $this->chapter->slug_chapter);

        return [
            'truyen_ten' => $truyenTen,
            'chapter_tieu_de' => $this->chapter->tieude_chapter,
            'chapter_url' => $chapterUrl,
            'message' => 'Truyện "' . $truyenTen . '" vừa có chương mới: ' . $this->chapter->tieude_chapter,
        ];
    }
}
