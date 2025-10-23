<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Address; // <-- THÊM DÒNG NÀY

class FeedbackMail extends Mailable
{
    use Queueable, SerializesModels;

    // ✨ Thêm các thuộc tính public để lưu dữ liệu từ form ✨
    public $name;
    public $email;
    public $subject;
    public $feedbackMessage; // Đổi tên để tránh trùng với $message của Laravel

    /**
     * Create a new message instance.
     * ✨ Sửa constructor để nhận dữ liệu ✨
     */
    public function __construct($data)
    {
        $this->name = $data['name'] ?? 'Khách'; // Giá trị mặc định nếu không có tên
        $this->email = $data['email'] ?? null; // Null nếu không có email
        $this->subject = $data['subject'] ?? 'Góp ý từ Website Sachtruyen'; // Chủ đề mặc định
        $this->feedbackMessage = $data['message'];
    }

    /**
     * Get the message envelope.
     * ✨ Cấu hình Tiêu đề và Người gửi (Reply-To) ✨
     */
    public function envelope(): Envelope
    {
        $emailSubject = $this->subject ?: 'Góp ý từ Website Sachtruyen'; // Đảm bảo luôn có tiêu đề

        // Nếu người dùng nhập email, đặt làm địa chỉ Reply-To
        $replyToAddress = $this->email ? [new Address($this->email, $this->name)] : [];

        return new Envelope(
            // Có thể đặt From cố định hoặc lấy từ .env
            // from: new Address(config('mail.from.address'), config('mail.from.name')),
            replyTo: $replyToAddress, // <-- Cho phép bạn nhấn Reply để trả lời thẳng người gửi
            subject: $emailSubject, // <-- Tiêu đề email
        );
    }

    /**
     * Get the message content definition.
     * ✨ Chỉ định view cho nội dung email ✨
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.feedback', // <-- Tên file view (sẽ tạo ở bước 4)
            // Không cần with() vì các thuộc tính public sẽ tự động được truyền vào view
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return []; // Không có file đính kèm
    }
}
