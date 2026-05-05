<!DOCTYPE html>
<html>
<head>
    <title>Phản hồi từ Cafe Amian</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px;">
        <h2 style="color: #4CAF50; text-align: center;">Xin chào <?php echo e($contact->name); ?></h2>
        
        <p>Cảm ơn bạn đã liên hệ với Cafe Amian. Dưới đây là nội dung phản hồi từ chúng tôi về vấn đề của bạn:</p>
        
        <div style="background-color: #f9f9f9; padding: 15px; border-left: 4px solid #4CAF50; margin: 20px 0;">
            <?php echo nl2br(e($replyMessage)); ?>

        </div>
        
        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
        
        <p style="color: #666; font-size: 14px;"><strong>Thông tin bạn đã gửi:</strong></p>
        <blockquote style="font-size: 14px; color: #777; font-style: italic;">
            <p><strong>Tiêu đề:</strong> <?php echo e($contact->subject); ?></p>
            <p><strong>Nội dung:</strong> <?php echo e($contact->message); ?></p>
        </blockquote>
        
        <p>Nếu bạn có thêm bất kỳ câu hỏi nào, vui lòng liên hệ lại với chúng tôi bằng cách trả lời trực tiếp email này.</p>
        
        <p>Trân trọng,<br>
        <strong>Đội ngũ Cafe Amian</strong></p>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\linhanweb\resources\views/emails/replyContact.blade.php ENDPATH**/ ?>